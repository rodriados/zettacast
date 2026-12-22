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

Zettacast would call `configure()` when compiling a component that uses this module.
Changing the binding would require rebuilding that component.

Use `bindTo()` to select a class and [`bindInput()`](bindings.md#map-constructor-parameters)
to connect its constructor parameters to component inputs. The module records names
at build time. The application supplies the values when it calls `create()`.

This distinction matters if you read an environment variable in `configure()`. Its
value at build time would determine the binding. For a value that varies with each
request, such as a report title, pass it to a component method.

[Declare a component](components.md) · [User guide](../README.md)
