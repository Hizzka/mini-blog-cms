<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/classes/Post.php';

requireLogin();

$postId = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($postId > 0) {
    $post = new Post();
    if ($post->delete($postId)) {
        setFlashMessage('success', 'Post deleted successfully');
    } else {
        setFlashMessage('danger', 'Failed to delete post');
    }
} else {
    setFlashMessage('danger', 'Invalid post ID');
}

redirect(ADMIN_URL . '/posts.php');
