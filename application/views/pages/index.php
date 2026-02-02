<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<!-- subBanner-section Start-->
<section class="subBanner-section" style="background-image:url(assets/images/banner/1.jpg);">
    <div class="container">
        <h1><?= $content['title'] ?></h1>
        <ol class="breadcrumb">
            <li><a href="<?= base_url(); ?>">Home</a></li>
            <li class="active"><?= $content['title'] ?></li>
        </ol>
        <div class="clearfix"></div>
    </div>
</section>
<!-- subBanner-section End-->

<!-- main_section start -->
<section class="main_section">
    <!-- product-section start -->
    <section class="about-section">
        <div class="container">
            <div class="row">

                <div class="col-sm-3">
                    <!-- right-bar php include -->
                    <?php $this->load->view('layouts/right_sidebar'); ?>
                    <!-- right-bar php include -->	            
                </div>

                <div class="col-sm-9">
                    <div class="about-content">
                        <?php
                        if (!empty($content)):
                            echo $content['body'];
                        endif;
                        ?>
                    </div>
                    <!-- product-content End -->	            
                </div>

            </div>
    </section>
    <!-- product-section End -->
</section>
<!-- main_section End -->