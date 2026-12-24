# Zettacast roadmap

Each phase builds on the previous one. A phase can span several OpenSpec changes,
each reviewed and archived independently. The exit criteria determine when a phase
is complete.

## Phase 0 — Public contracts and testing

**Objective.** Prove the application API with a handwritten example before building
the compiler.

**Dependencies.** None. Start with the runtime and compiler packages in this repository.

**Scope.** Declare input names in `#[Component]`, accept values through `create()`
and collect `bindTo()` and `bindInput()` declarations. Document the report example,
test the contracts with PHPUnit and replace Travis CI with GitHub Actions.

**Exit criteria.** The README matches the agreed API. The handwritten implementation
passes locally and in CI without the compiler installed. Its application component
needs no constructor. Tests cover named inputs, rejection of integer keys, different
report titles and missing implementations.

## Phase 1 — Dependency analysis

**Objective.** Determine whether each component method has everything it needs to
construct its result.

**Dependencies.** Phase 0 provides the contracts and report fixture.

**Scope.** Collect module bindings, apply explicit input mappings and match remaining
declared inputs by unambiguous parameter name. Infer input types and whether each
input is required without evaluating defaults. Track method arguments separately.
Define how to handle conflicting bindings and shared instances. Validate the graph
before generating PHP.

**Exit criteria.** The analyzer resolves the report's clock, matches its timezone
to a component input and identifies the report title as a method argument. Tests
cover ambiguous names, unused inputs, incompatible types, intentional sharing, missing
and conflicting bindings, unresolved scalar parameters and constructor cycles.
Declaration conflicts identify both declarations and their modules during collection.
Resolution errors trace the path from the component method to the affected dependency
when one exists.

## Phase 2 — PHP code generation

**Objective.** Compile a validated graph into a component the application can load.

**Dependencies.** Phase 1 supplies the validated graph and lifetime rules.

**Scope.** Provide a compilation command and emit readable PHP subclasses with typed
input constructors, entry points, dependency construction and object sharing where
specified. Preserve explicit nulls and omit absent optional arguments so PHP applies
each constructor’s defaults.

**Exit criteria.** The command generates a subclass that passes the Phase 0 checks
in place of the handwritten implementation. The application runs without the compiler,
runtime dependency analysis or module configuration. Invalid graphs fail compilation
with the Phase 1 diagnostics.

## Phase 3 — Developer tools

**Objective.** Help developers understand how a component is wired and why compilation
fails.

**Dependencies.** Phase 1 provides the graph and diagnostics. Phase 2 provides the
command-line interface.

**Scope.** Explain binding choices, visualize dependency paths and expose validation
for use in CI.

**Exit criteria.** A developer can trace the report's clock to its binding, view
the dependency graph and run a check that returns a failing exit code for a missing
binding without generating PHP.
