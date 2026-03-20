<?php
$db = new Database();
$conn = $db->getConnection();

$health_record = new HealthRecord($conn);
$flock = new Flock($conn);

$action = $_GET['action'] ?? 'list';
$message = '';

// Handle form submissions
if ($_POST) {
    if ($action == 'create' || $action == 'edit') {
        $health_record->flock_id = $_POST['flock_id'] ?? '';
        $health_record->treatment_type = $_POST['treatment_type'] ?? '';
        $health_record->medicine = $_POST['medicine'] ?? '';
        $health_record->date = $_POST['date'] ?? '';
        $health_record->notes = $_POST['notes'] ?? '';
        
        if ($action == 'create') {
            if ($health_record->create()) {
                $message = 'Health record created successfully!';
                $action = 'list';
            } else {
                $message = 'Error creating record.';
            }
        } else {
            $health_record->record_id = $_POST['record_id'] ?? '';
            if ($health_record->update()) {
                $message = 'Health record updated successfully!';
                $action = 'list';
            } else {
                $message = 'Error updating record.';
            }
        }
    } elseif ($action == 'delete') {
        $health_record->record_id = $_POST['record_id'] ?? '';
        if ($health_record->delete()) {
            $message = 'Record deleted successfully!';
        } else {
            $message = 'Error deleting record.';
        }
        $action = 'list';
    }
}

$page = 'health';
$page_title = 'Health Records Management';
ob_start();
?>

<div class="space-y-6">
    <!-- Page Header -->
    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex justify-between items-center">
            <div>
                <h1 class="text-3xl font-bold text-gray-800">Health Records Management</h1>
                <p class="text-gray-600 mt-2">Track and manage flock health records</p>
            </div>
            <a href="index.php?page=health&action=create" 
               class="bg-[#4CAF50] text-white px-6 py-3 rounded-lg hover:bg-[#388E3C] transition">
                <i class="fas fa-plus mr-2"></i>Add Record
            </a>
        </div>
    </div>

    <?php if ($message): ?>
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
            <?php echo htmlspecialchars($message); ?>
        </div>
    <?php endif; ?>

    <?php if ($action == 'list'): ?>
        <!-- Health Records List -->
        <div class="bg-white rounded-lg shadow">
            <div class="p-6">
                <h2 class="text-xl font-semibold text-gray-800 mb-4">All Health Records</h2>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Flock</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Treatment Type</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Medicine</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Notes</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            <?php
                            $stmt = $health_record->read();
                            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)):
                            ?>
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    <?php echo date('M d, Y', strtotime($row['date'])); ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    <?php echo htmlspecialchars($row['breed'] ?? 'N/A'); ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    <?php echo htmlspecialchars($row['treatment_type']); ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    <?php echo htmlspecialchars($row['medicine'] ?? 'N/A'); ?>
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-900 max-w-xs truncate">
                                    <?php echo htmlspecialchars($row['notes'] ?? ''); ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                    <a href="index.php?page=health&action=edit&id=<?php echo $row['record_id']; ?>" 
                                       class="text-[#4CAF50] hover:text-[#388E3C] mr-3">Edit</a>
                                    <form method="POST" class="inline" onsubmit="return confirm('Are you sure?')">
                                        <input type="hidden" name="record_id" value="<?php echo $row['record_id']; ?>">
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
                <?php echo $action == 'create' ? 'Add New Health Record' : 'Edit Health Record'; ?>
            </h2>
            
            <?php
            $edit_data = null;
            if ($action == 'edit' && isset($_GET['id'])) {
                $health_record->record_id = $_GET['id'];
                $edit_data = $health_record->readOne();
            }
            ?>
            
            <form method="POST" class="space-y-6">
                <?php if ($action == 'edit'): ?>
                    <input type="hidden" name="record_id" value="<?php echo $edit_data['record_id']; ?>">
                <?php endif; ?>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="flock_id" class="block text-sm font-medium text-gray-700 mb-2">Flock</label>
                        <select id="flock_id" name="flock_id" required 
                                class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:border-[#4CAF50]">
                            <option value="">Select Flock</option>
                            <?php
                            $flock_stmt = $flock->read();
                            while ($flock_row = $flock_stmt->fetch(PDO::FETCH_ASSOC)):
                                $selected = ($edit_data && $edit_data['flock_id'] == $flock_row['flock_id']) ? 'selected' : '';
                            ?>
                            <option value="<?php echo $flock_row['flock_id']; ?>" <?php echo $selected; ?>>
                                <?php echo htmlspecialchars($flock_row['breed'] . ' (' . $flock_row['total_birds'] . ' birds)'); ?>
                            </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    
                    <div>
                        <label for="treatment_type" class="block text-sm font-medium text-gray-700 mb-2">Treatment Type</label>
                        <input type="text" id="treatment_type" name="treatment_type" required 
                               value="<?php echo $edit_data ? htmlspecialchars($edit_data['treatment_type']) : ''; ?>"
                               class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:border-[#4CAF50]"
                               placeholder="e.g., Vaccination, Medication, Check-up">
                    </div>
                    
                    <div>
                        <label for="medicine" class="block text-sm font-medium text-gray-700 mb-2">Medicine</label>
                        <input type="text" id="medicine" name="medicine" 
                               value="<?php echo $edit_data ? htmlspecialchars($edit_data['medicine']) : ''; ?>"
                               class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:border-[#4CAF50]"
                               placeholder="Medicine name (if applicable)">
                    </div>
                    
                    <div>
                        <label for="date" class="block text-sm font-medium text-gray-700 mb-2">Date</label>
                        <input type="date" id="date" name="date" required 
                               value="<?php echo $edit_data ? $edit_data['date'] : date('Y-m-d'); ?>"
                               class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:border-[#4CAF50]">
                    </div>
                </div>
                
                <div>
                    <label for="notes" class="block text-sm font-medium text-gray-700 mb-2">Notes</label>
                    <textarea id="notes" name="notes" rows="3" 
                              class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:border-[#4CAF50]"
                              placeholder="Additional notes about the treatment"><?php echo $edit_data ? htmlspecialchars($edit_data['notes']) : ''; ?></textarea>
                </div>
                
                <div class="flex justify-end space-x-4">
                    <a href="index.php?page=health" 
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
