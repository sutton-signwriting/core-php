# ssw-core-php

A PHP 7.3 port of the JavaScript `@sutton-signwriting/core` library focused on Formal SignWriting in ASCII (FSW), SignWriting in Unicode (SWU), FSW and SWU query languages, style strings, and conversion utilities.

## Structure
Public entrypoints (Composer autoload or direct include):
- `src/convert.php`
- `src/fsw.php`
- `src/fswquery.php`
- `src/swu.php`
- `src/swuquery.php`
- `src/style.php`

Internal modules (mirroring JS for maintainability):
- `src/convert.php`
- `src/fsw.php`
- `src/fswquery.php`
- `src/swu.php`
- `src/swuquery.php`
- `src/style.php`
- `src/Unicode.php`
- `src/Functions/*.php`

## Publishing
This project is structured for Packagist/Composer.

Checklist:
1. Ensure `composer.json` has the final package name, description, license, and PHP constraints.
2. Tag a release in Git (e.g., `v0.1.0`).
3. Create the package on Packagist and point it at the public repository.
4. Enable GitHub/GitLab webhook updates so Packagist auto-updates on tags.

For local testing before release:
```bash
composer install
vendor/bin/phpunit
```

More verbose output:

```bash
vendor/bin/phpunit --testdox
```

## Requirements
- PHP 7.3
- `mbstring` extension required for Unicode-safe operations

## Usage
Basic include workflow (no Composer):

```php
<?php
require __DIR__ . '/src/convert.php';
require __DIR__ . '/src/style.php';
require __DIR__ . '/src/fsw.php';
require __DIR__ . '/src/fswquery.php';
require __DIR__ . '/src/swu.php';
require __DIR__ . '/src/swuquery.php';

// Example: parse an FSW sign
$sign = fsw_parse_sign('AS10011S10019S2e704S2e748M525x535S2e748483x510S10011501x466S2e704510x500S10019476x475');

// Example: convert FSW to SWU
$swu = fsw_to_swu('AS10011S10019S2e704S2e748M525x535S2e748483x510S10011501x466S2e704510x500S10019476x475');

// Example: parse an SWU sign
$sign = swu_parse_sign('𝠀񀀒񀀚񋚥񋛩𝠃𝤟𝤩񋛩𝣵𝤐񀀒𝤇𝣤񋚥𝤐𝤆񀀚𝣮𝣭');

// Example: build an SWU query from a sign
$query = swu_to_query($sign, 'ASL');
```

## Status
Composer-ready scaffolding complete. Porting work is tracked in `DESIGN.md` and `TODO.md`.

## License
MIT (matching the upstream JS project).
