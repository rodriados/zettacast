# Design

## Context

The runtime already exposes component metadata and a binder. The compiler package
has a namespace and a PHPUnit suite, with no implementation yet. Use the existing
report component in `test/zettacast/fixtures/ApplicationComponent.php`
as the first acceptance test.

## Goals / Non-Goals

Give Phase 2 a graph it can emit without repeating resolution. Keep analysis out
of production. Leave generation, CLI commands, providers and graph visualization
to later work.

## Decisions

### Compiler namespaces

Composer maps `Zettacast\Compiler` to `src/zettacast-compiler/src/`. Group
analysis under `Analysis` so Phase 2 can add `Generation` alongside it. Use
imports to keep class references short.

| Namespace relative to `Zettacast\Compiler` | Contents |
|---|---|
| `Analysis` | `ComponentAnalyzer`, `DependencyPath`, `DependencyStep` |
| `Analysis\Binding` | Binding declarations, collector, registry and their interfaces |
| `Analysis\Graph` | `ComponentGraph`, entry points, argument types and `Scope` |
| `Analysis\Resolution` | `DependencyResolver`, `InputResolver`, `ResolutionFrame` |
| `Exception` | Compiler exceptions and `ErrorCode` |

### Compiler boundary

Proposed build-time usage with the report fixture (illustrative only)

```php
use Zettacast\Compiler\Analysis\ComponentAnalyzer;
use Zettacast\Test\ApplicationComponent;

$graph = (new ComponentAnalyzer())->analyze(ApplicationComponent::class);
```

Propose `ComponentAnalyzer::analyze(string $component): ComponentGraph` with a
class-string of AbstractComponent. Each call reads the component metadata and
creates fresh collaborators so even a failed analysis leaves no state behind.

Return an immutable `ComponentGraph` with `ComponentInput` declarations indexed
by input name and entry points indexed by method.
Each construction records the requested type, concrete class, lifetime and ordered
arguments. Each argument identifies one source. For the Phase 0 fixture the tree
looks like this.

```text
Inputs
  timezone → ComponentInput(string, required: false)

ApplicationComponent::createReport(string $title) → Report (fresh)
  $clock    → Clock → SystemClock (fresh)
    $timezone → InputReference('timezone')
  $title    → method argument $title
  $locale   → omitted, PHP supplies 'en'
```

### Analysis failures

Throw a specialized exception on the first failure. All compiler analysis
exceptions extend the abstract `AnalysisException`, which extends
`ZettacastException`. Keep `$message` first in every exception constructor.
The specialized exceptions inherit this protected constructor.

```php
protected function __construct(
    string $message,
    public readonly ErrorCode $error,
    public readonly array $paths = [],
    ?Throwable $previous = null,
) {
    parent::__construct($message, $error->value, $previous);
}
```

Keep all analysis codes in one integer-backed `ErrorCode` enum. Each exception
class provides named static factories that compose the message and select the
code. For example, `BindingException::missingBinding($type, $path)` selects
`ErrorCode::MissingBinding`. A caller can catch a category or inspect the precise
error without parsing the message.

| Exception | Proposed codes and examples |
|---|---|
| `BindingException` | 1001 MissingBinding, 1002 ConflictingBinding, 1003 InvalidImplementation |
| `DependencyException` | 2001 CircularDependency, 2002 UnresolvedParameter |
| `InputException` | 3001 AmbiguousInput, 3002 IncompatibleInput, 3003 UnusedInput, 3004 UnknownInput |
| `EntryPointException` | 4001 InvalidEntryPoint, 4002 UnusedMethodArgument |
| `ScopeException` | 5001 CapturedMethodArgument |

Keep ordered dependency paths separate from the message for future renderers.
The conflict factory accepts both declarations and identifies their modules.
Collection precedes traversal, so declaration conflicts have an empty path list.

### Constructor arguments

Use an empty marker interface, `ArgumentInterface`, for the four readonly types
that describe where a constructor argument comes from. Consumers can distinguish
them with `instanceof`. Each type carries its own data, so the interface needs
no shared methods.

In the report example, the entry point returns a `Construction` for Report. Its
arguments, in constructor order, are as follows.

- `$clock` is another `Construction`. It requests Clock and builds SystemClock
  with an `InputReference('timezone')`.
- `$title` is a `MethodArgument` supplied by the caller.
- `$locale` is an `OmittedArgument`. PHP applies the constructor default.

Using `Construction` directly at both levels keeps the requested type, implementation
and lifetime together without a separate dependency wrapper.

### Input references

Each readonly `InputReference` implements `ArgumentInterface` and holds only
`public string $name`. Use the component input name after mapping. For example,
if Database and Mailer both map `$host` to `serverHost`, each construction holds
an `InputReference('serverHost')`.

The graph owns one `ComponentInput` per name. This declaration holds the inferred
type and required flag and is separate from the argument hierarchy. Once all
consumers are known, finalize the declarations and verify that every reference
resolves via `$graph->inputs[$reference->name]`. Both constructors can keep
their own defaults without rebuilding either construction.

### Analysis collaborators

- `BindingCollector` implements the runtime's `BinderInterface`. Modules install
  bindings through it. Once configuration finishes, `registry(): BindingRegistry`
  returns an immutable snapshot of declarations and their module origins.
- `BindingRegistry` implements a compiler-only `BindingRegistryInterface` for
  read-only lookup. Index class bindings by requested type and input mappings by
  concrete class and parameter. Each key has at most one binding.
- `DependencyResolver` follows class bindings, matches direct method arguments
  and tracks constructor paths, cycles and lifetimes.
- `InputResolver` reads explicit mappings, collects candidates across methods
  and validates input names, types and required flags before the graph is finalized.

Both resolvers receive the registry through its lookup interface. Neither needs
access to the collector. Keep their distinct operations separate and introduce
further interfaces when implementations can share a contract.

### Binding declarations

Both readonly binding types satisfy the compiler's `BindingInterface` with a
promoted `public string $module` property. It holds the class name of the module
that made the declaration, even when another module installed it.

```php
interface BindingInterface
{
    public string $module { get; }
}
```

- `DependencyBinding` records the requested abstraction, implementation and scope.
  Look it up with `dependencyBinding(string $type): ?DependencyBinding`.
- `InputBinding` records the concrete class, constructor parameter and input name.
  Look it up with `inputBinding(string $class, string $parameter): ?InputBinding`.

Both registry methods return null for a missing declaration. The collector accepts
identical declarations across modules. On a different implementation or scope
for the same type, or a different input for the same parameter, it immediately
throws `BindingException` with both declarations and their module names. This
also catches unused conflicts without a separate scan of the registry.

### Resolve in two passes

1. Read the component attribute via reflection. Instantiate declared modules without
   arguments and collect declarations through `useBinder()`, tracking module origins
   and guarding recursive installation. Snapshot the registry once all modules
   finish successfully.
2. Walk each entry point and collect reachable constructor sites before finalizing
   input matches. Reserve explicit mappings first. Match method arguments only on
   the concrete result. For unclaimed input names, count distinct class and parameter
   pairs across methods, including potential collisions with method arguments.
   Stop traversal at supplied values. Determine each input’s type and whether it
   is required across all consumers before returning the graph.

### Constructor parameter precedence

Check explicit input mappings, direct method arguments and automatic input
matches in that order. Reject collisions between a method argument and a
component input. For a parameter still needing a source, follow these rules.

1. Resolve an explicit dependency binding, including its scope.
2. If a default exists, record an `OmittedArgument` without reading its value.
   Phase 2 can use named arguments to skip a parameter before a supplied one.
3. Traverse an unbound concrete class if it can be constructed.
4. Report the unsatisfied dependency with its path.

An invalid explicit binding is an error even when a default exists.

### Iterative dependency traversal

For each entry point, `DependencyResolver` walks constructors depth first using
an `SplStack` of mutable, internal `ResolutionFrame` objects. Each frame tracks
the requested type, implementation, scope, incoming step, next parameter and
arguments collected so far. Advance the parent cursor before pushing a child.
Pop completed frames and attach their results to the parent in parameter order.
This keeps PHP call depth independent of the dependency chain.

Track active implementations in a set alongside the stack. Check before pushing
and remove on pop. A repeated active implementation closes a cycle. Sibling
branches can request the same implementation independently.

### Dependency paths

An immutable `DependencyPath` holds the entry point's `ReflectionMethod` and
an ordered list of immutable `DependencyStep` objects. Each step records the
`ReflectionParameter` and the selected `DependencyBinding`, if any.

Snapshot paths only for diagnostics and input candidates. Read the stack without
popping frames, reverse its default iteration order and skip the root's absent
incoming step. Include the current parameter when failure occurs before a push,
so cycle reports show the closing edge. Retain only the steps in each snapshot
so later traversal cannot change a recorded path.

### PHP types

Keep PHP's `ReflectionType` objects in the graph for declared and inferred types.
Phase 1 accepts `ReflectionNamedType`, including nullable declarations. Report
unsupported signatures such as unions, intersections, variadics and reference
parameters with the dependency path.

For exact matches, compare resolved names and `allowsNull()`. Separate declarations
of the same type can have distinct reflection objects. Preserve the declaring
class alongside relative types so analysis and generation can resolve `self` and
`parent` in their original context, including inherited constructors. Keep binding
keys as resolved class names so they match the strings supplied by modules.

### Scope and identity

Use a compiler-only `Scope` enum for the `public Scope $scope` property on
`Construction`. The case names make the lifetime explicit when reading the graph.

- `Scope::Transient` requests a fresh instance for each use. This applies to
  `bindTo()` and unbound concrete classes.
- `Scope::Singleton` requests one instance per binding per component instance.
  Modules select it with `bindSingleton()`.

Key sharing by requested binding within one component. Two interfaces selecting
the same implementation can have independent lifetimes. A fresh dependency inside
a singleton is created when that singleton is built. Reject any method argument
captured by shared construction. Test graph identity now and runtime identity once
Phase 2 generates code.

### Input defaults

Store the input name, `ReflectionType` and `bool $required` on `ComponentInput`.
For every consumer, check `ReflectionParameter::isDefaultValueAvailable()`.
A single consumer without a default makes the input required. Nullability only
determines whether an explicit null is valid. Never read, compare or copy default
expressions. This keeps application constructors out of analysis.

An `OmittedArgument` always leaves its parameter to PHP. An `InputReference`
keeps the decision open until runtime. When the caller supplies the input, pass
that value to every mapped parameter. Otherwise omit each mapped argument so PHP
applies its own default on every construction.

Phase 2 must preserve argument presence separately from the value, even for
`mixed` and `object`. Named argument unpacking can skip a parameter in the middle.
Test explicit null, different shared defaults and independent object defaults
against generated code. Phase 1 can exercise these cases with handwritten output.

## Risks / Trade-offs

- Configuration can run application code → analyze trusted modules at build time
  and discard collection state after every invocation.
- Exact type matching excludes some safe substitutions → show both declared types
  in failures. Class bindings still allow compatible implementations.

## Migration Plan

Add `bindSingleton(string $abstraction, string $implementation): void` to
BinderInterface, AbstractModule and RecordingBinder together. Custom binders must
implement the new method. Existing modules can keep using `bindTo()` unchanged.
Revert these changes together with compiler support if needed.

## Draft guide updates

For the README and module guide, label the following as proposed until implemented.

```php
$this->bindSingleton(Clock::class, SystemClock::class);
```

For the bindings and components guides, explain that each report normally receives
a fresh clock. With `bindSingleton()`, reports from one component share
a clock. Another component gets its own clock. A title belongs to one report and
can only supply its constructor. Keep the handwritten example runnable.

Show how to recognize `BindingException` with `ErrorCode::MissingBinding` (1001)
and read the dependency path, for example
`ApplicationComponent::createReport() → Report::$clock → Clock (missing binding)`.
Add the Clock binding in the component's module. In the components guide, keep
the handwritten timezone example. Explain that the compiler checks whether
`$timezone` has a default and PHP supplies `'UTC'` if the caller omits it.

In the bindings guide, map both hosts to `serverHost`. Omit it to keep Database's
`'localhost'` and Mailer's `'smtp.example.com'`. Pass a host to override both.
If either constructor requires its host, `create()` requires the shared input.
Passing null explicitly supplies a value and requires a nullable type.

In the module guide, explain that conflicting declarations fail during collection
and identify both modules, even for unused bindings. In the bindings guide, show
that `?SystemClock $clock = null` keeps its default unless a value or explicit
binding supplies the clock.
