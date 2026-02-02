<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<!-- subBanner-section Start-->
<section class="subBanner-section" style="background-image:url(assets/images/banner/1.jpg);">
    <div class="container">
        <h1>Career</h1>
        <ol class="breadcrumb">
            <li><a href="<?= base_url() ?>">Home</a></li>
            <li class="active">Career</li>
        </ol>
        <div class="clearfix"></div>
    </div>
</section>
 <!--subBanner-section End-->
 <!--main_section start--> 
<section class="main_section">
    <div class="container">
        <div class="row">
            <div class="col-sm-9">
                <!-- career-section start -->
                <div class="career-section">
                    <div class="other-heading">
                        <h3>Career</h3>
                    </div>
                    <div class="career-form">
                        <?php echo $this->session->flashdata('message');?>
                        <?php echo message_box(validation_errors(),'danger'); ?>
                        <form name="career-form" action="<?= base_url() . '/career' ?>" method="POST" enctype="multipart/form-data">
                            <div class="form-group">
                                <label class="col-sm-3 control-label" for="name">Name :</label>
                                <div class="col-sm-8">
                                    <input type="text" name="name" id="name" class="form-control" maxlength="255" value="<?= set_value('name'); ?>" required="" >
                                    <?php echo form_error('name', '<div class="error">', '</div>'); ?>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="col-sm-3 control-label" for="contact_no">Contact No :</label>
                                <div class="col-sm-8">
                                    <input type="text" name="contact_no" class="form-control" maxlength="16" value="<?= set_value('contact_no'); ?>" required="" >
                                    <?php echo form_error('contact_no', '<div class="error">', '</div>'); ?>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="col-sm-3 control-label" for="emailId">Email ID :</label>
                                <div class="col-sm-8">
                                    <input type="email" name="emailId" class="form-control" maxlength="255" value="<?= set_value('emailId'); ?>" required="" >
                                    <?php echo form_error('emailId', '<div class="error">', '</div>'); ?>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="col-sm-3 control-label">Applied for (Position) :</label>
                                <div class="col-sm-8">
                                    <input type="text" name="designation" class="form-control" maxlength="255" value="<?= set_value('designation'); ?>" required="" >
                                    <?php echo form_error('designation', '<div class="error">', '</div>'); ?>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="col-sm-3 control-label">Experience :</label>
                                <div class="col-sm-8">
                                    <input type="text" name="experience" class="form-control" maxlength="8" value="<?= set_value('experience'); ?>" required="" >
                                    <?php echo form_error('experience', '<div class="error">', '</div>'); ?>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="col-sm-3 control-label">Current Salary :</label>
                                <div class="col-sm-8">
                                    <input type="text" name="salary" class="form-control" maxlength="128" value="<?= set_value('salary'); ?>" required="" >
                                    <?php echo form_error('salary', '<div class="error">', '</div>'); ?>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="col-sm-3 control-label">Current Location :</label>
                                <div class="col-sm-8">
                                    <input type="text" name="location" class="form-control" maxlength="128" value="<?= set_value('location'); ?>" required="" >
                                    <?php echo form_error('location', '<div class="error">', '</div>'); ?>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="col-sm-3 control-label">Attachment of CV :</label>
                                <div class="col-sm-8">
                                    <input type="file" accept="application/pdf,application/msword,
  application/vnd.openxmlformats-officedocument.wordprocessingml.document" name="cv" value="<?= set_value('cv'); ?>">
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="col-sm-2 control-label"></label>
                                <div class="col-sm-9">
                                    <button class="submit_btn" name="submit" type="submit">Submit</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
                <!-- career-section End -->            
            </div>
        </div>
</section>
<!-- main_section End -->