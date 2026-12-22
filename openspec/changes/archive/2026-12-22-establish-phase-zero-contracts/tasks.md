# Tasks

## 1. Public contracts and planning

- [x] 1.1 Review the component, module and binder signatures in the design against the README example. Record agreed signatures and any changes in the design before implementing them.

## 2. Module bindings

- [x] 2.1 Review the old injector scenarios for relevant cases, then replace the obsolete injector suite and bootstrap with Composer-backed PHPUnit discovery and a recording binder fixture. Verify that PHPUnit discovers tests for reentry, sequential use and recovery after exceptions.
- [x] 2.2 Add the `bindTo()` contract test, then extend the binder and module contracts. Run the module suite and verify exactly one Clock to SystemClock mapping per configuration and all lifetime cases.
- [x] 2.3 Test and add `bindInput()` to the binder and module helper. Verify parameter-to-input direction, multiple mappings, partial mappings and explicit sharing with a recording binder.
- [x] 2.4 Document both binding methods in the user guides and build-time configuration in the README. Check the sample module against the passing fixture.

## 3. Component runtime

- [x] 3.1 Write attribute metadata tests and add the component attribute. Verify that module and input names are readable without configuration, omitted lists default to empty and the application component needs no constructor.
- [x] 3.2 Add the handwritten report fixture and tests for creation, namespace collisions and missing output. Implement the inherited factory and verify that parameterless creation and lookup failure tests pass.
- [x] 3.3 Test `create()` with attribute-declared inputs and a typed constructor on the handwritten implementation only. Verify defaults, out-of-order keys and repeated calls. Check missing, unknown and wrongly typed inputs and ensure integer keys fail before construction.
- [x] 3.4 Run a standalone example in a clean workspace with `composer install --no-dev`. Verify compiler absence, zero module executions, distinct report titles, the expected clock type and access to a supplied timezone.
- [x] 3.5 Document declared inputs, future automatic matching, ambiguous names and input errors in the component guide. Verify examples against the fixture. Update the README to distinguish the working fixture from future code generation. Run its documented example command against the fixture.

## 4. Continuous integration

- [x] 4.1 Add GitHub Actions for pushes and pull requests covering PHP 8.4 and each newer supported stable PHP 8.x release. Validate all three Composer manifests and run lint and static analysis once on PHP 8.4. In a separate workflow, install locked dependencies and run PHPUnit with failure on an empty suite on each supported PHP version.
- [x] 4.2 Include the isolated runtime check in CI. Verify the workflow runs it independently of development dependencies and document the equivalent local test commands in CONTRIBUTING.md.
- [x] 4.3 Remove Travis and its Coveralls configuration and merge rule. Verify no stale CI references remain in active project configuration and that the replacement checks pass locally and in GitHub Actions.
