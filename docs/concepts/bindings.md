# Bindings

The [report](../getting-started.md) accepts any object implementing `Clock`. To
test a year-end report, replace the last two lines of the plain PHP example with
this code.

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

A *binding* tells Zettacast which implementation to supply when a constructor asks
for an interface. This line inside a module selects the system clock.

```php
$this->bindTo(Clock::class, SystemClock::class);
```

The first argument to `bindTo()` is the type the constructor requests. The second
is the class to instantiate. For a test build, you could choose `FixedClock::class`
instead.

## Map constructor parameters

> The analyzer validates these mappings. The calls to the application component
> below illustrate usage once a component implementation is available.

Suppose a reporting application stores reports in a database and emails them through
a mail server. Both `Database` and `Mailer` accept `string $host` and `int $port`.
Declaring just `host` and `port` would leave the compiler unable to tell which server
you meant.

Add these calls inside your module's `configure()` method. Each **key** names a
constructor parameter. Each **value** names an input on the component.

```php
$this->bindInput(Database::class, [
    'host' => 'databaseHost',
    'port' => 'databasePort',
]);

$this->bindInput(Mailer::class, [
    'host' => 'mailerHost',
    'port' => 'mailerPort',
]);
```

Declare those four inputs and supply their values when creating the component.

```php
#[Component(
    modules: [ApplicationModule::class],
    inputs: ['databaseHost', 'databasePort', 'mailerHost', 'mailerPort']
)]
abstract class ApplicationComponent extends AbstractComponent
{
    abstract public function getDatabase(): Database;
    abstract public function getMailer(): Mailer;
}

$app = ApplicationComponent::create([
    'databaseHost' => 'db.example.com',
    'databasePort' => 3306,
    'mailerHost' => 'smtp.example.com',
    'mailerPort' => 587,
]);
```

Explicit mappings take precedence. You can map just the parameters that need disambiguation
and leave others to normal resolution. If both services intentionally share a host,
map both `host` parameters to `serverHost` and replace the two host inputs with
that single name in both the attribute and the call to `create()`.

## Constructor defaults

After matching supplied inputs and method arguments, the analyzer checks for an
explicit class binding. Without one, a parameter such as `?SystemClock $clock = null`
keeps its default. Automatic construction applies to required concrete dependencies.
A required interface such as `Clock` needs a binding.

Suppose both services map `$host` to `serverHost`. If Database defaults to
`'localhost'` and Mailer to `'smtp.example.com'`, omitting the input preserves
both defaults. Supplying a host overrides both. If either parameter requires
a value, `create()` requires the shared input.

Both parameters must have identical types, including nullability. Passing
`null` explicitly supplies a value, so both must allow null. Similarly, passing
an object shares that instance. Omitting it lets each constructor evaluate its
own default.

[Group bindings in a module](modules.md) · [User guide](../README.md)
