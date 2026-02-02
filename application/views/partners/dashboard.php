<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<section class="subBanner-section" style="background-image:url(assets/images/banner/1.jpg);">
    <div class="container">
        <h1>Dashboard</h1>
        <ol class="breadcrumb">
            <li><a href="<?= base_url(); ?>">Home</a></li>
            <li class="active">Dashboard</li>
        </ol>
        <div class="clearfix"></div>
    </div>
</section>
<!-- subBanner-section End-->
<!-- main_section start -->
<section class="main_section">
    <div class="container">
        <div class="row">
            <div class="col-sm-12">
                <div class="about-content">
                    <div class="other-heading"><h3>Files Manager</h3></div>
                    <table class="table table-responsive">
                        <thead>
                            <tr>
                                <th>File Name</th>
                                <th>Download</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            if (!empty($files)) :
                                foreach ($files as $file) :
                                ?>
                                <tr>
                                    <td><?= $file['file_name']; ?></td>
                                    <td><a target="_blank" href="<?= base_url().$file['file_url']; ?>">Download</a></td>
                                </tr>
                                <?php
                                endforeach;
                            endif;
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <!-- product-section End -->
</section>


