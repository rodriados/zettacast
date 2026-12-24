# Modules

> Modules can declare bindings today. Automatic compilation is still under development.

A module groups the [bindings](bindings.md) used to build part of your application.
Suppose several reports use the same clock interface. You can choose the implementation
in one place.

```php
use Zettacast\AbstractModule;

final class ApplicationModule extends AbstractModule
{
    protected function configure(): void
    {
        $this->bindTo(Clock::class, SystemClock::class);
    }
}
```

The analyzer calls `configure()` when inspecting a component that uses this module.
Changing the binding would require rebuilding that component.

Use `bindTo()` to select a class and [`bindInput()`](bindings.md#map-constructor-parameters)
to connect its constructor parameters to component inputs. The module records names
at build time. The application supplies the values when it calls `create()`.

This distinction matters if you read an environment variable in `configure()`. Its
value at build time would determine the binding. For a value that varies with each
request, such as a report title, pass it to a component method.

## Share a clock

With `bindTo()`, each report gets a fresh clock. To request one clock per component
instance, replace the binding inside `configure()` with this declaration.

```php
$this->bindSingleton(Clock::class, SystemClock::class);
```

Two reports from one component would use the same clock. A second component would
get its own. The analyzer records this choice today. Generating the PHP that
implements it is still planned.

Repeating an identical declaration is harmless. If another module selects a
different implementation or lifetime for `Clock`, collection stops immediately.
The error identifies both modules and their declarations, even for an unused
binding. The same applies to conflicting input mappings for one parameter.

Custom binders must implement
`bindSingleton(string $abstraction, string $implementation): void` alongside
`install()`, `bindTo()` and `bindInput()`.

[Declare a component](components.md) · [User guide](../README.md)
