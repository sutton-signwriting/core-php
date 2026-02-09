# Release Steps

This project is released via Git tags (SemVer). Packagist picks up new versions from tags.

## Pre-Commit
- Decide the next version: `X.Y.Z`
- Update version constant: `src/Version.php`
- Update `CHANGELOG.md`:
  - Add a new `## [X.Y.Z] - YYYY-MM-DD` section at the top
  - Ensure the previous version has an actual release date (not “Unreleased”)
- Update `README.md` if needed

## Test
Preferred (Docker Compose):
```bash
docker compose up -d core-php
docker compose exec core-php composer test
```

Local (no Docker) requires PHP extensions `dom`, `xml`, and `xmlwriter`:
```bash
composer test
```

## Build Docs (sanity-check)
Docs are generated into `docs/` (ignored by git).
```bash
docker compose up -d core-php
docker compose exec core-php composer docs
```

Optional local preview:
```bash
docker compose up --build -d docs
# open http://localhost:8090
```

## Commit
```bash
git status
git add src/Version.php CHANGELOG.md README.md scripts/generate-docs.php RELEASE.md
git commit -m "Release vX.Y.Z"
git push origin main
```

## Tag
```bash
git tag -a vX.Y.Z -m "vX.Y.Z"
git push origin vX.Y.Z
```

## Verify (Post-Tag)
- GitHub Actions:
  - CI workflow passes for the tag
  - Docs workflow publishes GitHub Pages (if configured)
- Packagist:
  - New version `vX.Y.Z` appears for `sutton-signwriting/core`

## GitHub Release (Optional)
- Create a GitHub Release from tag `vX.Y.Z`
- Use the `CHANGELOG.md` entry as the release notes
