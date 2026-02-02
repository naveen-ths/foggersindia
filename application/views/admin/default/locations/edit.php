<div class="row">
    <div class="col-md-12">
         <!-- general form elements -->
        <div class="box box-primary">
            <div class="box-header">
                <h3 class="box-title">Edit Location</h3>
            </div><!-- /.box-header -->
            <!-- form start -->
            <form role="form" action="<?php echo site_url('admin/locations/edit')?>" method="post">
                <input type="hidden" name="id" value="<?php echo $location['id']?>">
                <div class="box-body">
                    <?php echo message_box(validation_errors(),'danger'); ?>
                    <div class="form-group">
                        <label for="title">Location Name</label>
                        <input type="text" name="title" class="form-control" id="title" placeholder="Location Name" value="<?php echo set_value('title', isset($location['title']) ? $location['title'] : '') ?>">
                    </div>
                    <div class="form-group">
                        <label for="post_code">Post code(Numbers only)</label>
                        <input type="text" name="post_code" class="form-control" id="post_code" placeholder="Zip Code" value="<?php echo set_value('post_code', isset($location['post_code']) ? $location['post_code'] : '') ?>" />
                    </div>
                    <div class="form-group">
                        <label for="address">Address</label>
                        <textarea name="address" class="form-control txteditor" id="address" ><?php echo set_value('address', isset($location['address']) ? $location['address'] : '') ?></textarea>
                    </div>
                </div><!-- /.box-body -->

                <div class="box-footer">
                    <button type="submit" class="btn btn-primary">Submit</button> 
                    <button type="button" class="btn btn-default" onclick="javascript:history.back()">Back</button>
                </div>
            </form>
        </div><!-- /.box -->
    </div>
</div>
<!-- Line Control WYSIWYG -->
<script src="<?php echo $base_assets_url;?>plugins/line_control_editor/editor.js"></script>
<script type="text/javascript">
$(document).ready(function(){
    $("button:submit").click(function(){
        $('.txteditor').text($('.txteditor').Editor("getText"));
    });

    var editor = $(".txteditor").Editor();
    $('.txteditor').Editor("setText", "<?php echo !empty($location['address']) ? addslashes($location['address']) :'';?>");        
})
    
</script>
