<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/functions.php';

class Post {
    private $db;
    private $table = 'posts';
    
    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }
    
    /**
     * Create a new post
     */
    public function create($data) {
        $stmt = $this->db->prepare("
            INSERT INTO {$this->table} 
            (title, slug, content, excerpt, featured_image, category_id, author_id, status, published_at) 
            VALUES (:title, :slug, :content, :excerpt, :featured_image, :category_id, :author_id, :status, :published_at)
        ");
        
        $publishedAt = $data['status'] === 'published' ? date('Y-m-d H:i:s') : null;
        
        $result = $stmt->execute([
            ':title' => $data['title'],
            ':slug' => $data['slug'],
            ':content' => $data['content'],
            ':excerpt' => $data['excerpt'],
            ':featured_image' => $data['featured_image'] ?? null,
            ':category_id' => $data['category_id'] ?? null,
            ':author_id' => $data['author_id'],
            ':status' => $data['status'],
            ':published_at' => $publishedAt
        ]);
        
        if ($result) {
            return $this->db->lastInsertId();
        }
        return false;
    }
    
    /**
     * Update a post
     */
    public function update($id, $data) {
        $publishedAt = null;
        if ($data['status'] === 'published') {
            // Only set published_at if it's being published for the first time
            $current = $this->getById($id);
            $publishedAt = $current['status'] !== 'published' ? date('Y-m-d H:i:s') : $current['published_at'];
        }
        
        $stmt = $this->db->prepare("
            UPDATE {$this->table} 
            SET title = :title, 
                slug = :slug, 
                content = :content, 
                excerpt = :excerpt, 
                featured_image = :featured_image, 
                category_id = :category_id, 
                status = :status,
                published_at = :published_at
            WHERE id = :id
        ");
        
        return $stmt->execute([
            ':id' => $id,
            ':title' => $data['title'],
            ':slug' => $data['slug'],
            ':content' => $data['content'],
            ':excerpt' => $data['excerpt'],
            ':featured_image' => $data['featured_image'] ?? null,
            ':category_id' => $data['category_id'] ?? null,
            ':status' => $data['status'],
            ':published_at' => $publishedAt
        ]);
    }
    
    /**
     * Delete a post
     */
    public function delete($id) {
        // Get post to delete image
        $post = $this->getById($id);
        if ($post && $post['featured_image']) {
            deleteImage($post['featured_image']);
        }
        
        $stmt = $this->db->prepare("DELETE FROM {$this->table} WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }
    
    /**
     * Get post by ID
     */
    public function getById($id) {
        $stmt = $this->db->prepare("
            SELECT p.*, c.name as category_name, c.slug as category_slug, u.full_name as author_name
            FROM {$this->table} p
            LEFT JOIN categories c ON p.category_id = c.id
            LEFT JOIN users u ON p.author_id = u.id
            WHERE p.id = :id
        ");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }
    
    /**
     * Get post by slug
     */
    public function getBySlug($slug) {
        $stmt = $this->db->prepare("
            SELECT p.*, c.name as category_name, c.slug as category_slug, u.full_name as author_name
            FROM {$this->table} p
            LEFT JOIN categories c ON p.category_id = c.id
            LEFT JOIN users u ON p.author_id = u.id
            WHERE p.slug = :slug AND p.status = 'published'
        ");
        $stmt->execute([':slug' => $slug]);
        return $stmt->fetch();
    }
    
    /**
     * Get all posts with pagination
     */
    public function getAll($page = 1, $perPage = ADMIN_POSTS_PER_PAGE, $status = null) {
        $offset = ($page - 1) * $perPage;
        
        $sql = "
            SELECT p.*, c.name as category_name, u.full_name as author_name
            FROM {$this->table} p
            LEFT JOIN categories c ON p.category_id = c.id
            LEFT JOIN users u ON p.author_id = u.id
        ";
        
        if ($status) {
            $sql .= " WHERE p.status = :status";
        }
        
        $sql .= " ORDER BY p.created_at DESC LIMIT :limit OFFSET :offset";
        
        $stmt = $this->db->prepare($sql);
        
        if ($status) {
            $stmt->bindValue(':status', $status);
        }
        
        $stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();
        
        return $stmt->fetchAll();
    }
    
    /**
     * Get published posts for public view
     */
    public function getPublished($page = 1, $perPage = POSTS_PER_PAGE, $categorySlug = null) {
        $offset = ($page - 1) * $perPage;
        
        $sql = "
            SELECT p.*, c.name as category_name, c.slug as category_slug, u.full_name as author_name
            FROM {$this->table} p
            LEFT JOIN categories c ON p.category_id = c.id
            LEFT JOIN users u ON p.author_id = u.id
            WHERE p.status = 'published'
        ";
        
        if ($categorySlug) {
            $sql .= " AND c.slug = :category_slug";
        }
        
        $sql .= " ORDER BY p.published_at DESC LIMIT :limit OFFSET :offset";
        
        $stmt = $this->db->prepare($sql);
        
        if ($categorySlug) {
            $stmt->bindValue(':category_slug', $categorySlug);
        }
        
        $stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();
        
        return $stmt->fetchAll();
    }
    
    /**
     * Count total posts
     */
    public function count($status = null, $categorySlug = null) {
        $sql = "SELECT COUNT(*) as total FROM {$this->table} p";
        
        $conditions = [];
        $params = [];
        
        if ($status) {
            $conditions[] = "p.status = :status";
            $params[':status'] = $status;
        }
        
        if ($categorySlug) {
            $sql .= " LEFT JOIN categories c ON p.category_id = c.id";
            $conditions[] = "c.slug = :category_slug";
            $params[':category_slug'] = $categorySlug;
        }
        
        if (!empty($conditions)) {
            $sql .= " WHERE " . implode(' AND ', $conditions);
        }
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        $result = $stmt->fetch();
        return $result['total'];
    }
    
    /**
     * Search posts
     */
    public function search($keyword, $page = 1, $perPage = POSTS_PER_PAGE) {
        $offset = ($page - 1) * $perPage;
        
        $stmt = $this->db->prepare("
            SELECT p.*, c.name as category_name, c.slug as category_slug, u.full_name as author_name
            FROM {$this->table} p
            LEFT JOIN categories c ON p.category_id = c.id
            LEFT JOIN users u ON p.author_id = u.id
            WHERE p.status = 'published' 
            AND (p.title LIKE :keyword OR p.content LIKE :keyword OR p.excerpt LIKE :keyword)
            ORDER BY p.published_at DESC 
            LIMIT :limit OFFSET :offset
        ");
        
        $stmt->bindValue(':keyword', '%' . $keyword . '%');
        $stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();
        
        return $stmt->fetchAll();
    }
    
    /**
     * Increment post views
     */
    public function incrementViews($id) {
        $stmt = $this->db->prepare("UPDATE {$this->table} SET views = views + 1 WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }
    
    /**
     * Get recent posts
     */
    public function getRecent($limit = 5) {
        $stmt = $this->db->prepare("
            SELECT id, title, slug, published_at
            FROM {$this->table}
            WHERE status = 'published'
            ORDER BY published_at DESC
            LIMIT :limit
        ");
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }
    
    /**
     * Add tags to post
     */
    public function addTags($postId, $tagIds) {
        // First, remove existing tags
        $stmt = $this->db->prepare("DELETE FROM post_tags WHERE post_id = :post_id");
        $stmt->execute([':post_id' => $postId]);
        
        // Add new tags
        if (!empty($tagIds)) {
            $stmt = $this->db->prepare("INSERT INTO post_tags (post_id, tag_id) VALUES (:post_id, :tag_id)");
            foreach ($tagIds as $tagId) {
                $stmt->execute([':post_id' => $postId, ':tag_id' => $tagId]);
            }
        }
        return true;
    }
    
    /**
     * Get tags for a post
     */
    public function getTags($postId) {
        $stmt = $this->db->prepare("
            SELECT t.* 
            FROM tags t
            INNER JOIN post_tags pt ON t.id = pt.tag_id
            WHERE pt.post_id = :post_id
        ");
        $stmt->execute([':post_id' => $postId]);
        return $stmt->fetchAll();
    }
}
