# Contributing to Zettacast

Run commands from the repository root. Use Composer 2 and PHP 8.4.1 or newer
in the 8.x series to install the locked development dependencies, including
PHPUnit 13. The runtime and compiler target PHP 8.4.

```sh
composer install
composer check
```

## Tests

Mirror the package names in `src/`. Keep each package's fixtures with its tests.

| Package | Tests |
| --- | --- |
| Runtime | [test/zettacast/](test/zettacast/) |
| Compiler | [test/zettacast-compiler/](test/zettacast-compiler/) |

Run `composer test` for all tests or select one suite by package name.

```sh
composer test -- --testsuite zettacast
```

The compiler directory is reserved for the first compiler tests. PHPUnit
reports a failure when a selection runs no tests.

## Coding standards

- Follow PER Coding Style and use PHP 8.4 syntax. Give each named type its
  own file. Use explicit visibility. Prefer final classes and readonly state
  where practical.
- Copy the [file header](src/zettacast/src/BinderInterface.php) and describe
  the file in `@file` before `@author`. Keep the header directly between
  `<?php` and `declare(strict_types=1);` without blank lines. Use shell comments
  after the shebang in scripts.
- Document every type, function and method, including tests and anonymous
  classes. Include `@since` on types, describe each `@param` in declaration
  order and explain the result with `@return`. For constructors and void
  methods, describe the effect or failure condition with `@return void`.
- Hard-wrap code at 120 columns. Keep comments and PHPDoc within 80 columns,
  including indentation. In scripts, explain each logical block in at most
  three lines. In Markdown, let a word starting at column 80 finish.
- Run `composer lint` to check PHP style and `composer format` to apply fixes.
  Review wrapping and file headers manually. Run `composer analyse` for
  PHPStan at its maximum level.

Update the [user guide](docs/README.md) alongside changes to public behavior.
Keep design decisions and implementation tasks in [OpenSpec](openspec/).

## CI checks

Two workflows run independently on pushes and pull requests.

- [Coding standards](.github/workflows/coding-standards.yml) validates the
  Composer manifests and runs PHP CS Fixer and PHPStan once on PHP 8.4.
- [Tests](.github/workflows/run-tests-ci.yml) runs PHPUnit and the isolated report
  example on PHP 8.4, 8.5 and 8.6. The example uses a production installation
  without the compiler or test tools.

Use PHP 8.4.1 or a newer 8.4 patch to reproduce both workflows locally.
`composer check` combines `composer lint`, `composer analyse` and `composer test`.
On newer PHP versions, run the test workflow with `composer install`,
`composer test` and `sh support/runtime.sh`.

```sh
composer validate --strict
composer validate --strict src/zettacast/composer.json
composer validate --strict src/zettacast-compiler/composer.json
composer install --no-interaction --no-progress
composer check
sh support/runtime.sh
```
