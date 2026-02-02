<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<section class="subBanner-section" style="background-image:url(assets/images/banner/1.jpg);">
    <div class="container">
        <h1>Login</h1>
        <ol class="breadcrumb">
            <li><a href="<?= base_url(); ?>">Home</a></li>
            <li class="active">Login</li>
        </ol>
        <div class="clearfix"></div>
    </div>
</section>
<!-- subBanner-section End-->
<!-- main_section start -->
<section class="main_section">
    <div class="container">
        <div class="row">
            <div class="col-sm-4"></div>
            <div class="col-sm-5">
                <!-- login-form Start -->
                <div class="login-form">
                    <h2>Dashboard </h2>
                    <?php if (validation_errors()) : ?>
                        <div class="alert alert-danger" role="alert">
                            <?= validation_errors() ?>
                        </div>
                    <?php endif; ?>
                    <?php if (isset($error)) : ?>
                        <div class="alert alert-danger" role="alert">
                            <?= $error ?>
                        </div>
                    <?php endif; ?>
                    <?= form_open() ?>
                        <div class="form-group">
                            <div class="input-field">
                                <label>Product</label>
                                <input type="text" class="form-control" id="product" name="product" placeholder="Product Title" required="" />
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="input-field">
                                <label>Code</label>
                                <input type="text" id="code" name="code" placeholder="Code" required="" />
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="input-field">
                                <label>Price</label>
                                <input type="text" id="price" name="price" placeholder="Code" required="" />
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="input-field">
                                <label>Quantity</label>
                                <input type="text" id="quantity" name="quantity" placeholder="Quantity" required="" />
                            </div>
                        </div>
                        <div class="secure-login">
                            <input type="submit" value="submit" name="button" id="button" class="submit_btn"> 
                        </div>
                    </form>
                </div>
                <!-- login-form Start -->
            </div>
        </div>
        <div class="col-sm-3"></div>
    </div>
    <!-- product-section End -->
</section>


