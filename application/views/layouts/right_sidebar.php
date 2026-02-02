<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<!--category-bar start -->
<div class="category-bar">
   <h2>Categories</h2>
   <ul>
       <?php
        if (!empty($categories)) :
            foreach ($categories as $key => $category) :
                ?>
                <li <?= ($page_name == $category['name'])?'class="active"':''; ?>><a href="<?= base_url(); ?>product-category/<?= $category['slug'] ?>"><?= $category['name'] ?> </a></li>
                <?php
            endforeach;
        endif;
        ?>
   </ul>
</div>
<!-- category-bar End -->
<!-- new-bar Start-->
<div class="news-bar">
   <h2>Latest News</h2>
   <div class="news-bar-slider">
      <ul>
          <?php if(!empty($newsData)) :
              foreach ($newsData as $key => $news) : ?>
                <li>
                    <a href="<?= site_url().'read/'.$news['slug']; ?>" ><?= word_limiter($news['body'],30); ?></a>
                    <span><i class="fa fa-clock-o"></i> <?= date('F ,Y', strtotime($news['published_at'])); ?></span>
                </li>
         <?php endforeach; endif; ?>
      </ul>
   </div>
</div>
<!-- news-bar End