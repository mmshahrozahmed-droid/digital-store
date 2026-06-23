<?php
class Order
{
    private $conn;
    private $table = "orders";

    public $id;
    public $product_id;
    public $buyer_id;
    public $amount;
    public $stripe_payment_intent_id;
    public $status;
    public $created_at;

    public function __construct($db)
    {
        $this->conn = $db;
    }

    // Create a new order record
    public function create($data)
    {
        $sql = "INSERT INTO {$this->table} (product_id, buyer_id, amount, stripe_payment_intent_id, status) 
                VALUES (:product_id, :buyer_id, :amount, :payment_intent, :status)";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindValue(':product_id', $data['product_id'], PDO::PARAM_INT);
        $stmt->bindValue(':buyer_id', $data['buyer_id'], PDO::PARAM_INT);
        $stmt->bindValue(':amount', $data['amount']);
        $stmt->bindValue(':payment_intent', $data['stripe_payment_intent_id']);
        $stmt->bindValue(':status', $data['status']);
        return $stmt->execute();
    }

    // Retrieve a single order by its ID
    public function getById($id)
    {
        $sql = "SELECT * FROM {$this->table} WHERE id = :id LIMIT 1";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Update order status (e.g., completed, failed)
    public function updateStatus($id, $status)
    {
        $sql = "UPDATE {$this->table} SET status = :status WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindValue(':status', $status);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        return $stmt->execute();
    }
}
?>
