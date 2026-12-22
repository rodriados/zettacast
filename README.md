# Zettacast
![license MIT](https://img.shields.io/badge/license-MIT-lightgrey.svg)
![version dev](https://img.shields.io/badge/version-dev-red.svg)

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
The following example illustrates the proposed API. Suppose a report needs a clock
and a title. You can decide which clock to use when building your application, even
though you may only know the title when creating a report.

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

See the [user guide](docs/README.md) for a step-by-step example and an introduction
to bindings, modules and components.

## Install
Once the project is released, the recommended way to install Zettacast will be via
[Composer](https://getcomposer.org/). Your application will require a small runtime
library. You will only need the compiler when building your project.

```sh
composer require rodriados/zettacast
composer require --dev rodriados/zettacast-compiler
```

## Development
Both packages are developed in this repository. Run `composer install` at the repository
root to work with the local [runtime](src/zettacast) and [compiler](src/zettacast-compiler)
together. See the [roadmap](openspec/ROADMAP.md) for the development phases and
[OpenSpec](openspec/) for specifications and proposed changes.

### Coding standards

Use PER Coding Style with strict types and one named PHP type per file. Keep the
[project header](src/zettacast/src/BinderInterface.php) in every code file, including
scripts. Place `@file` immediately before `@author`. Describe what the file implements
in at most 80 characters, including the comment marker and tag. In PHP, put
the header between `<?php` and `declare(strict_types=1);` with no blank lines.

Document each type, function and method with a concise PHPDoc block. Include the
version that introduced each type in `@since`. Describe every
parameter with `@param` and the result with `@return`. For `void`,
describe the effect.

Use `composer lint` to check PHP style and `composer format` to apply fixes.
Add file headers by hand and check them during review.

Hard-wrap code at 120 columns. Keep comments and PHPDoc within 80 columns,
including indentation and comment markers. EditorConfig sets one width per
file, so check comments separately. In Markdown, aim for 80 columns and let
the last word finish. Keep links, code, tables and OpenSpec task lines intact.

Run `composer analyse` for PHPStan at its maximum level and `composer test` for
PHPUnit. The combined `composer check` runs lint, analysis and tests without editing
source files. A test run with no tests fails.

Run the full CI sequence from the repository root with PHP 8.2 or later in the 8.x
series and Composer 2.

```sh
composer validate --strict
composer validate --strict src/zettacast/composer.json
composer validate --strict src/zettacast-compiler/composer.json
composer install --no-interaction --no-progress
composer check
sh support/runtime.sh
```

The last command verifies the runtime package in a temporary production installation
without disturbing your development dependencies.
