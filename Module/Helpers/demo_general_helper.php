<?php

/*
 * Helper functions of the plugin (loaded by index.php).
 * Every function has the plugin prefix and a function_exists() check: index.php can be loaded twice in one request.
 */

/**
 * get a setting of the plugin (saved in the plugin's own table, demo_settings)
 *
 * @param string $key
 * @return string
 */
if (!function_exists('get_demo_setting')) {

    function get_demo_setting($key = "") {
        static $settings = null;

        if ($settings === null) {
            $Demo_settings_model = new \Demo\Module\Models\Demo_settings_model();
            $settings = $Demo_settings_model->get_all_settings_array();
        }

        $value = get_array_value($settings, $key);
        return $value === null ? "" : $value;
    }

}

/**
 * print the css links of the plugin (load them only on the pages which need them)
 *
 * @param array $files paths inside the plugin folder, ex: assets/css/demo.css
 */
if (!function_exists('demo_load_css')) {

    function demo_load_css(array $files) {
        $version = get_setting("app_version");

        foreach ($files as $uri) {
            echo "<link rel='stylesheet' type='text/css' href='" . base_url(PLUGIN_URL_PATH . "Demo/" . $uri) . "?v=" . $version . "' />";
        }
    }

}

/**
 * file info saved as a serialized array ⇒ array (empty array when there is no file)
 *
 * @param string $value
 * @return array
 */
if (!function_exists('demo_unserialize_file')) {

    function demo_unserialize_file($value = "") {
        if (!$value) {
            return array(); //unserialize() of an empty value throws an error on newer PHP versions
        }

        $file = @unserialize((string) $value, array("allowed_classes" => false));
        return (is_array($file) && get_array_value($file, "file_name")) ? $file : array();
    }

}

/**
 * url of the image uploaded on the settings page ("" when there is none)
 *
 * @return string
 */
if (!function_exists('demo_get_image_url')) {

    function demo_get_image_url() {
        $file = demo_unserialize_file(get_demo_setting("demo_image"));
        if (!$file) {
            return "";
        }

        return get_source_url_of_file($file, get_setting("timeline_file_path"), "thumbnail", false, false, true);
    }

}
