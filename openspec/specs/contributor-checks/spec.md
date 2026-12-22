# contributor-checks Specification

## Purpose

Contributors can reproduce CI checks locally and deliberately apply formatting fixes
without changing application dependencies.

## Requirements

### Requirement: Read-only style checks
`composer lint` SHALL check maintained PHP files in both packages and the test tree,
report style violations and exit nonzero on failure without editing the files.

#### Scenario: Formatting drift in a fixture
- **WHEN** a contributor runs lint with a misindented PHP fixture
- **THEN** lint identifies the file, returns a failure status and preserves its
  contents

### Requirement: Explicit formatting
`composer format` SHALL apply the same formatting rules as lint and leave dependencies
and build output untouched.

#### Scenario: Repeatable correction
- **WHEN** a contributor runs format twice on a workspace whose only violation is
  fixable indentation
- **THEN** the first run fixes the indentation, the second makes no further edits
  and lint passes

### Requirement: Editor guidance for prose

EditorConfig SHALL set a 120-column limit for PHP and shell scripts and an
80-column guide for Markdown. Contributors SHALL keep comments and PHPDoc
within 80 columns, including indentation and markers. The lint and format
commands SHALL leave prose wrapping to contributors and their editors.

#### Scenario: Prose crosses the margin
- **WHEN** a PHP comment and a Markdown paragraph exceed 80 columns in an otherwise
  conforming checkout
- **THEN** lint passes and format preserves both lines

### Requirement: Static analysis
`composer analyse` SHALL report type errors in package and test code and return
a failing exit status for unresolved findings.

#### Scenario: Incorrect binding argument
- **WHEN** a test passes a string to a method requiring a module object
- **THEN** analysis identifies the offending call and fails

### Requirement: Test discovery
`composer test` SHALL run the project test suite and fail if tests fail or no tests
run.

#### Scenario: Empty suite
- **WHEN** the configured test suite discovers no tests
- **THEN** the command returns a nonzero status

### Requirement: Combined verification
`composer check` SHALL run lint, analysis and tests without rewriting project files
and propagate failure to CI. CI SHALL retain manifest validation and the isolated
runtime check.

#### Scenario: Failure reaches CI
- **WHEN** lint passes but analysis fails
- **THEN** the combined command fails and CI reports a failed check

#### Scenario: Clean checkout
- **WHEN** a contributor runs check after installing locked dependencies on a clean,
  conforming checkout
- **THEN** all three checks pass and the Git working tree stays clean
