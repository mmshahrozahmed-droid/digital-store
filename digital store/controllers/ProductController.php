<?php
require_once 'config/database.php';
require_once 'models/Product.php';

class ProductController
{
    private $db;
    private $product;

    public function __construct()
    {
        $database = new Database();
        $this->db = $database->getConnection();
        $this->product = new Product($this->db);
    }

    // ── Marketplace (public listing) ─────────────────────────────────────────
    public function showMarketplace()
    {
        if (!isset($_SESSION['user_id'])) {
            header("Location: index.php?action=login");
            exit;
        }
        $category = trim($_GET['category'] ?? '');
        $search   = trim($_GET['search'] ?? '');
        $products = $this->product->getAllApproved($category, $search);
        
        // Fetch dynamic categories for the filter
        $dynamicCategories = $this->product->getDistinctCategories();
        
        require_once 'views/marketplace.php';
    }

    // ── Product Detail ────────────────────────────────────────────────────────
    public function showProduct()
    {
        if (!isset($_SESSION['user_id'])) {
            header("Location: index.php?action=login");
            exit;
        }
        $id      = (int)($_GET['id'] ?? 0);
        $product = $this->product->getById($id);
        if (!$product || $product['status'] !== 'approved') {
            header("Location: index.php?action=marketplace");
            exit;
        }
        require_once 'views/product_detail.php';
    }

    // ── Seller: Upload Product Form ───────────────────────────────────────────
    public function showUpload()
    {
        if (!isset($_SESSION['user_id'])) {
            header("Location: index.php?action=login");
            exit;
        }
        if ($_SESSION['role'] === 'buyer') {
            header("Location: index.php?action=marketplace");
            exit;
        }
        require_once 'views/upload_product.php';
    }

    // ── Seller: Process Upload ────────────────────────────────────────────────
    public function processUpload()
    {
        if (!isset($_SESSION['user_id'])) {
            header("Location: index.php?action=login");
            exit;
        }
        if ($_SESSION['role'] === 'buyer') {
            header("Location: index.php?action=marketplace");
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header("Location: index.php?action=upload_product");
            exit;
        }

        $title        = trim($_POST['title'] ?? '');
        $description  = trim($_POST['description'] ?? '');
        $category     = trim($_POST['category'] ?? '');

        // Handle "Other" category
        if ($category === 'Other' && !empty($_POST['custom_category'])) {
            $category = trim($_POST['custom_category']);
        }

        // Handle sub-category
        $sub_category = trim($_POST['sub_category'] ?? '');

        $price        = floatval($_POST['price'] ?? 0);
        $seller_id    = $_SESSION['user_id'];

        // --- Handle file upload ---
        $uploadDir   = 'uploads/products/';
        $thumbDir    = 'uploads/thumbnails/';
        if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);
        if (!is_dir($thumbDir))  mkdir($thumbDir,  0755, true);

        $file_name  = '';
        $thumbnail  = 'default_thumb.png';

        if (!empty($_FILES['product_file']['name'])) {
            $ext       = strtolower(pathinfo($_FILES['product_file']['name'], PATHINFO_EXTENSION));
            $allowed   = ['pdf', 'zip', 'rar', 'mp4', 'mp3', 'psd', 'ai', 'png', 'jpg', 'jpeg'];
            if (!in_array($ext, $allowed)) {
                $error = "File type not allowed. Allowed: " . implode(', ', $allowed);
                require_once 'views/upload_product.php';
                return;
            }
            $file_name = uniqid('prod_', true) . '.' . $ext;
            move_uploaded_file($_FILES['product_file']['tmp_name'], $uploadDir . $file_name);
        }

        if (!empty($_FILES['thumbnail']['name'])) {
            $ext2 = strtolower(pathinfo($_FILES['thumbnail']['name'], PATHINFO_EXTENSION));
            if (in_array($ext2, ['jpg', 'jpeg', 'png', 'gif', 'webp'])) {
                $thumbnail = uniqid('thumb_', true) . '.' . $ext2;
                move_uploaded_file($_FILES['thumbnail']['tmp_name'], $thumbDir . $thumbnail);
            }
        }

        if ($this->product->create($seller_id, $title, $description, $category, $sub_category, $price, $file_name, $thumbnail)) {
            $success = "Product uploaded successfully! It is pending admin approval.";
        } else {
            $error = "Failed to upload product. Please try again.";
        }
        require_once 'views/upload_product.php';
    }

    // ── Seller: My Products ───────────────────────────────────────────────────
    public function showMyProducts()
    {
        if (!isset($_SESSION['user_id'])) {
            header("Location: index.php?action=login");
            exit;
        }
        if ($_SESSION['role'] === 'buyer') {
            header("Location: index.php?action=marketplace");
            exit;
        }
        $products = $this->product->getBySeller($_SESSION['user_id']);
        require_once 'views/my_products.php';
    }

    // ── Admin: Review Products ────────────────────────────────────────────────
    public function showReviewProducts()
    {
        if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
            header("Location: index.php?action=dashboard");
            exit;
        }
        $products = $this->product->getAll();
        require_once 'views/review_products.php';
    }

    // ── Admin: Approve / Reject / Delete ─────────────────────────────────────
    public function updateProductStatus()
    {
        if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
            header("Location: index.php?action=dashboard");
            exit;
        }
        $id     = (int)($_GET['id'] ?? 0);
        $status = $_GET['status'] ?? '';
        if (in_array($status, ['approved', 'rejected'])) {
            $this->product->updateStatus($id, $status);
        }
        header("Location: index.php?action=review_products");
        exit;
    }

    public function deleteProduct()
    {
        if (!isset($_SESSION['user_id'])) {
            header("Location: index.php?action=login");
            exit;
        }

        $id = (int)($_GET['id'] ?? 0);
        $product = $this->product->getById($id);

        if (!$product) {
            header("Location: index.php?action=dashboard");
            exit;
        }

        // Allow if user is admin OR user is the seller of the product
        if ($_SESSION['role'] === 'admin' || $_SESSION['user_id'] == $product['seller_id']) {
            $this->product->delete($id);
            
            // Redirect based on role
            if ($_SESSION['role'] === 'admin') {
                header("Location: index.php?action=review_products");
            } else {
                header("Location: index.php?action=my_products");
            }
        } else {
            // Unauthorized access
            header("Location: index.php?action=dashboard");
        }
        exit;
    }
}
?>
