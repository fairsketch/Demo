<?php

namespace Demo\Module\Controllers;

use App\Controllers\Security_Controller;
use Demo\Module\Models\Demo_settings_model;

/**
 * Settings > Plugins > Demo: a text setting and an image upload (the old file is deleted when it's replaced or removed)
 */
class Demo_settings extends Security_Controller {

    protected $Demo_settings_model;

    function __construct() {
        parent::__construct();
        $this->access_only_admin_or_settings_admin();
        $this->Demo_settings_model = new Demo_settings_model();
    }

    function index() {
        $view_data["welcome_message"] = get_demo_setting("demo_welcome_message");
        $view_data["image_url"] = demo_get_image_url();

        return $this->template->rander("Demo\Module\Views\settings\index", $view_data);
    }

    function save() {
        $this->Demo_settings_model->save_setting("demo_welcome_message", clean_data((string) $this->request->getPost("demo_welcome_message")));

        $file_path = get_setting("timeline_file_path");
        $old_file = demo_unserialize_file(get_demo_setting("demo_image"));

        //a new file uploaded with the dropzone: move it from the temp folder and delete the old one
        $files_data = move_files_from_temp_dir_to_permanent_dir($file_path, "demo");
        $files = $files_data ? @unserialize($files_data, array("allowed_classes" => false)) : array();
        $new_file = is_array($files) ? get_array_value($files, 0) : null;
        if (!(is_array($new_file) && get_array_value($new_file, "file_name"))) {
            $new_file = array();
        }

        if ($new_file) {
            $this->Demo_settings_model->save_setting("demo_image", serialize($new_file));
        } else if ($this->request->getPost("remove_image")) {
            $this->Demo_settings_model->save_setting("demo_image", "");
        }

        if ($old_file && ($new_file || $this->request->getPost("remove_image"))) {
            delete_app_files($file_path, array($old_file));
        }

        echo json_encode(array("success" => true, "message" => app_lang("settings_updated")));
    }

    function upload_file() {
        upload_file_to_temp();
    }

    function validate_file() {
        $file_name = (string) $this->request->getPost("file_name");
        //images only (no svg: it can contain scripts)
        if (!is_image_file($file_name) || strtolower(pathinfo($file_name, PATHINFO_EXTENSION)) === "svg") {
            echo json_encode(array("success" => false, "message" => app_lang("invalid_file_type")));
            exit();
        }

        return validate_post_file($file_name);
    }

}
