<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<section class="subBanner-section" style="background-image:url(assets/images/banner/1.jpg);">
    <div class="container">
        <h1>Login</h1>
        <ol class="breadcrumb">
            <li><a href="<?= base_url(); ?>">Home</a></li>
            <li class="active">Orders</li>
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
                        <li><a href="<?= base_url() . 'members/view-orders' ?>">View Orders</a></li>
                        <li><a href="<?= base_url() . 'members/logout' ?>">Logout</a></li>
                    </ul> 
                </div>
            </div>
            <div class="col-sm-9">
                <div class="about-content">
                    <form name="order-form" action="" method="post">
                        <div class="container">
                            <div class="row clearfix">
                                <div class="other-heading"><h3>Add New Orders</h3></div>
                                <div class="column new-order">
                                    <table class="table table-bordered table-hover" id="tab_logic">
                                        <thead>
                                            <tr >
                                                <th class="text-center">#</th>
                                                <th class="text-center">Product</th>
                                                <th class="text-center">Code</th>
                                                <th class="text-center">Price</th>
                                                <th class="text-center">Quantity</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr id='addr0'>
                                                <td>1</td>
                                                <td><input type="text" name='product0'  placeholder="Product" class="form-control"/></td>
                                                <td><input type="text" name='code0' placeholder="Code" class="form-control"/></td>
                                                <td><input type="text" name='price0' placeholder="Price" class="form-control"/></td>
                                                <td><input type="text" name='quantity0' placeholder="Quantity" class="form-control"/></td>
                                            </tr>
                                            <tr id='addr1'></tr>
                                        </tbody>
                                    </table>
                                </div>
                                <a id="add_row" class="btn btn-default pull-left">Add Row</a>
                                <a id="delete_row" class="pull-left btn btn-default">Delete Row</a>
                                <input type="submit" value="Make Order" class="btn btn-primary pull-right" name="submit_order" />
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <!-- product-section End -->
</section>


