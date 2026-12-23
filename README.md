# Force Update Translations

## Description

Apply WordPress.org theme and plugin translations to a site even if translations are not yet approved or language packs have not been released.

## Usage

### Theme translation

Finally, updating theme translation files is now supported! To download the translation files for a theme:

1. Activate the theme you want to get the translation files.
1. Visit 'Appearance' > 'Update translation' in WordPress menu, or click 'Update translation' on theme details of current theme on 'Themes' page.

### Plugin translation

To download the translation files for a plugin:

1. Visit 'Plugins' in WordPress menu.
1. Click 'Update translation' under the name of the plugin for which you want to get the translation files. Translations are fetched from the Stable project, falling back to Development. Use the arrow next to the link to pick one explicitly.

## Changelog

= 1.0.3 - 2026-12-23 =
* Security: Both "Update translation" screens check the `update_languages` capability, as WordPress does for its own "Update Translations" button. The theme screen checked only `edit_theme_options`, so on multisite the administrator of a single site could replace a theme's translation files for the whole network, and `DISALLOW_FILE_MODS` did not stop it ([GHSA-632r-mwq4-2vmc](https://github.com/mayukojpn/force-update-translations/security/advisories/GHSA-632r-mwq4-2vmc))
* Fix: Translations download again for formal and other variant locales, such as `de_DE_formal`, `nl_NL_formal` and `pt_PT_ao90` (#61)
* Fix: OPcache no longer keeps serving the previous `.l10n.php` file after an update (#63)
* Fix: "Update translation" works for plugins installed through a symbolic link (#65)
* Update: The bundled GlotPress locales file is now an unmodified copy of GlotPress 4.1.0 (#70)
* Credits: The security issue, #61, #63 and #65 were all reported and fixed by @ekamran

= 1.0.2 - 2026-12-22 =
* Fix: The theme "Update translation" screen checks translate.wordpress.org instead of the theme directory, so a theme that is translated there before it is listed, such as a new default theme before its WordPress release, can be updated

= 1.0.1 - 2026-11-17 =
* Fix: "Update translation" now works for Hello Dolly, which ships as a single file (#54)
* Fix: The theme "Update translation" screen follows the user's profile language instead of the site language (#56)
* Fix: Show an error instead of the success notice when a translation file cannot be written (#52)
* Credits: All three reported and fixed by @ekamran

= 1.0.0 - 2026-10-07 =
* Feature: Generate JSON files so JavaScript translations are applied (fixes #24)
* Feature: Generate `.l10n.php` files on WordPress 6.5 and later (performant translations)
* Feature: Plugin translations are fetched from the Stable project, falling back to Development; either can be chosen explicitly (fixes #37)
* Feature: The success notice shows which project the translation came from
* Improvement: The translation file cache is invalidated after download
* Improvement: Admin notices are shown reliably after a plugin translation update
* Update: Requires at least WordPress 5.0
* Credits: Stable/Development source selection and JSON / `.l10n.php` generation by @hiroshisatoy

= 0.6.2 - 2025-12-22 =
* Fix: Added plugin headers required for WordPress.org language pack compatibility

= 0.6.1 - 2025-12-22 =
* Update: Lowered PHP requirement to 5.6 to maximize the reach of the security update
* Update: Readme and translator comment corrections

= 0.6.0 - 2025-12-17 =
* Security: Fixed CSRF vulnerability (CVE-2025-58236)
* Security: Added nonce verification and permission checks for translation updates
* Security: Improved input validation and path traversal protection
* Improvement: PHP 8.2 compatibility enhancements
* Improvement: Code quality improvements (PHPDoc, visibility declarations)
* Update: Synchronized GlotPress locales library to latest upstream version
* Credits: Vulnerability discovered by @nblirwn (Patchstack Alliance), security patch implemented by @rocket-martue

= 0.5 =
* Child theme support. props @pedro-mendonca

= 0.4 =
* Bug fix for fresh installed WP. props @Dartui

= 0.3.2 & 0.3.3 =
* Update tested up to versions.

= 0.3.1 =
* Update locales.php and add WP.org variants support. props @pedro-mendonca

= 0.3.0 =
* Added theme translation support.

= 0.2.5 =
* Tested up to WP 5.5.
* Minor grammar correction. Props @ePascalC
* Added plugin icon. Props @mekemoke

= 0.2.4 =
* Tested up to WP 5.2.2 props @pedro-mendonca
* Check if if user Locale isn't 'en_US' props @pedro-mendonca

= 0.2.3 =
* Add Multisite support. props @pedro-mendonca

= 0.2.2 =
* Check if plugin exists in WordPress.org plugin directory. props @pedro-mendonca

= 0.2.1 =
* Make target locale switchable by user setting. Thanks for reporting @Dartui
* Improve escaping. Thanks for reporting @miya0001

= 0.2 =
* Export only Current/Waiting/Fuzzy translations. props @naokomc
* Capitalize plugin name.

## Development

```bash
composer install
composer format    # phpcbf (WordPress Coding Standards)
composer lint      # phpcs
```
