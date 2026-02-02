<div class="row">
    <div class="col-md-12">
        <!-- general form elements -->
        <div class="box box-primary">
            <div class="box-header">
                <h3 class="box-title">Add New File</h3>
            </div><!-- /.box-header -->
            <!-- form start -->
            <form role="form" action="<?php echo site_url('admin/member-files/add') ?>" enctype="multipart/form-data" method="post">
                <div class="box-body">
                    <?php echo message_box(validation_errors(), 'danger'); ?>
                    <div class="form-group">
                        <label for="file_name">File Name</label>
                        <input type="text" name="file_name" class="form-control" id="file_name" placeholder="File Name" value="<?php echo set_value('file_name'); ?>">
                    </div>
                    <div class="form-group">
                        <label for="file_group_name">Group name</label>
                        <select name="file_group_name" id="file_group_name" class="form-control">
                            <option value="User Manual">User Manual</option>
                            <option value="Spare Part List">Spare Part List</option>
                            <option value="Catalogue 2016-2017">Catalogue 2016-2017</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="file">Upload File</label>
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