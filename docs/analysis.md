# Check a component before running it

Suppose you want to know whether the application can create a report without
actually connecting to a database or reading a clock. The analyzer inspects
each component method and follows the dependencies of its result. It runs
the declared modules, so use it with code you trust.

## Inspect the report

After `composer install`, save this example as `analyze.php` in the repository
root and run `php analyze.php`. The fixture loader makes the example classes
available. In your own project, use your application's Composer autoloader.

```php
<?php

use Zettacast\Compiler\Analysis\ComponentAnalyzer;
use Zettacast\Test\ApplicationComponent;

require __DIR__ . '/test/zettacast/fixtures.php';

$graph = new ComponentAnalyzer()->analyze(ApplicationComponent::class);
$report = $graph->entryPoints['createReport']->result;

echo $report->implementation, PHP_EOL;
foreach ($graph->inputs as $input) {
    echo $input->name, $input->required ? ' required' : ' optional', PHP_EOL;
}
```

The output shows which class the method returns and whether a timezone is needed.

```text
Zettacast\Test\Report
timezone optional
```

The report's ordered arguments describe a new system clock, the method's title
and an omitted locale. The clock references the timezone input. Analysis leaves
the locale and timezone defaults to PHP. Generating a component from this graph
is still planned.

## Trace a missing binding

If you remove the clock binding, analysis stops at the first failure. The
exception is a `BindingException` with `ErrorCode::MissingBinding` (1001).
Its first path describes the following dependency.

```text
ApplicationComponent::createReport() → Report::__construct(Clock $clock)
```

Add `$this->bindTo(Clock::class, SystemClock::class);` in
[the module](concepts/modules.md) to supply the missing implementation.

Catch `Zettacast\Compiler\Exception\AnalysisException` to handle all analysis
failures. Its `error` property identifies the cause. Each item in `paths` has
an `entryPoint` and ordered `steps` containing the reflected parameter and
any selected binding. Declaration conflicts occur before traversal, so their
messages identify the modules and their path lists are empty.

If PHP cannot instantiate the `#[Component]` attribute, the analyzer throws
an `EntryPointException`. Call `getPrevious()` on it to inspect the original
failure and its stack trace.

Use named PHP types, including nullable types. The analyzer rejects union and
intersection types, variadic parameters and references.

[Back to the user guide](README.md)
