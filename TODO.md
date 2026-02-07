# ToDo

## Phase 0: Discovery and Mapping
Decisions:
- [x] Require `mbstring` for Unicode handling (no `intl`).
- [ ] Decide on test framework (custom vs PHPUnit).
- [ ] Confirm naming conventions for PHP functions.

Work:
- [ ] Inventory JS exports for `convert`, `fsw`, `fswquery`, `style`.
- [ ] Build dependency graph of submodules.
- [ ] Collect sample inputs/outputs from JS tests for parity.

## Phase 1: PHP Scaffolding
Decisions:
- [ ] Finalize public API naming conventions.

Work:
- [x] Entry points created in `src/*.php` (Composer-first).
- [x] Composer scaffolding (`composer.json`, `phpunit.xml`).
- [x] Internal module files under `src/`.
- [x] Procedural wrapper stubs under `src/Functions/**`.
- [x] Implement Unicode helper functions in `src/Unicode.php` using `mbstring`.

## Phase 2: Convert + Style
Decisions:
- [x] Decide how to expose `symidArr` (function returning array).

Work:
- [x] Port `convert` functions including symid helpers.
- [ ] Port `style` regexes and parse/compose/merge/rgb helpers.
- [ ] Add parity tests for conversion and style strings.

## Phase 3: FSW Core
Decisions:
- [ ] Confirm tokenizer API in PHP and how to represent token mappings.

Work:
- [ ] Port `fsw-re`, `fsw-parse`, `fsw-compose`.
- [ ] Port `fsw-info`, `fsw-structure`, `fsw-colorize`.
- [ ] Port `fsw-columns` and `fsw-tokenizer`.
- [ ] Validate against JS examples and tests.

## Phase 4: FSW Query
Decisions:
- [ ] Confirm how to represent QueryObject and coordinate variance handling in PHP.

Work:
- [ ] Port `fswquery-re`, `fswquery-parse`, `fswquery-compose`.
- [ ] Port `fswquery-convert`, `fswquery-range`, `fswquery-regex`, `fswquery-results`.
- [ ] Add parity tests for query matching and regex output.

## Phase 5: Documentation and Release
Decisions:
- [ ] Decide on distribution approach (raw files vs Composer).

Work:
- [ ] Update README usage examples for each module.
- [ ] Document PHP 7.3 compatibility and required extensions.
- [ ] Add changelog or release notes if desired.
