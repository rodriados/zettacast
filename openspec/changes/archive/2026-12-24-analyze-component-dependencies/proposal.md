# Proposal

## Why

The handwritten report component proves the runtime API. Before generating PHP,
the compiler needs to determine how to build each result and explain any missing
dependency.

## What Changes

- Analyze component methods and module declarations at build time. Return a validated
  graph or trace a failure to its source. Report conflicting declarations during
  collection with both module names.
- Match method arguments only to the result constructor. Resolve component inputs
  across the graph and infer their types and whether they are required. Let PHP
  apply each constructor's defaults when an optional input is omitted.
- **BREAKING** Add `bindSingleton()` to AbstractModule and BinderInterface for
  per-component sharing. Custom binders must implement the new method. Existing
  `bindTo()` calls still request fresh objects.

## Capabilities

### New Capabilities

- `dependency-analysis` covers construction, input resolution, lifetimes and diagnostics.

### Modified Capabilities

- `component-runtime` distinguishes omitted inputs from explicitly supplied values.
- `module-bindings` carries the requested lifetime with each class binding.

## Impact

Analysis lives in the development-only compiler. The runtime module helper, binder
interface, fixtures, tests and guides change. Applications keep using `create()`.
PHP generation and the compilation command belong to Phase 2.
