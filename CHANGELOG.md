# Changelog

All notable changes to this project will be documented in this file.

The project follows [Semantic Versioning](https://semver.org/).

## [1.0.1] - 2026-02-09

### Changed
- Updated installation instructions to highlight Composer usage (`composer require sutton-signwriting/core`).
- Updated docs index page to include Composer install instructions and the Packagist description after install.

## [1.0.0] - 2026-02-08

### Added
- Core modules (namespaced, Composer-first):
  - `Sgnw\Core\Convert` (`src/convert.php`) — FSW ↔ SWU conversions and symbol/key/id helpers.
  - `Sgnw\Core\Regex` (`src/regex.php`) — shared regex constants and helpers.
  - `Sgnw\Core\Style` (`src/style.php`) — style string parse/compose/merge and RGB helpers.
  - `Sgnw\Core\Fsw` (`src/fsw.php`) — FSW parse/compose/info/columns/tokenizer/colorize.
  - `Sgnw\Core\FswQuery` (`src/fswquery.php`) — FSW query parse/compose/range/regex/results/lines.
  - `Sgnw\Core\Swu` (`src/swu.php`) — SWU parse/compose/info/columns/colorize.
  - `Sgnw\Core\SwuQuery` (`src/swuquery.php`) — SWU query parse/compose/range/regex/results/lines.
  - `Sgnw\Core\Unicode` (`src/Unicode.php`) — PHP 7.3 Unicode helpers (mbstring-based).
- Optional global wrapper entrypoints (not Composer-autoloaded) under `src/Functions/*.php`.
- PHPUnit test suite (`composer test`).
- Documentation generator and generated docs (`composer docs` → `docs/`).
- Docker Compose development workflow for running tests and generating/serving docs.
- GitHub Actions workflow for publishing docs to GitHub Pages on push to `main`.
