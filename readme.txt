=== Database Cleaner ===
Contributors: TigrouMeow
Tags: database, db, clean, cleaner, optimize, table, orphan, draft
Donate link: https://meowapps.com/donation/
Requires at least: 5.0
Tested up to: 5.8.2
Requires PHP: 7.0
Stable tag: 0.0.6

Clean your WordPress database. This plugin is clean and fast, handles risk levels, and aims to work even on oversized databases on which other plugins fail to operate.

== Description ==

Clean your WordPress database. This plugin is simple, handles risk levels, and aims to work even on oversized databases on which other plugins fail to operate.

=== IMPORTANT ===

This plugin does its best to remain safe, but... do not use this plugin if you don't have a recent backup, or if you don't understand what it does! This plugin does its best to help you. Learn how to use it and you will get awesome results :)

=== HOW IT WORKS ===

There are many ways to use this plugin, but here is my recommendation:

- Check each tab, and adjust the risk for each item. Defaults are normally fine, but you might want to lower the risk for the Post Types you don't need. Some plugins are using Post Types to log data, for example, and lowering the risk will authorize Database Cleaner to purge this.
- Check the Risk Treshold (**Low** is recommended).
- Click on **Clean DB** every once in a while! It will clean all the items with a risk equal or below to your Risk Threshold.

=== BETA VERSION ===

Please be kind to use, we just released this plugin :) We would like your feedback and make sure it works well for everyone. This plugin will focus on being fast and work on databases which are not handled by other plugins (which is also why this plugin was created at the first place). It will be tested regularly on huge installs in order to be optimized and its process improved. The UI will change a lot, will be simplified for common operations, while more complex features and options will be added on the side.

== Installation ==

1. Upload the plugin to WordPress.
2. Activate the plugin through the 'Plugins' menu in WordPress
3. Go to Meow Apps -> DB Cleaner in the sidebar and check the appropriate options.
4. Click on the button to clean your database automatically.

== Screenshots ==

1. No screenshot yet.

== Changelog ==

= 0.0.6 (2021/12/20) =
* Update: Nice UI improvements.

= 0.0.5 (2021/12/14) =
* Add: Support for removing tables, and check by which plugins they are used.
* Add: Ignore status for Risk column.
* Info: Additional and various enhancements.

= 0.0.4 =
* Fix: The default Risk Treshold was too high.

= 0.0.3 =
* Update: Small improvements, tables percentages, etc.

= 0.0.2 =
* Add: Table statistics.
* Update: Improve UI (buttons, organization, etc).

= 0.0.1 =
* Info: First release.
