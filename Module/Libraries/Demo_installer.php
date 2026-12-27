<?php

namespace Demo\Module\Libraries;

/**
 * Install / uninstall of the plugin.
 * The SQL files are in DB/Install and DB/Uninstall: statements end with ";#" and tables are written as `{prefix}name`.
 */
class Demo_installer {

    public static function install() {
        self::run_sql_file(self::plugin_path() . "DB/Install/database.sql");
    }

    public static function uninstall() {
        //delete the uploaded file before the settings table is dropped
        $db = db_connect('default');
        $settings_table = get_db_prefix() . "demo_settings";
        if ($db->tableExists($settings_table)) {
            $row = $db->query("SELECT setting_value FROM `$settings_table` WHERE setting_name='demo_image' LIMIT 1")->getRow();
            $file = $row ? demo_unserialize_file($row->setting_value) : array();
            if ($file) {
                delete_app_files(get_setting("timeline_file_path"), array($file));
            }
        }

        self::run_sql_file(self::plugin_path() . "DB/Uninstall/database.sql");
    }

    private static function plugin_path() {
        return dirname(__DIR__, 2) . "/";
    }

    private static function run_sql_file($file_path) {
        if (!is_file($file_path)) {
            return false;
        }

        $sql = str_replace("{prefix}", get_db_prefix(), (string) file_get_contents($file_path));

        $db = db_connect('default');
        foreach (explode(";#", $sql) as $statement) {
            $statement = trim($statement);
            if (!$statement) {
                continue;
            }

            try {
                $db->query($statement);
            } catch (\Throwable $ex) {
                log_message('error', '[Demo] ' . $ex->getMessage());
            }
        }

        return true;
    }

}
