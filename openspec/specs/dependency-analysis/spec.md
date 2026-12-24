# dependency-analysis Specification

## Purpose

Check whether a component can supply every constructor argument before generating
the PHP that creates its objects.

## Requirements

### Requirement: Component analysis
The compiler SHALL analyze every public abstract instance method of an attributed
abstract component and return a complete construction graph or a diagnostic. It
SHALL run module configuration without calling component methods, constructing
application dependencies or emitting PHP.

#### Scenario: Analyze the report without a generated subclass
- **WHEN** the compiler analyzes ApplicationComponent by class name
- **THEN** createReport returns a plan for Report with Clock bound to SystemClock
- **AND** the plan uses the title argument and timezone input, leaving locale
  to its PHP default without constructing a report or clock

#### Scenario: Another entry point fails
- **WHEN** a second method has an unresolved dependency
- **THEN** analysis fails for the whole component and identifies that method

### Requirement: Binding consistency
The compiler SHALL collect bindings from declared and installed modules for each
analysis independently. Identical declarations SHALL be idempotent. Different
implementations or lifetimes for one requested type and different mappings for
one constructor parameter SHALL fail at the second conflicting declaration
before dependency traversal, regardless of declaration order.

#### Scenario: Repeated binding
- **WHEN** two modules select the same implementation and lifetime for Clock
- **THEN** the graph contains one Clock binding

#### Scenario: Conflicting modules
- **WHEN** two modules select different clocks or disagree about sharing Clock
- **THEN** collection stops with both declarations, modules and the requested
  type in the diagnostic and no dependency path

#### Scenario: Conflicting mappings
- **WHEN** two declarations map SystemClock's timezone to different inputs
- **THEN** collection stops and reports both mappings and their declaring modules

### Requirement: Constructor resolution
After matching component inputs and method arguments, the compiler SHALL prefer
an explicit dependency binding, then an available constructor default, then
automatic construction of a concrete class. It SHALL preserve omitted defaults
without evaluating them and reject unsatisfied required dependencies.

#### Scenario: Preserve an optional concrete dependency
- **WHEN** no value or binding supplies `?SystemClock $clock = null`
- **THEN** the graph omits the argument and leaves PHP to apply null

#### Scenario: Explicit binding overrides a default
- **WHEN** a binding selects SystemClock for `?Clock $clock = null`
- **THEN** the graph uses the binding for the clock

#### Scenario: Omit an object default without running its constructor
- **WHEN** no value or binding supplies `Clock $clock = new SystemClock()`
- **THEN** analysis omits the argument without instantiating SystemClock

#### Scenario: Incompatible implementation
- **WHEN** the binding for Clock selects a class that does not implement Clock
- **THEN** analysis identifies the requested type and the invalid implementation

#### Scenario: Required scalar
- **WHEN** Report needs a string title with no argument, input or default
- **THEN** analysis identifies the unresolved title parameter

### Requirement: Entry point arguments
Each method argument SHALL match a parameter of the immediate result constructor
by exact name and declared type. It SHALL be local to that method. Competing sources
for the same parameter SHALL fail.

#### Scenario: Nested name
- **WHEN** createReport takes timezone and only SystemClock accepts timezone
- **THEN** analysis rejects the unused method argument

#### Scenario: Incompatible argument
- **WHEN** createReport accepts an integer title and Report expects a string
- **THEN** analysis reports the two types

#### Scenario: Competing title sources
- **WHEN** a component input and a method argument both target Report's title
- **THEN** analysis identifies both sources and rejects the collision

### Requirement: Component input matching
The compiler SHALL apply explicit mappings to declared inputs first. Each remaining
input SHALL match exactly one distinct reachable constructor parameter by name
across all methods. Sharing an input across distinct parameters SHALL require an
explicit mapping for each consumer.

#### Scenario: Rename an input
- **WHEN** SystemClock's timezone maps to zone and the component declares zone
- **THEN** the clock receives zone even though the parameter has a default

#### Scenario: Unknown mapping
- **WHEN** a mapping names an unknown parameter or undeclared input
- **THEN** analysis reports the invalid mapping

#### Scenario: Repeated use
- **WHEN** two methods reach the same SystemClock timezone parameter
- **THEN** one timezone input satisfies both uses

#### Scenario: Ambiguous host
- **WHEN** Database and Mailer both accept host and neither has an explicit mapping
- **AND** the component declares host
- **THEN** analysis lists both candidate paths and recommends bindInput()

#### Scenario: Unused input
- **WHEN** the declared input region has no consumer
- **THEN** analysis identifies the component and unused name

### Requirement: Input inference
The compiler SHALL infer each input's type from its consumers and require identical
declared types including nullability. The graph SHALL mark an input required
if and only if any consumer lacks a default. Analysis SHALL check default
availability without evaluating, comparing or storing default values.

#### Scenario: Optional timezone
- **WHEN** SystemClock accepts a string timezone defaulting to UTC
- **THEN** the graph records an optional string input and a timezone reference

#### Scenario: Unevaluated defaults
- **WHEN** a mapped parameter defaults to a class constant or `new SystemClock()`
- **THEN** the graph marks the input optional for that sole consumer
- **AND** analysis never constructs SystemClock or reads the default value

#### Scenario: Nullable inputs with different requirements
- **WHEN** declared inputs match `?string $host` and `?string $username = null`
- **THEN** both inputs accept null
- **AND** the caller must supply host but can omit username

#### Scenario: Different defaults for a shared input
- **WHEN** two string host parameters with different defaults map to serverHost
- **THEN** both reference one optional string input regardless of traversal order

#### Scenario: One required consumer
- **WHEN** two string host parameters map to serverHost and one lacks a default
- **THEN** both reference one required string input regardless of traversal order

#### Scenario: Incompatible sharing
- **WHEN** a string and an integer parameter map to the same input
- **THEN** analysis reports both consumers and their types

### Requirement: Object lifetime
The graph SHALL describe fresh construction per request by default. A singleton
binding SHALL identify one shared instance per requested type per component instance.
A shared instance MUST NOT capture a method argument.

#### Scenario: Clock identity
- **WHEN** two methods request a singleton Clock
- **THEN** both reference the same component-local Clock binding
- **AND** a direct unbound request for SystemClock remains fresh

#### Scenario: Per-call state
- **WHEN** a singleton report would store the title supplied to createReport
- **THEN** analysis rejects the binding and identifies the title argument

### Requirement: Analysis exceptions
The analyzer SHALL throw a specialized analysis exception on the first failure.
It SHALL expose the error as a case of the shared integer-backed `ErrorCode` enum
and return its numeric value through `getCode()`.

#### Scenario: Identify a missing binding without parsing its message
- **WHEN** a required Clock interface has no binding
- **THEN** the caller can catch a `BindingException` as an `AnalysisException`
- **AND** its `error` is `ErrorCode::MissingBinding` and its numeric code is 1001

#### Scenario: Conflicting bindings without a consumer
- **WHEN** two modules disagree on a binding no entry point requests
- **THEN** a `BindingException` with `ErrorCode::ConflictingBinding` identifies
  both modules and has an empty path list

### Requirement: Diagnostic paths
A resolution failure SHALL identify the component method and the dependency path
through constructor parameters to the cause. Cycles SHALL include the repeated
type. Errors without a reachable method SHALL identify the offending declaration
on the component or module.

#### Scenario: Missing clock
- **WHEN** Report requires Clock without a binding
- **THEN** the diagnostic traces createReport through Report's clock to Clock
  and explains that the binding is missing

#### Scenario: Constructor cycle
- **WHEN** A requires B and B requires A
- **THEN** analysis stops and reports the entry point and the path from A through
  B back to A
