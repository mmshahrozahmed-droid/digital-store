<?php
require_once 'config/database.php';
require_once 'config/stripe.php';
require_once 'models/Order.php';
require_once 'models/Product.php';

class PaymentController {
    private $db;
    private $orderModel;
    private $productModel;

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
        $this->orderModel = new Order($this->db);
        $this->productModel = new Product($this->db);
    }

    // Show checkout page for a product
    public function showCheckout() {
        if (!isset($_SESSION['user_id'])) {
            header("Location: index.php?action=login");
            exit;
        }
        $id = (int)($_GET['id'] ?? 0);
        $product = $this->productModel->getById($id);
        if (!$product || $product['status'] !== 'approved') {
            header("Location: index.php?action=marketplace");
            exit;
        }
        // Pass product data to view
        require_once 'views/checkout.php';
    }

    // Process Stripe payment (AJAX endpoint)
    public function processPayment() {
        header('Content-Type: application/json');
        if (!isset($_SESSION['user_id'])) {
            http_response_code(401);
            echo json_encode(['error' => 'Unauthenticated']);
            exit;
        }
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo json_encode(['error' => 'Invalid request method']);
            exit;
        }
        $productId = (int)($_POST['product_id'] ?? 0);
        $product = $this->productModel->getById($productId);
        if (!$product) {
            http_response_code(404);
            echo json_encode(['error' => 'Product not found']);
            exit;
        }
        // If product is free, skip Stripe and mark order as completed
        if (floatval($product['price']) <= 0) {
            $this->orderModel->create([
                'product_id' => $productId,
                'buyer_id'   => $_SESSION['user_id'],
                'amount'     => 0,
                'stripe_payment_intent_id' => null,
                'status'     => 'completed'
            ]);
            echo json_encode(['clientSecret' => null, 'message' => 'Free product - order completed']);
            exit;
        }
        // Load Stripe SDK (Composer autoload)
        require_once 'vendor/autoload.php';
        \Stripe\Stripe::setApiKey(STRIPE_SECRET_KEY);
        try {
            $intent = \Stripe\PaymentIntent::create([
                'amount' => intval($product['price'] * 100), // amount in cents
                'currency' => 'usd',
                'metadata' => [
                    'product_id' => $productId,
                    'buyer_id'   => $_SESSION['user_id']
                ]
            ]);
            // Save order with pending status
            $this->orderModel->create([
                'product_id' => $productId,
                'buyer_id'   => $_SESSION['user_id'],
                'amount'     => $product['price'],
                'stripe_payment_intent_id' => $intent->id,
                'status'     => 'pending'
            ]);
            echo json_encode(['clientSecret' => $intent->client_secret]);
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode(['error' => $e->getMessage()]);
        }
        exit;
    }
}
?>
