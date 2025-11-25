<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/functions.php';
$pageTitle = 'Tags';
require_once __DIR__ . '/header.php';
require_once __DIR__ . '/../includes/classes/Tag.php';

$tagObj = new Tag();
$tags = $tagObj->getAllWithCount();
$errors = [];

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    
    if ($action === 'create') {
        $name = sanitize($_POST['name'] ?? '');
        $slug = createSlug($_POST['slug'] ?? $name);
        
        if (empty($name)) {
            $errors[] = 'Tag name is required';
        } elseif ($tagObj->slugExists($slug)) {
            $errors[] = 'A tag with this slug already exists';
        } else {
            if ($tagObj->create($name, $slug)) {
                setFlashMessage('success', 'Tag created successfully');
                redirect(ADMIN_URL . '/tags.php');
            } else {
                $errors[] = 'Failed to create tag';
            }
        }
    } elseif ($action === 'update') {
        $id = (int)$_POST['id'];
        $name = sanitize($_POST['name'] ?? '');
        $slug = createSlug($_POST['slug'] ?? $name);
        
        if (empty($name)) {
            $errors[] = 'Tag name is required';
        } elseif ($tagObj->slugExists($slug, $id)) {
            $errors[] = 'A tag with this slug already exists';
        } else {
            if ($tagObj->update($id, $name, $slug)) {
                setFlashMessage('success', 'Tag updated successfully');
                redirect(ADMIN_URL . '/tags.php');
            } else {
                $errors[] = 'Failed to update tag';
            }
        }
    } elseif ($action === 'delete') {
        $id = (int)$_POST['id'];
        if ($tagObj->delete($id)) {
            setFlashMessage('success', 'Tag deleted successfully');
            redirect(ADMIN_URL . '/tags.php');
        } else {
            $errors[] = 'Failed to delete tag';
        }
    }
}

// Get tag for editing
$editTag = null;
if (isset($_GET['edit'])) {
    $editId = (int)$_GET['edit'];
    $editTag = $tagObj->getById($editId);
}
?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Tags</h1>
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
                <strong><?php echo $editTag ? 'Edit Tag' : 'Add New Tag'; ?></strong>
            </div>
            <div class="card-body">
                <form method="POST">
                    <input type="hidden" name="action" value="<?php echo $editTag ? 'update' : 'create'; ?>">
                    <?php if ($editTag): ?>
                        <input type="hidden" name="id" value="<?php echo $editTag['id']; ?>">
                    <?php endif; ?>
                    
                    <div class="mb-3">
                        <label for="name" class="form-label">Name *</label>
                        <input type="text" class="form-control" id="name" name="name" 
                               value="<?php echo e($editTag['name'] ?? ''); ?>" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="slug" class="form-label">Slug</label>
                        <input type="text" class="form-control" id="slug" name="slug" 
                               value="<?php echo e($editTag['slug'] ?? ''); ?>" 
                               placeholder="Leave empty to auto-generate">
                    </div>
                    
                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary">
                            <?php echo $editTag ? 'Update' : 'Add'; ?> Tag
                        </button>
                        <?php if ($editTag): ?>
                            <a href="<?php echo ADMIN_URL; ?>/tags.php" class="btn btn-secondary">Cancel</a>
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
                                <th>Posts</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($tags)): ?>
                                <tr>
                                    <td colspan="4" class="text-center">No tags yet</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($tags as $tag): ?>
                                    <tr>
                                        <td><strong><?php echo e($tag['name']); ?></strong></td>
                                        <td><code><?php echo e($tag['slug']); ?></code></td>
                                        <td><?php echo $tag['post_count']; ?></td>
                                        <td>
                                            <div class="btn-group btn-group-sm">
                                                <a href="?edit=<?php echo $tag['id']; ?>" class="btn btn-outline-primary">
                                                    <i class="bi bi-pencil"></i>
                                                </a>
                                                <form method="POST" style="display:inline;" 
                                                      onsubmit="return confirm('Are you sure?')">
                                                    <input type="hidden" name="action" value="delete">
                                                    <input type="hidden" name="id" value="<?php echo $tag['id']; ?>">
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
