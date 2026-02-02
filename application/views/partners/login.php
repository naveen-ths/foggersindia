<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<section class="subBanner-section" style="background-image:url(assets/images/banner/1.jpg);">
    <div class="container">
        <h1>Login</h1>
        <ol class="breadcrumb">
            <li><a href="<?= base_url(); ?>">Home</a></li>
            <li class="active">Partners Login</li>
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
                    <h2>Partners Login </h2>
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
                                <label>User Name</label>
                                <input type="text" class="form-control" id="email" name="name" placeholder="Name" required="" />
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="input-field">
                                <label>Password</label>
                                <input type="password" id="password" name="password" placeholder="Password" required="" />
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


