<div class="panel panel-default"><!-- Post -->
    <?php if (!empty($post['featured_image'])): ?>
        <div class="panel-img">
            <img src="<?php echo BASE_URI . $post['featured_image']; ?>" alt="" class="img-responsive">
        </div>
    <?php endif; ?>
    <div class="panel-body content">
        <h1><?php echo $post['title']; ?></h1>
        <p>Posted at: <?php echo date('F j, Y', strtotime($post['published_at'])); ?></p>
        <?php echo $post['body']; ?>
    </div>
</div>