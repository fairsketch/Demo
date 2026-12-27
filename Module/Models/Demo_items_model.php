<?php

namespace Demo\Module\Models;

use App\Models\Crud_model;

class Demo_items_model extends Crud_model {

    protected $table = null;

    function __construct() {
        $this->table = 'demo_items';
        parent::__construct($this->table);
    }

    function get_details($options = array()) {
        $demo_items_table = $this->db->prefixTable('demo_items');
        $users_table = $this->db->prefixTable('users');

        $where = "";

        //values from outside go into the sql only after they are cleaned (numbers cast to int)
        $id = (int) get_array_value($options, "id");
        if ($id) {
            $where .= " AND $demo_items_table.id=$id";
        }

        $created_by = (int) get_array_value($options, "created_by");
        if ($created_by) {
            $where .= " AND $demo_items_table.created_by=$created_by";
        }

        $sql = "SELECT $demo_items_table.*, CONCAT($users_table.first_name, ' ', $users_table.last_name) AS created_by_user, $users_table.image AS created_by_avatar
        FROM $demo_items_table
        LEFT JOIN $users_table ON $users_table.id=$demo_items_table.created_by
        WHERE $demo_items_table.deleted=0 $where
        ORDER BY $demo_items_table.id DESC";

        return $this->db->query($sql);
    }

}
