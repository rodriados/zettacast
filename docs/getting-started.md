# Getting started

A report needs a title and a date. The person requesting the report supplies the
title. A clock supplies the date. Keeping these inputs separate makes it easy to
check the exact text of a report in a test.

## Create a report in PHP

Save this example as `report.php` and run `php report.php` with PHP 8.4 or later.
It needs no packages.

```php
<?php

interface Clock
{
    public function now(): DateTimeImmutable;
}

final class SystemClock implements Clock
{
    public function now(): DateTimeImmutable
    {
        return new DateTimeImmutable();
    }
}

final class Report
{
    public function __construct(
        private Clock $clock,
        private string $title
    ) {}

    public function heading(): string
    {
        return $this->title . ' - ' . $this->clock->now()->format('Y-m-d');
    }
}

$report = new Report(new SystemClock(), 'Annual report');
echo $report->heading(), PHP_EOL;
```

You should see `Annual report` followed by a dash and today's date in PHP's configured
timezone. Try [substituting a fixed clock](concepts/bindings.md) to make the output
predictable.

## Let Zettacast supply the clock

> The component factory needs an implementation. The [runnable example](../README.md#try-it-locally)
> supplies one by hand while the compiler is in development.

Keep the three types above. The [module](concepts/modules.md) would tell Zettacast
which clock to use. The [component](concepts/components.md) would declare a method
for creating reports. Once compiled, you could replace the last two lines of the
example with the following calls.

```php
$app = ApplicationComponent::create();
$report = $app->createReport('Annual report');
echo $report->heading(), PHP_EOL;
```

The title can change on every call. The choice of clock is already in the compiled
PHP. Your application would need the runtime package and the compiled code. Only
the build would need the compiler.

[Back to the user guide](README.md)
