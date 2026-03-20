<?php
$db = new Database();
$conn = $db->getConnection();

$expense = new Expense($conn);

$action = $_GET['action'] ?? 'list';
$message = '';

// Handle form submissions
if ($_POST) {
    if ($action == 'create' || $action == 'edit') {
        $expense->category = $_POST['category'] ?? '';
        $expense->amount = $_POST['amount'] ?? '';
        $expense->description = $_POST['description'] ?? '';
        $expense->date = $_POST['date'] ?? '';
        
        if ($action == 'create') {
            if ($expense->create()) {
                $message = 'Expense record created successfully!';
                $action = 'list';
            } else {
                $message = 'Error creating record.';
            }
        } else {
            $expense->expense_id = $_POST['expense_id'] ?? '';
            if ($expense->update()) {
                $message = 'Expense record updated successfully!';
                $action = 'list';
            } else {
                $message = 'Error updating record.';
            }
        }
    } elseif ($action == 'delete') {
        $expense->expense_id = $_POST['expense_id'] ?? '';
        if ($expense->delete()) {
            $message = 'Record deleted successfully!';
        } else {
            $message = 'Error deleting record.';
        }
        $action = 'list';
    }
}

$page = 'expenses';
$page_title = 'Expenses Management';
ob_start();
?>

<div class="space-y-6">
    <!-- Page Header -->
    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex justify-between items-center">
            <div>
                <h1 class="text-3xl font-bold text-gray-800">Expenses Management</h1>
                <p class="text-gray-600 mt-2">Track and manage farm expenses</p>
            </div>
            <a href="index.php?page=expenses&action=create" 
               class="bg-[#4CAF50] text-white px-6 py-3 rounded-lg hover:bg-[#388E3C] transition">
                <i class="fas fa-plus mr-2"></i>Add Expense
            </a>
        </div>
    </div>

    <?php if ($message): ?>
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
            <?php echo htmlspecialchars($message); ?>
        </div>
    <?php endif; ?>

    <?php if ($action == 'list'): ?>
        <!-- Expenses List -->
        <div class="bg-white rounded-lg shadow">
            <div class="p-6">
                <h2 class="text-xl font-semibold text-gray-800 mb-4">All Expenses</h2>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Category</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Amount</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Description</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            <?php
                            $stmt = $expense->read();
                            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)):
                            ?>
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    <?php echo date('M d, Y', strtotime($row['date'])); ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                        <?php 
                                        switch($row['category']) {
                                            case 'Feed': echo 'bg-blue-100 text-blue-800'; break;
                                            case 'Medicine': echo 'bg-red-100 text-red-800'; break;
                                            case 'Maintenance': echo 'bg-yellow-100 text-yellow-800'; break;
                                            case 'Labor': echo 'bg-green-100 text-green-800'; break;
                                            default: echo 'bg-gray-100 text-gray-800';
                                        }
                                        ?>">
                                        <?php echo htmlspecialchars($row['category']); ?>
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                    $<?php echo number_format($row['amount'], 2); ?>
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-900 max-w-xs truncate">
                                    <?php echo htmlspecialchars($row['description'] ?? ''); ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                    <a href="index.php?page=expenses&action=edit&id=<?php echo $row['expense_id']; ?>" 
                                       class="text-[#4CAF50] hover:text-[#388E3C] mr-3">Edit</a>
                                    <form method="POST" class="inline" onsubmit="return confirm('Are you sure?')">
                                        <input type="hidden" name="expense_id" value="<?php echo $row['expense_id']; ?>">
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
                <?php echo $action == 'create' ? 'Add New Expense' : 'Edit Expense'; ?>
            </h2>
            
            <?php
            $edit_data = null;
            if ($action == 'edit' && isset($_GET['id'])) {
                $expense->expense_id = $_GET['id'];
                $edit_data = $expense->readOne();
            }
            ?>
            
            <form method="POST" class="space-y-6">
                <?php if ($action == 'edit'): ?>
                    <input type="hidden" name="expense_id" value="<?php echo $edit_data['expense_id']; ?>">
                <?php endif; ?>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="category" class="block text-sm font-medium text-gray-700 mb-2">Category</label>
                        <select id="category" name="category" required 
                                class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:border-[#4CAF50]">
                            <option value="">Select Category</option>
                            <option value="Feed" <?php echo ($edit_data && $edit_data['category'] == 'Feed') ? 'selected' : ''; ?>>Feed</option>
                            <option value="Medicine" <?php echo ($edit_data && $edit_data['category'] == 'Medicine') ? 'selected' : ''; ?>>Medicine</option>
                            <option value="Maintenance" <?php echo ($edit_data && $edit_data['category'] == 'Maintenance') ? 'selected' : ''; ?>>Maintenance</option>
                            <option value="Labor" <?php echo ($edit_data && $edit_data['category'] == 'Labor') ? 'selected' : ''; ?>>Labor</option>
                            <option value="Other" <?php echo ($edit_data && $edit_data['category'] == 'Other') ? 'selected' : ''; ?>>Other</option>
                        </select>
                    </div>
                    
                    <div>
                        <label for="amount" class="block text-sm font-medium text-gray-700 mb-2">Amount ($)</label>
                        <input type="number" id="amount" name="amount" required min="0" step="0.01"
                               value="<?php echo $edit_data ? $edit_data['amount'] : ''; ?>"
                               class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:border-[#4CAF50]">
                    </div>
                    
                    <div>
                        <label for="date" class="block text-sm font-medium text-gray-700 mb-2">Date</label>
                        <input type="date" id="date" name="date" required 
                               value="<?php echo $edit_data ? $edit_data['date'] : date('Y-m-d'); ?>"
                               class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:border-[#4CAF50]">
                    </div>
                </div>
                
                <div>
                    <label for="description" class="block text-sm font-medium text-gray-700 mb-2">Description</label>
                    <textarea id="description" name="description" rows="3" 
                              class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:border-[#4CAF50]"
                              placeholder="Description of the expense"><?php echo $edit_data ? htmlspecialchars($edit_data['description']) : ''; ?></textarea>
                </div>
                
                <div class="flex justify-end space-x-4">
                    <a href="index.php?page=expenses" 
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
