<div class="row">
    <div class="col-md-12">
        <div class="box">
            <div class="box-header">
                <h3 class="box-title">Slides</h3>
            </div><!-- /.box-header -->
            <div class="box-body">
                <?php echo $this->session->flashdata('message'); ?>
                <p><a class="btn btn-default" href="<?php echo site_url('admin/sliders/add') ?>">New Slides</a></p>
                <table class="table table-bordered">
                    <tr>
                        <th style="width: 10px">#</th>
                        <th>Title</th>
                        <th>Image</th>
                        <th>Order</th>
                        <th>Status</th>
                        <th style="width: 100px">Action</th>
                    </tr>
                    <?php if (!empty($sliders)): ?>
                        <?php foreach ($sliders as $slider): ?>
                            <tr>
                                <td><?php echo $slider['id'] ?></td>
                                <td><?php echo $slider['title'] ?></td>
                                <td><img src="<?php echo site_url().'/'.$slider['image'] ?>" width="80" height="80" /></td>
                                <td><?php echo $slider['order'] ?></td>
                                <td><?php echo $slider['status'] ?></td>
                                <td>
                                    <a href="<?php echo site_url('admin/sliders/delete/' . $slider['id']) ?>" onclick="return confirm('Are you sure?')"><span class="badge bg-red">delete</span></a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td colspan="5">No record found</td></tr>
                    <?php endif; ?>
                </table>
            </div><!-- /.box-body -->
            <div class="box-footer clearfix">
                <?php echo $pagination ?>
            </div>
        </div><!-- /.box -->
    </div>
</div>