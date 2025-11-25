<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/classes/Post.php';
require_once __DIR__ . '/includes/classes/Category.php';

$postObj = new Post();
$categoryObj = new Category();

$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$categorySlug = $_GET['category'] ?? null;

// Get posts
if ($categorySlug) {
    $category = $categoryObj->getBySlug($categorySlug);
    if (!$category) {
        header("HTTP/1.0 404 Not Found");
        echo "Category not found";
        exit;
    }
    $posts = $postObj->getPublished($page, POSTS_PER_PAGE, $categorySlug);
    $totalPosts = $postObj->count('published', $categorySlug);
    $pageTitle = $category['name'];
} else {
    $posts = $postObj->getPublished($page, POSTS_PER_PAGE);
    $totalPosts = $postObj->count('published');
    $pageTitle = SITE_NAME;
}

$pagination = getPaginationData($totalPosts, $page, POSTS_PER_PAGE);
$categories = $categoryObj->getAllWithCount();
$recentPosts = $postObj->getRecent(5);

include __DIR__ . '/public/header.php';
?>

<div class="row">
    <div class="col-lg-8">
        <?php if ($categorySlug): ?>
            <div class="mb-4">
                <h2>Category: <?php echo e($category['name']); ?></h2>
                <?php if (!empty($category['description'])): ?>
                    <p class="text-muted"><?php echo e($category['description']); ?></p>
                <?php endif; ?>
            </div>
        <?php endif; ?>
        
        <?php if (empty($posts)): ?>
            <div class="alert alert-info">
                <h4>No posts found</h4>
                <p>There are no published posts yet. Check back later!</p>
            </div>
        <?php else: ?>
            <div class="row">
                <?php foreach ($posts as $post): ?>
                    <div class="col-md-6 mb-4">
                        <div class="card h-100">
                            <?php if ($post['featured_image']): ?>
                                <img src="<?php echo UPLOAD_URL . $post['featured_image']; ?>" 
                                     class="card-img-top" alt="<?php echo e($post['title']); ?>" style="height: 200px; object-fit: cover;">
                            <?php endif; ?>
                            <div class="card-body d-flex flex-column">
                                <h5 class="card-title">
                                    <a href="<?php echo SITE_URL; ?>/post/<?php echo $post['slug']; ?>" class="text-decoration-none text-dark">
                                        <?php echo e($post['title']); ?>
                                    </a>
                                </h5>
                                <p class="card-text text-muted small mb-2">
                                    <i class="bi bi-calendar"></i> <?php echo formatDate($post['published_at'], 'M j, Y'); ?>
                                    <?php if ($post['category_name']): ?>
                                        | <i class="bi bi-folder"></i> 
                                        <a href="<?php echo SITE_URL; ?>?category=<?php echo $post['category_slug']; ?>" class="text-decoration-none">
                                            <?php echo e($post['category_name']); ?>
                                        </a>
                                    <?php endif; ?>
                                    | <i class="bi bi-eye"></i> <?php echo $post['views']; ?> views
                                </p>
                                <p class="card-text">
                                    <?php echo e($post['excerpt'] ?: truncate($post['content'], 150)); ?>
                                </p>
                                <a href="<?php echo SITE_URL; ?>/post/<?php echo $post['slug']; ?>" class="btn btn-primary btn-sm mt-auto">
                                    Read More <i class="bi bi-arrow-right"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            
            <?php if ($pagination['total_pages'] > 1): ?>
                <nav aria-label="Page navigation" class="mt-4">
                    <ul class="pagination justify-content-center">
                        <?php if ($pagination['current_page'] > 1): ?>
                            <li class="page-item">
                                <a class="page-link" href="?page=<?php echo $pagination['current_page'] - 1; ?><?php echo $categorySlug ? '&category=' . $categorySlug : ''; ?>">Previous</a>
                            </li>
                        <?php endif; ?>
                        
                        <?php for ($i = 1; $i <= $pagination['total_pages']; $i++): ?>
                            <li class="page-item <?php echo $i === $pagination['current_page'] ? 'active' : ''; ?>">
                                <a class="page-link" href="?page=<?php echo $i; ?><?php echo $categorySlug ? '&category=' . $categorySlug : ''; ?>">
                                    <?php echo $i; ?>
                                </a>
                            </li>
                        <?php endfor; ?>
                        
                        <?php if ($pagination['current_page'] < $pagination['total_pages']): ?>
                            <li class="page-item">
                                <a class="page-link" href="?page=<?php echo $pagination['current_page'] + 1; ?><?php echo $categorySlug ? '&category=' . $categorySlug : ''; ?>">Next</a>
                            </li>
                        <?php endif; ?>
                    </ul>
                </nav>
            <?php endif; ?>
        <?php endif; ?>
    </div>
    
    <div class="col-lg-4">
        <?php include __DIR__ . '/public/sidebar.php'; ?>
    </div>
</div>

<?php include __DIR__ . '/public/footer.php'; ?>
