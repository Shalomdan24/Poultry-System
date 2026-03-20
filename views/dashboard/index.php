<?php
$db = new Database();
$conn = $db->getConnection();

// Initialize dashboard controller
$dashboard_controller = new DashboardController($conn);

// Get initial dashboard data
$metrics = $dashboard_controller->getDashboardMetrics();
$dashboard_data = $metrics['success'] ? $metrics['data'] : [];

// Get recent data for tables
$recent_sales = $dashboard_controller->getRecentSales(5);
$recent_egg_production = $dashboard_controller->getRecentEggProduction(5);

$page = 'dashboard';
$page_title = 'Dashboard';
ob_start();
?>

<div class="space-y-6">
    <!-- Page Header with Refresh Button -->
    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex justify-between items-center">
            <div>
                <h1 class="text-3xl font-bold text-gray-800">Dashboard Overview</h1>
                <p class="text-gray-600 mt-2">Real-time insights into your poultry farm operations</p>
            </div>
            <div class="flex items-center space-x-3">
                <div class="text-sm text-gray-500">
                    <span id="last-update">Last updated: Just now</span>
                </div>
                <button id="refresh-btn" class="bg-[#4CAF50] hover:bg-[#388E3C] text-white px-4 py-2 rounded-lg transition-colors duration-200 flex items-center space-x-2">
                    <i class="fas fa-sync-alt"></i>
                    <span>Refresh</span>
                </button>
            </div>
        </div>
    </div>

    <!-- Metrics Cards in Responsive Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        <!-- Total Revenue -->
        <div class="bg-white rounded-lg shadow p-6 hover:shadow-lg transition-shadow duration-200 h-32 flex items-center">
            <div class="flex items-center justify-between w-full">
                <div class="flex items-center">
                    <div class="p-3 rounded-full bg-green-100">
                        <i class="fas fa-dollar-sign text-green-600 text-xl"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Total Revenue</p>
                        <p class="text-2xl font-bold text-gray-900" id="total-revenue">$<?php echo number_format($dashboard_data['revenue'] ?? 0, 2); ?></p>
                    </div>
                </div>
                <div class="text-right">
                    <div class="text-xs text-gray-500">All Time</div>
                </div>
            </div>
        </div>

        <!-- Total Expenses -->
        <div class="bg-white rounded-lg shadow p-6 hover:shadow-lg transition-shadow duration-200 h-32 flex items-center">
            <div class="flex items-center justify-between w-full">
                <div class="flex items-center">
                    <div class="p-3 rounded-full bg-red-100">
                        <i class="fas fa-exclamation-triangle text-red-600 text-xl"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Total Expenses</p>
                        <p class="text-2xl font-bold text-gray-900" id="total-expenses">$<?php echo number_format($dashboard_data['expenses'] ?? 0, 2); ?></p>
                    </div>
                </div>
                <div class="text-right">
                    <div class="text-xs text-gray-500">All Time</div>
                </div>
            </div>
        </div>

        <!-- Profit -->
        <div class="bg-white rounded-lg shadow p-6 hover:shadow-lg transition-shadow duration-200 h-32 flex items-center">
            <div class="flex items-center justify-between w-full">
                <div class="flex items-center">
                    <div class="p-3 rounded-full bg-blue-100">
                        <i class="fas fa-chart-line text-blue-600 text-xl"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Net Profit</p>
                        <p class="text-2xl font-bold text-gray-900" id="net-profit">$<?php echo number_format($dashboard_data['profit'] ?? 0, 2); ?></p>
                    </div>
                </div>
                <div class="text-right">
                    <div class="text-xs text-gray-500">All Time</div>
                </div>
            </div>
        </div>

        <!-- Total Eggs -->
        <div class="bg-white rounded-lg shadow p-6 hover:shadow-lg transition-shadow duration-200 h-32 flex items-center">
            <div class="flex items-center justify-between w-full">
                <div class="flex items-center">
                    <div class="p-3 rounded-full bg-yellow-100">
                        <i class="fas fa-egg text-yellow-600 text-xl"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Total Eggs</p>
                        <p class="text-2xl font-bold text-gray-900" id="total-eggs"><?php echo number_format($dashboard_data['total_eggs'] ?? 0); ?></p>
                    </div>
                </div>
                <div class="text-right">
                    <div class="text-xs text-gray-500">All Time</div>
                </div>
            </div>
        </div>

        <!-- Total Birds -->
        <div class="bg-white rounded-lg shadow p-6 hover:shadow-lg transition-shadow duration-200 h-32 flex items-center">
            <div class="flex items-center justify-between w-full">
                <div class="flex items-center">
                    <div class="p-3 rounded-full bg-emerald-100">
                        <i class="fas fa-feather text-emerald-600 text-xl"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Total Birds</p>
                        <p class="text-2xl font-bold text-gray-900" id="total-birds"><?php echo number_format($dashboard_data['total_birds'] ?? 0); ?></p>
                    </div>
                </div>
                <div class="text-right">
                    <div class="text-xs text-gray-500">All Time</div>
                </div>
            </div>
        </div>

        <!-- Average Eggs per Flock -->
        <div class="bg-white rounded-lg shadow p-6 hover:shadow-lg transition-shadow duration-200 h-32 flex items-center">
            <div class="flex items-center justify-between w-full">
                <div class="flex items-center">
                    <div class="p-3 rounded-full bg-purple-100">
                        <i class="fas fa-calculator text-purple-600 text-xl"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Avg Eggs/Flock</p>
                        <p class="text-2xl font-bold text-gray-900" id="avg-eggs-flock"><?php echo number_format($dashboard_data['avg_eggs_per_flock'] ?? 0, 1); ?></p>
                    </div>
                </div>
                <div class="text-right">
                    <div class="text-xs text-gray-500">All Time</div>
                </div>
            </div>
        </div>

        <!-- Active Flocks -->
        <div class="bg-white rounded-lg shadow p-6 hover:shadow-lg transition-shadow duration-200 h-32 flex items-center">
            <div class="flex items-center justify-between w-full">
                <div class="flex items-center">
                    <div class="p-3 rounded-full bg-indigo-100">
                        <i class="fas fa-feather text-indigo-600 text-xl"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Active Flocks</p>
                        <p class="text-2xl font-bold text-gray-900" id="active-flocks"><?php echo number_format($dashboard_data['active_flocks'] ?? 0); ?></p>
                    </div>
                </div>
                <div class="text-right">
                    <div class="text-xs text-gray-500">All Time</div>
                </div>
            </div>
        </div>

        <!-- Employees -->
        <div class="bg-white rounded-lg shadow p-6 hover:shadow-lg transition-shadow duration-200 h-32 flex items-center">
            <div class="flex items-center justify-between w-full">
                <div class="flex items-center">
                    <div class="p-3 rounded-full bg-pink-100">
                        <i class="fas fa-users text-pink-600 text-xl"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Employees</p>
                        <p class="text-2xl font-bold text-gray-900" id="employees-count"><?php echo number_format($dashboard_data['employees_count'] ?? 0); ?></p>
                    </div>
                </div>
                <div class="text-right">
                    <div class="text-xs text-gray-500">All Time</div>
                </div>
            </div>
        </div>

        <!-- Feed Inventory -->
        <div class="bg-white rounded-lg shadow p-6 hover:shadow-lg transition-shadow duration-200 h-32 flex items-center">
            <div class="flex items-center justify-between w-full">
                <div class="flex items-center">
                    <div class="p-3 rounded-full bg-orange-100">
                        <i class="fas fa-wheat-awn text-orange-600 text-xl"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Feed Stock</p>
                        <p class="text-2xl font-bold text-gray-900" id="feed-stock"><?php echo number_format($dashboard_data['feed_inventory']['quantity'] ?? 0, 1); ?> kg</p>
                        <p class="text-sm text-gray-500">$<?php echo number_format($dashboard_data['feed_inventory']['cost'] ?? 0, 2); ?></p>
                    </div>
                </div>
                <div class="text-right">
                    <div class="text-xs text-gray-500">All Time</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts Section -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Revenue vs Expenses Chart -->
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Revenue vs Expenses (6 Months)</h3>
            <div class="h-64">
                <canvas id="revenueExpensesChart"></canvas>
            </div>
            <!-- Revenue vs Expenses Data Table -->
            <div class="mt-4">
                <h4 class="text-sm font-medium text-gray-700 mb-2">Monthly Data</h4>
                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-3 py-2 text-left font-medium text-gray-500">Month</th>
                                <th class="px-3 py-2 text-left font-medium text-gray-500">Revenue</th>
                                <th class="px-3 py-2 text-left font-medium text-gray-500">Expenses</th>
                                <th class="px-3 py-2 text-left font-medium text-gray-500">Profit</th>
                            </tr>
                        </thead>
                        <tbody id="revenue-expenses-table" class="divide-y divide-gray-200">
                            <!-- Data will be populated by JavaScript -->
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Egg Production Chart -->
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Egg Production by Breed (6 Months)</h3>
            <div class="h-64">
                <canvas id="eggProductionChart"></canvas>
            </div>
            <!-- Egg Production Data Table -->
            <div class="mt-4">
                <h4 class="text-sm font-medium text-gray-700 mb-2">Production Summary</h4>
                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-3 py-2 text-left font-medium text-gray-500">Breed</th>
                                <th class="px-3 py-2 text-left font-medium text-gray-500">Total Eggs</th>
                                <th class="px-3 py-2 text-left font-medium text-gray-500">Avg/Month</th>
                            </tr>
                        </thead>
                        <tbody id="egg-production-table" class="divide-y divide-gray-200">
                            <!-- Data will be populated by JavaScript -->
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Expenses Breakdown Chart -->
    <div class="bg-white rounded-lg shadow p-6">
        <h3 class="text-lg font-semibold text-gray-800 mb-4">Expenses Breakdown by Category</h3>
        <div class="h-80">
            <canvas id="expensesBreakdownChart"></canvas>
        </div>
        <!-- Expenses Breakdown Data Table -->
        <div class="mt-4">
            <h4 class="text-sm font-medium text-gray-700 mb-2">Category Details</h4>
            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-3 py-2 text-left font-medium text-gray-500">Category</th>
                            <th class="px-3 py-2 text-left font-medium text-gray-500">Total Amount</th>
                            <th class="px-3 py-2 text-left font-medium text-gray-500">Percentage</th>
                            <th class="px-3 py-2 text-left font-medium text-gray-500">Count</th>
                        </tr>
                    </thead>
                    <tbody id="expenses-breakdown-table" class="divide-y divide-gray-200">
                        <!-- Data will be populated by JavaScript -->
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    
        <!-- Recent Activities Section -->
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-lg font-semibold text-gray-800">Recent Activities</h3>
                <span class="text-sm text-gray-500">Last 10 activities across all operations</span>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                            <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Type</th>
                            <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Description</th>
                            <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Amount/Quantity</th>
                            <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200" id="recent-activities-table">
                        <!-- Data will be populated by JavaScript -->
                    </tbody>
                </table>
            </div>
        </div>
    
        <!-- Recent Sales & Egg Production Tables -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Recent Sales -->
            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg font-semibold text-gray-800">Recent Sales</h3>
                    <a href="index.php?page=sales" class="text-[#4CAF50] hover:text-[#388E3C] text-sm font-medium">View All</a>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Product</th>
                                <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Qty</th>
                                <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Price</th>
                                <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total</th>
                                <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200" id="recent-sales-table">
                            <?php if (empty($recent_sales)): ?>
                                <tr>
                                    <td colspan="5" class="px-3 py-4 text-center text-gray-500">No recent sales</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($recent_sales as $sale): ?>
                                    <tr>
                                        <td class="px-3 py-2 whitespace-nowrap text-sm font-medium text-gray-900"><?php echo htmlspecialchars($sale['product_type']); ?></td>
                                        <td class="px-3 py-2 whitespace-nowrap text-sm text-gray-500"><?php echo $sale['quantity']; ?></td>
                                        <td class="px-3 py-2 whitespace-nowrap text-sm text-gray-500">$<?php echo number_format($sale['price'], 2); ?></td>
                                        <td class="px-3 py-2 whitespace-nowrap text-sm font-medium text-green-600">$<?php echo number_format($sale['total_amount'], 2); ?></td>
                                        <td class="px-3 py-2 whitespace-nowrap text-sm text-gray-500"><?php echo date('M d', strtotime($sale['date'])); ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
    
            <!-- Recent Egg Production -->
            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg font-semibold text-gray-800">Recent Egg Production</h3>
                    <a href="index.php?page=eggs" class="text-[#4CAF50] hover:text-[#388E3C] text-sm font-medium">View All</a>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Flock ID</th>
                                <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Breed</th>
                                <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                                <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total Eggs</th>
                                <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Good Eggs</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200" id="recent-egg-table">
                            <?php if (empty($recent_egg_production)): ?>
                                <tr>
                                    <td colspan="5" class="px-3 py-4 text-center text-gray-500">No recent productions</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($recent_egg_production as $prod): ?>
                                    <tr>
                                        <td class="px-3 py-2 whitespace-nowrap text-sm text-gray-900">#<?php echo $prod['flock_id']; ?></td>
                                        <td class="px-3 py-2 whitespace-nowrap text-sm text-gray-900"><?php echo htmlspecialchars($prod['breed']); ?></td>
                                        <td class="px-3 py-2 whitespace-nowrap text-sm text-gray-500"><?php echo date('M d', strtotime($prod['date'])); ?></td>
                                        <td class="px-3 py-2 whitespace-nowrap text-sm font-medium text-yellow-600"><?php echo $prod['total_eggs']; ?></td>
                                        <td class="px-3 py-2 whitespace-nowrap text-sm font-medium text-green-600"><?php echo $prod['good_eggs']; ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    
        <!-- Quick Actions -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            <a href="index.php?page=flocks&action=create" class="bg-white rounded-lg shadow p-6 hover:shadow-lg transition-all duration-200 transform hover:-translate-y-1 cursor-pointer group">
                <div class="text-center">
                    <div class="p-3 rounded-full bg-blue-500 bg-opacity-10 mx-auto w-16 h-16 flex items-center justify-center group-hover:bg-opacity-20 transition-all duration-200">
                        <i class="fas fa-plus text-blue-500 text-2xl"></i>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-800 mt-4 group-hover:text-blue-500 transition-colors duration-200">New Flock</h3>
                    <p class="text-gray-600 text-sm mt-2">Register a new flock</p>
                </div>
            </a>
    
            <a href="index.php?page=expenses&action=create" class="bg-white rounded-lg shadow p-6 hover:shadow-lg transition-all duration-200 transform hover:-translate-y-1 cursor-pointer group">
                <div class="text-center">
                    <div class="p-3 rounded-full bg-red-500 bg-opacity-10 mx-auto w-16 h-16 flex items-center justify-center group-hover:bg-opacity-20 transition-all duration-200">
                        <i class="fas fa-plus text-red-500 text-2xl"></i>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-800 mt-4 group-hover:text-red-500 transition-colors duration-200">Record Expense</h3>
                    <p class="text-gray-600 text-sm mt-2">Add new expense</p>
                </div>
            </a>
    
            <a href="index.php?page=sales&action=create" class="bg-white rounded-lg shadow p-6 hover:shadow-lg transition-all duration-200 transform hover:-translate-y-1 cursor-pointer group">
                <div class="text-center">
                    <div class="p-3 rounded-full bg-green-500 bg-opacity-10 mx-auto w-16 h-16 flex items-center justify-center group-hover:bg-opacity-20 transition-all duration-200">
                        <i class="fas fa-plus text-green-500 text-2xl"></i>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-800 mt-4 group-hover:text-green-500 transition-colors duration-200">Record Sale</h3>
                    <p class="text-gray-600 text-sm mt-2">Add new sale</p>
                </div>
            </a>
        </div>
    </div>
    
    <!-- Chart.js Library -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    <!-- Dashboard JavaScript -->
    <script>
    // Dashboard data and charts
    let dashboardCharts = {};
    let autoRefreshInterval;
    
    // Initialize dashboard
    document.addEventListener('DOMContentLoaded', function() {
        initializeCharts();
        startAutoRefresh();
        setupEventListeners();
    });
    
    // Setup event listeners
    function setupEventListeners() {
        const refreshBtn = document.getElementById('refresh-btn');
        if (refreshBtn) {
            refreshBtn.addEventListener('click', refreshDashboard);
        }
    }
    
    // Initialize all charts
    function initializeCharts() {
        // Revenue vs Expenses Chart
        const revenueCtx = document.getElementById('revenueExpensesChart');
        if (revenueCtx) {
            dashboardCharts.revenueExpenses = new Chart(revenueCtx, {
                type: 'bar',
                data: {
                    labels: [],
                    datasets: [
                        {
                            label: 'Revenue',
                            data: [],
                            backgroundColor: 'rgba(34, 197, 94, 0.8)',
                            borderColor: 'rgba(34, 197, 94, 1)',
                            borderWidth: 1
                        },
                        {
                            label: 'Expenses',
                            data: [],
                            backgroundColor: 'rgba(239, 68, 68, 0.8)',
                            borderColor: 'rgba(239, 68, 68, 1)',
                            borderWidth: 1
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                callback: function(value) {
                                    return '$' + value.toLocaleString();
                                }
                            }
                        }
                    },
                    plugins: {
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    return context.dataset.label + ': $' + context.parsed.y.toLocaleString();
                                }
                            }
                        }
                    }
                }
            });
        }
    
        // Egg Production Chart
        const eggCtx = document.getElementById('eggProductionChart');
        if (eggCtx) {
            dashboardCharts.eggProduction = new Chart(eggCtx, {
                type: 'line',
                data: {
                    labels: [],
                    datasets: []
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                callback: function(value) {
                                    return value.toLocaleString();
                                }
                            }
                        }
                    },
                    plugins: {
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    return context.dataset.label + ': ' + context.parsed.y.toLocaleString() + ' eggs';
                                }
                            }
                        }
                    }
                }
            });
        }
    
        // Expenses Breakdown Chart
        const expensesCtx = document.getElementById('expensesBreakdownChart');
        if (expensesCtx) {
            dashboardCharts.expensesBreakdown = new Chart(expensesCtx, {
                type: 'doughnut',
                data: {
                    labels: [],
                    datasets: [{
                        data: [],
                        backgroundColor: [
                            '#EF4444', '#F59E0B', '#10B981', '#3B82F6', '#8B5CF6',
                            '#EC4899', '#06B6D4', '#84CC16', '#F97316', '#6366F1'
                        ],
                        borderWidth: 2,
                        borderColor: '#ffffff'
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    const total = context.dataset.data.reduce((a, b) => a + b, 0);
                                    const percentage = ((context.parsed / total) * 100).toFixed(1);
                                    return context.label + ': $' + context.parsed.toLocaleString() + ' (' + percentage + '%)';
                                }
                            }
                        },
                        legend: {
                            position: 'bottom',
                            labels: {
                                padding: 20,
                                usePointStyle: true
                            }
                        }
                    }
                }
            });
        }
    
        // Initialize charts with initial data
        updateCharts(<?php echo json_encode($dashboard_data['chart_data']); ?>);
        updateRecentSalesTable(<?php echo json_encode($recent_sales); ?>);
        updateRecentEggProductionTable(<?php echo json_encode($recent_egg_production); ?>);
        updateRecentActivitiesTable(<?php echo json_encode($dashboard_data['recent_activity']); ?>);
    }
    
    // Start auto-refresh
    function startAutoRefresh() {
        // Refresh every 30 seconds
        autoRefreshInterval = setInterval(refreshDashboard, 30000);
    }
    
    // Refresh dashboard data
    async function refreshDashboard() {
        try {
            const response = await fetch('api/dashboard_metrics.php');
            const data = await response.json();
            
            if (data.success) {
                updateDashboardMetrics(data.data);
                updateCharts(data.data.chart_data);
                updateRecentSalesTable(data.data.recent_sales);
                updateRecentEggProductionTable(data.data.recent_egg_production);
                updateLastUpdateTime();
            } else {
                console.error('Failed to refresh dashboard:', data.error);
            }
        } catch (error) {
            console.error('Error refreshing dashboard:', error);
        }
    }
    
    // Update dashboard metrics
    function updateDashboardMetrics(metrics) {
        // Update metric cards
        updateElement('total-revenue', '$' + metrics.revenue.toLocaleString(undefined, {minimumFractionDigits: 2, maximumFractionDigits: 2}));
        updateElement('total-expenses', '$' + metrics.expenses.toLocaleString(undefined, {minimumFractionDigits: 2, maximumFractionDigits: 2}));
        updateElement('net-profit', '$' + metrics.profit.toLocaleString(undefined, {minimumFractionDigits: 2, maximumFractionDigits: 2}));
        updateElement('total-eggs', metrics.total_eggs.toLocaleString());
        updateElement('total-birds', metrics.total_birds.toLocaleString());
        updateElement('avg-eggs-flock', metrics.avg_eggs_per_flock.toFixed(1));
        updateElement('active-flocks', metrics.active_flocks.toLocaleString());
        updateElement('employees-count', metrics.employees_count.toLocaleString());
        updateElement('feed-stock', metrics.feed_inventory.quantity.toFixed(1) + ' kg');
        
        // Update feed cost
        const feedCostElement = document.querySelector('#feed-stock + p');
        if (feedCostElement) {
            feedCostElement.textContent = '$' + metrics.feed_inventory.cost.toLocaleString(undefined, {minimumFractionDigits: 2, maximumFractionDigits: 2});
        }
        
        // Update Recent Activities table
        if (metrics.recent_activity) {
            updateRecentActivitiesTable(metrics.recent_activity);
        }
    }
    
    // Update charts with new data
    function updateCharts(chartData) {
        // Update Revenue vs Expenses Chart
        if (dashboardCharts.revenueExpenses && chartData.revenue_expenses) {
            dashboardCharts.revenueExpenses.data.labels = chartData.revenue_expenses.labels;
            dashboardCharts.revenueExpenses.data.datasets[0].data = chartData.revenue_expenses.revenue;
            dashboardCharts.revenueExpenses.data.datasets[1].data = chartData.revenue_expenses.expenses;
            dashboardCharts.revenueExpenses.update();
            
            // Update Revenue vs Expenses table
            updateRevenueExpensesTable(chartData.revenue_expenses);
        }
    
        // Update Egg Production Chart
        if (dashboardCharts.eggProduction && chartData.egg_production) {
            dashboardCharts.eggProduction.data.labels = chartData.egg_production.labels;
            dashboardCharts.eggProduction.data.datasets = chartData.egg_production.datasets.map((dataset, index) => ({
                ...dataset,
                borderColor: ['#EF4444', '#F59E0B', '#10B981', '#3B82F6', '#8B5CF6'][index % 5],
                backgroundColor: ['#EF4444', '#F59E0B', '#10B981', '#3B82F6', '#8B5CF6'][index % 5],
                fill: false,
                tension: 0.1
            }));
            dashboardCharts.eggProduction.update();
            
            // Update Egg Production table
            updateEggProductionTable(chartData.egg_production);
        }
    
        // Update Expenses Breakdown Chart
        if (dashboardCharts.expensesBreakdown && chartData.expenses_breakdown) {
            dashboardCharts.expensesBreakdown.data.labels = chartData.expenses_breakdown.labels;
            dashboardCharts.expensesBreakdown.data.datasets[0].data = chartData.expenses_breakdown.data;
            dashboardCharts.expensesBreakdown.update();
            
            // Update Expenses Breakdown table
            updateExpensesBreakdownTable(chartData.expenses_breakdown);
        }
    }
    
    // Update Revenue vs Expenses table
    function updateRevenueExpensesTable(data) {
        const tableBody = document.getElementById('revenue-expenses-table');
        if (!tableBody || !data.labels) return;
        
        let html = '';
        for (let i = 0; i < data.labels.length; i++) {
            const month = data.labels[i];
            const revenue = data.revenue[i] || 0;
            const expenses = data.expenses[i] || 0;
            const profit = revenue - expenses;
            
            html += `
                <tr class="hover:bg-gray-50">
                    <td class="px-3 py-2 text-sm text-gray-900">${month}</td>
                    <td class="px-3 py-2 text-sm font-medium text-green-600">$${revenue.toLocaleString(undefined, {minimumFractionDigits: 2, maximumFractionDigits: 2})}</td>
                    <td class="px-3 py-2 text-sm font-medium text-red-600">$${expenses.toLocaleString(undefined, {minimumFractionDigits: 2, maximumFractionDigits: 2})}</td>
                    <td class="px-3 py-2 text-sm font-medium ${profit >= 0 ? 'text-green-600' : 'text-red-600'}">$${profit.toLocaleString(undefined, {minimumFractionDigits: 2, maximumFractionDigits: 2})}</td>
                </tr>
            `;
        }
        
        if (html === '') {
            html = '<tr><td colspan="4" class="px-3 py-4 text-center text-gray-500">No data available</td></tr>';
        }
        
        tableBody.innerHTML = html;
    }
    
    // Update Egg Production table
    function updateEggProductionTable(data) {
        const tableBody = document.getElementById('egg-production-table');
        if (!tableBody || !data.datasets) return;
        
        let html = '';
        for (const dataset of data.datasets) {
            const breed = dataset.label;
            const totalEggs = dataset.data.reduce((sum, val) => sum + val, 0);
            const avgPerMonth = totalEggs / (data.labels.length || 1);
            
            html += `
                <tr class="hover:bg-gray-50">
                    <td class="px-3 py-2 text-sm font-medium text-gray-900">${breed}</td>
                    <td class="px-3 py-2 text-sm text-gray-600">${totalEggs.toLocaleString()}</td>
                    <td class="px-3 py-2 text-sm text-gray-600">${avgPerMonth.toFixed(0)}</td>
                </tr>
            `;
        }
        
        if (html === '') {
            html = '<tr><td colspan="3" class="px-3 py-4 text-center text-gray-500">No data available</td></tr>';
        }
        
        tableBody.innerHTML = html;
    }
    
    // Update Expenses Breakdown table
function updateExpensesBreakdownTable(data) {
    const tableBody = document.getElementById('expenses-breakdown-table');
    if (!tableBody || !data || !data.labels || !data.data) return;

    // Ensure we sum numeric values, even if they arrive as strings (e.g., "1,234.56")
    const total = data.data.reduce((sum, val) => {
        const n = typeof val === 'string' ? parseFloat(val.replace(/,/g, '')) : Number(val);
        return sum + (isNaN(n) ? 0 : n);
    }, 0);

    let html = '';
    for (let i = 0; i < data.labels.length; i++) {
        const category = data.labels[i];

        // Coerce each amount to a number safely
        const rawAmount = data.data[i];
        const amountNum = (() => {
            const n = typeof rawAmount === 'string' ? parseFloat(rawAmount.replace(/,/g, '')) : Number(rawAmount);
            return isNaN(n) ? 0 : n;
        })();

        // Correct percentage calculation against numeric total
        const percentageNum = total > 0 ? (amountNum / total) * 100 : 0;

        const count = data.counts ? (Number(data.counts[i]) || 0) : 0;

        html += `
            <tr class="hover:bg-gray-50">
                <td class="px-3 py-2 text-sm font-medium text-gray-900">${category}</td>
                <td class="px-3 py-2 text-sm font-medium text-red-600">$${amountNum.toLocaleString(undefined, {minimumFractionDigits: 2, maximumFractionDigits: 2})}</td>
                <td class="px-3 py-2 text-sm text-gray-600">${percentageNum.toFixed(1)}%</td>
                <td class="px-3 py-2 text-sm text-gray-600">${count}</td>
            </tr>
        `;
    }

    if (html === '') {
        html = '<tr><td colspan="4" class="px-3 py-4 text-center text-gray-500">No data available</td></tr>';
    }

    tableBody.innerHTML = html;
}
   
    // Update Recent Activities table
    function updateRecentActivitiesTable(activities) {
        const tableBody = document.getElementById('recent-activities-table');
        if (!tableBody || !activities) return;
        
        let html = '';
        for (const activity of activities) {
            const date = new Date(activity.date).toLocaleDateString('en-US', { 
                month: 'short', 
                day: 'numeric',
                hour: '2-digit',
                minute: '2-digit'
            });
            
            const typeIcon = getActivityTypeIcon(activity.type);
            const typeColor = getActivityTypeColor(activity.type);
            const amount = activity.amount || 0;
            
            html += `
                <tr class="hover:bg-gray-50">
                    <td class="px-3 py-2 text-sm text-gray-600">${date}</td>
                    <td class="px-3 py-2 text-sm">
                        <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium ${typeColor}">
                            ${typeIcon} ${activity.type.replace('_', ' ').toUpperCase()}
                        </span>
                    </td>
                    <td class="px-3 py-2 text-sm text-gray-900">${activity.description}</td>
                    <td class="px-3 py-2 text-sm font-medium ${getAmountColor(activity.type)}">
                        ${formatAmount(activity.type, amount)}
                    </td>
                    <td class="px-3 py-2 text-sm">
                        <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">
                            Completed
                        </span>
                    </td>
                </tr>
            `;
        }
        
        if (html === '') {
            html = '<tr><td colspan="5" class="px-3 py-4 text-center text-gray-500">No recent activities</td></tr>';
        }
        
        tableBody.innerHTML = html;
    }
    
    // Update Recent Sales table
    function updateRecentSalesTable(sales) {
        const tableBody = document.getElementById('recent-sales-table');
        if (!tableBody) return;
        
        let html = '';
        for (const sale of sales) {
            const dateStr = new Date(sale.date).toLocaleDateString('en-US', { month: 'short', day: 'numeric' });
            html += `
                <tr class="hover:bg-gray-50">
                    <td class="px-3 py-2 text-sm font-medium text-gray-900">${sale.product_type}</td>
                    <td class="px-3 py-2 text-sm text-gray-500">${sale.quantity}</td>
                    <td class="px-3 py-2 text-sm text-gray-500">$${parseFloat(sale.price).toFixed(2)}</td>
                    <td class="px-3 py-2 text-sm font-medium text-green-600">$${parseFloat(sale.total_amount).toFixed(2)}</td>
                    <td class="px-3 py-2 text-sm text-gray-500">${dateStr}</td>
                </tr>
            `;
        }
        
        if (html === '') {
            html = '<tr><td colspan="5" class="px-3 py-4 text-center text-gray-500">No recent sales</td></tr>';
        }
        
        tableBody.innerHTML = html;
    }
    
    // Update Recent Egg Production table
    function updateRecentEggProductionTable(productions) {
        const tableBody = document.getElementById('recent-egg-table');
        if (!tableBody) return;
        
        let html = '';
        for (const prod of productions) {
            const dateStr = new Date(prod.date).toLocaleDateString('en-US', { month: 'short', day: 'numeric' });
            html += `
                <tr class="hover:bg-gray-50">
                    <td class="px-3 py-2 text-sm text-gray-900">#${prod.flock_id}</td>
                    <td class="px-3 py-2 text-sm text-gray-900">${prod.breed}</td>
                    <td class="px-3 py-2 text-sm text-gray-500">${dateStr}</td>
                    <td class="px-3 py-2 text-sm font-medium text-yellow-600">${prod.total_eggs}</td>
                    <td class="px-3 py-2 text-sm font-medium text-green-600">${prod.good_eggs}</td>
                </tr>
            `;
        }
        
        if (html === '') {
            html = '<tr><td colspan="5" class="px-3 py-4 text-center text-gray-500">No recent productions</td></tr>';
        }
        
        tableBody.innerHTML = html;
    }
    
    // Helper function to get activity type icon
    function getActivityTypeIcon(type) {
        const icons = {
            'sale': '💰',
            'expense': '💸',
            'egg_production': '🥚',
            'feed': '🌾',
            'employee': '👷',
            'flock': '🐔'
        };
        return icons[type] || '📋';
    }
    
    // Helper function to get activity type color
    function getActivityTypeColor(type) {
        const colors = {
            'sale': 'bg-green-100 text-green-800',
            'expense': 'bg-red-100 text-red-800',
            'egg_production': 'bg-yellow-100 text-yellow-800',
            'feed': 'bg-orange-100 text-orange-800',
            'employee': 'bg-blue-100 text-blue-800',
            'flock': 'bg-purple-100 text-purple-800'
        };
        return colors[type] || 'bg-gray-100 text-gray-800';
    }
    
    // Helper function to get amount color
    function getAmountColor(type) {
        const colors = {
            'sale': 'text-green-600',
            'expense': 'text-red-600',
            'egg_production': 'text-yellow-600',
            'feed': 'text-orange-600',
            'employee': 'text-blue-600',
            'flock': 'text-purple-600'
        };
        return colors[type] || 'text-gray-600';
    }
    
    // Helper function to format amount based on type
    function formatAmount(type, amount) {
        if (type === 'sale' || type === 'expense' || type === 'feed') {
            return '$' + amount.toLocaleString(undefined, {minimumFractionDigits: 2, maximumFractionDigits: 2});
        } else if (type === 'egg_production') {
            return amount.toLocaleString() + ' eggs';
        } else {
            return amount.toLocaleString();
        }
    }
    
    // Update element text content
    function updateElement(id, text) {
        const element = document.getElementById(id);
        if (element) {
            element.textContent = text;
        }
    }
    
    // Update last update time
    function updateLastUpdateTime() {
        const lastUpdateElement = document.getElementById('last-update');
        if (lastUpdateElement) {
            const now = new Date();
            lastUpdateElement.textContent = 'Last updated: ' + now.toLocaleTimeString();
        }
    }
    
    // Cleanup on page unload
    window.addEventListener('beforeunload', function() {
        if (autoRefreshInterval) {
            clearInterval(autoRefreshInterval);
        }
    });
    </script>
    
    <?php
    $content = ob_get_clean();
    include 'views/dashboard/layout.php';
    ?>
