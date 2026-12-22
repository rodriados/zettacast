# Spec Delta

## Purpose

Applications declare typed entry points and use compiled components without installing
the compiler in production.

## ADDED Requirements

### Requirement: Component declaration
The runtime SHALL expose a class attribute that associates an abstract component
with its declared module classes.

#### Scenario: Read module metadata
- **WHEN** a tool reads `#[Component(modules: [ApplicationModule::class])]` on an
  application component
- **THEN** it can retrieve the module class name without executing its configuration

### Requirement: Component creation
Calling the inherited `create(): static` SHALL return an instance of the requested
component using its autoloadable implementation without running module configuration
or loading the compiler.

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

### Requirement: Missing implementation
The runtime SHALL report a missing implementation at component creation with guidance
for recovering from it.

#### Scenario: Output cannot be autoloaded
- **WHEN** the application calls `create()` on a component whose implementation
  is absent
- **THEN** the exception identifies the requested component and advises compiling
  it and checking the autoloader
