# Tasks

## 1. Development tooling

- [x] 1.1 Record current PHPUnit discovery, legacy test failures and the production dependency boundary before migration.
- [x] 1.2 Add PHP CS Fixer and PHPStan to root development dependencies. Update the root lock, validate all three manifests with `composer validate --strict` and confirm a clean locked install on PHP 8.2.
- [x] 1.3 Add EditorConfig and the shared fixer rules, configure ignored caches and expose `composer lint` and `composer format`. In a disposable copy, verify lint reports misindentation without editing the file and format corrects it while leaving build output untouched.
- [x] 1.4 Set 120 columns for PHP and shell scripts and 80 for Markdown. Review comments and PHPDoc for the 80-column limit. Verify lint and format leave long PHP comments and Markdown lines alone.
- [x] 1.5 Document the wrapping preference, its exceptions, the conventions and formatting commands in AGENTS.md and the README development section. Verify the commands appear in `composer list`.

## 2. Source and test conventions

- [x] 2.1 Replace obsolete injector tests and bootstrap with Composer-backed discovery. Test current module behavior and verify each named test type has its own file.
- [x] 2.2 Add strict declarations to the remaining PHP files, review headers, visibility, final and readonly usage, imports and dead code. Run PHPUnit and confirm existing public signatures and exception behavior are preserved.
- [x] 2.3 Format package and test PHP and reflow repository Markdown. Verify OpenSpec still reads every task description in full. Verify a second format pass makes no further edits, lint passes and relative documentation links resolve.

## 3. Static analysis and verification

- [x] 3.1 Configure PHPStan at max for PHP 8.2 and add `composer analyse`. Resolve findings in source and tests. Verify a clean run and confirm a temporary wrong binder argument fails analysis in a disposable copy.
- [x] 3.2 Add `composer test` and `composer check`. Verify empty test selection fails, an analysis failure propagates through check and a successful check preserves the Git working tree.
- [x] 3.3 Update README and AGENTS.md with the complete local verification sequence and analysis guidance. Run the documented commands and confirm a clean production install loads the module without development tools.

## 4. Continuous integration

- [x] 4.1 Add a PHP standards matrix for pushes and pull requests with composer check, all manifest validations and a production-only module smoke test. Run workflow commands locally and note unverified matrix versions.

## Verification

The simplified workflow passed locally on PHP 8.5.4, including both module tests
and a production-only install. Lint and format preserved long PHP comments and
Markdown in a disposable copy. Hosted CI and the remaining PHP versions are pending.
