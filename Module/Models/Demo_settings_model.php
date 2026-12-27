<?php

namespace Demo\Module\Models;

use App\Models\Crud_model;

/**
 * settings of the plugin, kept in its own table (the core settings table is only read, never written by plugins)
 */
class Demo_settings_model extends Crud_model {

    protected $table = null;

    function __construct() {
        $this->table = 'demo_settings';
        parent::__construct($this->table);
    }

    function get_all_settings_array() {
        $settings_table = $this->db->prefixTable('demo_settings');
        $result = $this->db->query("SELECT setting_name, setting_value FROM $settings_table WHERE deleted=0")->getResult();

        $settings = array();
        foreach ($result as $row) {
            $settings[$row->setting_name] = $row->setting_value;
        }

        return $settings;
    }

    function save_setting($setting_name, $setting_value) {
        $setting_name = (string) $setting_name;
        $setting_value = (string) $setting_value;

        $exists = $this->db_builder->where("setting_name", $setting_name)->countAllResults();
        if ($exists) {
            return $this->db_builder->where("setting_name", $setting_name)->update(array("setting_value" => $setting_value, "deleted" => 0));
        }

        return $this->db_builder->insert(array("setting_name" => $setting_name, "setting_value" => $setting_value));
    }

}
