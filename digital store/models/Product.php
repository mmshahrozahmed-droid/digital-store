<?php
class Product
{
    private $conn;
    private $table = "products";

    public $id;
    public $seller_id;
    public $title;
    public $description;
    public $category;
    public $sub_category;
    public $price;
    public $file_name;
    public $thumbnail;
    public $status;
    public $created_at;

    public function __construct($db)
    {
        $this->conn = $db;
    }

    // Get all approved products (optionally filtered by category/search)
    public function getAllApproved($category = '', $search = '')
    {
        $sql = "SELECT p.*, u.username AS seller_name 
                FROM {$this->table} p 
                JOIN users u ON p.seller_id = u.id
                WHERE p.status = 'approved'";

        if ($category && $category !== 'all') {
            $sql .= " AND p.category = :category";
        }
        if ($search) {
            $sql .= " AND (p.title LIKE :search OR p.description LIKE :search)";
        }
        $sql .= " ORDER BY p.created_at DESC";

        $stmt = $this->conn->prepare($sql);

        if ($category && $category !== 'all') {
            $stmt->bindValue(':category', $category);
        }
        if ($search) {
            $searchVal = "%{$search}%";
            $stmt->bindValue(':search', $searchVal);
        }

        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Get products by seller
    public function getBySeller($seller_id)
    {
        $sql = "SELECT * FROM {$this->table} WHERE seller_id = :seller_id ORDER BY created_at DESC";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindValue(':seller_id', $seller_id);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Get single product by ID
    public function getById($id)
    {
        $sql = "SELECT p.*, u.username AS seller_name 
                FROM {$this->table} p 
                JOIN users u ON p.seller_id = u.id
                WHERE p.id = :id LIMIT 1";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // All products for admin
    public function getAll()
    {
        $sql = "SELECT p.*, u.username AS seller_name 
                FROM {$this->table} p 
                JOIN users u ON p.seller_id = u.id
                ORDER BY p.created_at DESC";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Create new product listing
    public function create($seller_id, $title, $description, $category, $sub_category, $price, $file_name, $thumbnail)
    {
        $sql = "INSERT INTO {$this->table} 
                (seller_id, title, description, category, sub_category, price, file_name, thumbnail, status) 
                VALUES (:seller_id, :title, :description, :category, :sub_category, :price, :file_name, :thumbnail, 'pending')";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindValue(':seller_id', $seller_id);
        $stmt->bindValue(':title', $title);
        $stmt->bindValue(':description', $description);
        $stmt->bindValue(':category', $category);
        $stmt->bindValue(':sub_category', $sub_category);
        $stmt->bindValue(':price', $price);
        $stmt->bindValue(':file_name', $file_name);
        $stmt->bindValue(':thumbnail', $thumbnail);
        return $stmt->execute();
    }

    // Update product status (admin)
    public function updateStatus($id, $status)
    {
        $sql = "UPDATE {$this->table} SET status = :status WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindValue(':status', $status);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        return $stmt->execute();
    }

    // Delete product
    public function delete($id)
    {
        $sql = "DELETE FROM {$this->table} WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        return $stmt->execute();
    }

    // Count stats
    public function countByStatus($status)
    {
        $sql = "SELECT COUNT(*) FROM {$this->table} WHERE status = :status";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindValue(':status', $status);
        $stmt->execute();
        return $stmt->fetchColumn();
    }

    // Get distinct categories that have approved products
    public function getDistinctCategories()
    {
        $sql = "SELECT DISTINCT category FROM {$this->table} WHERE status = 'approved' AND category != '' ORDER BY category ASC";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    }
}
?>
