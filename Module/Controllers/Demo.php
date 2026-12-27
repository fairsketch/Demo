<?php

namespace Demo\Module\Controllers;

use App\Controllers\Security_Controller;
use Demo\Module\Models\Demo_items_model;

/**
 * Demo page (left menu): a list with add / edit / delete in a modal.
 * Team members can add items; an item can be edited or deleted by its creator or an admin.
 */
class Demo extends Security_Controller {

    protected $Demo_items_model;

    function __construct() {
        parent::__construct();
        $this->access_only_team_members();
        $this->Demo_items_model = new Demo_items_model();
    }

    function index() {
        $view_data["welcome_message"] = get_demo_setting("demo_welcome_message");
        $view_data["image_url"] = demo_get_image_url();

        return $this->template->rander("Demo\Module\Views\demo\index", $view_data);
    }

    function modal_form() {
        $this->validate_submitted_data(array(
            "id" => "numeric"
        ));

        $id = (int) $this->request->getPost("id");
        if ($id) {
            $this->_validate_edit_access($id);
        }

        $view_data["model_info"] = $this->Demo_items_model->get_one($id);
        return $this->template->view("Demo\Module\Views\demo\modal_form", $view_data);
    }

    function save() {
        $this->validate_submitted_data(array(
            "id" => "numeric",
            "title" => "required"
        ));

        $id = (int) $this->request->getPost("id");
        if ($id) {
            $this->_validate_edit_access($id);
        }

        $data = array(
            "title" => $this->request->getPost("title"),
            "description" => $this->request->getPost("description")
        );

        if (!$id) {
            $data["created_by"] = $this->login_user->id;
            $data["created_at"] = get_current_utc_time();
        }

        $data = clean_data($data);

        $save_id = $this->Demo_items_model->ci_save($data, $id);
        if ($save_id) {
            echo json_encode(array("success" => true, "data" => $this->_row_data($save_id), "id" => $save_id, "message" => app_lang("record_saved")));
        } else {
            echo json_encode(array("success" => false, "message" => app_lang("error_occurred")));
        }
    }

    function delete() {
        $this->validate_submitted_data(array(
            "id" => "required|numeric"
        ));

        $id = (int) $this->request->getPost("id");
        $this->_validate_edit_access($id);

        if ($this->request->getPost("undo")) {
            if ($this->Demo_items_model->delete($id, true)) {
                echo json_encode(array("success" => true, "data" => $this->_row_data($id), "message" => app_lang("record_undone")));
            } else {
                echo json_encode(array("success" => false, "message" => app_lang("error_occurred")));
            }
        } else {
            if ($this->Demo_items_model->delete($id)) {
                echo json_encode(array("success" => true, "message" => app_lang("record_deleted")));
            } else {
                echo json_encode(array("success" => false, "message" => app_lang("record_cannot_be_deleted")));
            }
        }
    }

    function list_data() {
        $list_data = $this->Demo_items_model->get_details()->getResult();

        $result = array();
        foreach ($list_data as $data) {
            $result[] = $this->_make_row($data);
        }

        echo json_encode(array("data" => $result));
    }

    //private: helper methods are not urls
    private function _row_data($id) {
        $data = $this->Demo_items_model->get_details(array("id" => $id))->getRow();
        return $this->_make_row($data);
    }

    private function _make_row($data) {
        $options = "";
        if ($this->_can_edit($data)) {
            $options = modal_anchor(get_uri("demo/modal_form"), "<i data-feather='edit' class='icon-16'></i>", array("class" => "edit", "title" => app_lang("demo_edit_item"), "data-post-id" => $data->id))
                    . js_anchor("<i data-feather='x' class='icon-16'></i>", array("title" => app_lang("demo_delete_item"), "class" => "delete", "data-id" => $data->id, "data-action-url" => get_uri("demo/delete"), "data-action" => "delete"));
        }

        $created_by = $data->created_by_user ? get_team_member_profile_link($data->created_by, esc($data->created_by_user)) : "-";

        return array(
            $options ? modal_anchor(get_uri("demo/modal_form"), esc($data->title), array("title" => app_lang("demo_edit_item"), "data-post-id" => $data->id)) : esc($data->title),
            nl2br(esc((string) $data->description)),
            $created_by,
            $data->created_at,
            $data->created_at ? format_to_datetime($data->created_at) : "-",
            $options
        );
    }

    private function _can_edit($item) {
        return $this->login_user->is_admin || $item->created_by == $this->login_user->id;
    }

    private function _validate_edit_access($id) {
        $item = $this->Demo_items_model->get_one($id);
        if (!$item->id || !$this->_can_edit($item)) {
            app_redirect("forbidden");
        }
    }

}
