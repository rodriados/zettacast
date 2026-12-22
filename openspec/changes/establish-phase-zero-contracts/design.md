# Design

## Context

The root Composer project resolves both packages through `src/*` and requires PHP
8.2 or later within 8.x. The runtime already has `AbstractModule::useBinder()` and
a binder with only `install()`. Both packages resolve locally as `0.1.x-dev`. The
empty `src/zettacast-compiler` package depends on the runtime and reserves the `Zettacast\Compiler`
namespace. The path repository is for local development only. PHPUnit still has
a bootstrap that loads a deleted file, and the injector suite targets an obsolete
API. See [the proposal](proposal.md) for motivation.

## Goals / Non-Goals

Prove that an application can use the README API with a small runtime and that a
build tool can collect its bindings. Phase 0 ends when the public contracts are
agreed, the README shows how to use the compiled component and the handwritten example
passes locally and in CI. Graph resolution, emission, the CLI, release automation
and coverage uploads are outside this change.

## Decisions

### Let the application name its component

The runtime in `src/zettacast` owns `Zettacast\Attribute\Component`. Its named `modules`
argument holds module class names. The application declares abstract public methods
on an abstract subclass of `Zettacast\AbstractComponent`. An interface alone cannot
supply the inherited factory the application wants.

Reserve `public static function create(): static` for construction. Prefix the called
class's full name with `ZettacastGenerated\` so `App\ApplicationComponent` maps
to `ZettacastGenerated\App\ApplicationComponent`. This preserves namespaces and
lets the application autoloader locate a final subclass with no constructor arguments.
A registry would require extra startup configuration. If the class is missing, raise
a component exception with the requested name and recovery guidance. Leave constructor
failures intact.

### Collect bindings during configuration

Keep `ModuleInterface::useBinder()` and `BinderInterface::install()`. Inheritance
identifies modules. The existing reentry guard and finally block bound the lifetime
of the binder. A static configuration method would lose the preferred `$this->bind()`
syntax.

Proposed signatures for review before implementation:

- `AbstractModule::bind(string $abstraction): BindingBuilderInterface` is protected
  and delegates to the active binder.
- `BinderInterface::bind(string $abstraction): BindingBuilderInterface` starts a
  binding.
- `BindingBuilderInterface::to(string $implementation): void` completes it. Both
  strings represent class names.

A recording test double can exercise these contracts without a production binder.
Configuration runs at build time, so environment-dependent choices would persist
in the output. Pass per-request values through component methods instead.

### Build and runtime boundary

In Phase 1, the compiler supplies a binder through `useBinder()`, collects bindings
in `protected function configure(): void`, follows constructor parameters from each
abstract entry point, and validates the graph. In Phase 2, the compiler emits a
final PHP subclass from that graph. The runtime derives its name from `static::class`.
It never runs module configuration, inspects constructors or traverses the dependency
graph.

### Test the boundary independently

Use one application fixture for module collection and component creation. Handwrite
a final subclass whose `createReport(string $title): Report` returns `new Report(new SystemClock(), $title)`.
Check titles and clock type without asserting clock identity. This fixture demonstrates
the expected output without claiming the compiler produced it.

Use Composer for PHPUnit discovery. Run the example again in a separate process
after a clean `composer install --no-dev` in an isolated workspace. Register fixture
classes independently of development autoloading. Verify the compiler package is
absent and use a configuration counter to detect unexpected module execution. A
normal development install could conceal a compiler dependency.

## Risks / Trade-offs

- Handwritten output can drift from future generated code → reuse the same acceptance
  checks when Phase 2 emits the subclass.
- New binder methods affect existing implementations → document the signature change
  and keep the previous injector on its existing branch.
- A link to an active OpenSpec change will break on archive → link the README to
  the stable OpenSpec root.

## Migration Plan

Review the contracts first. Replace the obsolete tests and run the example locally
before replacing Travis with GitHub Actions. Keep the README example aligned. If
the API needs revision, revert the runtime and fixture changes together. No deployment
or data migration is involved. Before publishing on Packagist, split each package
into a separate release repository with its own manifest and license. Keep development
here.

## Open Questions

Phase 1 must decide how to handle duplicate bindings, nested argument matching and
shared instances. Plan diagnostics for missing or conflicting bindings, unresolved
scalars and constructor cycles, tracing each from the component method to the offending
parameter. Add executable diagnostic tests as each feature lands, and test clock
identity once its lifetime is defined. Revisit the old injector and provider interfaces
only when a use case needs them.
