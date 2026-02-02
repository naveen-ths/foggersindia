<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<!-- sidebar: style can be found in sidebar.less -->
<section class="sidebar">
    <!-- Sidebar user panel -->
    <div class="user-panel">
        <div class="pull-left image">
            <img src="<?php echo $base_assets_url; ?>img/avatar3.png" class="img-circle" alt="User Image" />
        </div>
        <div class="pull-left info">
            <p>Hello, <?php echo $current_user['first_name'] ?></p>

            <a href="#"><i class="fa fa-circle text-success"></i> Online</a>
        </div>
    </div>
    <!-- search form -->
    <!-- <form action="#" method="get" class="sidebar-form">
        <div class="input-group">
            <input type="text" name="q" class="form-control" placeholder="Search..."/>
            <span class="input-group-btn">
                <button type='submit' name='seach' id='search-btn' class="btn btn-flat"><i class="fa fa-search"></i></button>
            </span>
        </div>
    </form> -->
    <!-- /.search form -->
    <!-- sidebar menu: : style can be found in sidebar.less -->
    <ul class="sidebar-menu">
        <li class="active">
            <a href="<?php echo site_url('admin') ?>">
                <i class="fa fa-dashboard"></i> <span>Dashboard</span>
            </a>
        </li>
<!--        <li class="<?php echo ($parent_menu == 'adminslider') ? 'active' : '' ?>">
            <a href="<?php echo site_url('admin/sliders') ?>">
                <i class="fa fa-list"></i> <span>Slider</span>
            </a>
        </li>-->
        <li class="treeview <?php echo ($parent_menu == 'post') ? 'active' : '' ?>">
            <a href="#">
                <i class="fa fa-edit"></i> <span>Posts</span>
                <i class="fa fa-angle-left pull-right"></i>
            </a>
            <ul class="treeview-menu" <?php echo ($parent_menu == 'post') ? 'style="display:block"' : 'style="display:none"' ?>>
                <li><a href="<?php echo site_url('admin/posts/add') ?>"><i class="fa fa-angle-double-right"></i> New Post</a></li>
                <li><a href="<?php echo site_url('admin/posts/') ?>"><i class="fa fa-angle-double-right"></i> All Posts</a></li>
                <?php if (in_array('admin', $current_groups)): ?>
                    <li><a href="<?php echo site_url('admin/categories') ?>"><i class="fa fa-angle-double-right"></i> Categories</a></li>
                <?php endif; ?>
            </ul>
        </li>
        <li class="treeview <?php echo ($parent_menu == 'product') ? 'active' : '' ?>">
            <a href="#">
                <i class="fa fa-edit"></i> <span>Products</span>
                <i class="fa fa-angle-left pull-right"></i>
            </a>
            <ul class="treeview-menu" <?php echo ($parent_menu == 'product') ? 'style="display:block"' : 'style="display:none"' ?>>
                <li><a href="<?php echo site_url('admin/products/add') ?>"><i class="fa fa-angle-double-right"></i> New Product</a></li>
                <li><a href="<?php echo site_url('admin/products/') ?>"><i class="fa fa-angle-double-right"></i> All Product</a></li>
                <?php if (in_array('admin', $current_groups)): ?>
                    <li><a href="<?php echo site_url('admin/product-category') ?>"><i class="fa fa-angle-double-right"></i> Product Categories</a></li>
                <?php endif; ?>
            </ul>
        </li>
        <?php if (in_array('admin', $current_groups)): ?>
            <li class="<?php echo ($parent_menu == 'pages') ? 'active' : '' ?>">
                <a href="<?php echo site_url('admin/pages') ?>">
                    <i class="fa fa-file"></i> <span>Static Page</span>
                </a>
            </li>
            <li class="<?php echo ($parent_menu == 'locations') ? 'active' : '' ?>">
                <a href="<?php echo site_url('admin/locations') ?>">
                    <i class="fa fa-file"></i> <span>Locations</span>
                </a>
            </li>
<!--            <li class="<?php echo ($parent_menu == 'orders') ? 'active' : '' ?>">
                <a href="<?php echo site_url('admin/orders') ?>">
                    <i class="fa fa-file"></i> <span>Orders</span>
                </a>
            </li>-->
            <li x class="treeview <?php echo ($parent_menu == 'forms') ? 'active' : '' ?>">
                <a href="#">
                    <i class="fa fa-edit"></i> <span>Forms</span>
                    <i class="fa fa-angle-left pull-right"></i>
                </a>
                <ul class="treeview-menu" <?php echo ($parent_menu == 'forms') ? 'style="display:block"' : 'style="display:none"' ?>>
                    <li><a href="<?php echo site_url('admin/forms/career') ?>"><i class="fa fa-angle-double-right"></i> Career</a></li>
                    <li><a href="<?php echo site_url('admin/forms/enquiry') ?>"><i class="fa fa-angle-double-right"></i> Enquiry</a></li>
                </ul>
            </li>
            <li class="<?php echo ($parent_menu == 'member-files') ? 'active' : '' ?>">
                <a href="<?php echo site_url('admin/member-files') ?>">
                    <i class="fa fa-file"></i> <span>Member Files</span>
                </a>
            </li>
            <li class="<?php echo ($parent_menu == 'file-manager') ? 'active' : '' ?>">
                <a href="<?php echo site_url('admin/file-manager') ?>">
                    <i class="fa fa-file"></i> <span>Channel Files</span>
                </a>
            </li>
            <li class="treeview <?php echo ($parent_menu == 'user') ? 'active' : '' ?>">
                <a href="#">
                    <i class="fa fa-users"></i> <span>Users</span>
                    <i class="fa fa-angle-left pull-right"></i>
                </a>
                <ul class="treeview-menu" <?php echo ($parent_menu == 'user') ? 'style="display:block"' : 'style="display:none"' ?>>
                    <li><a href="<?php echo site_url('admin/users/') ?>"><i class="fa fa-angle-double-right"></i> All Users</a></li>
                    <li><a href="<?php echo site_url('admin/groups') ?>"><i class="fa fa-angle-double-right"></i> Groups</a></li>
                </ul>
            </li>
            <li class="<?php echo ($parent_menu == 'settings') ? 'active' : '' ?>">
                <a href="<?php echo site_url('admin/settings') ?>">
                    <i class="fa fa-gear"></i> <span>General Setting</span>
                </a>
            </li>
        <?php endif; ?>
    </ul>
</section>
<!-- /.sidebar -->