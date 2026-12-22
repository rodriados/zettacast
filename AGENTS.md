# Working on Zettacast

Zettacast is a dependency injection compiler for PHP. Keep application code independent
of compiler internals. Use PHP 8.4-compatible syntax and follow the formatting and
namespaces of the surrounding code.

## Before changing behavior

- Read the root README, relevant user guides, existing code and tests. Check `openspec/specs/`
  for accepted requirements and `openspec/changes/` for proposals in progress. Verify
  what actually works before describing it.
- Consult the [roadmap](openspec/ROADMAP.md) before proposing changes. Identify
  the relevant phase and check its dependencies and exit criteria. Update the roadmap
  when agreed scope, sequencing or completion criteria change. Keep individual tasks
  in the corresponding OpenSpec change.
- Use OpenSpec for proposals, design decisions, scenarios and implementation tasks.
  Discuss public interfaces and their usage examples before implementing them. A
  planning request ends with reviewable artifacts.
- When applying a change, work through its tasks and keep their status accurate.
  Start with observable behavior in tests. Keep unresolved choices visible in the
  design instead of silently turning them into API guarantees.

## Package boundaries

- Work from the repository root. Composer links the two local packages through `src/*`.
- Keep application-facing contracts and component creation in `src/zettacast`. Keep
  analysis, validation and PHP generation in `src/zettacast-compiler`. The compiler
  depends on the runtime in one direction only.
- Preserve the application-facing `ApplicationComponent::create()` entry point.
  Keep binding declarations inside `AbstractModule::configure()`. Resolve the dependency
  graph at build time.

## Documentation

- Keep `README.md` short. Introduce the project, show a representative example and
  link to the user guide.
- Write user documentation in `docs/` as plain Markdown. Keep planning, implementation
  checklists and development history in OpenSpec. Link each new guide from `docs/README.md`
  using relative links.
- Assume familiarity with PHP. Explain dependency injection through ordinary application
  code, starting with a practical problem. Reuse the report, clock and title example
  across pages.
- Label proposed APIs and unreleased commands explicitly. Distinguish runnable examples
  from illustrative snippets. Add pages when there is useful content to put in them.

### Keep documentation current with each change

- Review `docs/` and the root README for every proposal, revision and implementation.
  Update affected pages in the same change. Never defer documentation to a later
  batch of changes.
- When proposing or revising user-facing behavior, update the guides and examples
  to reflect the proposal. Clearly label proposed behavior and preserve instructions
  for the current version. If a workflow limits edits to planning artifacts, draft
  the guide changes there and include an explicit task to apply them.
- When implementing a change, check the guides against the actual behavior, including
  error handling. Update examples and status labels, and verify links and runnable
  snippets before marking the change complete.
- When a proposal is withdrawn or superseded, remove or revise any outdated guidance.
  Keep a documentation task in every OpenSpec change that affects users.

## Verification

- Mirror `src/<package>/` in `test/<package>/` for tests and fixtures.
- Use PHP 8.4.1 or later in the 8.x series for the locked PHPUnit 13 toolchain.
  Keep package and test code compatible with PHP 8.4.
- Install locked dependencies with `composer install`. For package changes, run
  `composer validate --strict` for the root and each affected package manifest.
- Run relevant tests with `vendor/bin/phpunit`. Check discovery and report failures
  or an empty suite. For runtime changes, also exercise the application in an isolated
  install without development dependencies.
- Check relative documentation links. Run executable examples and reuse them in
  tests when practical. Syntax checks alone cannot confirm that a proposed API works.
- For OpenSpec changes, run `openspec validate <change-name> --strict`. Report what
  was verified and any gaps.

## Coding standards

- Write clear, readable code. Choose descriptive names, keep control flow simple
  and group related steps together.
- In scripts such as those in `support/`, add a concise comment above each logical
  block explaining its purpose or a decision behind it. Aim for two lines and
  use at most three. Avoid restating individual statements.
- Use PER Coding Style, strict types, explicit visibility and one named PHP type
  per file. Keep anonymous test doubles inline. Prefer final classes and readonly
  state where extension and mutation are unnecessary.
- Start every code file, including scripts, tests and PHP configuration, with the
  Zettacast file header from `src/zettacast/src/BinderInterface.php`. Keep `@author`,
  `@copyright` and `@license` intact. Place `@file` immediately before `@author`.
  Describe what the file implements in at most 80 columns, including the comment
  marker and tag.
  Use PHPDoc in PHP and the language's comment syntax elsewhere. Place the PHP
  file header between `<?php` and
  `declare(strict_types=1);` with no blank lines on either side of the header.
  Keep shell shebangs first.
- Add a concise PHPDoc block above every class, interface, trait, enum, function
  and method, including anonymous classes, constructors, private helpers and tests.
  Include `@since` with the version that introduced each type, including anonymous
  classes. Use `@since 1.0` for the initial release.
  Describe each parameter with `@param` in declaration order. Use `@return` to
  describe the result. For constructors and void methods, use `@return void` and
  describe the effect or the failure condition.
- Hard-wrap code at 120 columns. Keep comments and PHPDoc within 80 columns,
  including indentation and comment markers.
- In Markdown prose, let a word starting at column 80 finish. Move a word that
  would start later to a continuation line.
- Preserve hard breaks, code blocks, headings, tables, links, inline code, URLs,
  annotations, directives and single-line OpenSpec task declarations.
- Review wrapping, file headers and `@file` descriptions manually.
- Run `composer lint` to check PHP style. Use `composer format` to fix it and
  review the diff before committing.
- Use `composer analyse` for PHPStan at max targeting PHP 8.4. Resolve findings
  at their source. Avoid broad exclusions and baselines.
- Follow the [CI checks](CONTRIBUTING.md#ci-checks). Use PHP 8.4 for coding
  standards and all supported PHP versions for tests. Run `composer validate --strict`
  for the root and each package manifest. Run `composer install`, then `composer check`
  for lint, analysis and tests. Run `sh support/runtime.sh` for the production check.
