<?php
session_start();

// Define system constant to prevent direct access to view files
define('SYSTEM_LOADED', true);

// Include configuration and models
require_once 'config/database.php';
require_once 'models/User.php';
require_once 'controllers/UserController.php';
require_once 'controllers/DashboardController.php';
require_once 'models/EggProduction.php';
require_once 'models/Employee.php';
require_once 'models/Expense.php';
require_once 'models/Feed.php';
require_once 'models/Flock.php';
require_once 'models/HealthRecord.php';
require_once 'models/Sale.php';

// Simple routing
$page = $_GET['page'] ?? 'home';
$action = $_GET['action'] ?? 'index';

// Check if user is logged in for private pages
$private_pages = ['dashboard', 'eggs', 'employees', 'expenses', 'feed', 'flocks', 'health', 'sales'];
$is_private_page = in_array($page, $private_pages);

if ($is_private_page && !isset($_SESSION['user_id'])) {
    header('Location: index.php?page=login');
    exit();
}

// Route to appropriate controller/view
switch ($page) {
    case 'home':
        include 'views/public/home.php';
        break;
    case 'login':
        include 'views/auth/login.php';
        break;
    case 'register':
        include 'views/auth/register.php';
        break;
    case 'dashboard':
        include 'views/dashboard/index.php';
        break;
    case 'eggs':
        include 'views/eggs/index.php';
        break;
    case 'employees':
        include 'views/employees/index.php';
        break;
    case 'expenses':
        include 'views/expenses/index.php';
        break;
    case 'feed':
        include 'views/feed/index.php';
        break;
    case 'flocks':
        include 'views/flocks/index.php';
        break;
    case 'health':
        include 'views/health/index.php';
        break;
    case 'sales':
        include 'views/sales/index.php';
        break;
    case 'logout':
        session_destroy();
        header('Location: index.php');
        exit();
        break;
    default:
        include 'views/public/home.php';
        break;
}
?>
