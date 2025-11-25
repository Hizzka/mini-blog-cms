<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/functions.php';

class Tag {
    private $db;
    private $table = 'tags';
    
    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }
    
    /**
     * Create a new tag
     */
    public function create($name, $slug) {
        $stmt = $this->db->prepare("
            INSERT INTO {$this->table} (name, slug) 
            VALUES (:name, :slug)
        ");
        
        return $stmt->execute([
            ':name' => $name,
            ':slug' => $slug
        ]);
    }
    
    /**
     * Update a tag
     */
    public function update($id, $name, $slug) {
        $stmt = $this->db->prepare("
            UPDATE {$this->table} 
            SET name = :name, slug = :slug 
            WHERE id = :id
        ");
        
        return $stmt->execute([
            ':id' => $id,
            ':name' => $name,
            ':slug' => $slug
        ]);
    }
    
    /**
     * Delete a tag
     */
    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM {$this->table} WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }
    
    /**
     * Get tag by ID
     */
    public function getById($id) {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE id = :id");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }
    
    /**
     * Get tag by slug
     */
    public function getBySlug($slug) {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE slug = :slug");
        $stmt->execute([':slug' => $slug]);
        return $stmt->fetch();
    }
    
    /**
     * Get all tags
     */
    public function getAll() {
        $stmt = $this->db->query("SELECT * FROM {$this->table} ORDER BY name ASC");
        return $stmt->fetchAll();
    }
    
    /**
     * Get tags with post count
     */
    public function getAllWithCount() {
        $stmt = $this->db->query("
            SELECT t.*, COUNT(pt.post_id) as post_count
            FROM {$this->table} t
            LEFT JOIN post_tags pt ON t.id = pt.tag_id
            LEFT JOIN posts p ON pt.post_id = p.id AND p.status = 'published'
            GROUP BY t.id
            ORDER BY t.name ASC
        ");
        return $stmt->fetchAll();
    }
    
    /**
     * Check if slug exists
     */
    public function slugExists($slug, $excludeId = null) {
        $sql = "SELECT id FROM {$this->table} WHERE slug = :slug";
        $params = [':slug' => $slug];
        
        if ($excludeId) {
            $sql .= " AND id != :id";
            $params[':id'] = $excludeId;
        }
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetch() !== false;
    }
}
