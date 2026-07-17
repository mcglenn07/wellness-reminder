=== Wellness Reminder ===
Contributors: mcglenntangalin
Tags: wellness, reminder, health, popup, water
Requires at least: 5.6
Tested up to: 6.5
Stable tag: 1.0.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Displays customizable wellness reminders that encourage visitors to stand up, drink water, stretch, and rest their eyes at regular intervals.

== Description ==

Wellness Reminder shows a dismissible on-page popup at a configurable interval to nudge visitors toward healthy habits while they browse. Built with the WordPress Settings API for secure option handling and an MVC-style structure (bootstrap class, settings class, and view).

**Features**

* Enable/disable toggle, no need to remove your settings to hide the reminder
* Custom reminder message
* Configurable interval in minutes
* Choice of on-screen position (top-left, top-right, bottom-left, bottom-right)
* Dismissible popup with a fade in/out transition
* Settings and message sanitized/escaped on save and output

== Installation ==

1. Upload the `wellness-reminder` folder to `/wp-content/plugins/`.
2. Activate the plugin through the "Plugins" menu in WordPress.
3. Go to "Wellness Reminder" in the admin menu to configure the reminder.

== Frequently Asked Questions ==

= Does the reminder show if it's disabled in settings? =

No. The front-end assets only load, and the popup only appears, when the water reminder is enabled.

= Can I change how often the reminder appears? =

Yes. Set "Remind Every (minutes)" on the settings page to any interval you like.

== Changelog ==

= 1.0.0 =
* Initial release.
