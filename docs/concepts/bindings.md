# Bindings

The [report](../getting-started.md) accepts any object implementing `Clock`. To test a year-end report,
replace the last two lines of the plain PHP example with this code.

```php
final class FixedClock implements Clock
{
    public function now(): DateTimeImmutable
    {
        return new DateTimeImmutable('2030-12-31');
    }
}

$report = new Report(new FixedClock(), 'Annual report');
echo $report->heading(), PHP_EOL;
```

The output is always `Annual report - 2030-12-31`. The report itself stays unchanged.

## Choose an implementation

A *binding* tells Zettacast which implementation to supply when a constructor asks for an interface.
In the proposed API, this line inside a module selects the system clock.

```php
$this->bind(Clock::class)->to(SystemClock::class);
```

The argument to `bind()` is the type the constructor requests. The argument to `to()` is the class to
instantiate. For a test build, you could choose `FixedClock::class` instead.

[Group bindings in a module](modules.md) · [User guide](../README.md)
