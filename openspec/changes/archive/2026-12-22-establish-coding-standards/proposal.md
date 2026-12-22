# Proposal

## Why

The checkout mixes older PHP conventions and tests for a removed injector. Before
compiler development begins, contributors need one reliable way to check their work
locally and in CI.

## What Changes

- Adopt PER Coding Style, strict types and consistent file organization across package
  code and tests.
- Limit code to 120 columns and comments and PHPDoc to 80. Keep an 80-column
  guide for Markdown.
- Provide root Composer commands for linting, formatting, static analysis, testing
  and a combined read-only check.
- Align editor defaults, contributor instructions and GitHub Actions with those
  commands.
- Test the existing module API and verify a production-only install.

## Capabilities

### New Capabilities

- `contributor-checks` defines what the development commands verify, when they fail
  and which command may rewrite source files and documentation.

### Modified Capabilities

None.

## Impact

Development tools and their locked versions belong to the root workspace. Both package
APIs, the PHP 8.2 minimum and production dependency requirements stay unchanged.
Compiler implementation and generated output formatting remain outside this change.
