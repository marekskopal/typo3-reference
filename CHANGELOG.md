# Changelog

All notable changes to this project are documented here. The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/), and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [Unreleased]

## [1.2.3] — 2026-12-19

### Changed
- Extension icon: `Resources/Public/Icons/Extension.svg` (the MS logo shared with the other extensions) replaces the old `ext_icon.png`.

### Fixed
- The categories of a reference were never loaded: the model's `categories` property had no mapping to the `category` column. `Configuration/Extbase/Persistence/Classes.php` now maps it, so `reference.categories` returns the assigned categories, and the category filter of the list (`listCategories`, the `category` argument) queries `categories.uid` instead of the non-existent `category` property.
- `findPreviousReference()` and `findNextReference()` built their `sorting` constraint without passing it to `matching()`, so both returned the same arbitrary reference. They now return the neighbour in the backend order (`sorting`).

## [1.2.2] — 2026-12-13

### Added
- TYPO3 v14 extension metadata in `composer.json`: the description now starts with the extension title (`Reference - …`), which TYPO3 v14 shows as the extension title, and `extra.typo3/cms` declares `version` and `Package.providesPackages`, which take over from `ext_emconf.php` (deprecated in TYPO3 v14.2).

### Changed
- CI aligned with typo3-mcp-server: PHPStan runs against each supported PHP version and both TYPO3 13.4 and 14.3, and a new `composer audit` job fails the build on published security advisories.
- Development dependencies updated (PHPStan ^2.4, PHPUnit ^12.5, phpstan/phpstan-phpunit ^2.1, phpstan/phpstan-strict-rules ^2.1, shipmonk/phpstan-rules ^4.4, slevomat/coding-standard ^8.32, phpstan/extension-installer ^1.4).

### Security
- Minimum TYPO3 version raised from 13.4 / 14.3 to 13.4.40 / 14.3.12. Older releases are affected by published TYPO3 security advisories (latest batch 2026-11-17, e.g. CVE-2026-125161).

## [1.2.1] — 2026-06-13

### Fixed
- `Resources/Public` (backend icons and JavaScript) was excluded from version control by the bare `public` entry in `.gitignore`, which matched at any depth. Anchored the rule to `/public` and added the previously-ignored files.

## [1.2.0] — 2026-05-29

### Added
- TYPO3 v14.3 support alongside v13.4 (`composer.json` and `ext_emconf.php` widened to `^13.4 || ^14.3`; `clickstorm/go-maps-ext` widened to `^7.1 || ^8.0`).
- CI matrix dimension running PHPStan against both TYPO3 13.4 and 14.3.
- `CLAUDE.md` with architecture and tooling guidance for Claude Code.
- `.gitattributes` and GitHub Actions CI workflow (`.github/workflows/ci.yml`) running PHPStan on PHP 8.2 and 8.4 and PHPCS on PHP 8.2.

### Changed
- `ActionController::initializeView()` now accepts both Fluid `TemplateView` (v13.4) and Core `FluidViewAdapter` (v14.3) views via runtime `assert`.
- `ClientRepository` / `ReferenceRepository`: dropped the `$defaultOrderings` property override (its parent PHPDoc tightened in v14) — orderings are now set explicitly per query method.
- Removed `#[Lazy]` attributes from domain models: the `TYPO3\CMS\Extbase\Annotation\ORM\Lazy` namespace was removed in v14. Relations are now eager-loaded by default.

### Fixed
- PHPCS violations surfaced after enabling CI.
- Homepage link in `composer.json`.
- FlexFormReference dropped obsolete `<internal_type>db</internal_type>` (removed from TCA in TYPO3 12).

## [1.1.0] — 2025-09-23

### Added
- Contact fields on `Reference` and `Client` records.

### Fixed
- Backend labels (`locallang_db.xlf`) and code style.

## [1.0.0] — 2025-09-22

Initial release.

### Added
- TYPO3 v13.4 extension `ms_reference` providing two Extbase plugins (`Reference`, `Client`) with `list` / `show` actions.
- Domain models `Reference`, `Client`, `Category`, `Param`, `ParamValue` with Extbase repositories and TCA configuration.
- FlexForm-driven plugin settings for both Reference and Client content elements.
- Site Set (`Configuration/Sets/MsReference`) wiring TypoScript template/partial/layout paths and `storagePid`.
- Custom `ActionController` that overlays Fluid template paths from `settings.templateLayouts`, paired with an `ItemsProcFunc` hook that populates the layout dropdown from `$GLOBALS['TYPO3_CONF_VARS']` and page TSConfig (`tx_msreference.templateLayouts.`).
- `HasCategoryViewHelper` condition ViewHelper.
- Google Maps integration (via `clickstorm/go-maps-ext`).
- Czech and English backend translations.
- Tooling: PHPStan at `level: max` with bleedingEdge + shipmonk rules; PHPCS using the shared `ruleset.xml` (PSR-12 + Slevomat).

[Unreleased]: https://github.com/marekskopal/typo3-reference/compare/v1.2.3...HEAD
[1.2.3]: https://github.com/marekskopal/typo3-reference/compare/v1.2.2...v1.2.3
[1.2.2]: https://github.com/marekskopal/typo3-reference/compare/v1.2.1...v1.2.2
[1.2.1]: https://github.com/marekskopal/typo3-reference/compare/v1.2.0...v1.2.1
[1.2.0]: https://github.com/marekskopal/typo3-reference/compare/v1.1.0...v1.2.0
[1.1.0]: https://github.com/marekskopal/typo3-reference/compare/v1.0.0...v1.1.0
[1.0.0]: https://github.com/marekskopal/typo3-reference/releases/tag/v1.0.0
