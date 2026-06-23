<?php

require_once 'config/database.php';
require_once 'models/User.php';

class AuthController
{
    private $db;
    private $user;

    public function __construct()
    {
        $database = new Database();
        $this->db = $database->getConnection();
        $this->user = new User($this->db);
    }

    public function showLogin()
    {
        if (isset($_SESSION['user_id'])) {
            if ($_SESSION['role'] === 'buyer') {
                header("Location: index.php?action=marketplace");
            } else {
                header("Location: index.php?action=dashboard");
            }
            exit;
        }
        require_once 'views/login.php';
    }

    public function showRegister()
    {
        if (isset($_SESSION['user_id'])) {
            if ($_SESSION['role'] === 'buyer') {
                header("Location: index.php?action=marketplace");
            } else {
                header("Location: index.php?action=dashboard");
            }
            exit;
        }
        require_once 'views/register.php';
    }

    public function processLogin()
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $email = trim($_POST['email'] ?? '');
            $password = trim($_POST['password'] ?? '');

            if ($this->user->login($email, $password)) {
                $_SESSION['user_id'] = $this->user->id;
                $_SESSION['first_name'] = $this->user->first_name;
                $_SESSION['last_name'] = $this->user->last_name;
                $_SESSION['username'] = $this->user->username;
                $_SESSION['role'] = $this->user->role;
                $_SESSION['last_activity'] = time();

                if ($_SESSION['role'] === 'buyer') {

                    header("Location: index.php?action=marketplace");
                } else {
                    header("Location: index.php?action=dashboard");
                }
                exit;
            }
            else {
                $error = "Invalid email or password.";
                require_once 'views/login.php';
            }
        }
    }

    public function processRegister()
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $first_name = trim($_POST['first_name'] ?? '');
            $last_name = trim($_POST['last_name'] ?? '');
            $username = trim($_POST['username'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $password = trim($_POST['password'] ?? '');
            $role = $_POST['role'] ?? 'buyer';

            if ($this->user->emailExists($email)) {
                $error = "Email already registered.";
                require_once 'views/register.php';
                return;
            }

            if ($this->user->register($first_name, $last_name, $username, $email, $password, $role)) {
                $success = "Registration successful! You can now login.";
                require_once 'views/login.php';
            }
            else {
                $error = "Unable to register. Please try again.";
                require_once 'views/register.php';
            }
        }
    }

    public function logout()
    {
        session_destroy();
        header("Location: index.php?action=login");
        exit;
    }
}
?>
