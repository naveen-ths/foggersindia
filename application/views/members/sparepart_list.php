<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<section class="subBanner-section" style="background-image:url(assets/images/banner/1.jpg);">
    <div class="container">
        <h1><?= $page_name; ?></h1>
        <ol class="breadcrumb">
            <li><a href="<?= base_url().'members/dashboard'; ?>">Home</a></li>
            <li class="active"><?= $page_name; ?></li>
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
                <div class="category-bar">
                    <h2>Welcome</h2>
                    <ul>
                        <li><a href="<?= base_url() . 'members/dashboard' ?>">Dashboard</a></li>
                        <li><a href="<?= base_url() . 'members/user-manual' ?>">User Manual</a></li>
                        <li><a href="<?= base_url() . 'members/spare-part-list' ?>">Spare Part List</a></li>
                        <li><a href="<?= base_url() . 'members/catalogue' ?>">Catalogue 2016-2017</a></li>
                        <li><a href="<?= base_url() . 'members/logout' ?>">Logout</a></li>
                    </ul> 
                </div>
            </div>
            <div class="col-sm-9">
                <div class="sparepart-content">
                    <table class="table table-responsive">
                        <thead>
                            <tr>
                                <th>File Name</th>
                                <th>Download</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            if (!empty($spare_part_list)) :
                                foreach ($spare_part_list as $file) :
                                    ?>
                                    <tr>
                                        <td><?= $file['file_name']; ?></td>
                                        <td><a target="_blank" href="<?= base_url() . $file['file_url']; ?>">Download</a></td>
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


