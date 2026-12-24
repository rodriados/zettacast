<?php
/**
 * Zettacast: a simple, fast and lightweight PHP dependency injection.
 * @file Builds immutable constructor plans without recursion.
 * @author Rodrigo Siqueira <rodriados@gmail.com>
 * @copyright 2015-present Rodrigo Siqueira
 * @license MIT License
 */
declare(strict_types=1);

namespace Zettacast\Compiler\Analysis\Resolution;

use ReflectionClass;
use ReflectionMethod;
use ReflectionNamedType;
use ReflectionParameter;
use Zettacast\Compiler\Analysis\Binding\BindingRegistryInterface;
use Zettacast\Compiler\Analysis\Binding\DependencyBinding;
use Zettacast\Compiler\Analysis\DependencyPath;
use Zettacast\Compiler\Analysis\DependencyStep;
use Zettacast\Compiler\Analysis\Graph\ArgumentInterface;
use Zettacast\Compiler\Analysis\Graph\Construction;
use Zettacast\Compiler\Analysis\Graph\MethodArgument;
use Zettacast\Compiler\Analysis\Graph\OmittedArgument;
use Zettacast\Compiler\Analysis\Graph\Scope;
use Zettacast\Compiler\Analysis\QualifiedName;
use Zettacast\Compiler\Exception\BindingException;
use Zettacast\Compiler\Exception\DependencyException;
use Zettacast\Compiler\Exception\EntryPointException;
use Zettacast\Compiler\Exception\InputException;
use Zettacast\Compiler\Exception\ScopeException;

/**
 * Resolves each entry point with an independent stack.
 * @since 1.0
 */
final class DependencyResolver
{
    /** @var array<string, Construction> */
    private array $singletons = [];

    /**
     * Shares the input index and registry across entry points.
     * @param BindingRegistryInterface $bindings Module declarations.
     * @param InputResolver $inputs Component-wide input inference.
     * @return void Initializes analysis for one component.
     */
    public function __construct(
        private readonly BindingRegistryInterface $bindings,
        private readonly InputResolver $inputs,
    ) {}

    /**
     * Visits parameters in order, attaching children as they finish.
     * @param ReflectionMethod $method Component factory method.
     * @return Construction The plan for the method's result.
     */
    public function resolve(ReflectionMethod $method): Construction
    {
        $stack = new ResolutionStack($method);
        $path = $stack->path();
        $root = $this->frame($this->entryPointType($path), $stack, null);
        $arguments = iterator_to_array($this->methodArguments($path, $root));
        $stack->push($root);

        return $this->traverse($stack, $arguments);
    }

    /**
     * Resolves one parameter or finishes one constructor per iteration.
     * @param ResolutionStack $stack Active constructors.
     * @param array<string, MethodArgument> $arguments Entry point arguments.
     * @return Construction The completed root construction.
     */
    private function traverse(ResolutionStack $stack, array $arguments): Construction
    {
        while (true) {
            $frame = $stack->current();
            $parameter = $frame->nextParameter();

            if ($parameter !== null) {
                $argument = $frame->isRoot() ? ($arguments[$parameter->name] ?? null) : null;
                $this->resolveParameter($stack, $parameter, $argument);
                continue;
            }

            $result = $this->complete($stack->pop());

            if ($frame->isRoot()) {
                return $result;
            }

            $stack->current()->arguments[] = $result;
        }
    }

    /**
     * Supplies a value immediately or visits its dependency first.
     * @param ResolutionStack $stack Active constructors.
     * @param ReflectionParameter $parameter Next constructor parameter.
     * @param ?MethodArgument $argument Matching entry point argument.
     * @return void Appends the source or starts a child construction.
     */
    private function resolveParameter(
        ResolutionStack $stack,
        ReflectionParameter $parameter,
        ?MethodArgument $argument,
    ): void {
        $frame = $stack->current();
        $source = $this->source($stack, $frame, $parameter, $argument);

        if ($source instanceof ResolutionFrame) {
            $stack->push($source);
        } else {
            $frame->arguments[] = $source;
        }
    }

    /**
     * Validates the factory signature and resolves its return type.
     * @param DependencyPath $root Entry point context.
     * @return string The requested class or interface name.
     * @throws EntryPointException If the signature is unsupported.
     */
    private function entryPointType(DependencyPath $root): string
    {
        $method = $root->entryPoint;
        $return = $method->getReturnType();

        if (!$method->isPublic() || $method->isStatic() || $method->returnsReference()
            || !$return instanceof ReflectionNamedType || $return->isBuiltin()) {
            throw EntryPointException::invalidEntryPoint(
                reason: QualifiedName::method($method),
                paths: [$root],
            );
        }

        return TypeName::resolve($return, $method->class);
    }

    /**
     * Matches method parameters only against the result constructor.
     * @param DependencyPath $root Entry point context.
     * @param ResolutionFrame $frame Result constructor.
     * @return iterable<string, MethodArgument> Sources by parameter name.
     */
    private function methodArguments(DependencyPath $root, ResolutionFrame $frame): iterable
    {
        $method = $root->entryPoint;
        $constructor = array_column($frame->parameters, null, 'name');

        foreach ($method->getParameters() as $parameter) {
            $name = $parameter->name;
            $type = $this->parameterType($parameter);
            yield $name => match (true) {
                $type === null => throw DependencyException::unsupportedSignature("{$method->name}(\$$name)", $root),
                !isset($constructor[$name]) => throw EntryPointException::unusedMethodArgument($name, $root),
                default => new MethodArgument($name, $type, $method->class),
            };
        }
    }

    /**
     * Checks the signature rules shared by methods and constructors.
     * @param ReflectionParameter $parameter Parameter to inspect.
     * @return ?ReflectionNamedType The supported type, or null.
     */
    private function parameterType(ReflectionParameter $parameter): ?ReflectionNamedType
    {
        $type = $parameter->getType();

        return match (true) {
            $parameter->isVariadic(), $parameter->isPassedByReference() => null,
            $type instanceof ReflectionNamedType => $type,
            default => null,
        };
    }

    /**
     * Selects a supplied argument, omission or child construction.
     * @param ResolutionStack $stack Active constructors.
     * @param ResolutionFrame $frame Current constructor.
     * @param ReflectionParameter $parameter Current parameter.
     * @param ?MethodArgument $argument Direct method source, if any.
     * @return ArgumentInterface|ResolutionFrame Source or pending child.
     */
    private function source(
        ResolutionStack $stack,
        ResolutionFrame $frame,
        ReflectionParameter $parameter,
        ?MethodArgument $argument,
    ): ArgumentInterface|ResolutionFrame {
        $class = $frame->implementation;
        $step = new DependencyStep($parameter);
        $type = $this->parameterType($parameter)
            ?? throw DependencyException::unsupportedSignature(
                QualifiedName::parameter($class, $parameter->name),
                $stack->path($step),
            );

        $input = $this->inputs->match($class, $parameter->name);
        $requested = TypeName::resolve($type, $parameter->getDeclaringClass()->name ?? $class);

        return match (true) {
            $argument !== null && $input !== null
                => throw InputException::competingSources($parameter->name, $stack->path($step)),
            $input !== null => $this->inputs->reference($input, $class, $parameter, $type, $stack->path($step)),
            $argument !== null => $this->methodArgument($frame, $argument, $type, $requested, $stack->path($step)),
            default => $this->dependency($stack, $parameter, $type, $requested),
        };
    }

    /**
     * Checks whether the result can receive a per-call argument.
     * @param ResolutionFrame $frame Result constructor.
     * @param MethodArgument $argument Supplied value source.
     * @param ReflectionNamedType $type Declared parameter type.
     * @param string $requested Type resolved in the constructor's scope.
     * @param DependencyPath $path Path to the parameter.
     * @return MethodArgument The validated source.
     */
    private function methodArgument(
        ResolutionFrame $frame,
        MethodArgument $argument,
        ReflectionNamedType $type,
        string $requested,
        DependencyPath $path,
    ): MethodArgument {
        if ($frame->scope === Scope::Singleton) {
            throw ScopeException::capturedMethodArgument($frame->type, $argument->name, $path);
        }

        $actual = TypeName::resolve($argument->type, $argument->declaringClass);

        if ($actual !== $requested || $type->allowsNull() !== $argument->type->allowsNull()) {
            throw EntryPointException::incompatibleMethodArgument($argument, $type, $path);
        }

        return $argument;
    }

    /**
     * Prefers explicit bindings, then PHP defaults, then construction.
     * @param ResolutionStack $stack Active constructors.
     * @param ReflectionParameter $parameter Unsupplied parameter.
     * @param ReflectionNamedType $type Declared parameter type.
     * @param string $requested Resolved name used for binding lookup.
     * @return ArgumentInterface|ResolutionFrame Plan, omission or child.
     */
    private function dependency(
        ResolutionStack $stack,
        ReflectionParameter $parameter,
        ReflectionNamedType $type,
        string $requested,
    ): ArgumentInterface|ResolutionFrame {
        if (isset($this->singletons[$requested])) {
            return $this->singletons[$requested];
        }

        $binding = $this->bindings->dependencyBinding($requested);
        $step = new DependencyStep($parameter, $binding);

        return match (true) {
            $binding === null && $parameter->isDefaultValueAvailable() => new OmittedArgument(),
            $type->isBuiltin()
                => throw DependencyException::unresolvedParameter($parameter->name, $stack->path($step)),
            default => $this->frame($requested, $stack, $step),
        };
    }

    /**
     * Prepares the next constructor for traversal.
     * @param string $type Requested type.
     * @param ResolutionStack $stack Active constructors.
     * @param ?DependencyStep $step Incoming edge, absent at the root.
     * @return ResolutionFrame The next construction to explore.
     */
    private function frame(
        string $type,
        ResolutionStack $stack,
        ?DependencyStep $step,
    ): ResolutionFrame {
        if (!class_exists($type) && !interface_exists($type)) {
            throw BindingException::missingBinding($type, $stack->path($step));
        }

        $binding = $step === null ? $this->bindings->dependencyBinding($type) : $step->binding;
        $class = $this->implementation($type, $binding, $stack, $step);

        return new ResolutionFrame(
            $type,
            $class->name,
            $binding->scope ?? Scope::Transient,
            $class->getConstructor()?->getParameters() ?? [],
            $step,
        );
    }

    /**
     * Validates the selected class without invoking its constructor.
     * @param class-string $type Requested class or interface.
     * @param ?DependencyBinding $binding Explicit mapping, if present.
     * @param ResolutionStack $stack Active constructors.
     * @param ?DependencyStep $step Incoming edge, absent at the root.
     * @return ReflectionClass<object> The instantiable implementation.
     */
    private function implementation(
        string $type,
        ?DependencyBinding $binding,
        ResolutionStack $stack,
        ?DependencyStep $step,
    ): ReflectionClass {
        $class = $binding->implementation ?? $type;

        if ($binding !== null && (!class_exists($class) || !is_a($class, $type, true))) {
            throw BindingException::invalidImplementation($type, $class, $stack->path($step));
        }

        $reflection = new ReflectionClass($class);

        return match (true) {
            $reflection->isInstantiable() => $reflection,
            $binding === null => throw BindingException::missingBinding($type, $stack->path($step)),
            default => throw BindingException::invalidImplementation($type, $class, $stack->path($step)),
        };
    }

    /**
     * Shares completed singleton plans by requested type.
     * @param ResolutionFrame $frame Completed traversal state.
     * @return Construction The immutable plan.
     */
    private function complete(ResolutionFrame $frame): Construction
    {
        $result = new Construction(
            $frame->type,
            $frame->implementation,
            $frame->scope,
            $frame->arguments,
        );

        return match ($frame->scope) {
            Scope::Transient => $result,
            Scope::Singleton => $this->singletons[$frame->type] ??= $result,
        };
    }
}
