<?php
session_start();
require_once 'controllers/AuthController.php';

require_once 'controllers/ProductController.php';
require_once 'controllers/PaymentController.php';
require_once 'controllers/AdminController.php';

$action = $_GET['action'] ?? 'home';

$authController    = new AuthController();
$productController = new ProductController();
$paymentController = new PaymentController();
$adminController   = new AdminController();

switch ($action) {
    // ── Auth ──────────────────────────────────────────────────────────────────
    case 'login':
        $authController->showLogin();
        break;
    case 'login_process':
        $authController->processLogin();
        break;
    case 'register':
        $authController->showRegister();
        break;
    case 'register_process':
        $authController->processRegister();
        break;
    case 'logout':
        $authController->logout();
        break;
    case 'dashboard':
        if (!isset($_SESSION['user_id'])) {
            header("Location: index.php?action=login");
            exit;
        }
        if ($_SESSION['role'] === 'buyer') {
            header("Location: index.php?action=marketplace");
            exit;
        }

        if ($_SESSION['role'] === 'admin') {
            require_once 'models/Product.php';
            require_once 'models/User.php';
            require_once 'models/Order.php';
            $db = (new Database())->getConnection();
            $productModel = new Product($db);
            $userModel = new User($db);
            $orderModel = new Order($db);
            
            $stats = [
                'pending'  => $productModel->countByStatus('pending'),
                'approved' => $productModel->countByStatus('approved'),
                'rejected' => $productModel->countByStatus('rejected'),
                'total_users' => 0,
                'total_sales' => 0
            ];
            
            $stats['total_users'] = $db->query("SELECT COUNT(*) FROM users")->fetchColumn();
            $stats['total_sales'] = $db->query("SELECT SUM(amount) FROM orders WHERE status='completed'")->fetchColumn() ?: 0;
            
            $salesData = $db->query("SELECT DATE(created_at) as date, SUM(amount) as total FROM orders WHERE status='completed' GROUP BY DATE(created_at) ORDER BY date DESC LIMIT 7")->fetchAll(PDO::FETCH_ASSOC);
        }
        require_once 'views/dashboard.php';
        break;

    // ── Marketplace ───────────────────────────────────────────────────────────
    case 'marketplace':
        $productController->showMarketplace();
        break;

    case 'product':
        $productController->showProduct();
        break;

    // ── Seller ────────────────────────────────────────────────────────────────
    case 'upload_product':
        $productController->showUpload();
        break;
    case 'upload_product_process':
        $productController->processUpload();
        break;
    case 'my_products':
        $productController->showMyProducts();
        break;

    // ── Admin ─────────────────────────────────────────────────────────────────
    case 'view_database':
        $adminController->showDatabase();
        break;
    case 'export_database':
        $adminController->exportCsv();
        break;
    case 'review_products':
        $productController->showReviewProducts();
        break;
    case 'update_product_status':
        $productController->updateProductStatus();
        break;
    case 'delete_product':
        $productController->deleteProduct();
        break;

    // ── Payment ───────────────────────────────────────────────────────────────
    case 'checkout':
        $paymentController->showCheckout();
        break;
    case 'process_payment':
        $paymentController->processPayment();
        break;

    // ── Home / Default ────────────────────────────────────────────────────────
    case 'home':
    default:
        if (!isset($_SESSION['user_id'])) {
            header("Location: index.php?action=login");
        } else {
            if ($_SESSION['role'] === 'buyer') {
                header("Location: index.php?action=marketplace");
            } else {
                header("Location: index.php?action=dashboard");
            }
        }
        break;
}
?>
