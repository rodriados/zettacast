# Design

## Context

This change runs independently of the stashed Phase 0 implementation. The root Composer
project links both packages through `src/*`. PHPUnit discovers zero tests by default.
Running the old suite explicitly fails on the missing Injector class. The production
package requires only PHP. The Phase 0 report fixtures and GitHub Actions workflow
are absent from this checkout.

## Goals / Non-Goals

Keep the same coding conventions across runtime, compiler and test PHP. Preserve
PHP 8.2 compatibility, package boundaries, named arguments, exception behavior and
test coverage. Leave dependency resolution, code generation and unrelated CI upgrades
outside this change.

## Decisions

### One configuration for contributors and CI

Install PHP CS Fixer and PHPStan as root development dependencies and commit the
root lock file. Local binaries keep editor, terminal and CI checks reproducible.
Select releases compatible with the project's PHP matrix and verify the locked install
on the minimum PHP version.

Use `.editorconfig` for UTF-8, LF and final newlines. Use four spaces for PHP, two
for YAML and preserve tabs in Composer JSON. Respect Markdown hard breaks. Match
the existing Git attributes.

Use `.php-cs-fixer.dist.php` with a versioned PER Coding Style ruleset, unused import
removal and strict declarations. Use one finder for both packages' source trees
and all PHP under `test/`, including handwritten generated-class fixtures. Exclude
vendor trees, caches and build output. Keep tool caches in ignored locations. Review
strict typing separately because it can change scalar coercion.

### Keep prose wrapping in the editor

Set `max_line_length` to 120 for PHP and shell scripts and 80 for Markdown.
Hard-wrap code at 120 columns. Check the 80-column limit for comments and
PHPDoc during review because EditorConfig sets one width per file. In Markdown,
let the last word finish and preserve links, examples and OpenSpec tasks.

Use PHP CS Fixer directly for lint and format. This keeps Markdown parsing and
comment reflow out of the build. Review headers manually so formatting preserves
file-specific descriptions.

Use `support/runtime.sh` to prepare and clean up the isolated install. Copy
`support/runtime-check.php` into that workspace to check its autoloader and packages.
Include PHP support scripts in formatting and static analysis.

### Conventions for review

Keep one named class, interface, trait or enum per file. Anonymous test doubles
may stay inline. Prefer final concrete classes and readonly state where compatible
with extension points and mutation. Use explicit visibility. Include the project
header in every code file, including tests, configuration and scripts. Keep the
author, copyright and license tags. Place `@file` immediately before `@author` and
limit the entire description line to 80 characters including the marker and tag.
Preserve the description during formatting. Place the PHP file header between
`<?php` and `declare(strict_types=1);` with no blank lines around it. Document every
type, function and method with concise PHPDoc, including anonymous classes and
private helpers. Record the version that introduced each type with `@since`.
Describe each parameter with `@param` and the result with `@return`.
For `void`, describe the effect or failure condition.

Review dead code and extension points manually before removal.

Replace the obsolete suite and deleted-framework bootstrap with tests for the existing
module lifecycle. The historical injector suite remains on the legacy
branch. Leave Phase 0 fixtures and its Travis migration stashed. Use a separate
standards workflow and verify a clean production install can load the module without
development tools.

### Static analysis and commands

Use `phpstan.neon.dist` at level `max` targeting PHP 8.2. Cover package and test
PHP, including the compiler once it contains source files. For invalid-input
tests, allow only localized, identifier-specific exceptions with a reason. Avoid
a blanket baseline or excluding tests.

Expose `lint` as a read-only check of PHP style, `format` as
explicit fixing, `analyse` as PHPStan and `test` as PHPUnit with empty-suite failure.
Chain lint, analyse and test in `check` so contributors can reproduce the same failure
locally. Keep manifest validation and the isolated install separate in CI to avoid
reinstalling dependencies during ordinary checks. Document the full sequence in
the README and AGENTS.md.

## Risks / Trade-offs

- A tool upgrade can change style or analysis results. Review lock updates and rerun
  checks before accepting them.
- A mass reformat can hide behavior changes. Review typing fixes separately
  from mechanical formatting.
- Development autoloading can mask missing dependencies. Load the module in an
  isolated production install.

## Migration Plan

Record test discovery and production dependencies, introduce the tools, migrate
existing files and enable CI once local checks pass. If tooling breaks the supported
matrix, revert its CI invocation and corresponding root configuration and lock changes
together. No application migration is required.
