<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<!-- subBanner-section Start-->
<section class="subBanner-section" style="background-image:url(assets/images/banner/1.jpg);">
    <div class="container">
        <h1>Enquiry</h1>
        <ol class="breadcrumb">
            <li><a href="<?= base_url(); ?>">Home</a></li>
            <li class="active">Enquiry</li>
        </ol>
        <div class="clearfix"></div>
    </div>
</section>
<!-- subBanner-section End-->
<!-- main_section start -->
<section class="main_section">
    <div class="container">
        <div class="row">
            <div class="col-sm-3">
                <!-- right-bar php include -->
                <?php $this->load->view('layouts/right_sidebar'); ?>
                <!-- right-bar php include -->	            
            </div>
            <div class="col-sm-9">
                <!-- career-section Start -->
                <div class="career-section">
                    <div class="other-heading">
                        <h3>Enquiry</h3>
                    </div>
                    <div class="career-form">
                        <?php echo $this->session->flashdata('message');?>
                        <?php echo message_box(validation_errors(),'danger'); ?>
                        <form class="form-horizontal" name="enquiry-form" action="<?= base_url() . 'enquiry' ?>" method="POST" >
                            <div class="form-group">
                                <label for="name" class="col-sm-2 control-label">Name(*) :</label>
                                <div class="col-sm-9">
                                    <input class="form-control" id="name" type="text" name="name" value="<?= set_value('name'); ?>" required="" >
                                     <?php echo form_error('name', '<div class="error">', '</div>'); ?>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="col-sm-2 control-label" for="company_name">Company Name :</label>
                                <div class="col-sm-9">
                                    <input class="form-control" type="text" id="company_name" name="company_name" value="<?= set_value('company_name'); ?>" >
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="col-sm-2 control-label" for="email_id">Email ID(*) :</label>
                                <div class="col-sm-9">
                                    <input class="form-control" type="email" id="email_id" name="email_id" value="<?= set_value('email_id'); ?>" required="" >
                                     <?php echo form_error('email_id', '<div class="error">', '</div>'); ?>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="col-sm-2 control-label" for="mobile_no">Mobile No(*) :</label>
                                <div class="col-sm-9">
                                    <input class="form-control" type="text" id="mobile_no" name="contact_no" required="" value="<?= set_value('contact_no'); ?>" >
                                    <?php echo form_error('contact_no', '<div class="error">', '</div>'); ?>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="col-sm-2 control-label" for="address">Address :</label>
                                <div class="col-sm-9">
                                    <input class="form-control" type="text" id="address" name="address" value="<?= set_value('address'); ?>" >
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="col-sm-2 control-label" for="city">City(*) :</label>
                                <div class="col-sm-9">
                                    <input class="form-control" id="city" type="text" name="city" required="" value="<?= set_value('city'); ?>" >
                                    <?php echo form_error('city', '<div class="error">', '</div>'); ?>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="col-sm-2 control-label" for="state">State(*) :</label>
                                <div class="col-sm-9">
                                    <select class="form-control" id="state" name="state">
                                        <option value="">--Select--</option>
                                        <option value="Andaman and Nicobar Islands">Andaman and Nicobar Islands</option>
                                        <option value="Andhra Pradesh">Andhra Pradesh</option>
                                        <option value="Arunachal Pradesh">Arunachal Pradesh</option>
                                        <option value="Assam">Assam</option>
                                        <option value="Bihar">Bihar</option>
                                        <option value="Chandigarh">Chandigarh</option>
                                        <option value="Chhattisgarh">Chhattisgarh</option>
                                        <option value="Dadra and Nagar Haveli">Dadra and Nagar Haveli</option>
                                        <option value="Daman and Diu">Daman and Diu</option>
                                        <option value="Delhi">Delhi</option>
                                        <option value="Goa">Goa</option>
                                        <option value="Gujarat">Gujarat</option>
                                        <option value="Haryana">Haryana</option>
                                        <option value="Himachal Pradesh">Himachal Pradesh</option>
                                        <option value="Jammu and Kashmir">Jammu and Kashmir</option>
                                        <option value="Jharkhand">Jharkhand</option>
                                        <option value="Karnataka">Karnataka</option>
                                        <option value="Kerala">Kerala</option>
                                        <option value="Lakshadweep">Lakshadweep</option>
                                        <option value="Madhya Pradesh">Madhya Pradesh</option>
                                        <option value="Maharashtra">Maharashtra</option>
                                        <option value="Manipur">Manipur</option>
                                        <option value="Meghalaya">Meghalaya</option>
                                        <option value="Mizoram">Mizoram</option>
                                        <option value="Nagaland">Nagaland</option>
                                        <option value="Orissa">Orissa</option>
                                        <option value="Pondicherry">Pondicherry</option>
                                        <option value="Punjab">Punjab</option>
                                        <option value="Rajasthan">Rajasthan</option>
                                        <option value="Sikkim">Sikkim</option>
                                        <option value="Tamil Nadu">Tamil Nadu</option>
                                        <option value="Tripura">Tripura</option>
                                        <option value="Uttaranchal">Uttaranchal</option>
                                        <option value="Uttar Pradesh">Uttar Pradesh</option>
                                        <option value="West Bengal">West Bengal</option>
                                        <option value="Other">Other</option>
                                    </select>
                                    <?php echo form_error('state', '<div class="error">', '</div>'); ?>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="col-sm-2 control-label" for="pincode">Pin Code(*) :</label>
                                <div class="col-sm-9">
                                    <input class="form-control" maxlength="6" id="pincode" type="number" name="pincode" value="<?= set_value('pincode'); ?>" required="" />
                                    <?php echo form_error('pincode', '<div class="error">', '</div>'); ?>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="col-sm-2 control-label" for="inquiry_for">Inquiry for :</label>
                                <div class="col-sm-9">
                                    <input class="form-control" id="inquiry_for" type="text" name="inquiry_for" value="<?= set_value('inquiry_for'); ?>" required="" >
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="col-sm-2 control-label" for="description"> Description  :</label>
                                <div class="col-sm-9">
                                    <textarea class="form-control" id="description" name="description" required="" ><?= set_value('description'); ?></textarea>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="col-sm-2 control-label"></label>
                                <div class="col-sm-9">
                                    <input type="hidden" value="<?= isset($p_id) ? $p_id : ''; ?>" name="product_id" />
                                    <button class="submit_btn" type="submit">Submit</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
                <!-- career-section End -->	            
            </div>
        </div>
    </div>
</section>
<!-- main_section End -->