<?php
/**
 * Zettacast: a simple, fast and lightweight PHP dependency injection.
 * @file Collects module declarations for one analysis.
 * @author Rodrigo Siqueira <rodriados@gmail.com>
 * @copyright 2015-present Rodrigo Siqueira
 * @license MIT License
 */
declare(strict_types=1);

namespace Zettacast\Compiler\Analysis\Binding;

use Throwable;
use Zettacast\BinderInterface;
use Zettacast\Compiler\Analysis\Graph\Scope;
use Zettacast\Compiler\Analysis\QualifiedName;
use Zettacast\Compiler\Exception\BindingException;
use Zettacast\ModuleInterface;

/**
 * Collects declarations while preserving nested module origins.
 * @since 1.0
 */
final class BindingCollector implements BinderInterface
{
    /** @var array<class-string, DependencyBinding> */
    private array $types = [];

    /** @var array<string, InputBinding> */
    private array $inputs = [];

    /** @var list<class-string> */
    private array $modules = [];

    /**
     * Configures a module in its own declaration context.
     * @param ModuleInterface $module Source of bindings.
     * @return void Restores the parent context even on failure.
     */
    public function install(ModuleInterface $module): void
    {
        if (in_array($module::class, $this->modules, true)) {
            throw BindingException::reentryIsNotAllowed($module::class);
        }

        $this->modules[] = $module::class;

        try {
            $module->useBinder($this);
        } catch (BindingException $failure) {
            throw $failure;
        } catch (Throwable $failure) {
            throw BindingException::invalidModule($module::class, $failure);
        } finally {
            array_pop($this->modules);
        }
    }

    /**
     * Locates the active declaration source.
     * @return class-string The module or the direct binder.
     */
    private function origin(): string
    {
        $last = array_key_last($this->modules);
        return $last === null ? self::class : $this->modules[$last];
    }

    /**
     * Requests a new object for each use.
     * @param class-string $abstraction Requested type.
     * @param class-string $implementation Selected class.
     * @return void Registers a transient binding.
     */
    public function bindTo(string $abstraction, string $implementation): void
    {
        $this->bind($abstraction, $implementation, Scope::Transient);
    }

    /**
     * Requests a shared object for each component.
     * @param class-string $abstraction Requested type.
     * @param class-string $implementation Selected class.
     * @return void Registers a singleton binding.
     */
    public function bindSingleton(string $abstraction, string $implementation): void
    {
        $this->bind($abstraction, $implementation, Scope::Singleton);
    }

    /**
     * Accepts repeated declarations with identical meaning.
     * @param class-string $type Requested type.
     * @param class-string $class Selected class.
     * @param Scope $scope Requested lifetime.
     * @return void Rejects changes to the implementation or lifetime.
     */
    private function bind(string $type, string $class, Scope $scope): void
    {
        $module = $this->origin();
        $first = $this->types[$type] ??= new DependencyBinding($module, $type, $class, $scope);

        if ($first->implementation !== $class || $first->scope !== $scope) {
            throw BindingException::conflictingBinding(
                $type,
                "$first->module selects $first->implementation ({$first->scope->name})",
                "$module selects $class ($scope->name)",
            );
        }
    }

    /**
     * Maps individual parameters independently.
     * @param class-string $class Class receiving inputs.
     * @param array<string, string> $bindings Parameter to input map.
     * @return void Rejects competing input names for one parameter.
     */
    public function bindInput(string $class, array $bindings): void
    {
        foreach ($bindings as $parameter => $input) {
            $this->mapParameter($class, $parameter, $input);
        }
    }

    /**
     * Keeps the first declaration when modules agree on the input.
     * @param class-string $class Class receiving the input.
     * @param string $parameter Constructor parameter name.
     * @param string $input Component input name.
     * @return void Records the mapping or reports a conflict.
     */
    private function mapParameter(string $class, string $parameter, string $input): void
    {
        $module = $this->origin();
        $key = QualifiedName::parameter($class, $parameter);
        $first = $this->inputs[$key] ??= new InputBinding($module, $class, $parameter, $input);

        if ($first->input !== $input) {
            throw BindingException::conflictingBinding(
                $key,
                "$first->module selects $first->input",
                "$module selects $input",
            );
        }
    }

    /**
     * Freezes the declarations collected so far.
     * @return BindingRegistry An independent snapshot.
     */
    public function registry(): BindingRegistry
    {
        return new BindingRegistry($this->types, $this->inputs);
    }
}
