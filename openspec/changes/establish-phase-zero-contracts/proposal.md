# Proposal

## Why

The README describes a way to create reports through a compiled component, but the
current tests cover only the module lifecycle. Phase 0 should let us test the application
API and the runtime dependency boundary before we write a compiler.

## What Changes

- **BREAKING** Require PHP 8.4 or later in the 8.x series for both packages.
- Declare input names in `#[Component(inputs: [...])]` and pass values through `create(array $inputs = [])`.
  Exercise the contract with a handwritten subclass. Application components need
  no constructor.
- **BREAKING** Extend the binder with `bindTo()` for class bindings and `bindInput()`
  for mapping constructor parameters to component inputs.
- Extend PHPUnit coverage and the isolated production check with a report example.
- Replace Travis CI with GitHub Actions. Keep the README as the public example.

## Capabilities

### New Capabilities

- `component-runtime` covers component declarations, named inputs, loading the compiled
  implementation and reporting missing output.
- `module-bindings` covers class bindings, input mappings and the lifetime of the
  active binder.

## Impact

The runtime package under `src/zettacast` owns the application contracts. The compiler
package stays a development dependency. Changes also affect test fixtures, PHPUnit
configuration, CI and documentation. Graph analysis, code generation and publishing
remain separate work.
