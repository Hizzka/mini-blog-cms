<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/functions.php';
$pageTitle = 'Categories';
require_once __DIR__ . '/header.php';
require_once __DIR__ . '/../includes/classes/Category.php';

$categoryObj = new Category();
$categories = $categoryObj->getAllWithCount();
$errors = [];

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    
    if ($action === 'create') {
        $name = sanitize($_POST['name'] ?? '');
        $slug = createSlug($_POST['slug'] ?? $name);
        $description = sanitize($_POST['description'] ?? '');
        
        if (empty($name)) {
            $errors[] = 'Category name is required';
        } elseif ($categoryObj->slugExists($slug)) {
            $errors[] = 'A category with this slug already exists';
        } else {
            if ($categoryObj->create($name, $slug, $description)) {
                setFlashMessage('success', 'Category created successfully');
                redirect(ADMIN_URL . '/categories.php');
            } else {
                $errors[] = 'Failed to create category';
            }
        }
    } elseif ($action === 'update') {
        $id = (int)$_POST['id'];
        $name = sanitize($_POST['name'] ?? '');
        $slug = createSlug($_POST['slug'] ?? $name);
        $description = sanitize($_POST['description'] ?? '');
        
        if (empty($name)) {
            $errors[] = 'Category name is required';
        } elseif ($categoryObj->slugExists($slug, $id)) {
            $errors[] = 'A category with this slug already exists';
        } else {
            if ($categoryObj->update($id, $name, $slug, $description)) {
                setFlashMessage('success', 'Category updated successfully');
                redirect(ADMIN_URL . '/categories.php');
            } else {
                $errors[] = 'Failed to update category';
            }
        }
    } elseif ($action === 'delete') {
        $id = (int)$_POST['id'];
        if ($categoryObj->delete($id)) {
            setFlashMessage('success', 'Category deleted successfully');
            redirect(ADMIN_URL . '/categories.php');
        } else {
            $errors[] = 'Failed to delete category';
        }
    }
}

// Get category for editing
$editCategory = null;
if (isset($_GET['edit'])) {
    $editId = (int)$_GET['edit'];
    $editCategory = $categoryObj->getById($editId);
}
?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Categories</h1>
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

<?php if (!empty($errors)): ?>
    <div class="alert alert-danger">
        <ul class="mb-0">
            <?php foreach ($errors as $error): ?>
                <li><?php echo e($error); ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<div class="row">
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <strong><?php echo $editCategory ? 'Edit Category' : 'Add New Category'; ?></strong>
            </div>
            <div class="card-body">
                <form method="POST">
                    <input type="hidden" name="action" value="<?php echo $editCategory ? 'update' : 'create'; ?>">
                    <?php if ($editCategory): ?>
                        <input type="hidden" name="id" value="<?php echo $editCategory['id']; ?>">
                    <?php endif; ?>
                    
                    <div class="mb-3">
                        <label for="name" class="form-label">Name *</label>
                        <input type="text" class="form-control" id="name" name="name" 
                               value="<?php echo e($editCategory['name'] ?? ''); ?>" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="slug" class="form-label">Slug</label>
                        <input type="text" class="form-control" id="slug" name="slug" 
                               value="<?php echo e($editCategory['slug'] ?? ''); ?>" 
                               placeholder="Leave empty to auto-generate">
                    </div>
                    
                    <div class="mb-3">
                        <label for="description" class="form-label">Description</label>
                        <textarea class="form-control" id="description" name="description" rows="3"><?php echo e($editCategory['description'] ?? ''); ?></textarea>
                    </div>
                    
                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary">
                            <?php echo $editCategory ? 'Update' : 'Add'; ?> Category
                        </button>
                        <?php if ($editCategory): ?>
                            <a href="<?php echo ADMIN_URL; ?>/categories.php" class="btn btn-secondary">Cancel</a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <div class="col-md-8">
        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Slug</th>
                                <th>Description</th>
                                <th>Posts</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($categories)): ?>
                                <tr>
                                    <td colspan="5" class="text-center">No categories yet</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($categories as $cat): ?>
                                    <tr>
                                        <td><strong><?php echo e($cat['name']); ?></strong></td>
                                        <td><code><?php echo e($cat['slug']); ?></code></td>
                                        <td><?php echo e(truncate($cat['description'], 50)); ?></td>
                                        <td><?php echo $cat['post_count']; ?></td>
                                        <td>
                                            <div class="btn-group btn-group-sm">
                                                <a href="?edit=<?php echo $cat['id']; ?>" class="btn btn-outline-primary">
                                                    <i class="bi bi-pencil"></i>
                                                </a>
                                                <form method="POST" style="display:inline;" 
                                                      onsubmit="return confirm('Are you sure? Posts in this category will be uncategorized.')">
                                                    <input type="hidden" name="action" value="delete">
                                                    <input type="hidden" name="id" value="<?php echo $cat['id']; ?>">
                                                    <button type="submit" class="btn btn-outline-danger">
                                                        <i class="bi bi-trash"></i>
                                                    </button>
                                                </form>
                                            </div>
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
