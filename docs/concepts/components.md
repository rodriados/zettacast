# Components

> Proposed API. These snippets illustrate how an application would use a compiled
> component.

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

The compiler would write the body of `createReport()` in a subclass. It would combine
the configured clock with the title you supply. You would use the same component
to request several reports.

```php
$app = ApplicationComponent::create();
$annual = $app->createReport('Annual report');
$monthly = $app->createReport('Monthly report');
```

## If the component cannot be loaded

The inherited `create()` method needs the compiled subclass. If it reports a missing
implementation, check that the build compiled the requested component, that you
deployed the generated PHP files and that the application's autoloader can find
them.

[Back to the user guide](../README.md)
