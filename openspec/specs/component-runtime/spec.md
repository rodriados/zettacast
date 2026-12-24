# component-runtime Specification

## Purpose

Applications declare typed entry points and use compiled components without installing
the compiler in production.

## Requirements

### Requirement: Component declaration
The runtime SHALL expose a class attribute that associates an abstract component
with its declared module classes and list of input names. Omitted lists SHALL default
to empty.

#### Scenario: Read module metadata
- **WHEN** a tool reads `#[Component(modules: [ApplicationModule::class])]` on an
  application component
- **THEN** it can retrieve the module class name without executing its configuration

#### Scenario: Declare inputs without an application constructor
- **WHEN** a tool reads `#[Component(inputs: ['timezone'])]` on a component without
  a constructor
- **THEN** it sees one input named `timezone` and an empty module list

### Requirement: Component creation
Calling the inherited `create(array $inputs = []): static` SHALL return an instance
of the requested component using its autoloadable implementation without running
module configuration or loading the compiler.

#### Scenario: Supply report titles at runtime
- **GIVEN** the runtime and a compiled implementation are available without the
  compiler
- **WHEN** the application calls `ApplicationComponent::create()` and requests reports
  titled "Annual" and "Monthly"
- **THEN** the component returns reports with their respective titles and the configured
  clock implementation
- **AND** no module configuration runs

#### Scenario: Components share a short name
- **WHEN** the application creates components with the same short name in different
  namespaces
- **THEN** each call returns the implementation corresponding to the requested namespace

### Requirement: Named component inputs
The factory SHALL accept values keyed by declared input name and preserve them across
calls without requiring an application component constructor. For omitted optional
inputs, each consumer SHALL receive its own PHP constructor default. Explicitly
supplied values, including valid nulls, SHALL override defaults.

#### Scenario: Supply a required input and omit an optional one
- **GIVEN** a component with a required timezone and a locale defaulting to "en"
- **WHEN** the application calls `create(['timezone' => 'UTC'])` and requests two
  reports
- **THEN** both calls have access to timezone "UTC" and locale "en"

#### Scenario: Override a default in a different argument order
- **WHEN** the application supplies the optional locale before the required timezone
  in the input array
- **THEN** the component receives both values by name

#### Scenario: No required inputs
- **WHEN** the application calls `create()` on a component with only optional inputs
- **THEN** each consumer uses its own constructor defaults

#### Scenario: Different defaults for the same omitted input
- **WHEN** the caller omits serverHost shared by Database and Mailer
- **THEN** Database uses its default localhost and Mailer uses smtp.example.com

#### Scenario: Explicit null overrides a default
- **WHEN** the caller supplies null for a nullable input whose default is non-null
- **THEN** the consumer receives null

#### Scenario: Object defaults are local to each construction
- **WHEN** two fresh consumers each default to `new SystemClock()` and the caller
  omits the shared clock input
- **THEN** each receives a distinct clock

#### Scenario: Explicit object is shared
- **WHEN** the caller supplies a clock for that shared input
- **THEN** both consumers receive the exact supplied instance

### Requirement: Invalid component inputs
The factory SHALL reject integer keys before invoking the constructor and propagate
PHP constructor errors for missing, unknown or incorrectly typed inputs.

#### Scenario: Positional or mixed keys
- **WHEN** any key in the input array is an integer
- **THEN** creation fails before the constructor runs

#### Scenario: Required value omitted
- **WHEN** the application omits a required timezone
- **THEN** creation raises `ArgumentCountError`

#### Scenario: Unknown name
- **WHEN** the application supplies an input name absent from the component attribute
- **THEN** creation fails with an error identifying the unknown name

#### Scenario: Incompatible value
- **WHEN** the application supplies an array for a string input
- **THEN** creation raises `TypeError`

### Requirement: Missing implementation
The runtime SHALL report a missing implementation at component creation with guidance
for recovering from it.

#### Scenario: Output cannot be autoloaded
- **WHEN** the application calls `create()` on a component whose implementation
  is absent
- **THEN** the exception identifies the requested component and advises compiling
  it and checking the autoloader
