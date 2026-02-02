<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<!-- subBanner-section Start-->
<section class="subBanner-section" style="background-image:url(<?= base_url(); ?>assets/images/banner/1.jpg);">
    <div class="container">
        <h1><?= $page_name; ?></h1>
        <ol class="breadcrumb">
            <li><a href="<?= base_url(); ?>">Home</a></li>
            <li class="active">Products</li>
        </ol>
        <div class="clearfix"></div>
    </div>
</section>
<!-- subBanner-section End-->
<!-- main_section start -->
<section class="main_section">
    <!-- product-section start -->
    <section class="product-section">
        <div class="container">
            <div class="row">
                <div class="col-sm-3">
                    <!-- right-bar php include -->
                    <?php $this->load->view('layouts/right_sidebar'); ?>
                    <!-- right-bar php include -->	            
                </div>
                <div class="col-sm-9">
                    <div class="product-section">
                        <?php
                        if (!empty($productData)) :
                            foreach ($productData as $p) :
                                ?>
                                <div class="col-sm-6 col-md-4">
                                    <!-- product-content start -->
                                    <div class="product-content">
                                        <div class="product-thumb">
                                            <a href="<?= site_url() .'product/'. $p['slug']; ?>">
                                            <?php if(!empty($p['featured_image'])) : ?>
                                                <img width="250px" height="300px" src="<?= site_url().$p['featured_image']; ?>" alt="products">
                                            <?php else: ?>
                                                <img width="250px" height="300px" src="<?= site_url().'assets/images/demo-image.png'; ?>" alt="products">
                                            <?php endif; ?>
                                            </a>
                                            <div class="overlay">
                                                <a class="share-icon" href="<?= site_url() .'product/'. $p['slug']; ?>"><i class="fa fa-link"></i></a>                 
                                            </div>
                                        </div>
                                        <div class="product-text">
                                            <h3><a href="<?= site_url() .'product/'. $p['slug']; ?>"><?= $p['title']; ?></a></h3>
                                        </div>
                                    </div>
                                    <!-- product-content End -->
                                </div>
                                <?php
                            endforeach;
                        endif;
                        ?>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- product-section End -->
</section>
<!-- main_section End -->