<?php
$db = new Database();
$conn = $db->getConnection();

$feed = new Feed($conn);

$action = $_GET['action'] ?? 'list';
$message = '';

// Handle form submissions
if ($_POST) {
    if ($action == 'create' || $action == 'edit') {
        $feed->feed_type = $_POST['feed_type'] ?? '';
        $feed->quantity_kg = $_POST['quantity_kg'] ?? '';
        $feed->cost = $_POST['cost'] ?? '';
        $feed->date_purchased = $_POST['date_purchased'] ?? '';
        
        if ($action == 'create') {
            if ($feed->create()) {
                $message = 'Feed record created successfully!';
                $action = 'list';
            } else {
                $message = 'Error creating record.';
            }
        } else {
            $feed->feed_id = $_POST['feed_id'] ?? '';
            if ($feed->update()) {
                $message = 'Feed record updated successfully!';
                $action = 'list';
            } else {
                $message = 'Error updating record.';
            }
        }
    } elseif ($action == 'delete') {
        $feed->feed_id = $_POST['feed_id'] ?? '';
        if ($feed->delete()) {
            $message = 'Record deleted successfully!';
        } else {
            $message = 'Error deleting record.';
        }
        $action = 'list';
    }
}

$page = 'feed';
$page_title = 'Feed Inventory Management';
ob_start();
?>

<div class="space-y-6">
    <!-- Page Header -->
    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex justify-between items-center">
            <div>
                <h1 class="text-3xl font-bold text-gray-800">Feed Inventory Management</h1>
                <p class="text-gray-600 mt-2">Track and manage feed inventory</p>
            </div>
            <a href="index.php?page=feed&action=create" 
               class="bg-[#4CAF50] text-white px-6 py-3 rounded-lg hover:bg-[#388E3C] transition">
                <i class="fas fa-plus mr-2"></i>Add Feed
            </a>
        </div>
    </div>

    <?php if ($message): ?>
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
            <?php echo htmlspecialchars($message); ?>
        </div>
    <?php endif; ?>

    <?php if ($action == 'list'): ?>
        <!-- Feed List -->
        <div class="bg-white rounded-lg shadow">
            <div class="p-6">
                <h2 class="text-xl font-semibold text-gray-800 mb-4">Feed Inventory</h2>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Feed Type</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Quantity (kg)</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Cost</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date Purchased</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            <?php
                            $stmt = $feed->read();
                            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)):
                            ?>
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                    <?php echo htmlspecialchars($row['feed_type']); ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    <?php echo number_format($row['quantity_kg'], 1); ?> kg
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    $<?php echo number_format($row['cost'], 2); ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    <?php echo date('M d, Y', strtotime($row['date_purchased'])); ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                    <a href="index.php?page=feed&action=edit&id=<?php echo $row['feed_id']; ?>" 
                                       class="text-[#4CAF50] hover:text-[#388E3C] mr-3">Edit</a>
                                    <form method="POST" class="inline" onsubmit="return confirm('Are you sure?')">
                                        <input type="hidden" name="feed_id" value="<?php echo $row['feed_id']; ?>">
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
                <?php echo $action == 'create' ? 'Add New Feed' : 'Edit Feed'; ?>
            </h2>
            
            <?php
            $edit_data = null;
            if ($action == 'edit' && isset($_GET['id'])) {
                $feed->feed_id = $_GET['id'];
                $edit_data = $feed->readOne();
            }
            ?>
            
            <form method="POST" class="space-y-6">
                <?php if ($action == 'edit'): ?>
                    <input type="hidden" name="feed_id" value="<?php echo $edit_data['feed_id']; ?>">
                <?php endif; ?>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="feed_type" class="block text-sm font-medium text-gray-700 mb-2">Feed Type</label>
                        <input type="text" id="feed_type" name="feed_type" required 
                               value="<?php echo $edit_data ? htmlspecialchars($edit_data['feed_type']) : ''; ?>"
                               class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:border-[#4CAF50]"
                               placeholder="e.g., Layer Pellets, Starter Feed">
                    </div>
                    
                    <div>
                        <label for="quantity_kg" class="block text-sm font-medium text-gray-700 mb-2">Quantity (kg)</label>
                        <input type="number" id="quantity_kg" name="quantity_kg" required min="0.1" step="0.1"
                               value="<?php echo $edit_data ? $edit_data['quantity_kg'] : ''; ?>"
                               class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:border-[#4CAF50]">
                    </div>
                    
                    <div>
                        <label for="cost" class="block text-sm font-medium text-gray-700 mb-2">Cost ($)</label>
                        <input type="number" id="cost" name="cost" required min="0" step="0.01"
                               value="<?php echo $edit_data ? $edit_data['cost'] : ''; ?>"
                               class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:border-[#4CAF50]">
                    </div>
                    
                    <div>
                        <label for="date_purchased" class="block text-sm font-medium text-gray-700 mb-2">Date Purchased</label>
                        <input type="date" id="date_purchased" name="date_purchased" required 
                               value="<?php echo $edit_data ? $edit_data['date_purchased'] : date('Y-m-d'); ?>"
                               class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:border-[#4CAF50]">
                    </div>
                </div>
                
                <div class="flex justify-end space-x-4">
                    <a href="index.php?page=feed" 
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
