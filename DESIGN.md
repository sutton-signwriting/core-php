# Design

## Overview
This project ports the JavaScript `@sutton-signwriting/core` library to PHP 7.3, focusing on Formal SignWriting in ASCII (FSW), SignWriting in Unicode (SWU), FSW and SWU query languages, style strings, and conversion helpers.

The PHP port will mirror JS behavior and edge cases while adapting to PHP string/regex constraints and Unicode handling.

## Scope
Included modules:
- `convert` (FSW <-> SWU conversions, symbol/key/id conversions, symid helpers)
- `fsw` (regexes, parse/compose, info, columns, structure, tokenizer, colorize)
- `fswquery` (regexes, parse/compose, convert, range, regex helpers, results)
- `swu` (regexes, parse/compose, info, columns, structure, colorize)
- `swuquery` (regexes, parse/compose, convert, range, regex helpers, results)
- `style` (regexes, parse/compose/merge, rgb helpers)

Excluded modules:

## PHP Version
Target: PHP 7.3.
Constraints:
- No arrow functions, typed properties, or union types.
- Prefer simple arrays and plain functions.

## File Structure
Hybrid structure for local use, publishing, and testing (Composer-ready):
- Public entrypoints:
  - `src/convert.php`
  - `src/fsw.php`
  - `src/fswquery.php`
  - `src/swu.php`
  - `src/swuquery.php`
  - `src/style.php`
- Internal modules (mirroring JS): `src/{convert.php,fsw.php,fswquery.php,swu.php,swuquery.php,style.php}`
- Procedural wrappers: `src/Functions/*.php`
- Shared utilities: `src/Unicode.php`
- Tests: `tests/`

Build script:
- Composer autoload is the supported integration path.

This keeps a simple include-based workflow while enabling modular testing and Composer packaging.

## Unicode and Regex Strategy
Key risk: JS uses Unicode code points and UTF-16 semantics; PHP strings are byte sequences unless using `mb_*` and PCRE `/u` mode.

Decisions and constraints:
- Require `mbstring` for codepoint-safe slicing and length.
- Do not use `intl` or `IntlChar`.
- Implement helper functions in `src/Unicode.php`:
  - `codePointAt($str, $index)`
  - `fromCodePoint($code)`
  - `mb_substr_cp($str, $start, $length = null)`
- Use Unicode-aware regex (`/u`) for all patterns.

Note: SWU conversion is used only as in/out transformation; internal SWU processing is not required.

## API Shape
Keep procedural functions in PHP that mirror JS module functions. Use clear prefixes, e.g.:
- `fsw_to_swu(...)`
- `fsw_parse_sign(...)`
- `style_parse(...)`

This keeps call sites simple in PHP 7.3 and avoids class boilerplate.

## Testing Strategy
- Port JS tests to PHP assertions where feasible.
- Use a minimal test harness to run parity checks, or PHPUnit if you want formal reporting.

## Phases
Phase 0: Discovery and mapping
- Enumerate JS exports and dependencies per module.
- Identify shared helpers and constants.

Phase 1: PHP scaffolding
- Create entrypoints and internal module layout.
- Add Unicode helper stubs.

Phase 2: Convert + Style
- Port `convert` and `style` functions.
- Add unit tests for conversion and style parsing/composition.

Phase 3: FSW
- Port `fsw` regexes, parse/compose, info, structure, columns, tokenizer, colorize.
- Validate using JS examples.

Phase 4: FSW query
- Port `fswquery` regexes, parse/compose, range, regex, results.
- Validate query conversions and regex outputs.

Phase 5: Documentation and release
- Update README with usage and install details.
- Document required PHP extensions and limitations.

## Open Decisions and Options
1. Test framework
Option A: Custom runner
Pros: no dependencies, easy to run in constrained environments, minimal setup for PHP 7.3.
Cons: limited reporting, no ecosystem tooling, more work to build assertions/utilities.
Option B: PHPUnit
Pros: standard tooling, rich assertions, reporting, and CI integrations.
Cons: extra dependency, slightly more setup for PHP 7.3.

2. Distribution
Option A: Raw PHP files with `require`.
Pros: simplest local use.
Cons: no autoloading.
Option B: Composer package with PSR-4.
Pros: standard distribution.
Cons: extra packaging work.

3. Unicode helper implementation
Option A: `mbstring` only.
Pros: available on most PHP installs, avoids extra extension requirements.
Cons: more custom helpers to implement.
