## MODIFIED Requirements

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
