<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/classes/Post.php';
require_once __DIR__ . '/../includes/classes/Category.php';

// Get slug from URL
$slug = $_GET['slug'] ?? '';

if (empty($slug)) {
    header("HTTP/1.0 404 Not Found");
    echo "Post not found";
    exit;
}

$postObj = new Post();
$post = $postObj->getBySlug($slug);

if (!$post) {
    header("HTTP/1.0 404 Not Found");
    echo "Post not found";
    exit;
}

// Increment views
$postObj->incrementViews($post['id']);

// Get tags for this post
$tags = $postObj->getTags($post['id']);

$pageTitle = $post['title'] . ' - ' . SITE_NAME;
$categoryObj = new Category();
$categories = $categoryObj->getAllWithCount();
$recentPosts = $postObj->getRecent(5);

include __DIR__ . '/../public/header.php';
?>

<div class="row">
    <div class="col-lg-8">
        <article class="card mb-4">
            <?php if ($post['featured_image']): ?>
                <img src="<?php echo UPLOAD_URL . $post['featured_image']; ?>" 
                     class="card-img-top" alt="<?php echo e($post['title']); ?>">
            <?php endif; ?>
            
            <div class="card-body">
                <h1 class="card-title"><?php echo e($post['title']); ?></h1>
                
                <div class="text-muted mb-4">
                    <i class="bi bi-person"></i> By <?php echo e($post['author_name']); ?>
                    | <i class="bi bi-calendar"></i> <?php echo formatDate($post['published_at'], 'F j, Y'); ?>
                    <?php if ($post['category_name']): ?>
                        | <i class="bi bi-folder"></i> 
                        <a href="<?php echo SITE_URL; ?>?category=<?php echo $post['category_slug']; ?>" class="text-decoration-none">
                            <?php echo e($post['category_name']); ?>
                        </a>
                    <?php endif; ?>
                    | <i class="bi bi-eye"></i> <?php echo $post['views']; ?> views
                </div>
                
                <?php if (!empty($post['excerpt'])): ?>
                    <div class="alert alert-info">
                        <strong><?php echo e($post['excerpt']); ?></strong>
                    </div>
                <?php endif; ?>
                
                <div class="post-content">
                    <?php echo $post['content']; ?>
                </div>
                
                <?php if (!empty($tags)): ?>
                    <div class="mt-4">
                        <h5>Tags:</h5>
                        <?php foreach ($tags as $tag): ?>
                            <a href="#" class="badge bg-secondary text-decoration-none me-1">
                                <?php echo e($tag['name']); ?>
                            </a>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </article>
        
        <div class="mb-4">
            <a href="<?php echo SITE_URL; ?>" class="btn btn-outline-primary">
                <i class="bi bi-arrow-left"></i> Back to Blog
            </a>
        </div>
    </div>
    
    <div class="col-lg-4">
        <?php include __DIR__ . '/../public/sidebar.php'; ?>
    </div>
</div>

<?php include __DIR__ . '/../public/footer.php'; ?>
