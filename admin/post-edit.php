<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/functions.php';
$pageTitle = 'Edit Post';
require_once __DIR__ . '/header.php';
require_once __DIR__ . '/../includes/classes/Post.php';
require_once __DIR__ . '/../includes/classes/Category.php';
require_once __DIR__ . '/../includes/classes/Tag.php';

$postObj = new Post();
$categoryObj = new Category();
$tagObj = new Tag();

$postId = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$isEdit = $postId > 0;
$errors = [];

// Get existing post data if editing
if ($isEdit) {
    $postData = $postObj->getById($postId);
    if (!$postData) {
        setFlashMessage('danger', 'Post not found');
        redirect(ADMIN_URL . '/posts.php');
    }
    $postTags = $postObj->getTags($postId);
    $selectedTagIds = array_column($postTags, 'id');
    $pageTitle = 'Edit Post: ' . $postData['title'];
} else {
    $postData = [
        'title' => '',
        'slug' => '',
        'content' => '',
        'excerpt' => '',
        'category_id' => '',
        'status' => 'draft',
        'featured_image' => ''
    ];
    $selectedTagIds = [];
}

$categories = $categoryObj->getAll();
$tags = $tagObj->getAll();

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = sanitize($_POST['title'] ?? '');
    $content = $_POST['content'] ?? ''; // Don't sanitize content - allow HTML
    $excerpt = sanitize($_POST['excerpt'] ?? '');
    $categoryId = isset($_POST['category_id']) && !empty($_POST['category_id']) ? (int)$_POST['category_id'] : null;
    $status = $_POST['status'] ?? 'draft';
    $selectedTagIds = $_POST['tags'] ?? [];
    
    // Generate slug from title if not provided
    $slug = !empty($_POST['slug']) ? createSlug($_POST['slug']) : createSlug($title);
    
    // Validation
    if (empty($title)) {
        $errors[] = 'Title is required';
    }
    if (empty($content)) {
        $errors[] = 'Content is required';
    }
    
    // Handle image upload
    $featuredImage = $postData['featured_image'];
    if (isset($_FILES['featured_image']) && $_FILES['featured_image']['error'] !== UPLOAD_ERR_NO_FILE) {
        $upload = uploadImage($_FILES['featured_image']);
        if ($upload['success']) {
            // Delete old image if exists
            if (!empty($featuredImage)) {
                deleteImage($featuredImage);
            }
            $featuredImage = $upload['filename'];
        } else {
            $errors[] = $upload['message'];
        }
    }
    
    // Process if no errors
    if (empty($errors)) {
        $data = [
            'title' => $title,
            'slug' => $slug,
            'content' => $content,
            'excerpt' => $excerpt,
            'category_id' => $categoryId,
            'status' => $status,
            'featured_image' => $featuredImage,
            'author_id' => $_SESSION['user_id']
        ];
        
        if ($isEdit) {
            if ($postObj->update($postId, $data)) {
                $postObj->addTags($postId, $selectedTagIds);
                setFlashMessage('success', 'Post updated successfully');
                redirect(ADMIN_URL . '/posts.php');
            } else {
                $errors[] = 'Failed to update post';
            }
        } else {
            $newPostId = $postObj->create($data);
            if ($newPostId) {
                $postObj->addTags($newPostId, $selectedTagIds);
                setFlashMessage('success', 'Post created successfully');
                redirect(ADMIN_URL . '/posts.php');
            } else {
                $errors[] = 'Failed to create post';
            }
        }
    }
    
    // If errors, keep form data
    if (!empty($errors)) {
        $postData = array_merge($postData, [
            'title' => $title,
            'slug' => $slug,
            'content' => $content,
            'excerpt' => $excerpt,
            'category_id' => $categoryId,
            'status' => $status
        ]);
    }
}
?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2"><?php echo $isEdit ? 'Edit Post' : 'New Post'; ?></h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <a href="<?php echo ADMIN_URL; ?>/posts.php" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Back to Posts
        </a>
    </div>
</div>

<?php if (!empty($errors)): ?>
    <div class="alert alert-danger">
        <ul class="mb-0">
            <?php foreach ($errors as $error): ?>
                <li><?php echo e($error); ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<form method="POST" enctype="multipart/form-data">
    <div class="row">
        <div class="col-md-8">
            <div class="card mb-3">
                <div class="card-body">
                    <div class="mb-3">
                        <label for="title" class="form-label">Title *</label>
                        <input type="text" class="form-control" id="title" name="title" 
                               value="<?php echo e($postData['title']); ?>" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="slug" class="form-label">Slug (URL)</label>
                        <input type="text" class="form-control" id="slug" name="slug" 
                               value="<?php echo e($postData['slug']); ?>" 
                               placeholder="Leave empty to auto-generate from title">
                        <small class="text-muted">URL-friendly version of the title</small>
                    </div>
                    
                    <div class="mb-3">
                        <label for="content" class="form-label">Content *</label>
                        <textarea class="form-control" id="content" name="content" rows="15" required><?php echo e($postData['content']); ?></textarea>
                        <small class="text-muted">HTML is allowed</small>
                    </div>
                    
                    <div class="mb-3">
                        <label for="excerpt" class="form-label">Excerpt</label>
                        <textarea class="form-control" id="excerpt" name="excerpt" rows="3"><?php echo e($postData['excerpt']); ?></textarea>
                        <small class="text-muted">Brief summary of the post</small>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="card mb-3">
                <div class="card-header">
                    <strong>Publish</strong>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label for="status" class="form-label">Status</label>
                        <select class="form-select" id="status" name="status">
                            <option value="draft" <?php echo $postData['status'] === 'draft' ? 'selected' : ''; ?>>Draft</option>
                            <option value="published" <?php echo $postData['status'] === 'published' ? 'selected' : ''; ?>>Published</option>
                        </select>
                    </div>
                    
                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-save"></i> <?php echo $isEdit ? 'Update' : 'Publish'; ?>
                        </button>
                    </div>
                </div>
            </div>
            
            <div class="card mb-3">
                <div class="card-header">
                    <strong>Category</strong>
                </div>
                <div class="card-body">
                    <select class="form-select" id="category_id" name="category_id">
                        <option value="">Uncategorized</option>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?php echo $cat['id']; ?>" 
                                <?php echo $postData['category_id'] == $cat['id'] ? 'selected' : ''; ?>>
                                <?php echo e($cat['name']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            
            <div class="card mb-3">
                <div class="card-header">
                    <strong>Tags</strong>
                </div>
                <div class="card-body">
                    <?php if (empty($tags)): ?>
                        <p class="text-muted">No tags available</p>
                    <?php else: ?>
                        <?php foreach ($tags as $tag): ?>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="tags[]" 
                                       value="<?php echo $tag['id']; ?>" id="tag_<?php echo $tag['id']; ?>"
                                       <?php echo in_array($tag['id'], $selectedTagIds) ? 'checked' : ''; ?>>
                                <label class="form-check-label" for="tag_<?php echo $tag['id']; ?>">
                                    <?php echo e($tag['name']); ?>
                                </label>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
            
            <div class="card mb-3">
                <div class="card-header">
                    <strong>Featured Image</strong>
                </div>
                <div class="card-body">
                    <?php if (!empty($postData['featured_image'])): ?>
                        <div class="mb-2">
                            <img src="<?php echo UPLOAD_URL . $postData['featured_image']; ?>" 
                                 class="img-fluid" alt="Featured Image">
                        </div>
                    <?php endif; ?>
                    <input type="file" class="form-control" id="featured_image" name="featured_image" accept="image/*">
                    <small class="text-muted">Max size: 5MB. Formats: JPG, PNG, GIF, WebP</small>
                </div>
            </div>
        </div>
    </div>
</form>

<?php require_once __DIR__ . '/footer.php'; ?>
