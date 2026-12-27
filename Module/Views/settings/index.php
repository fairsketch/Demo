<?php demo_load_css(array("assets/css/demo.css")); ?>

<div id="page-content" class="page-wrapper clearfix">
    <div class="row">
        <div class="col-sm-3 col-lg-2">
            <?php
            $tab_view["active_tab"] = "demo";
            echo view("settings/tabs", $tab_view);
            ?>
        </div>

        <div class="col-sm-9 col-lg-10">
            <?php echo form_open(get_uri("demo_settings/save"), array("id" => "demo-settings-form", "class" => "general-form dashed-row", "role" => "form")); ?>
            <div class="card">
                <div class="card-header">
                    <h4><?php echo app_lang("demo"); ?></h4>
                </div>

                <div class="card-body post-dropzone">
                    <div class="form-group">
                        <div class="row">
                            <label for="demo_welcome_message" class="col-md-3"><?php echo app_lang("demo_welcome_message"); ?></label>
                            <div class="col-md-9">
                                <?php
                                echo form_textarea(array(
                                    "id" => "demo_welcome_message",
                                    "name" => "demo_welcome_message",
                                    "value" => $welcome_message,
                                    "class" => "form-control",
                                    "placeholder" => app_lang("demo_welcome_message")
                                ));
                                ?>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <div class="row">
                            <label class="col-md-3"><?php echo app_lang("demo_image"); ?></label>
                            <div class="col-md-9">
                                <div class="clearfix">
                                    <?php if ($image_url) { ?>
                                        <div class="float-start me-3">
                                            <img class="demo-image-preview" src="<?php echo esc($image_url, "attr"); ?>" alt="" />
                                        </div>
                                    <?php } ?>
                                    <div class="float-start me-3">
                                        <?php echo view("includes/dropzone_preview"); ?>
                                    </div>
                                    <div class="float-start upload-file-button btn btn-default btn-sm">
                                        <span><i data-feather="upload" class="icon-14"></i> <?php echo app_lang("upload"); ?></span>
                                    </div>
                                </div>

                                <?php if ($image_url) { ?>
                                    <div class="form-check form-switch mt-3">
                                        <?php echo form_checkbox("remove_image", "1", false, "id='demo-remove-image' class='form-check-input'"); ?>
                                        <label for="demo-remove-image" class="form-check-label"><?php echo app_lang("demo_remove_image"); ?></label>
                                    </div>
                                <?php } ?>

                                <div class="text-off mt-2"><?php echo app_lang("demo_image_help"); ?></div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card-footer">
                    <button type="submit" class="btn btn-primary"><span data-feather="check-circle" class="icon-16"></span> <?php echo app_lang("save"); ?></button>
                </div>
            </div>
            <?php echo form_close(); ?>
        </div>
    </div>
</div>

<script type="text/javascript">
    "use strict";

    $(document).ready(function () {
        $("#demo-settings-form").appForm({
            isModal: false,
            onSuccess: function (result) {
                appAlert.success(result.message, {duration: 10000});
                location.reload(); //show the new image
            }
        });

        var uploadUrl = "<?php echo get_uri("demo_settings/upload_file"); ?>";
        var validationUrl = "<?php echo get_uri("demo_settings/validate_file"); ?>";
        attachDropzoneWithForm("#demo-settings-form", uploadUrl, validationUrl, {maxFiles: 1});
    });
</script>
