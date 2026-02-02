<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<!-- subBanner-section Start-->
<section class="subBanner-section" style="background-image:url(assets/images/banner/1.jpg);">
    <div class="container">
        <h1>News</h1>
        <ol class="breadcrumb">
            <li><a href="<?= base_url() ?>">Home</a></li>
            <li class="active">News</li>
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
                <!-- news-content Start -->
                <div class="news-content">
                    <div class="other-heading">
                        <h3>Latest News</h3>
                    </div>
                    <?php
                    if (!empty($news)):
                        foreach ($news as $key => $new) {
                            ?>
                            <div class="news-txt">
                                <div class="date">
                                    <?php $date = date('d', strtotime($new['published_at'])); ?>
                                    <?php $month = date('F', strtotime($new['published_at'])); ?>
                                    <?php $year = date('Y', strtotime($new['published_at'])); ?>
                                    <b><?= $date ?></b><span><?= $month ?></span><span><?= $year ?></span>
                                </div>
                                <p><?= $new['body']; ?></p>
                            </div>
                            <?php
                        }
                    endif;
                    ?>
                </div>
                <!-- news-content End -->	            
            </div>

        </div>
</section>
<!-- product-section End -->

</section>
<!-- main_section End -->