<?php
/**
 * Cash on Pickup -- bridge for Zen Cart 1.5.8 through 2.1.x.
 *
 * Those releases look for this module only in this folder: the payment class
 * through 2.0.x, the order page through 2.1.x. So this file hands off to the
 * module inside the plugin. Upload it, with the matching language bridge at
 * includes/languages/english/modules/payment/lang.cop.php, ONLY on Zen Cart
 * 1.5.8 through 2.1.x. From 2.2.0 on the plugin's own copy is found first and
 * this file is ignored, so it can stay through an upgrade.
 *
 * When Plugin Manager has no enabled version of the plugin (not installed,
 * disabled, or its folder removed while this file is left behind), a
 * placeholder class stands in: it shows under Modules > Payment as not
 * installed, with a title that says what to do, and never at checkout.
 *
 * @package  CashOnPickup
 * @license  https://www.gnu.org/licenses/old-licenses/gpl-2.0.html GNU General Public License v2.0
 */

if (!defined('IS_ADMIN_FLAG')) {
    die('Illegal Access');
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

$copBridgeModule = cop_bridge_file('catalog/includes/modules/payment/cop.php');
if ($copBridgeModule !== '') {
    require_once $copBridgeModule;
} elseif (!class_exists('cop', false)) {
    /**
     * No enabled version of the plugin. Everything Modules > Payment and the
     * checkout's payment class may call is here, and all of it says "no".
     */
    class cop
    {
        public $code = 'cop';
        public $title = '';
        public $description = '';
        public $enabled = false;
        public $sort_order = 0;
        public $order_status = 0;

        public function __construct()
        {
            $this->title = is_dir(DIR_FS_CATALOG . 'zc_plugins/CashOnPickup')
                ? 'Cash on Pickup: the plugin is not enabled. Install or enable it in Modules > Plugin Manager.'
                : 'Cash on Pickup: the plugin folder zc_plugins/CashOnPickup is missing. Put it back, or delete includes/modules/payment/cop.php and includes/languages/english/modules/payment/lang.cop.php.';
        }

        public function check()
        {
            return 0;
        }

        public function install()
        {
            return 'failed';
        }

        public function remove()
        {
            return false;
        }

        public function keys()
        {
            return [];
        }

        public function update_status()
        {
        }

        public function javascript_validation()
        {
            return '';
        }

        public function selection()
        {
            return false;
        }

        public function pre_confirmation_check()
        {
        }

        public function confirmation()
        {
            return false;
        }

        public function process_button()
        {
            return '';
        }

        public function before_process()
        {
        }

        public function after_process()
        {
        }

        public function get_error()
        {
            return false;
        }
    }
}
unset($copBridgeModule);
