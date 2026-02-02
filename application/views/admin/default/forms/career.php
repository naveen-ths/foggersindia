<div class="row">
    <div class="col-md-12">
        <div class="box">
            <div class="box-header">
                <h3 class="box-title">Career Forms</h3>
            </div><!-- /.box-header -->
            <div class="box-body">
                <?php echo $this->session->flashdata('message'); ?>
                <table class="table table-bordered">
                    <tr>
                        <th style="width: 10px">#</th>
                        <th>Name</th>
                        <th>Contact No</th>
                        <th>Email</th>
                        <th>Designation</th>
                        <th>Experience</th>
                        <th>Salary</th>
                        <th>Location</th>
                        <th>Cv Url</th>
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
                                <td><?php echo $form['contact_no'] ?></td>
                                <td><?php echo $form['email_id'] ?></td>
                                <td><?php echo $form['designation'] ?></td>
                                <td><?php echo $form['experience'] ?></td>
                                <td><?php echo $form['salary'] ?></td>
                                <td><?php echo $form['location'] ?></td>
                                <td><a target="_blank" href="<?php echo site_url().$form['cv_url'] ?>">Download</a></td>
                                <td><?php echo $form['created_at'] ?></td>
                                <td>
                                    <a href="<?php echo site_url('admin/forms/career/delete/' . $form['id']) ?>" onclick="return confirm('Are you sure?')"><span class="badge bg-red">delete</span></a>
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
            </div><!-- /.box-body -->
            <div class="box-footer clearfix">
                <?php echo $pagination ?>
            </div>
        </div><!-- /.box -->
    </div>
</div>