<?php
$db = new Database();
$conn = $db->getConnection();

$sale = new Sale($conn);

$action = $_GET['action'] ?? 'list';
$message = '';

// Handle form submissions
if ($_POST) {
    if ($action == 'create' || $action == 'edit') {
        $sale->product_type = $_POST['product_type'] ?? '';
        $sale->quantity = $_POST['quantity'] ?? '';
        $sale->price = $_POST['price'] ?? '';
        $sale->date = $_POST['date'] ?? '';
        $sale->customer_name = $_POST['customer_name'] ?? '';
        
        if ($action == 'create') {
            if ($sale->create()) {
                $message = 'Sale record created successfully!';
                $action = 'list';
            } else {
                $message = 'Error creating record.';
            }
        } else {
            $sale->sale_id = $_POST['sale_id'] ?? '';
            if ($sale->update()) {
                $message = 'Sale record updated successfully!';
                $action = 'list';
            } else {
                $message = 'Error updating record.';
            }
        }
    } elseif ($action == 'delete') {
        $sale->sale_id = $_POST['sale_id'] ?? '';
        if ($sale->delete()) {
            $message = 'Record deleted successfully!';
        } else {
            $message = 'Error deleting record.';
        }
        $action = 'list';
    }
}

$page = 'sales';
$page_title = 'Sales Management';
ob_start();
?>

<div class="space-y-6">
    <!-- Page Header -->
    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex justify-between items-center">
            <div>
                <h1 class="text-3xl font-bold text-gray-800">Sales Management</h1>
                <p class="text-gray-600 mt-2">Track and manage sales records</p>
            </div>
            <a href="index.php?page=sales&action=create" 
               class="bg-[#4CAF50] text-white px-6 py-3 rounded-lg hover:bg-[#388E3C] transition">
                <i class="fas fa-plus mr-2"></i>Add Sale
            </a>
        </div>
    </div>

    <?php if ($message): ?>
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
            <?php echo htmlspecialchars($message); ?>
        </div>
    <?php endif; ?>

    <?php if ($action == 'list'): ?>
        <!-- Sales List -->
        <div class="bg-white rounded-lg shadow">
            <div class="p-6">
                <h2 class="text-xl font-semibold text-gray-800 mb-4">All Sales</h2>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Product</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Quantity</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Price</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Customer</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            <?php
                            $stmt = $sale->read();
                            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)):
                            ?>
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    <?php echo date('M d, Y', strtotime($row['date'])); ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                        <?php echo $row['product_type'] == 'Eggs' ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800'; ?>">
                                        <?php echo htmlspecialchars($row['product_type']); ?>
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    <?php echo number_format($row['quantity']); ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    $<?php echo number_format($row['price'], 2); ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                    $<?php echo number_format($row['price'] * $row['quantity'], 2); ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    <?php echo htmlspecialchars($row['customer_name'] ?? 'N/A'); ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                    <a href="index.php?page=sales&action=edit&id=<?php echo $row['sale_id']; ?>" 
                                       class="text-[#4CAF50] hover:text-[#388E3C] mr-3">Edit</a>
                                    <form method="POST" class="inline" onsubmit="return confirm('Are you sure?')">
                                        <input type="hidden" name="sale_id" value="<?php echo $row['sale_id']; ?>">
                                        <button type="submit" name="action" value="delete" 
                                                class="text-red-600 hover:text-red-900">Delete</button>
                                    </form>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    <?php elseif ($action == 'create' || $action == 'edit'): ?>
        <!-- Create/Edit Form -->
        <div class="bg-white rounded-lg shadow p-6">
            <h2 class="text-xl font-semibold text-gray-800 mb-4">
                <?php echo $action == 'create' ? 'Add New Sale' : 'Edit Sale'; ?>
            </h2>
            
            <?php
            $edit_data = null;
            if ($action == 'edit' && isset($_GET['id'])) {
                $sale->sale_id = $_GET['id'];
                $edit_data = $sale->readOne();
            }
            ?>
            
            <form method="POST" class="space-y-6">
                <?php if ($action == 'edit'): ?>
                    <input type="hidden" name="sale_id" value="<?php echo $edit_data['sale_id']; ?>">
                <?php endif; ?>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="product_type" class="block text-sm font-medium text-gray-700 mb-2">Product Type</label>
                        <select id="product_type" name="product_type" required 
                                class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:border-[#4CAF50]">
                            <option value="">Select Product</option>
                            <option value="Eggs" <?php echo ($edit_data && $edit_data['product_type'] == 'Eggs') ? 'selected' : ''; ?>>Eggs</option>
                            <option value="Meat" <?php echo ($edit_data && $edit_data['product_type'] == 'Meat') ? 'selected' : ''; ?>>Meat</option>
                        </select>
                    </div>
                    
                    <div>
                        <label for="quantity" class="block text-sm font-medium text-gray-700 mb-2">Quantity</label>
                        <input type="number" id="quantity" name="quantity" required min="1"
                               value="<?php echo $edit_data ? $edit_data['quantity'] : ''; ?>"
                               class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:border-[#4CAF50]">
                    </div>
                    
                    <div>
                        <label for="price" class="block text-sm font-medium text-gray-700 mb-2">Price per Unit ($)</label>
                        <input type="number" id="price" name="price" required min="0" step="0.01"
                               value="<?php echo $edit_data ? $edit_data['price'] : ''; ?>"
                               class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:border-[#4CAF50]">
                    </div>
                    
                    <div>
                        <label for="date" class="block text-sm font-medium text-gray-700 mb-2">Sale Date</label>
                        <input type="date" id="date" name="date" required 
                               value="<?php echo $edit_data ? $edit_data['date'] : date('Y-m-d'); ?>"
                               class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:border-[#4CAF50]">
                    </div>
                    
                    <div class="md:col-span-2">
                        <label for="customer_name" class="block text-sm font-medium text-gray-700 mb-2">Customer Name</label>
                        <input type="text" id="customer_name" name="customer_name" 
                               value="<?php echo $edit_data ? htmlspecialchars($edit_data['customer_name']) : ''; ?>"
                               class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:border-[#4CAF50]"
                               placeholder="Customer name (optional)">
                    </div>
                </div>
                
                <div class="flex justify-end space-x-4">
                    <a href="index.php?page=sales" 
                       class="bg-gray-300 text-gray-700 px-6 py-3 rounded-lg hover:bg-gray-400 transition">
                        Cancel
                    </a>
                    <button type="submit" 
                            class="bg-[#4CAF50] text-white px-6 py-3 rounded-lg hover:bg-[#388E3C] transition">
                        <?php echo $action == 'create' ? 'Create' : 'Update'; ?>
                    </button>
                </div>
            </form>
        </div>
    <?php endif; ?>
</div>

<?php
$content = ob_get_clean();
include 'views/dashboard/layout.php';
?>
