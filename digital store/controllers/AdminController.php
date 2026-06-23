<?php
require_once 'config/database.php';

class AdminController
{
    private $db;

    public function __construct()
    {
        $database = new Database();
        $this->db = $database->getConnection();
    }

    public function showDatabase()
    {
        if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
            header("Location: index.php?action=login");
            exit;
        }

        $table = $_GET['table'] ?? 'users';
        $allowedTables = ['users', 'products'];
        if (!in_array($table, $allowedTables)) {
            $table = 'users';
        }

        $query = "SELECT * FROM " . $table;
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        $data = $stmt->fetchAll(PDO::FETCH_ASSOC);

        require_once 'views/admin_database.php';
    }

    public function exportCsv()
    {
        if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
            exit("Unauthorized");
        }

        $table = $_GET['table'] ?? 'users';
        $allowedTables = ['users', 'products'];
        if (!in_array($table, $allowedTables)) exit("Invalid Table");

        $query = "SELECT * FROM " . $table;
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        $data = $stmt->fetchAll(PDO::FETCH_ASSOC);

        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename=' . $table . '_' . date('Ymd') . '.csv');

        $output = fopen('php://output', 'w');

        if (!empty($data)) {
            // Output headers
            fputcsv($output, array_keys($data[0]));

            // Output data
            foreach ($data as $row) {
                fputcsv($output, $row);
            }
        }
        fclose($output);
        exit;
    }
}
?>
