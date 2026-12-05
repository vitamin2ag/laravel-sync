# Release Notes

## [Unreleased](https://github.com/vitamin2ag/laravel-sync/compare/v1.2.1...HEAD)

## [v1.2.1](https://github.com/vitamin2ag/laravel-sync/compare/v1.2.0...v1.2.1) - 2026-12-05

<!-- Release notes generated using configuration in .github/release.yml at main -->
### What's Changed

#### Dependencies

* chore(deps): bump stefanzweifel/changelog-updater-action from 1.12.0 to 1.13.3 by @dependabot[bot] in https://github.com/vitamin2ag/laravel-sync/pull/29
* chore(deps): bump stefanzweifel/git-auto-commit-action from 7.2.0 to 7.2.1 by @dependabot[bot] in https://github.com/vitamin2ag/laravel-sync/pull/28
* chore(deps): bump shivammathur/setup-php from 2.37.2 to 2.40.0 by @dependabot[bot] in https://github.com/vitamin2ag/laravel-sync/pull/27

#### Other Changes

* style: use Laravel boxed headline comments in config/sync.php by @marcorieser in https://github.com/vitamin2ag/laravel-sync/pull/26
* fix: move phpstan constraint from conflict to require-dev by @marcorieser in https://github.com/vitamin2ag/laravel-sync/pull/30

### New Contributors

* @dependabot[bot] made their first contribution in https://github.com/vitamin2ag/laravel-sync/pull/29

**Full Changelog**: https://github.com/vitamin2ag/laravel-sync/compare/v1.2.0...v1.2.1

## [v1.2.0](https://github.com/vitamin2ag/laravel-sync/compare/v1.1.0...v1.2.0) - 2026-09-01

<!-- Release notes generated using configuration in .github/release.yml at main -->
### What's Changed

#### Enhancements

* Print per-path progress while syncing multiple recipes by @marcorieser in https://github.com/vitamin2ag/laravel-sync/pull/25

**Full Changelog**: https://github.com/vitamin2ag/laravel-sync/compare/v1.1.0...v1.2.0

## [v1.1.0](https://github.com/vitamin2ag/laravel-sync/compare/v1.0.1...v1.1.0) - 2026-09-01

<!-- Release notes generated using configuration in .github/release.yml at v1.1.0 -->
### What's Changed

#### Enhancements

* Add --whole-file to selectable rsync options by @marcorieser in https://github.com/vitamin2ag/laravel-sync/pull/24

**Full Changelog**: https://github.com/vitamin2ag/laravel-sync/compare/v1.0.1...v1.1.0

## [v1.0.1](https://github.com/vitamin2ag/laravel-sync/compare/v1.0.0...v1.0.1) - 2026-08-25

- Fix `sync` and SSH doctor/connection checks failing outright against a remote whose host key isn't yet known, by accepting a first-seen host key (`StrictHostKeyChecking=accept-new`) while still rejecting a changed one
- Fix a failed sync/backup process only showing a generic "Sync failed."/"Backup failed." message — the process's own error output is now printed when it wasn't already streamed live

## [v1.0.0](https://github.com/vitamin2ag/laravel-sync/compare/v0.3.0...v1.0.0) - 2026-08-25

- Add a concurrency guard: `sync` refuses to run when another `sync` is already in progress for the same remote
- Add `excludes_from` config key: per-recipe rsync `--exclude-from` file support, alongside the existing inline `excludes`
- Add `sync:backups-restore` Artisan command to restore a backup folder's contents back onto the project root (interactive picker, `--dry`, `--force`, `--mirror`)
- Add `sync:doctor` Artisan command to check that rsync and SSH access are ready for a real sync (local `rsync`, SSH connection & root path, remote `rsync`), with `--all` to check every configured remote

## [v0.3.0](https://github.com/vitamin2ag/laravel-sync/compare/v0.2.0...v0.3.0) - 2026-08-19

- Add `sync:backups-clean` Artisan command to delete backup folders (interactive picker, `--all`, `--dry`, `--force`, `--keep=`, `--older-than=`)
- Add `sync:test-connection` Artisan command to test the SSH connection (and root path) for a remote
- Add `excludes` config key: per-recipe `rsync --exclude` patterns, keyed by recipe name
- Move the package to VITAMIN 2: Composer package renamed to `vitamin2/laravel-sync`, PHP namespace renamed to `Vitamin2\Sync\`, repo moved to `github.com/vitamin2ag/laravel-sync`

## [v0.2.0](https://github.com/vitamin2ag/laravel-sync/compare/v0.1.0...v0.2.0) - 2026-08-10

- Add `--backup`/`-B` to back up local files before a real pull, into a timestamped folder under the configurable `backup_dir` (default `.sync-backups`)
- Add Rector for automated refactoring; raise PHPStan to level max

## [v0.1.0](https://github.com/vitamin2ag/laravel-sync/compare/main...v0.1.0) - 2026-07-24

Initial release.

- `sync`, `sync:list`, and `sync:commands` Artisan commands for pushing/pulling files and folders between environments via `rsync`
- Config-driven remotes and recipes (`config/sync.php`: `remotes`, `recipes`, `options`)
- Interactive prompts for anything left unspecified (operation, remote, recipes, rsync options), with a `--no-interaction` fallback for scripts/CI
- Guards against pushing to a `read_only` remote and against syncing a path with itself
- Full Pest test suite, 100% code and type coverage
