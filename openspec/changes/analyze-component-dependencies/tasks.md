# Tasks

## 1. Module bindings

- [ ] 1.1 Test that `bindTo()` and `bindSingleton()` call their respective binder methods, then update AbstractModule, BinderInterface and RecordingBinder until the runtime suite passes.
- [ ] 1.2 Test and implement `BindingCollector` with `BinderInterface`. Verify both readonly binding types expose the declaring module through `$binding->module` even for nested installs. Check duplicate declarations and isolated runs.
- [ ] 1.3 Test and implement immediate rejection of conflicting implementations, scopes and input mappings in both orders. Verify `BindingException`, the shared conflict code, both declarations and modules, empty paths and failure before traversal even for unused keys.
- [ ] 1.4 Test and implement immutable `BindingRegistry` snapshots behind `BindingRegistryInterface`. Verify singular lookups, missing keys and isolation from later collection.
- [ ] 1.5 Update the README and module guide. Check both binding examples, the custom binder method and declaration conflict messages against the tests.

## 2. Component analysis

- [ ] 2.1 Add a failing compiler acceptance test for the Phase 0 report graph using `Zettacast\Compiler\Analysis\ComponentAnalyzer`. Verify PHPUnit discovers it without calling create().
- [ ] 2.2 Have `ComponentAnalyzer` coordinate `DependencyResolver` and `InputResolver` using the same registry. Verify the report graph records the clock, title, timezone reference and omitted locale without constructing dependencies.
- [ ] 2.3 Test and enforce direct argument matching across methods using `ReflectionType`. Verify equivalent declarations, nullability and inherited `self` and `parent` references. Assert unsupported signatures identify the affected entry point.
- [ ] 2.4 Test and implement the shared `ErrorCode` enum and specialized static factories. Verify message-first construction, category, enum case, numeric code, paths and previous exception.
- [ ] 2.5 Test and implement iterative traversal with `SplStack` and `ResolutionFrame`. Verify deep chains, argument order, cycle detection and independent sibling reuse.
- [ ] 2.6 Test immutable `DependencyPath` and `DependencyStep` snapshots for missing and incompatible bindings, unresolved scalars and cycles. Verify root-first order, the closing edge and preserved input paths.
- [ ] 2.7 Test and implement `OmittedArgument`. Verify explicit bindings precede defaults, defaults precede automatic construction and analysis never runs an omitted object's constructor.
- [ ] 2.8 Document method arguments, missing bindings and default precedence in the guides. Compare the sample code and path with the failing clock fixture.

## 3. Inputs and lifetimes

- [ ] 3.1 Test and implement explicit mappings before automatic matches. Check renamed, invalid, ambiguous, repeated, unused and competing inputs across methods.
- [ ] 3.2 Infer each `ComponentInput` type and required flag using default availability. Test nullable required inputs, incompatible types, constants and object defaults with a constructor counter that stays at zero during analysis.
- [ ] 3.3 Verify every `InputReference` resolves by name. Test shared inputs in both traversal orders with equal defaults, different defaults and one required consumer.
- [ ] 3.4 Test omission with handwritten runtime fixtures. Verify distinct host defaults, explicit null, fresh default objects and identity of an explicitly supplied object. Keep the production-only example working.
- [ ] 3.5 Test and implement `Construction::$scope`. Verify `Scope::Transient` for unbound classes and `bindTo()`, `Scope::Singleton` for `bindSingleton()`, sharing across methods and rejection of captured arguments.
- [ ] 3.6 Update the bindings and components guides using the draft. Check examples against graph tests and keep generated behavior labeled as planned.

## 4. Integration

- [ ] 4.1 Validate all three manifests with Composer in strict mode, install locked dependencies and run composer check. Confirm both test suites run.
- [ ] 4.2 Run sh support/runtime.sh without development dependencies and verify both report titles and the timezone. Check relative guide links and runnable examples.
- [ ] 4.3 Run openspec validate analyze-component-dependencies --strict and verify coverage of each Phase 1 exit criterion.
- [ ] 4.4 Verify the compiler's `Analysis` and `Exception` namespaces match the design and PSR-4 paths. Check that the compiler suite loads both through Composer.
