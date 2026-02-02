<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<!-- subBanner-section Start-->
<section class="subBanner-section" style="background-image:url(<?= base_url(); ?>assets/images/banner/1.jpg);">
    <div class="container">
        <h1><?= $product['title']; ?></h1>
        <ol class="breadcrumb">
            <li><a href="<?= base_url() ?>">Home</a></li>
            <li><a href="<?= base_url().'product-category/'.$product['pc_slug'] ?>"><?= $product['name']; ?></a></li>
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
                    <div class="product-details">
                        <div class="col-sm-12">
                            <div class="product-tab-link text-right">
                                <?php if(!empty($product['file_link'])){
                                    $file_link = base_url() .$product['file_link'];
                                }else{
                                    $file_link = '#';
                                } ?>
                                <a href="<?= $file_link; ?>" target="_blank"><i class="fa fa-file-pdf-o"></i> Download Leaflet </a>
                                <a class="youtube cboxElement" href="<?= $product['video_link']; ?>"><i class="fa fa-youtube"></i> Watch Live Video</a>
                                <?php if(!empty($product['photo_sparepart_link'])){
                                    $photo_sparepart_link = base_url() .$product['photo_sparepart_link'];
                                }else{
                                    $photo_sparepart_link = '#';
                                } ?>
                                <a target="_blank" href="<?= $photo_sparepart_link; ?>"><i class="fa fa-image"></i> Photo/Spare Part</a>
                                <a href="<?= site_url() . 'product/enquiry/' . $product['id']; ?>"><i class="fa fa-envelope-open-o"></i> Enquiry Now </a>
                            </div>
                        </div>
                        <div class="col-sm-6 col-md-6">
                            <!-- product-content start -->
                            <div class="product-content">
                                <div class="product-thumb">
                                    <?php if(!empty($product['featured_image'])) : ?>
                                        <a class="group1 cboxElement" href="<?= base_url() . $product['featured_image']; ?>">
                                            <img class="img-responsive" src="<?= base_url().$product['featured_image']; ?>" alt="<?= $product['title'] ?>">
                                        </a>
                                        <div class="overlay">
                                            <a class="group1 share-icon cboxElement" href="<?= base_url() . $product['featured_image']; ?>"><i class="fa fa-search-plus"></i></a>
                                        </div>
                                    <?php else: ?>
                                        <img class="img-responsive" src="<?= base_url().'assets/images/demo-image.png'; ?>" alt="<?= $product['title'] ?>">
                                        <div class="overlay">
                                            <a class="group1 share-icon cboxElement" href="<?= base_url().'assets/images/demo-image.png'; ?>"><i class="fa fa-search-plus"></i></a>
                                        </div>
                                    <?php endif; ?>
                                </div>
                                <div class="Enlarge-text">
                                    <h3>click To Enlarge</h3>
                                </div>
                            </div>
                            <!-- product-content End -->
                        </div>
                        <div class="col-sm-6 col-md-6">
                            <div class="product-details-content">
                                <h2><?= $product['title']; ?></h2>
                                <?= $product['body']; ?>
                            </div>
                        </div>
                        <div class="col-sm-12">
                            <div class="spare-parts">
                               <h2>Photos</h2>
                               <div class="row">
                                   <?php 
                                   if(!empty($product_thumbs)) :
                                       foreach ($product_thumbs as $key => $thumb) :
                                       ?>
                                        <div class="col-sm-6 col-md-3">
                                          <!-- product-content start -->
                                          <div class="product-content">
                                             <div class="product-thumb">
                                                <img src="<?= base_url(); ?>assets/product_images/<?= $thumb['image_name']; ?>" alt="products">
                                                <div class="overlay">
                                                   <a class="share-icon group1 cboxElement" href="<?= base_url(); ?>assets/product_images/<?= $thumb['image_name']; ?>"><i class="fa fa-search-plus"></i></a>                 
                                                </div>
                                             </div>
                                             <div class="product-text">
                                                <h3><?= $product['title']; ?></h3>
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
                </div>
            </div>
    </section>
    <!-- product-section End -->
</section>
<!-- main_section End -->
