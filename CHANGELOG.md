# Changelog

**Types of changes**
* `Added` for new features.
* `Changed` for changes in existing functionality.
* `Deprecated` for soon-to-be removed features.
* `Removed` for now removed features.
* `Fixed` for any bug fixes.
* `Security` in case of vulnerabilities.

## [1.1.3] - 2026-12-27
### Fixed
* Fatal error `Undefined constant "WPFKM_WEBSITE_URL"` on the Plugins and Key Manager screens, on sites where another plugin loads an older version of the library first.

## [1.1.2] - 2026-12-22
### Fixed
* Customer-facing links now point to `https://wpfactory.com` instead of `https://updates.wpfactory.com`:
  * Account downloads link in the "No key set" message.
  * "You have no items from WPFactory.com installed." link on the Key Manager page.

## [1.1.1] - 2026-08-28
### Changed
* WPFKM_VERSION tp updates.wpfactory.com

## [1.1.0] - 2026-08-18
### Added
* Compatibility with 3rd party plugins using the PUC library.

## [1.0.9] - 2026-07-20
### Changed
* Default HTTP timeout from 3 to 10.
### Security
* Security hardening.

## [1.0.8] - 2026-01-14
### Changed
* Updated library `plugin-update-checker` from 5.4 to 5.6.

## [1.0.7] - 2025-03-11
### Changed
* Namespace from `v5\PucFactory` to `v5p4\PucFactory` so it won't conflict with other plugins loading possible older versions of Puc.

## [1.0.6] - 2024-12-03
### Fixed
* Set this key for all items - Check site key fixed.
### Changed
* WPFactory items - Table sorted by item name.

## [1.0.5] - 2024-10-14
### Fixed
* Capability to `manage_woocommerce` if woocommerce is enabled, or else `manage_options`.

## [1.0.4] - 2024-10-07
### Deprecated
* `wpf_key_manager()` in favor of `wpfactory_key_manager`.

### Fixed
* Plugin Update Checker library.

## [1.0.3] - 2024-09-26
### Changed
* Submenu item position from 20 to 1, making it the first on WPFactory menu.

## [1.0.2] - 2024-09-24
### Changed
* String Key by License on action links.

### Fixed
* Replaced `alg_wpcodefactory_helper_version` option by `wpfkm_version`.
* Method versions.

## [1.0.1] - 2024-09-19
### Changed
* Menu page from settings to WPFactory.

### Fixed
* Pot file.

## [1.0.0] - 2024-09-17
### Added
* Initial release.