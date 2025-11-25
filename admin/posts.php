<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/functions.php';
$pageTitle = 'Posts';
require_once __DIR__ . '/header.php';
require_once __DIR__ . '/../includes/classes/Post.php';

$post = new Post();
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$posts = $post->getAll($page, ADMIN_POSTS_PER_PAGE);
$totalPosts = $post->count();
$pagination = getPaginationData($totalPosts, $page, ADMIN_POSTS_PER_PAGE);
?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">All Posts</h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <a href="<?php echo ADMIN_URL; ?>/post-edit.php" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> New Post
        </a>
    </div>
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

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Title</th>
                        <th>Category</th>
                        <th>Author</th>
                        <th>Status</th>
                        <th>Views</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($posts)): ?>
                        <tr>
                            <td colspan="8" class="text-center py-4">
                                <p class="text-muted">No posts found. Create your first post!</p>
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($posts as $p): ?>
                            <tr>
                                <td><?php echo $p['id']; ?></td>
                                <td>
                                    <strong><?php echo e($p['title']); ?></strong>
                                    <?php if ($p['featured_image']): ?>
                                        <i class="bi bi-image text-muted"></i>
                                    <?php endif; ?>
                                </td>
                                <td><?php echo e($p['category_name'] ?? 'Uncategorized'); ?></td>
                                <td><?php echo e($p['author_name']); ?></td>
                                <td>
                                    <span class="badge bg-<?php echo $p['status'] === 'published' ? 'success' : 'warning'; ?>">
                                        <?php echo ucfirst($p['status']); ?>
                                    </span>
                                </td>
                                <td><?php echo $p['views']; ?></td>
                                <td><?php echo formatDate($p['created_at'], 'M j, Y'); ?></td>
                                <td>
                                    <div class="btn-group btn-group-sm">
                                        <?php if ($p['status'] === 'published'): ?>
                                            <a href="<?php echo SITE_URL; ?>/post/<?php echo $p['slug']; ?>" 
                                               class="btn btn-outline-secondary" target="_blank" title="View">
                                                <i class="bi bi-eye"></i>
                                            </a>
                                        <?php endif; ?>
                                        <a href="<?php echo ADMIN_URL; ?>/post-edit.php?id=<?php echo $p['id']; ?>" 
                                           class="btn btn-outline-primary" title="Edit">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <a href="<?php echo ADMIN_URL; ?>/post-delete.php?id=<?php echo $p['id']; ?>" 
                                           class="btn btn-outline-danger" 
                                           onclick="return confirm('Are you sure you want to delete this post?')" title="Delete">
                                            <i class="bi bi-trash"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        
        <?php if ($pagination['total_pages'] > 1): ?>
            <nav>
                <ul class="pagination justify-content-center">
                    <?php for ($i = 1; $i <= $pagination['total_pages']; $i++): ?>
                        <li class="page-item <?php echo $i === $pagination['current_page'] ? 'active' : ''; ?>">
                            <a class="page-link" href="?page=<?php echo $i; ?>"><?php echo $i; ?></a>
                        </li>
                    <?php endfor; ?>
                </ul>
            </nav>
        <?php endif; ?>
    </div>
</div>

<?php require_once __DIR__ . '/footer.php'; ?>
