<?php

defined('PLUGINPATH') or exit('No direct script access allowed');

/*
  Plugin Name: Demo
  Description: A starting point for your own RISE plugin: a menu page with a list, add/edit/delete in a modal, a settings page with a file upload and clean install/uninstall scripts.
  Version: 1.0
  Requires at least: 3.0
  Requires purchase code: No
  Author: Fairsketch
  Author URL: https://fairsketch.com
 */

/*
 * This file is loaded on every request while the plugin is active, and also by Settings > Plugins
 * when the plugin is installed, activated, deactivated or deleted (so it can be loaded twice in one request).
 * Keep it small: only hooks here, no classes or functions (use require_once for files that declare them).
 * The plugin's classes are autoloaded only after it's activated: the install hooks load their files themselves.
 */

require_once __DIR__ . "/Module/Helpers/demo_general_helper.php";

//left menu item for team members
app_hooks()->add_filter('app_filter_staff_left_menu', function ($sidebar_menu) {
    if (!is_array($sidebar_menu)) {
        return $sidebar_menu;
    }

    $sidebar_menu["demo"] = array(
        "name" => "demo",
        "url" => "demo",
        "class" => "box",
        "position" => 3,
    );

    return $sidebar_menu;
});

//Settings > Plugins > Demo
app_hooks()->add_filter('app_filter_admin_settings_menu', function ($settings_menu) {
    if (!is_array($settings_menu)) {
        return $settings_menu;
    }

    $settings_menu["plugins"][] = array("name" => "demo", "url" => "demo_settings");
    return $settings_menu;
});

//links under the plugin's name on Settings > Plugins
app_hooks()->add_filter('app_filter_action_links_of_Demo', function ($action_links_array = array()) {
    $action_links_array = is_array($action_links_array) ? $action_links_array : array();
    $action_links_array[] = anchor(get_uri("demo"), app_lang("demo"));
    $action_links_array[] = anchor(get_uri("demo_settings"), app_lang("settings"));
    return $action_links_array;
});

//install: create the tables (no purchase code is asked: "Requires purchase code: No")
register_installation_hook("Demo", function ($item_purchase_code = "") {
    require_once __DIR__ . "/Module/Libraries/Demo_installer.php";
    \Demo\Module\Libraries\Demo_installer::install();
});

//update (Settings > Plugins > Updates, shown in a modal): the install script only creates what's missing, so it's safe to run again
register_update_hook("Demo", function () {
    require_once __DIR__ . "/Module/Libraries/Demo_installer.php";
    \Demo\Module\Libraries\Demo_installer::install();
    echo view("Demo\Module\Views\update_modal");
});

//uninstall: remove the uploaded file and the tables
register_uninstallation_hook("Demo", function () {
    require_once __DIR__ . "/Module/Libraries/Demo_installer.php";
    \Demo\Module\Libraries\Demo_installer::uninstall();
});
