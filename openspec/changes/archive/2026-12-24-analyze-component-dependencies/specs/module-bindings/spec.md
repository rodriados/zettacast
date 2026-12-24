## MODIFIED Requirements

### Requirement: Explicit class bindings
An `AbstractModule` subclass SHALL be able to contribute a class binding through
`bindTo($abstraction, $implementation)` inside its protected `configure(): void`
method without module or binding attributes. The helper SHALL forward both types
to the binder's `bindTo()` method for fresh construction.

#### Scenario: Bind a clock
- **WHEN** a binder is supplied to a module whose configuration calls `$this->bindTo(Clock::class, SystemClock::class)`
- **THEN** that binder receives exactly one mapping from Clock to SystemClock
- **AND** the binder receives it through `bindTo()`

## ADDED Requirements

### Requirement: Component singleton bindings
AbstractModule and BinderInterface SHALL expose
`bindSingleton(string $abstraction, string $implementation): void`. The module
helper SHALL forward both types to the binder's `bindSingleton()` method to request
one instance per binding per component.

#### Scenario: Share a clock within a component
- **WHEN** configuration calls `$this->bindSingleton(Clock::class, SystemClock::class)`
- **THEN** the binder receives exactly one mapping from Clock to SystemClock
  through `bindSingleton()`
