# Proposal

## Why

The README describes a way to create reports through a compiled component, but the
current tests exercise a removed injector. Phase 0 should let us test the application
API and the runtime dependency boundary before we write a compiler.

## What Changes

- Define a component attribute and an inherited `ApplicationComponent::create()`
  entry point. Exercise them with a handwritten subclass that represents future
  compiler output.
- **BREAKING** Extend the development binder contract so modules can declare `$this->bind(Clock::class)->to(SystemClock::class)`
  inside `configure()`. Existing binder implementations will need to support this
  operation.
- Replace obsolete injector tests with PHPUnit contract tests and a separate runtime-only
  check.
- Replace Travis CI with GitHub Actions. Keep the README as the public example.

## Capabilities

### New Capabilities

- `component-runtime` covers component declarations, loading the compiled implementation
  and reporting missing output.
- `module-bindings` covers fluent class bindings and the lifetime of the active
  binder.

### Modified Capabilities

## Impact

The runtime package under `src/zettacast` owns the application contracts. The compiler
package stays a development dependency. Changes also affect test fixtures, PHPUnit
configuration, CI and documentation. Graph analysis, code generation and publishing
remain separate work.
