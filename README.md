# Zettacast
![license MIT](https://img.shields.io/badge/license-MIT-lightgrey.svg)
![version dev](https://img.shields.io/badge/version-dev-red.svg)

Zettacast is a lightweight dependency injection compiler for PHP, currently under development.

## Motivation
Zettacast is made for those who want to use dependency injection within their projects and would rather have
their dependencies resolved while building their applications.

Suppose you have a class whose constructor takes an instance of a given interface. You know which implementation
of that interface you want to use and, more often than not, you know it long before your application is run.
Why should your application have to figure it out on every request?

The idea behind Zettacast is to do this work while building your project. Given a set of bindings, Zettacast
will check whether all the dependencies of a given class can be satisfied and write the PHP code necessary to
instantiate it. Should a binding be missing, you will know which class needs it and how you got there.

Zettacast draws inspiration from the way [Guice](https://github.com/google/guice) allows you to group bindings
into modules and from the way [Dagger](https://dagger.dev/) generates the code responsible for dependency injection.

## Usage
The following example illustrates the proposed API. Suppose a report needs a clock and a title. You can decide
which clock to use when building your application, even though you may only know the title when creating a report.

```php
use Zettacast\AbstractComponent;
use Zettacast\AbstractModule;
use Zettacast\Attribute\Component;

final class ApplicationModule extends AbstractModule
{
    protected function configure(): void
    {
        $this->bind(Clock::class)->to(SystemClock::class);
    }
}

#[Component(modules: [ApplicationModule::class])]
abstract class ApplicationComponent extends AbstractComponent
{
    abstract public function createReport(string $title): Report;
}
```

Once the component has been compiled, creating a report should be as simple as this.

```php
$app = ApplicationComponent::create();
$report = $app->createReport('Annual report');
```

See the [user guide](docs/README.md) for a step-by-step example and an introduction to bindings, modules and components.

## Install
Once the project is released, the recommended way to install Zettacast will be via [Composer](https://getcomposer.org/).
Your application will require a small runtime library. You will only need the compiler when building your project.

```sh
composer require rodriados/zettacast
composer require --dev rodriados/zettacast-compiler
```

## Development
Both packages are developed in this repository. Run `composer install` at the repository root to work with
the local [runtime](src/zettacast) and [compiler](src/zettacast-compiler) together.
See the [roadmap](openspec/ROADMAP.md) for the development phases and [OpenSpec](openspec/) for specifications and proposed changes.
