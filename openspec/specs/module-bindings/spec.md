# module-bindings Specification

## Purpose

Modules group class bindings inside their configuration method so build tools can
collect them before an application runs.

## Requirements

### Requirement: Explicit class bindings
An `AbstractModule` subclass SHALL be able to contribute a class binding through
`bindTo($abstraction, $implementation)` inside its protected `configure(): void`
method without module or binding attributes. The helper SHALL forward both types
to the binder's `bindTo()` method for fresh construction.

#### Scenario: Bind a clock
- **WHEN** a binder is supplied to a module whose configuration calls `$this->bindTo(Clock::class, SystemClock::class)`
- **THEN** that binder receives exactly one mapping from Clock to SystemClock
- **AND** the binder receives it through `bindTo()`

### Requirement: Explicit input mappings
A module SHALL be able to call `bindInput(string $class, array $bindings): void`
during configuration to associate constructor parameter names with declared component
input names. The binder SHALL receive only the supplied mappings for that class.

#### Scenario: Map multiple parameters on one class
- **WHEN** configuration calls `$this->bindInput(Database::class, ['host' => 'databaseHost', 'port' => 'databasePort'])`
- **THEN** the binder receives both mappings for Database in one call
- **AND** other Database parameters remain unmapped by that call

#### Scenario: Share an input explicitly
- **WHEN** the module maps the `host` parameters of Database and Mailer to `serverHost`
  in separate calls
- **THEN** the binder receives a distinct mapping for each class referencing the
  same input name

### Requirement: Configuration lifetime
A module SHALL reject reentrant configuration and release its active binder when
configuration completes or throws.

#### Scenario: Reentrant configuration
- **WHEN** a module receives a second binder while its configuration is in progress
- **THEN** it raises a module exception without starting the nested configuration

#### Scenario: Reuse after successful configuration
- **WHEN** the same module is configured sequentially with two different binders
- **THEN** each binder receives only the bindings from its own invocation

#### Scenario: Retry after an exception
- **WHEN** configuration throws and the caller retries with another binder
- **THEN** the original exception reaches the caller and the retry can configure
  the new binder

### Requirement: Component singleton bindings
AbstractModule and BinderInterface SHALL expose
`bindSingleton(string $abstraction, string $implementation): void`. The module
helper SHALL forward both types to the binder's `bindSingleton()` method to request
one instance per binding per component.

#### Scenario: Share a clock within a component
- **WHEN** configuration calls `$this->bindSingleton(Clock::class, SystemClock::class)`
- **THEN** the binder receives exactly one mapping from Clock to SystemClock
  through `bindSingleton()`
