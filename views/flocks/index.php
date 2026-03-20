<?php
$db = new Database();
$conn = $db->getConnection();

$flock = new Flock($conn);

$action = $_GET['action'] ?? 'list';
$message = '';

// Handle form submissions
if ($_POST) {
    if ($action == 'create' || $action == 'edit') {
        $flock->breed = $_POST['breed'] ?? '';
        $flock->total_birds = $_POST['total_birds'] ?? '';
        $flock->start_date = $_POST['start_date'] ?? '';
        $flock->age_weeks = $_POST['age_weeks'] ?? '';
        $flock->notes = $_POST['notes'] ?? '';
        
        if ($action == 'create') {
            if ($flock->create()) {
                $message = 'Flock created successfully!';
                $action = 'list';
            } else {
                $message = 'Error creating flock.';
            }
        } else {
            $flock->flock_id = $_POST['flock_id'] ?? '';
            if ($flock->update()) {
                $message = 'Flock updated successfully!';
                $action = 'list';
            } else {
                $message = 'Error updating flock.';
            }
        }
    } elseif ($action == 'delete') {
        $flock->flock_id = $_POST['flock_id'] ?? '';
        if ($flock->delete()) {
            $message = 'Flock deleted successfully!';
        } else {
            $message = 'Error deleting flock.';
        }
        $action = 'list';
    }
}

$page = 'flocks';
$page_title = 'Flocks Management';
ob_start();
?>

<div class="space-y-6">
    <!-- Page Header -->
    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex justify-between items-center">
            <div>
                <h1 class="text-3xl font-bold text-gray-800">Flocks Management</h1>
                <p class="text-gray-600 mt-2">Manage your poultry flocks</p>
            </div>
            <a href="index.php?page=flocks&action=create" 
               class="bg-[#4CAF50] text-white px-6 py-3 rounded-lg hover:bg-[#388E3C] transition">
                <i class="fas fa-plus mr-2"></i>Add Flock
            </a>
        </div>
    </div>

    <?php if ($message): ?>
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
            <?php echo htmlspecialchars($message); ?>
        </div>
    <?php endif; ?>

    <?php if ($action == 'list'): ?>
        <!-- Flocks List -->
        <div class="bg-white rounded-lg shadow">
            <div class="p-6">
                <h2 class="text-xl font-semibold text-gray-800 mb-4">All Flocks</h2>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Breed</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total Birds</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Start Date</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Age (weeks)</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Notes</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            <?php
                            $stmt = $flock->read();
                            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)):
                            ?>
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                    <?php echo htmlspecialchars($row['breed']); ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    <?php echo number_format($row['total_birds']); ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    <?php echo date('M d, Y', strtotime($row['start_date'])); ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    <?php echo $row['age_weeks']; ?>
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-900 max-w-xs truncate">
                                    <?php echo htmlspecialchars($row['notes'] ?? ''); ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                    <a href="index.php?page=flocks&action=edit&id=<?php echo $row['flock_id']; ?>" 
                                       class="text-[#4CAF50] hover:text-[#388E3C] mr-3">Edit</a>
                                    <form method="POST" class="inline" onsubmit="return confirm('Are you sure? This will also delete related records.')">
                                        <input type="hidden" name="flock_id" value="<?php echo $row['flock_id']; ?>">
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
                <?php echo $action == 'create' ? 'Add New Flock' : 'Edit Flock'; ?>
            </h2>
            
            <?php
            $edit_data = null;
            if ($action == 'edit' && isset($_GET['id'])) {
                $flock->flock_id = $_GET['id'];
                $edit_data = $flock->readOne();
            }
            ?>
            
            <form method="POST" class="space-y-6">
                <?php if ($action == 'edit'): ?>
                    <input type="hidden" name="flock_id" value="<?php echo $edit_data['flock_id']; ?>">
                <?php endif; ?>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="breed" class="block text-sm font-medium text-gray-700 mb-2">Breed</label>
                        <input type="text" id="breed" name="breed" required 
                               value="<?php echo $edit_data ? htmlspecialchars($edit_data['breed']) : ''; ?>"
                               class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:border-[#4CAF50]"
                               placeholder="e.g., Rhode Island Red, Leghorn">
                    </div>
                    
                    <div>
                        <label for="total_birds" class="block text-sm font-medium text-gray-700 mb-2">Total Birds</label>
                        <input type="number" id="total_birds" name="total_birds" required min="1"
                               value="<?php echo $edit_data ? $edit_data['total_birds'] : ''; ?>"
                               class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:border-[#4CAF50]">
                    </div>
                    
                    <div>
                        <label for="start_date" class="block text-sm font-medium text-gray-700 mb-2">Start Date</label>
                        <input type="date" id="start_date" name="start_date" required 
                               value="<?php echo $edit_data ? $edit_data['start_date'] : date('Y-m-d'); ?>"
                               class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:border-[#4CAF50]">
                    </div>
                    
                    <div>
                        <label for="age_weeks" class="block text-sm font-medium text-gray-700 mb-2">Age (weeks)</label>
                        <input type="number" id="age_weeks" name="age_weeks" min="0"
                               value="<?php echo $edit_data ? $edit_data['age_weeks'] : '0'; ?>"
                               class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:border-[#4CAF50]">
                    </div>
                </div>
                
                <div>
                    <label for="notes" class="block text-sm font-medium text-gray-700 mb-2">Notes</label>
                    <textarea id="notes" name="notes" rows="3" 
                              class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:border-[#4CAF50]"
                              placeholder="Additional notes about this flock"><?php echo $edit_data ? htmlspecialchars($edit_data['notes']) : ''; ?></textarea>
                </div>
                
                <div class="flex justify-end space-x-4">
                    <a href="index.php?page=flocks" 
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
