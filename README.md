# Zettacast
![license MIT](https://img.shields.io/badge/license-MIT-lightgrey.svg)
![version dev](https://img.shields.io/badge/version-dev-red.svg)
[![CI](https://img.shields.io/github/check-suites/rodriados/zettacast/master?logo=github)](https://github.com/rodriados/zettacast/actions)

Zettacast is a lightweight dependency injection compiler for PHP, currently under
development.

## Motivation
Zettacast is made for those who want to use dependency injection within their projects
and would rather have their dependencies resolved while building their applications.

Suppose you have a class whose constructor takes an instance of a given interface.
You know which implementation of that interface you want to use and, more often
than not, you know it long before your application is run. Why should your application
have to figure it out on every request?

The idea behind Zettacast is to do this work while building your project. Given
a set of bindings, Zettacast will check whether all the dependencies of a given
class can be satisfied and write the PHP code necessary to instantiate it. Should
a binding be missing, you will know which class needs it and how you got there.

Zettacast draws inspiration from the way [Guice](https://github.com/google/guice)
allows you to group bindings into modules and from the way [Dagger](https://dagger.dev/)
generates the code responsible for dependency injection.

## Usage
Suppose a report needs a clock and a title. You can decide which clock to use when
building your application, even though you may only know the title when creating
a report.

```php
use Zettacast\AbstractComponent;
use Zettacast\AbstractModule;
use Zettacast\Attribute\Component;

final class ApplicationModule extends AbstractModule
{
    protected function configure(): void
    {
        $this->bindTo(Clock::class, SystemClock::class);
    }
}

#[Component(modules: [ApplicationModule::class])]
abstract class ApplicationComponent extends AbstractComponent
{
    abstract public function createReport(string $title): Report;
}
```

A build tool calls `configure()` to collect the class bindings and input mappings.
Custom binders now implement `bindSingleton()` alongside `install()`, `bindTo()`
and `bindInput()`. See [module lifetimes](docs/concepts/modules.md#share-a-clock).
Once a component implementation is available, your application can create a report
in two lines.

```php
$app = ApplicationComponent::create();
$report = $app->createReport('Annual report');
```

To share a value across calls, declare its name in `#[Component(inputs: ['timezone'])]`
and pass it to [`create()`](docs/concepts/components.md#supply-a-value-once-per-component).
If several constructors use the same name, [`bindInput()`](docs/concepts/bindings.md#map-constructor-parameters)
lets you specify which input each parameter receives.

See the [user guide](docs/README.md) for a step-by-step example and an introduction
to bindings, modules and components.

## Try it locally
You can [analyze the report component](docs/analysis.md) with the development
dependencies installed. PHP generation is still under development.

The [report example](support/runtime-check.php) loads
a [handwritten subclass](test/zettacast/fixtures/Generated/ApplicationComponent.php)
in place of generated code. With PHP 8.4 or later and Composer, run this from
the repository root.

```sh
sh support/runtime.sh
```

This installs only production dependencies in a temporary workspace and prints two
report titles with their time zone. Your development installation stays intact.

## Install
Once the project is released, the recommended way to install Zettacast will be via
[Composer](https://getcomposer.org/). Your application will require a small runtime
library. You will only need the compiler when building your project.

```sh
composer require rodriados/zettacast
composer require --dev rodriados/zettacast-compiler
```

## Development
The [runtime](src/zettacast) and [compiler](src/zettacast-compiler) share this
repository. See the [contributing guide](CONTRIBUTING.md) for setup and tests,
the [roadmap](openspec/ROADMAP.md) for development phases and
[OpenSpec](openspec/) for specifications and proposed changes.
