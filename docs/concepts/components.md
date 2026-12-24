# Components

> The factory loads an implementation through your autoloader. The [runnable example](../../README.md#try-it-locally)
> supplies it by hand. The analyzer matches inputs today. PHP generation is planned.

A component lists the objects your application needs to create. For the [report example](../getting-started.md),
declare a method returning `Report` and name the [module](modules.md) that supplies
the clock binding.

```php
use Zettacast\AbstractComponent;
use Zettacast\Attribute\Component;

#[Component(modules: [ApplicationModule::class])]
abstract class ApplicationComponent extends AbstractComponent
{
    abstract public function createReport(string $title): Report;
}
```

For `App\ApplicationComponent`, the factory loads `ZettacastGenerated\App\ApplicationComponent`.
That subclass implements `createReport()` and combines the clock with the title
you supply. You can use the same component to request several reports.

```php
$app = ApplicationComponent::create();
$annual = $app->createReport('Annual report');
$monthly = $app->createReport('Monthly report');
```

The analyzer matches each method argument by name and type to the immediate
result constructor. For example, `$title` supplies `Report`. It cannot supply
a parameter deeper in the graph, such as the timezone of a clock. A component
input targeting the same title would conflict with the method argument.
A [singleton](modules.md#share-a-clock) cannot capture a per-call argument.

## Supply a value once per component

Suppose every report for a customer should use the same time zone. In this variation
of the [getting started example](../getting-started.md), give `SystemClock` a constructor
and use the [existing module](modules.md) to bind it to `Clock`.

```php
final class SystemClock implements Clock
{
    public function __construct(private string $timezone = 'UTC') {}

    public function now(): DateTimeImmutable
    {
        return new DateTimeImmutable('now', new DateTimeZone($this->timezone));
    }
}
```

List the input name in the component attribute. The application component needs
no constructor.

```php
#[Component(modules: [ApplicationModule::class], inputs: ['timezone'])]
abstract class ApplicationComponent extends AbstractComponent
{
    abstract public function createReport(string $title): Report;
}

$app = ApplicationComponent::create(['timezone' => 'America/Campo_Grande']);
$annual = $app->createReport('Annual report');
$monthly = $app->createReport('Monthly report');
```

The [handwritten subclass](../../test/zettacast/fixtures/Generated/ApplicationComponent.php)
accepts a string named `timezone` with a default of `UTC` and passes it to the clock.
The factory forwards the array by name, so key order does not matter. Call `create()`
to use the default.

### Automatic matching

The [analyzer](../analysis.md) finds one constructor parameter named `$timezone`.
It infers an optional string because `SystemClock` declares a default. PHP
supplies `'UTC'` when the constructor argument is omitted. The analyzer never
reads the default value or constructs the clock.

The same parameter can be reached from multiple methods. When several distinct
constructors accept the same name, [map each input explicitly](bindings.md#map-constructor-parameters).
Analysis rejects ambiguous names, unused inputs and incompatible shared types.

## Input errors

Pass only declared names as string keys, without the dollar sign. The factory rejects
integer keys with `InvalidArgumentException` before construction. The implementation's
typed constructor raises `ArgumentCountError` for missing required inputs, `TypeError`
for incompatible values and `Error` for an unknown name.

## If the component cannot be loaded

The inherited `create()` method needs the compiled subclass. If it throws `ComponentException`,
check that the build compiled the requested component, that you deployed the generated
PHP files and that the application's autoloader can find them.

[Back to the user guide](../README.md)
