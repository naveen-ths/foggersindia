<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<div class="row">
    <div class="col-md-12">
        <div class="box">
            <div class="box-header">
                <h3 class="box-title">Enquiry Forms</h3>
            </div><!-- /.box-header -->
            <div class="box-body">
                <?php echo $this->session->flashdata('message'); ?>
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <tr>
                            <th style="width: 10px">#</th>
                            <th>Name</th>
                            <th>Company Name</th>
                            <th>Email</th>
                            <th>Contact No</th>
                            <th>Address</th>
                            <th>City</th>
                            <th>State</th>
                            <th>Pincode</th>
                            <th>Country</th>
                            <th>Enquiry For</th>
                            <th>Description</th>
                            <th>Submitted At</th>
                            <th style="width: 100px">Action</th>
                        </tr>
                        <?php if (!empty($forms)): ?>
                            <?php
                            $rowCounter = 1;
                            foreach ($forms as $form):
                                ?>
                                <tr>
                                    <td><?php echo $rowCounter; ?></td>
                                    <td><?php echo $form['name'] ?></td>
                                    <td><?php echo $form['company_name'] ?></td>
                                    <td><?php echo $form['email_id'] ?></td>
                                    <td><?php echo $form['contact_no'] ?></td>
                                    <td><?php echo $form['address'] ?></td>
                                    <td><?php echo $form['city'] ?></td>
                                    <td><?php echo $form['state'] ?></td>
                                    <td><?php echo $form['pincode'] ?></td>
                                    <td><?php echo $form['country'] ?></td>
                                    <td><?php echo $form['inquiry_for'] ?></td>
                                    <td><?php echo $form['description'] ?></td>
                                    <td><?php echo $form['created_at'] ?></td>
                                    <td>
                                        <a href="<?php echo site_url('admin/forms/enquiry/delete/' . $form['id']) ?>" onclick="return confirm('Are you sure?')"><span class="badge bg-red">delete</span></a>
                                    </td>
                                </tr>
                                <?php
                                $rowCounter++;
                            endforeach;
                            ?>
                        <?php else: ?>
                            <tr><td colspan="5">No record found</td></tr>
                        <?php endif; ?>
                    </table>
                </div>
            </div><!-- /.box-body -->
            <div class="box-footer clearfix">
                <?php echo $pagination ?>
            </div>
        </div><!-- /.box -->
    </div>
</div>