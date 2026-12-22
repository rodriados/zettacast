# Spec Delta

## Purpose

Modules group class bindings inside their configuration method so build tools can
collect them before an application runs.

## ADDED Requirements

### Requirement: Fluent class bindings
An `AbstractModule` subclass SHALL be able to contribute a class binding through
`bind(...)->to(...)` inside its protected `configure(): void` method without module
or binding attributes.

#### Scenario: Bind a clock
- **WHEN** a binder is supplied to a module whose configuration calls `$this->bind(Clock::class)->to(SystemClock::class)`
- **THEN** that binder receives exactly one mapping from Clock to SystemClock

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
