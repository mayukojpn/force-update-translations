=== Force Update Translations ===
Contributors: mayukojpn, nao, dartui, pedromendonca, casiepa, mekemoke, miyauchi, nekojonez, rocketmartue, hiroshisato, ekamran
Tags: translation
Requires at least: 5.0
Tested up to: 7.2
Requires PHP: 5.6
Stable tag: 1.0.3
License: GPLv2 or later
License URI: http://www.gnu.org/licenses/gpl-2.0.html

Apply WordPress.org theme and plugin translations to a site even if translations are not yet approved or language packs have not been released.

== Description ==

Apply WordPress.org theme and plugin translations to a site even if translations are not yet approved or language packs have not been released.

**Note about Translation Playground:**
The [Translation Playground](https://make.wordpress.org/polyglots/2023/04/19/wp-translation-playground/) is now available for quick translation testing. However, if you need to test translations on your actual site, this plugin may remain the practical solution.

== Theme translation ==

To download the translation files for a theme:

1. Activate the theme you want to get the translation files.
1. Visit 'Appearance' > 'Update translation' in WordPress menu, or click 'Update translation' on theme details of current theme on 'Themes' page.
1. Click the 'Update Translations' button.

== Plugin translation ==

To download the translation files for a plugin:

1. Visit 'Plugins' in WordPress menu.
1. Click 'Update translation' under the name of the plugin for which you want to get the translation files.

== Screenshots ==

1. "Update translation" link in your plugins list. Use the arrow next to it to choose Stable or Development.
2. "Update translation" screen under Appearance for updating active theme translations.

== Changelog ==

To read the changelog for the latest the plugin release, please navigate to the <a href="https://github.com/mayukojpn/force-update-translations#changelog">GitHub</a>.

== Upgrade Notice ==

= 1.0.3 =
* Security fix: on multisite, the administrator of a single site could replace a theme's translation files for the whole network. Update recommended.

= 1.0.0 =
* JavaScript translations (JSON) and WordPress 6.5+ `.l10n.php` files are now generated. Plugin translations come from Stable with a Development fallback.

= 0.6.0 =
* Security fix for CVE-2025-58236. Update recommended.
