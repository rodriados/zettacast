# Tasks

## 1. Public contracts and planning

- [ ] 1.1 Review the component, binder and builder signatures in the design against the README example. Record agreed signatures and any changes in the design before implementing them.

## 2. Module bindings

- [ ] 2.1 Review the old injector scenarios for relevant cases, then replace the obsolete injector suite and bootstrap with Composer-backed PHPUnit discovery and a recording binder fixture. Verify that PHPUnit discovers tests for reentry, sequential use and recovery after exceptions.
- [ ] 2.2 Add the fluent binding contract test, then extend the binder and module contracts. Run the module suite and verify exactly one Clock to SystemClock mapping per configuration and all lifetime cases.
- [ ] 2.3 Document the binder interface change and build-time configuration in the README. Check the sample module against the passing fixture.

## 3. Component runtime

- [ ] 3.1 Write attribute metadata tests and add the component attribute. Verify that reading the module list leaves configuration untouched.
- [ ] 3.2 Add the handwritten report fixture and tests for creation, namespace collisions and missing output. Implement the inherited factory and verify every component-runtime scenario passes.
- [ ] 3.3 Run a standalone example in a clean workspace with `composer install --no-dev`. Verify compiler absence, zero module executions, distinct report titles and the expected clock type.
- [ ] 3.4 Update the README to distinguish the working fixture from future code generation. Run its documented example command against the fixture.

## 4. Continuous integration

- [ ] 4.1 Add GitHub Actions for pushes and pull requests covering PHP 8.2 and each newer supported stable PHP 8.x release. Check that each job validates all three Composer manifests, installs locked dependencies and runs PHPUnit with failure on an empty suite.
- [ ] 4.2 Include the isolated runtime check in CI. Verify the workflow runs it independently of development dependencies and document the equivalent local test commands in the README.
- [ ] 4.3 Remove Travis and its Coveralls configuration and merge rule. Verify no stale CI references remain in active project configuration and that the replacement checks pass locally and in GitHub Actions.
