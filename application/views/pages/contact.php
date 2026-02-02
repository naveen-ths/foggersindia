<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<!-- subBanner-section Start-->
<section class="subBanner-section" style="background-image:url(assets/images/banner/1.jpg);">
    <div class="container">
        <h1>Contact Us</h1>
        <ol class="breadcrumb">
            <li><a href="<?= base_url() ?>">Home</a></li>
            <li class="active">Contact Us</li>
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
                <!-- contact-section start -->
                <div class="contact-section">
                    <?php
                    if (!empty($content)):
                        echo $content['body'];
                    endif;
                    ?>
                    <br/>
                </div>
                <!-- contact-section start -->	            
            </div>
        </div>
</section>
<!-- main_section End -->