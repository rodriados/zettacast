# Modules

> Proposed API. Module configuration below illustrates the intended build step.

A module groups the [bindings](bindings.md) used to build part of your application. Suppose several
reports use the same clock interface. You can choose the implementation in one place.

```php
use Zettacast\AbstractModule;

final class ApplicationModule extends AbstractModule
{
    protected function configure(): void
    {
        $this->bind(Clock::class)->to(SystemClock::class);
    }
}
```

Zettacast would call `configure()` when compiling a component that uses this module. Changing the
binding would require rebuilding that component.

This distinction matters if you read an environment variable in `configure()`. Its value at build time
would determine the binding. For a value that varies with each request, such as a report title, pass it
to a component method.

[Declare a component](components.md) · [User guide](../README.md)
