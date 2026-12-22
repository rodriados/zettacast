# Design

## Context

The root Composer project resolves both packages through `src/*` and requires PHP
8.4 or later within 8.x. The runtime already has `AbstractModule::useBinder()` and
a binder with only `install()`. Both packages resolve locally as `0.1.x-dev`. The
empty `src/zettacast-compiler` package depends on the runtime and reserves the `Zettacast\Compiler`
namespace. The path repository is for local development only. PHPUnit already tests
the module lifecycle. Phase 0 adds binding and component contract tests. See [the proposal](proposal.md) for motivation.

## Goals / Non-Goals

Prove that an application can use the README API with a small runtime and that a
build tool can collect its bindings. Phase 0 ends when the public contracts are
agreed, the README shows how to use the compiled component and the handwritten example
passes locally and in CI. Graph resolution, emission, the CLI, release automation
and coverage uploads are outside this change.

## Decisions

### Let the application name its component

The runtime in `src/zettacast` owns `Zettacast\Attribute\Component`. Its public
constructor accepts `array $modules = []` and `array $inputs = []`, exposed as readonly
lists of module class names and input names. The application declares abstract public
methods on an abstract subclass of `Zettacast\AbstractComponent`. An interface alone
cannot supply the inherited factory the application wants.

Reserve `final public static function create(array $inputs = []): static` for construction.
Prefix the called class's full name with `ZettacastGenerated\` so `App\ApplicationComponent`
maps to `ZettacastGenerated\App\ApplicationComponent`. This preserves namespaces
and lets the application autoloader locate a final subclass that owns the input
constructor. A registry would require extra startup configuration. If the class
is missing, raise a component exception with the requested name and recovery guidance.
Leave constructor failures intact.

### Supply component inputs

The application lists names in `#[Component(modules: [ApplicationModule::class], inputs: ['timezone'])]`.
Both lists default to empty. The application component needs no constructor. Listing
names explicitly keeps an unresolved scalar from silently becoming a new public
input.

The factory rejects integer keys before construction and forwards values with `new $implementation(...$inputs)`
under strict types. The implementation subclass declares a typed constructor with
the public input names, including a zero-argument constructor for an empty list.
PHP enforces required names, defaults and types. The Phase 0 fixture writes this
constructor by hand. Phase 2 generates it from the validated graph.

A component input such as `timezone` is available across calls. A method argument
such as `$title` belongs to one call.

### Collect bindings during configuration

Keep `ModuleInterface::useBinder()` and `BinderInterface::install()`. The compiler
owns the binder. A module implements `ModuleInterface` and delegates declarations
to the binder during `configure()`. The reentry guard prevents nested configuration
of the same module, and the finally block clears the binder even if configuration
fails.

- `AbstractModule` exposes `protected function bindTo(string $abstraction, string $implementation): void`
  to subclasses.
- `BinderInterface` declares `public function bindTo(string $abstraction, string $implementation): void`.
  Each call records one mapping from the requested type to the concrete class.
- `BinderInterface` declares `public function bindInput(string $class, array $bindings): void`.
  The protected helper on `AbstractModule` delegates to the active binder. Each
  entry in `array<string, string>` maps a constructor parameter name to a component
  input name for the given concrete class.

Both class names in `bindTo()` are required in a single call, so the API needs no
intermediate builder. Named bindings, lifetimes, providers and factories remain
outside Phase 0.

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

### Match inputs during Phase 1

Apply explicit mappings first. For example, `bindInput(Database::class, ['host' => 'databaseHost', 'port' => 'databasePort'])`
leaves other parameters available for normal resolution. Check that each parameter
exists and each referenced input is declared. For implicit matching, require a unique
destination with the exact input name. If both Database and Mailer request `$host`,
report both paths and suggest explicit mappings. To share one value intentionally,
map each destination to the same declared input.

Infer input types and defaults from the destination parameters. Reject incompatible
types, unused input names and unresolved required scalars. Preserve optional parameter
defaults. Matching and inference happen entirely at build time.

### Test the boundary independently

Use one application fixture for module collection and component creation. Handwrite
a final subclass whose `createReport(string $title): Report` returns `new Report(new SystemClock($this->timezone), $title)`.
Give the fixture constructor a timezone default of `UTC` matching the clock. Check
titles, timezone and clock type without asserting clock identity. This fixture demonstrates
the expected output without claiming the compiler produced it.

Mirror package directories under `test/` and name PHPUnit suites after each
package. Use `test/zettacast/fixtures.php` to load the report example for PHPUnit
and the production check. Keep contributor setup and CI steps in `CONTRIBUTING.md`.

Both packages require PHP 8.4. The locked PHPUnit 13 release requires PHP
8.4.1 for development. Install the same lock file in every CI job.

Separate coding standards from runtime compatibility checks. Validate all three
Composer manifests and run PHP CS Fixer and PHPStan on PHP 8.4. This keeps the
formatter on a supported interpreter as the test matrix expands.

Run PHPUnit and `sh support/runtime.sh` on PHP 8.4, 8.5 and 8.6. The script installs
locked production dependencies in isolation. Verify the compiler package is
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

Review the contracts and run the example locally before removing the remaining
Travis configuration. Keep the README example aligned. If
the API needs revision, revert the runtime and fixture changes together. No deployment
or data migration is involved. Before publishing on Packagist, split each package
into a separate release repository with its own manifest and license. Keep development
here.

## Open Questions

Phase 1 must decide how to handle differing defaults for a shared input, duplicate
bindings, nested method arguments, collisions between component inputs and method
arguments, and shared instances. Plan diagnostics for missing or conflicting bindings,
unresolved scalars and constructor cycles, tracing each from the component method
to the offending parameter. Add executable diagnostic tests as each feature lands,
and test clock identity once its lifetime is defined. Revisit the old injector and
provider interfaces only when a use case needs them.
