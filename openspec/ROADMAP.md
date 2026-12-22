# Zettacast roadmap

Each phase builds on the previous one. A phase can span several OpenSpec changes,
each reviewed and archived independently. The exit criteria determine when a phase
is complete.

## Phase 0 — Public contracts and testing

**Objective.** Prove the application API with a handwritten example before building
the compiler.

**Dependencies.** None. Start with the runtime and compiler packages in this repository.

**Scope.** Agree on component creation, module configuration and fluent bindings.
Document the report example, test the contracts with PHPUnit and replace Travis
CI with GitHub Actions.

**Exit criteria.** The README matches the agreed API. The handwritten component
passes the same checks locally and in CI, creates reports with different titles
without the compiler installed and gives a useful error when its implementation
is missing.

## Phase 1 — Dependency analysis

**Objective.** Determine whether each component method has everything it needs to
construct its result.

**Dependencies.** Phase 0 provides the contracts and report fixture.

**Scope.** Collect module bindings, follow constructor dependencies and match runtime
arguments. Define how to handle conflicting bindings and shared instances. Validate
the graph before generating PHP.

**Exit criteria.** The analyzer resolves the report's clock and identifies its title
as a runtime input. Tests cover missing and conflicting bindings, unresolved scalar
parameters and constructor cycles. Each diagnostic traces the problem from the component
method to the affected dependency.

## Phase 2 — PHP code generation

**Objective.** Compile a validated graph into a component the application can load.

**Dependencies.** Phase 1 supplies the validated graph and lifetime rules.

**Scope.** Provide a compilation command and emit readable PHP subclasses with typed
methods, constructor calls and object sharing where specified.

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
