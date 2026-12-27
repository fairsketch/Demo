<?php demo_load_css(array("assets/css/demo.css")); ?>

<div id="page-content" class="page-wrapper clearfix">

    <?php if ($welcome_message || $image_url) { ?>
        <div class="card demo-welcome">
            <div class="card-body d-flex align-items-center">
                <?php if ($image_url) { ?>
                    <img class="demo-welcome-image flex-shrink-0" src="<?php echo esc($image_url, "attr"); ?>" alt="" />
                <?php } ?>
                <div class="demo-welcome-message"><?php echo nl2br(esc($welcome_message)); ?></div>
            </div>
        </div>
    <?php } ?>

    <div class="card">
        <div class="page-title clearfix">
            <h1><?php echo app_lang("demo_items"); ?></h1>
            <div class="title-button-group">
                <?php echo modal_anchor(get_uri("demo/modal_form"), "<i data-feather='plus-circle' class='icon-16'></i> " . app_lang("demo_add_item"), array("class" => "btn btn-default", "title" => app_lang("demo_add_item"))); ?>
            </div>
        </div>
        <div class="table-responsive">
            <table id="demo-items-table" class="display" cellspacing="0" width="100%"></table>
        </div>
    </div>
</div>

<script type="text/javascript">
    "use strict";

    $(document).ready(function () {
        $("#demo-items-table").appTable({
            source: '<?php echo_uri("demo/list_data"); ?>',
            order: [[3, "desc"]],
            columns: [
                {title: '<?php echo app_lang("title"); ?>', "class": "all"},
                {title: '<?php echo app_lang("description"); ?>'},
                {title: '<?php echo app_lang("created_by"); ?>'},
                {visible: false, searchable: false},
                {title: '<?php echo app_lang("created_date"); ?>', "iDataSort": 3},
                {title: '<i data-feather="menu" class="icon-16"></i>', "class": "text-center option w100"}
            ],
            printColumns: [0, 1, 2, 4],
            xlsColumns: [0, 1, 2, 4]
        });
    });
</script>
