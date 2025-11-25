<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/functions.php';
$pageTitle = 'Dashboard';
require_once __DIR__ . '/header.php';
require_once __DIR__ . '/../includes/classes/Post.php';
require_once __DIR__ . '/../includes/classes/Category.php';

$post = new Post();
$category = new Category();

// Get statistics
$totalPosts = $post->count();
$publishedPosts = $post->count('published');
$draftPosts = $post->count('draft');
$totalCategories = count($category->getAll());

// Get recent posts
$recentPosts = $post->getAll(1, 5);
?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Dashboard</h1>
</div>

<?php
$flash = getFlashMessage();
if ($flash):
?>
    <div class="alert alert-<?php echo e($flash['type']); ?> alert-dismissible fade show">
        <?php echo e($flash['message']); ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<div class="row mb-4">
    <div class="col-md-3">
        <div class="card text-white bg-primary mb-3">
            <div class="card-body">
                <h5 class="card-title">Total Posts</h5>
                <p class="card-text display-4"><?php echo $totalPosts; ?></p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white bg-success mb-3">
            <div class="card-body">
                <h5 class="card-title">Published</h5>
                <p class="card-text display-4"><?php echo $publishedPosts; ?></p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white bg-warning mb-3">
            <div class="card-body">
                <h5 class="card-title">Drafts</h5>
                <p class="card-text display-4"><?php echo $draftPosts; ?></p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white bg-info mb-3">
            <div class="card-body">
                <h5 class="card-title">Categories</h5>
                <p class="card-text display-4"><?php echo $totalCategories; ?></p>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Recent Posts</h5>
                <a href="<?php echo ADMIN_URL; ?>/post-edit.php" class="btn btn-sm btn-primary">
                    <i class="bi bi-plus-circle"></i> New Post
                </a>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Title</th>
                                <th>Category</th>
                                <th>Status</th>
                                <th>Views</th>
                                <th>Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($recentPosts)): ?>
                                <tr>
                                    <td colspan="6" class="text-center">No posts yet. Create your first post!</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($recentPosts as $p): ?>
                                    <tr>
                                        <td><?php echo e($p['title']); ?></td>
                                        <td><?php echo e($p['category_name'] ?? 'Uncategorized'); ?></td>
                                        <td>
                                            <span class="badge bg-<?php echo $p['status'] === 'published' ? 'success' : 'warning'; ?>">
                                                <?php echo ucfirst($p['status']); ?>
                                            </span>
                                        </td>
                                        <td><?php echo $p['views']; ?></td>
                                        <td><?php echo formatDate($p['created_at'], 'M j, Y'); ?></td>
                                        <td>
                                            <a href="<?php echo ADMIN_URL; ?>/post-edit.php?id=<?php echo $p['id']; ?>" class="btn btn-sm btn-outline-primary">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/footer.php'; ?>
