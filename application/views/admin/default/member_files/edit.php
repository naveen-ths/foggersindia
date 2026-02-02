<div class="row">
    <div class="col-md-12">
        <!-- general form elements -->
        <div class="box box-primary">
            <div class="box-header">
                <h3 class="box-title">Edit Member File</h3>
            </div><!-- /.box-header -->
            <!-- form start -->
            <form role="form" action="<?php echo site_url('admin/member-files/edit/').$id; ?>" enctype="multipart/form-data" method="post">
                <div class="box-body">
                    <?php echo message_box(validation_errors(), 'danger'); ?>
                    <div class="form-group">
                        <label for="file_name">File Name</label>
                        <input type="text" name="file_name" class="form-control" id="file_name" placeholder="File Name" value="<?php echo set_value('file_name'); ?>">
                    </div>
                    <div class="form-group">
                        <label for="file">File</label>
                        <input type="file" name="file" value="<?php echo set_value('file'); ?>" id="file">
                    </div>
                </div><!-- /.box-body -->

                <div class="box-footer">
                    <input type="hidden" name="form_submit" value="true" id="">
                    <button type="submit" name="submit" class="btn btn-primary">Submit</button> 
                    <button type="button" class="btn btn-default" onclick="javascript:history.back()">Back</button>
                </div>
            </form>
        </div><!-- /.box -->
    </div>
</div>