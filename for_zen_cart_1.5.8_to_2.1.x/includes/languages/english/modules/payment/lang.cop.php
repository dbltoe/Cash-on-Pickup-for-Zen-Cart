<?php
/**
 * Cash on Pickup -- language bridge for Zen Cart 1.5.8 through 2.1.x.
 *
 * Those releases load this module's language file only from this folder, so
 * this returns the plugin's own definitions. Upload it together with
 * includes/modules/payment/cop.php (the note there says when). Another
 * language needs a copy of this file under its own folder; the text is the
 * plugin's English either way.
 *
 * @package  CashOnPickup
 * @license  https://www.gnu.org/licenses/old-licenses/gpl-2.0.html GNU General Public License v2.0
 */

if (!defined('DIR_FS_CATALOG')) {
    return [];
}

if (!function_exists('cop_bridge_file')) {
    /**
     * The path of a file inside the version of the plugin that Plugin Manager
     * has enabled, or '' when there is none: not installed yet, disabled, or
     * its folder gone. Core puts only enabled plugins in $installedPlugins, so
     * Disable takes the module off the checkout here, as it does on 2.2.0 and
     * later, where core finds the plugin's own copy.
     */
    function cop_bridge_file($relative)
    {
        global $installedPlugins;
        if (!is_array($installedPlugins)) {
            return '';
        }
        foreach ($installedPlugins as $plugin) {
            // Through 2.1 each entry is a database model that reads like an array.
            if ((is_array($plugin) || $plugin instanceof ArrayAccess) && isset($plugin['unique_key'], $plugin['version']) && $plugin['unique_key'] === 'CashOnPickup') {
                $file = DIR_FS_CATALOG . 'zc_plugins/CashOnPickup/' . basename((string)$plugin['version']) . '/' . $relative;
                return is_file($file) ? $file : '';
            }
        }
        return '';
    }
}

$copBridgeLang = cop_bridge_file('catalog/includes/languages/english/modules/payment/lang.cop.php');
$define = ($copBridgeLang !== '') ? require $copBridgeLang : [];
// With the plugin disabled or its folder gone, 2.1 reads an empty list as a
// missing language file and never reaches the placeholder class, whose title
// says what to do.
if (!is_array($define) || $define === []) {
    $define = ['MODULE_PAYMENT_COP_TEXT_TITLE' => 'Cash on Pickup'];
}
unset($copBridgeLang);

return $define;
