<div class="card mb-4">
    <div class="card-header bg-primary text-white">
        <h5 class="mb-0"><i class="bi bi-folder"></i> Categories</h5>
    </div>
    <div class="list-group list-group-flush">
        <?php if (empty($categories)): ?>
            <div class="list-group-item">No categories yet</div>
        <?php else: ?>
            <?php foreach ($categories as $cat): ?>
                <a href="<?php echo SITE_URL; ?>?category=<?php echo $cat['slug']; ?>" 
                   class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                    <?php echo e($cat['name']); ?>
                    <span class="badge bg-primary rounded-pill"><?php echo $cat['post_count']; ?></span>
                </a>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>

<div class="card mb-4">
    <div class="card-header bg-primary text-white">
        <h5 class="mb-0"><i class="bi bi-clock-history"></i> Recent Posts</h5>
    </div>
    <div class="list-group list-group-flush">
        <?php if (empty($recentPosts)): ?>
            <div class="list-group-item">No posts yet</div>
        <?php else: ?>
            <?php foreach ($recentPosts as $recent): ?>
                <a href="<?php echo SITE_URL; ?>/post/<?php echo $recent['slug']; ?>" 
                   class="list-group-item list-group-item-action">
                    <?php echo e($recent['title']); ?>
                    <br>
                    <small class="text-muted"><?php echo formatDate($recent['published_at'], 'M j, Y'); ?></small>
                </a>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>
