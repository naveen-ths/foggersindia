<div class="row">
    <div class="col-md-12">
        <div class="box">
            <div class="box-header">
                <h3 class="box-title">Orders</h3>
            </div><!-- /.box-header -->
            <div class="box-body">
                <?php echo $this->session->flashdata('message'); ?>
                <table class="table table-bordered">
                    <tr>
                        <th style="width: 10px">#</th>
                        <th>User Name</th>
                        <th>Product Title</th>
                        <th>Product Code</th>
                        <th>Product Price</th>
                        <th>Product Quantity</th>
                        <th>Order At</th>
                        <th style="width: 100px">Action</th>
                    </tr>
                    <?php if (!empty($orders)): ?>
                        <?php $rowCounter = 1; foreach ($orders as $order): ?>
                            <tr>
                                <td><?php echo $rowCounter; ?></td>
                                <td><?php echo $order['product_title'] ?></td>
                                <td><?php echo $order['code'] ?></td>
                                <td><?php echo $order['price'] ?></td>
                                <td><?php echo $order['quantity'] ?></td>
                                <td><?php echo $order['created_at'] ?></td>
                                <td>
                                    <a href="<?php echo site_url('admin/orders/edit/' . $order['id']) ?>"><span class="badge bg-green">edit</span></a>
                                    <a href="<?php echo site_url('admin/orders/delete/' . $order['id']) ?>" onclick="return confirm('Are you sure?')"><span class="badge bg-red">delete</span></a>
                                </td>
                            </tr>
                        <?php $rowCounter++; endforeach; ?>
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