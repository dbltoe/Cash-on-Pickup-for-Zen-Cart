# Changelog

## v3.0.3 (2026-12-20)

- Tested on Zen Cart 2.0.2, 2.1.1 and 2.2.3, which are now in the manifest's list of supported versions. No other changes.

Upgrading from v3.0.0, v3.0.1 or v3.0.2: put the v3.0.3 folder beside the old one and click **Upgrade** in Modules > Plugin Manager. Your settings are kept. The bridge files for Zen Cart 1.5.8 through 2.1.x are the same as in v3.0.2, so the ones from v3.0.2 can stay. If the store still has the bridge files from v3.0.0 or v3.0.1, replace them with the ones in `for_zen_cart_1.5.8_to_2.1.x`; the old ones keep working, but Disable won't take Cash on Pickup off the checkout until they're replaced.

## v3.0.2 (2026-12-14)

- **Disable works on Zen Cart 1.5.8 through 2.1.x.** Disabling the plugin in Plugin Manager left Cash on Pickup at checkout there, because the bridge file loaded the module whether or not the plugin was enabled. It now hands off only to the version Plugin Manager has enabled, as Zen Cart 2.2.0 and later do. While the plugin is disabled, Modules > Payment shows it as not enabled.
- After Enable, open Modules > Payment once so Zen Cart lists the module as installed again. The guide now says so.
- The module's code carries the earlier copyright notices again (Zen4All, the Zen Cart Development Team and osCommerce), and the guide credits the module's earlier authors.
- The manifest lists the 2.0.1, 2.2.1 and 2.2.2 releases as well.

Upgrading from v3.0.0 or v3.0.1: put the v3.0.2 folder beside the old one and click **Upgrade** in Modules > Plugin Manager. Your settings are kept. On Zen Cart 1.5.8 through 2.1.x, also replace the two bridge files with the ones in `for_zen_cart_1.5.8_to_2.1.x`; the old ones keep working, but Disable won't take Cash on Pickup off the checkout until they're replaced.

## v3.0.1 (2026-12-02)

- **readme.html is replaced by README.md.** The ReadMe button in Plugin Manager opens it inside the admin, for superusers only, in its own window (`index.php?cmd=cash_on_pickup_readme`); it is no longer a public file under `zc_plugins/`. The same README.md is at the root of the download.
- Nothing changes at checkout or in the settings.
- The guide has a Donations section.
- The author is listed as myZenCartZone.com (dbltoe).

Upgrading from v3.0.0: put the v3.0.1 folder beside the old one and click **Upgrade** in Modules > Plugin Manager. Your settings are kept. The bridge files for Zen Cart 1.5.8 through 2.1.x changed only in their license line, so the ones already on the store can stay.

## v3.0.0 (2026-11-01)

Rebuilt as an encapsulated plugin for Zen Cart 1.5.8 through 3.0.0 and PHP 7.4 through 8.5. The module code and setting names haven't changed, so settings and past orders carry over.

**Moving from v2.0.0 or earlier:** delete the old files first. The Plugin Manager names any it finds. See docs/INSTALL.md.

Fixed:

- No more `Creation of dynamic property cop::$_check is deprecated` in the logs on PHP 8.2 and later.
- With the module removed but its file still on the server, working on a past Cash on Pickup order from Customers > Orders was a fatal error on PHP 8.
- With a Payment Zone set, customers in that zone saw Cash on Pickup on every shipping method, and pickup orders skipped the zone. It's now Store Pickup only, and the zone applies to it.
- On One Page Checkout, Cash on Pickup didn't appear after a switch to Store Pickup, or go away after a switch off it, until the page was reloaded. The page now refreshes for that one change, with no pop-up.
- The enable setting was titled "Enable Cash On Delivery Module".
- Clicking Install when it's already installed no longer counts as an install.

Added:

- Install, Upgrade and Uninstall through the Plugin Manager, with ReadMe, Settings, Forum Thread and GitHub buttons.
- Uninstall directions, which earlier versions never had.
- A note in the Modules > Payment panel when Store Pickup shipping isn't enabled.
- An Allow Guest Checkout setting, off by default. One Page Checkout guests don't see Cash on Pickup unless you turn it on. If guests were using it on v2.0.0, turn this on after you move.

Removed:

- The admin startup files, which ran on every admin page, and the empty Cash on Pickup page they added to the Configuration menu. Installing cleans those leftovers out of the database.

## v2.0.0 (2026-01-17)

- Modernized for current PHP by dbltoe.

## v1.2.0 (2019-11-08)

- Automatic installer and code formatting by Design75 (Zen4All).
