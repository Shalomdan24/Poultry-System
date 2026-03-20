<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET');
header('Access-Control-Allow-Headers: Content-Type');

require_once '../config/database.php';
require_once '../models/Sale.php';
require_once '../models/Expense.php';
require_once '../models/EggProduction.php';
require_once '../models/Flock.php';
require_once '../models/Employee.php';
require_once '../models/Feed.php';
require_once '../models/HealthRecord.php';
require_once '../controllers/DashboardController.php';

try {
    $db = new Database();
    $conn = $db->getConnection();
    
    $dashboard_controller = new DashboardController($conn);
    
    if ($_SERVER['REQUEST_METHOD'] === 'GET') {
        $metrics = $dashboard_controller->getDashboardMetrics();
        
        if ($metrics['success']) {
            echo json_encode([
                'success' => true,
                'data' => $metrics['data'],
                'timestamp' => date('Y-m-d H:i:s')
            ]);
        } else {
            http_response_code(500);
            echo json_encode([
                'success' => false,
                'error' => $metrics['error']
            ]);
        }
    } else {
        http_response_code(405);
        echo json_encode([
            'success' => false,
            'error' => 'Method not allowed'
        ]);
    }
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'error' => 'Internal server error: ' . $e->getMessage()
    ]);
}
?>
