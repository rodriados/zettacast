<?php
/**
 * Zettacast: a simple, fast and lightweight PHP dependency injection.
 * @file Matches input declarations across component methods.
 * @author Rodrigo Siqueira <rodriados@gmail.com>
 * @copyright 2015-present Rodrigo Siqueira
 * @license MIT License
 */
declare(strict_types=1);

namespace Zettacast\Compiler\Analysis\Resolution;

use ReflectionClass;
use ReflectionNamedType;
use ReflectionParameter;
use Zettacast\Compiler\Analysis\Binding\BindingRegistryInterface;
use Zettacast\Compiler\Analysis\Binding\InputBinding;
use Zettacast\Compiler\Analysis\DependencyPath;
use Zettacast\Compiler\Analysis\Graph\ComponentInput;
use Zettacast\Compiler\Analysis\Graph\InputReference;
use Zettacast\Compiler\Analysis\QualifiedName;
use Zettacast\Compiler\Exception\InputException;

/**
 * Indexes every use of an input by its concrete constructor site.
 * @since 1.0
 */
final class InputResolver
{
    private const string INPUT_NAME_PATTERN = '/^[a-zA-Z_\x80-\xff][a-zA-Z0-9_\x80-\xff]*$/D';

    /** @var array<int, string> */
    private readonly array $automatic;

    /** @var array<string, ComponentInput> */
    private array $inputs = [];

    /** @var array<string, array<string, DependencyPath>> */
    private array $consumers = [];

    /**
     * Checks explicit mappings before matching by name.
     * @param list<string> $names Declared inputs.
     * @param BindingRegistryInterface $bindings Collected mappings.
     * @return void Reserves all explicitly mapped input names.
     */
    public function __construct(
        private readonly array $names,
        private readonly BindingRegistryInterface $bindings,
    ) {
        $automatic = iterator_to_array($this->declaredInputs());
        $this->automatic = array_diff($automatic, iterator_to_array($this->explicitInputs($automatic)));
    }

    /**
     * Checks that each input has a unique PHP parameter name.
     * @return iterable<int, string> Valid names in declaration order.
     */
    private function declaredInputs(): iterable
    {
        $seen = [];

        foreach ($this->names as $name) {
            if (isset($seen[$name]) || !preg_match(self::INPUT_NAME_PATTERN, $name)) {
                throw InputException::invalidInputName($name);
            }

            $seen[$name] = true;
            yield $name;
        }
    }

    /**
     * Validates both ends of each explicit mapping.
     * @param array<int, string> $declared Component input names.
     * @return iterable<int, string> Input names reserved by each mapping.
     */
    private function explicitInputs(array $declared): iterable
    {
        foreach ($this->bindings->inputBindings() as $mapping) {
            if (!$this->hasConstructorParameter($mapping) || !in_array($mapping->input, $declared, true)) {
                throw InputException::invalidInputMapping($mapping);
            }

            yield $mapping->input;
        }
    }

    /**
     * Checks a mapping against the consumer's constructor.
     * @param InputBinding $mapping Parameter declaration to verify.
     * @return bool Whether the named constructor parameter exists.
     */
    private function hasConstructorParameter(InputBinding $mapping): bool
    {
        if (!class_exists($mapping->class)) {
            return false;
        }

        $constructor = new ReflectionClass($mapping->class)->getConstructor();
        $parameters = $constructor?->getParameters() ?? [];

        return in_array($mapping->parameter, array_column($parameters, 'name'), true);
    }

    /**
     * Selects a component input before following an object edge.
     * @param class-string $class Concrete consumer.
     * @param string $parameter Parameter name.
     * @return ?string The explicit or automatically matched name.
     */
    public function match(string $class, string $parameter): ?string
    {
        $mapping = $this->bindings->inputBinding($class, $parameter);

        return match (true) {
            $mapping !== null => $mapping->input,
            in_array($parameter, $this->automatic, true) => $parameter,
            default => null,
        };
    }

    /**
     * Merges uses without reading default expressions.
     * @param string $name Input name.
     * @param class-string $class Concrete consumer.
     * @param ReflectionParameter $parameter Constructor parameter.
     * @param ReflectionNamedType $type Parameter type.
     * @param DependencyPath $path Route to this consumer.
     * @return InputReference A reference shared by name.
     */
    public function reference(
        string $name,
        string $class,
        ReflectionParameter $parameter,
        ReflectionNamedType $type,
        DependencyPath $path,
    ): InputReference {
        $this->recordConsumer($name, QualifiedName::parameter($class, $parameter->name), $path);

        $existing = $this->inputs[$name] ?? null;
        $context = $parameter->getDeclaringClass()->name ?? $class;

        if ($existing !== null) {
            $this->checkCompatibility($existing, $type, $context);
        }

        $required = $existing?->required || !$parameter->isDefaultValueAvailable();
        $this->inputs[$name] = new ComponentInput($name, $type, $context, $required);

        return new InputReference($name);
    }

    /**
     * Counts a parameter once even when multiple methods reach it.
     * @param string $name Input name.
     * @param string $site Concrete class and parameter name.
     * @param DependencyPath $path Route to this consumer.
     * @return void Rejects ambiguous automatic matches.
     */
    private function recordConsumer(string $name, string $site, DependencyPath $path): void
    {
        $this->consumers[$name][$site] = $path;
        $consumers = $this->consumers[$name];

        if (in_array($name, $this->automatic, true) && count($consumers) > 1) {
            throw InputException::ambiguousInput($name, array_values($consumers));
        }
    }

    /**
     * Compares shared input types in their original declaring classes.
     * @param ComponentInput $existing Previously inferred input.
     * @param ReflectionNamedType $type Next consumer's declared type.
     * @param class-string $context Class declaring the constructor.
     * @return void Rejects differences in resolved type or nullability.
     */
    private function checkCompatibility(ComponentInput $existing, ReflectionNamedType $type, string $context): void
    {
        $expected = TypeName::resolve($existing->type, $existing->declaringClass);
        $actual = TypeName::resolve($type, $context);

        if ($expected !== $actual || $existing->type->allowsNull() !== $type->allowsNull()) {
            throw InputException::incompatibleInputTypes(
                input: $existing,
                actual: $type,
                paths: array_values($this->consumers[$existing->name]),
            );
        }
    }

    /**
     * Checks each declaration for a consumer as it is read.
     * @param string $component Component being analyzed.
     * @return iterable<string, ComponentInput> Inputs in declared order.
     * @throws InputException When iteration reaches an unused input.
     */
    public function finish(string $component): iterable
    {
        foreach ($this->names as $name) {
            yield $name => $this->inputs[$name] ?? throw InputException::unusedInput($component, $name);
        }
    }
}
