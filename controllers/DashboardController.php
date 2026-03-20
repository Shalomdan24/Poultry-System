<?php
class DashboardController {
    private $conn;
    private $sale;
    private $expense;
    private $egg_production;
    private $flock;
    private $employee;
    private $feed;
    private $health_record;

    public function __construct($db) {
        $this->conn = $db;
        $this->sale = new Sale($db);
        $this->expense = new Expense($db);
        $this->egg_production = new EggProduction($db);
        $this->flock = new Flock($db);
        $this->employee = new Employee($db);
        $this->feed = new Feed($db);
        $this->health_record = new HealthRecord($db);
    }

    /**
     * Get all dashboard metrics in one call for real-time updates
     */
    public function getDashboardMetrics() {
        try {
            $metrics = [
                'revenue' => $this->getTotalRevenue(),
                'expenses' => $this->getTotalExpenses(),
                'profit' => $this->getProfit(),
                'total_eggs' => $this->getTotalEggsProduced(),
                'total_birds' => $this->getTotalBirds(),
                'avg_eggs_per_flock' => $this->getAverageEggsPerFlock(),
                'active_flocks' => $this->getActiveFlocksCount(),
                'employees_count' => $this->getEmployeesCount(),
                'feed_inventory' => $this->getFeedInventorySummary(),
                'monthly_data' => $this->getMonthlyData(),
                'recent_activity' => $this->getRecentActivity(),
                'chart_data' => $this->getChartData(),
                'recent_sales' => $this->getRecentSales(),
                'recent_egg_production' => $this->getRecentEggProduction()
            ];
            
            return ['success' => true, 'data' => $metrics];
        } catch (Exception $e) {
            return ['success' => false, 'error' => $e->getMessage()];
        }
    }

    /**
     * Get total revenue (all time)
     */
    public function getTotalRevenue() {
        $query = "SELECT SUM(quantity * price) as total FROM Sales";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row['total'] ?? 0;
    }

    /**
     * Get total expenses (all time)
     */
    public function getTotalExpenses() {
        $query = "SELECT SUM(amount) as total FROM Expenses";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row['total'] ?? 0;
    }

    /**
     * Calculate profit
     */
    public function getProfit() {
        return $this->getTotalRevenue() - $this->getTotalExpenses();
    }

    /**
     * Get total eggs produced (all time)
     */
    public function getTotalEggsProduced() {
        $query = "SELECT SUM(total_eggs) as total FROM EggProduction";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row['total'] ?? 0;
    }

    /**
     * Get total birds across all flocks
     */
    public function getTotalBirds() {
        return $this->flock->getTotalBirds();
    }

    /**
     * Get average eggs per flock
     */
    public function getAverageEggsPerFlock() {
        $query = "SELECT AVG(avg_eggs) as average FROM (
                    SELECT flock_id, AVG(total_eggs) as avg_eggs 
                    FROM EggProduction 
                    GROUP BY flock_id
                  ) as flock_avg";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return round($row['average'] ?? 0, 1);
    }

    /**
     * Get count of active flocks
     */
    public function getActiveFlocksCount() {
        $query = "SELECT COUNT(*) as count FROM Flocks";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row['count'] ?? 0;
    }

    /**
     * Get count of employees
     */
    public function getEmployeesCount() {
        $query = "SELECT COUNT(*) as count FROM Employees";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row['count'] ?? 0;
    }

    /**
     * Get feed inventory summary
     */
    public function getFeedInventorySummary() {
        $query = "SELECT 
                    SUM(quantity_kg) as total_quantity,
                    SUM(cost) as total_cost,
                    COUNT(*) as feed_types
                  FROM Feed";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return [
            'quantity' => $row['total_quantity'] ?? 0,
            'cost' => $row['total_cost'] ?? 0,
            'types' => $row['feed_types'] ?? 0
        ];
    }

    /**
     * Get monthly data for charts
     */
    public function getMonthlyData() {
        $query = "SELECT 
                    DATE_FORMAT(date, '%Y-%m') as month,
                    SUM(CASE WHEN table_type = 'sales' THEN amount ELSE 0 END) as revenue,
                    SUM(CASE WHEN table_type = 'expenses' THEN amount ELSE 0 END) as expenses
                  FROM (
                    SELECT date, (quantity * price) as amount, 'sales' as table_type FROM Sales
                    UNION ALL
                    SELECT date, amount, 'expenses' as table_type FROM Expenses
                  ) as combined_data
                  WHERE date >= DATE_SUB(CURDATE(), INTERVAL 12 MONTH)
                  GROUP BY DATE_FORMAT(date, '%Y-%m')
                  ORDER BY month";
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Get recent activity (last 10 activities)
     */
    public function getRecentActivity() {
        $query = "SELECT 
                    'sale' as type,
                    date,
                    CONCAT('Sale: ', product_type, ' - ', customer_name) as description,
                    (quantity * price) as amount,
                    'green' as color
                  FROM Sales
                  UNION ALL
                  SELECT 
                    'health_record' as type,
                    hr.date,
                    CONCAT('Health: ', hr.treatment_type, ' for flock ', f.breed, ' with ', hr.medicine) as description,
                    CONCAT('$', COALESCE(e.amount, 0)) AS amount,
                    'pink' as color
                  FROM HealthRecords hr
                  JOIN Flocks f ON hr.flock_id = f.flock_id
                  LEFT JOIN Expenses e 
                    ON e.category = 'Medicine'
                    AND e.description LIKE CONCAT('%', medicine, '%')
                    AND e.date = hr.date
                  UNION ALL
                  SELECT 
                    'expense' as type,
                    date,
                    CONCAT('Expense: ', category, ' - ', description) as description,
                    amount,
                    'red' as color
                  FROM Expenses
                  UNION ALL
                  SELECT 
                    'egg_production' as type,
                    date,
                    CONCAT('Eggs: ', ep.total_eggs, ' eggs from flock ', f.breed) as description,
                    ep.total_eggs as amount,
                    'yellow' as color
                  FROM EggProduction ep
                  JOIN Flocks f ON ep.flock_id = f.flock_id
                  UNION ALL
                  SELECT 
                    'feed' as type,
                    date_purchased as date,
                    CONCAT('Feed: ', feed_type, ' - ', quantity_kg, 'kg') as description,
                    cost as amount,
                    'orange' as color
                  FROM Feed
                  UNION ALL
                  SELECT 
                    'employee' as type,
                    hire_date as date,
                    CONCAT('Employee: ', name, ' hired as ', role) as description,
                    salary as amount,
                    'blue' as color
                  FROM Employees
                  UNION ALL
                  SELECT 
                    'flock' as type,
                    start_date as date,
                    CONCAT('Flock: ', breed, ' - ', total_birds, ' birds') as description,
                    total_birds as amount,
                    'purple' as color
                  FROM Flocks
                  ORDER BY date DESC
                  LIMIT 10";
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Get data for charts
     */
    public function getChartData() {
        return [
            'revenue_expenses' => $this->getRevenueExpensesChartData(),
            'egg_production' => $this->getEggProductionChartData(),
            'expenses_breakdown' => $this->getExpensesBreakdownChartData()
        ];
    }

    /**
     * Get revenue vs expenses chart data
     */
    private function getRevenueExpensesChartData() {
        // Generate last 6 months
        $months = [];
        $current = new \DateTime();
        $current->modify('first day of this month');
        for ($i = 0; $i < 6; $i++) {
            $months[] = $current->format('Y-m');
            $current->modify('-1 month');
        }
        $months = array_reverse($months);

        $query = "SELECT 
                    DATE_FORMAT(date, '%Y-%m') as month,
                    SUM(quantity * price) as revenue
                  FROM Sales
                  WHERE date >= DATE_SUB(CURDATE(), INTERVAL 6 MONTH)
                  GROUP BY DATE_FORMAT(date, '%Y-%m')
                  ORDER BY month";
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        $revenue = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $query = "SELECT 
                    DATE_FORMAT(date, '%Y-%m') as month,
                    SUM(amount) as expenses
                  FROM Expenses
                  WHERE date >= DATE_SUB(CURDATE(), INTERVAL 6 MONTH)
                  GROUP BY DATE_FORMAT(date, '%Y-%m')
                  ORDER BY month";
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        $expenses = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $revenue_map = [];
        foreach ($revenue as $r) {
            $revenue_map[$r['month']] = (float)$r['revenue'];
        }

        $expenses_map = [];
        foreach ($expenses as $e) {
            $expenses_map[$e['month']] = (float)$e['expenses'];
        }

        $revenue_data = [];
        $expenses_data = [];
        foreach ($months as $month) {
            $revenue_data[] = $revenue_map[$month] ?? 0;
            $expenses_data[] = $expenses_map[$month] ?? 0;
        }

        return [
            'labels' => $months,
            'revenue' => $revenue_data,
            'expenses' => $expenses_data
        ];
    }

    /**
     * Get egg production chart data
     */
    private function getEggProductionChartData() {
        // Generate last 6 months
        $months = [];
        $current = new \DateTime();
        $current->modify('first day of this month');
        for ($i = 0; $i < 6; $i++) {
            $months[] = $current->format('Y-m');
            $current->modify('-1 month');
        }
        $months = array_reverse($months);

        $query = "SELECT 
                    f.breed,
                    DATE_FORMAT(ep.date, '%Y-%m') as month,
                    SUM(ep.total_eggs) as total_eggs
                  FROM EggProduction ep
                  JOIN Flocks f ON ep.flock_id = f.flock_id
                  WHERE ep.date >= DATE_SUB(CURDATE(), INTERVAL 6 MONTH)
                  GROUP BY f.breed, DATE_FORMAT(ep.date, '%Y-%m')
                  ORDER BY month, breed";
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        $data = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Process data for Chart.js
        $breeds = [];
        $breed_map = [];

        foreach ($data as $row) {
            if (!in_array($row['breed'], $breeds)) {
                $breeds[] = $row['breed'];
            }
            $breed_map[$row['breed']][$row['month']] = (int)$row['total_eggs'];
        }

        $chart_data = [];

        foreach ($breeds as $breed) {
            $breed_data = [];
            foreach ($months as $month) {
                $breed_data[] = $breed_map[$breed][$month] ?? 0;
            }
            $chart_data[] = [
                'label' => $breed,
                'data' => $breed_data
            ];
        }

        return [
            'labels' => $months,
            'datasets' => $chart_data
        ];
    }

    /**
     * Get expenses breakdown chart data
     */
    private function getExpensesBreakdownChartData() {
        $query = "SELECT 
                    category,
                    SUM(amount) as total_amount,
                    COUNT(*) as count
                  FROM Expenses
                  GROUP BY category
                  ORDER BY total_amount DESC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        $data = $stmt->fetchAll(PDO::FETCH_ASSOC);

        return [
            'labels' => array_column($data, 'category'),
            'data' => array_column($data, 'total_amount'),
            'counts' => array_column($data, 'count')
        ];
    }

    /**
     * Get recent sales for dashboard table
     */
    public function getRecentSales($limit = 5) {
        $query = "SELECT 
                    product_type,
                    quantity,
                    price,
                    customer_name,
                    date,
                    (quantity * price) as total_amount
                  FROM Sales
                  ORDER BY date DESC
                  LIMIT ?";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Get recent egg production for dashboard table
     */
    public function getRecentEggProduction($limit = 5) {
        $query = "SELECT 
                    ep.flock_id,
                    f.breed,
                    ep.date,
                    ep.total_eggs,
                    ep.cracked_eggs,
                    (ep.total_eggs - ep.cracked_eggs) as good_eggs
                  FROM EggProduction ep
                  JOIN Flocks f ON ep.flock_id = f.flock_id
                  ORDER BY ep.date DESC
                  LIMIT ?";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>