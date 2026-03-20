<?php
$db = new Database();
$conn = $db->getConnection();

$employee = new Employee($conn);

$action = $_GET['action'] ?? 'list';
$message = '';

// Handle form submissions
if ($_POST) {
    if ($action == 'create' || $action == 'edit') {
        $employee->name = $_POST['name'] ?? '';
        $employee->role = $_POST['role'] ?? '';
        $employee->contact = $_POST['contact'] ?? '';
        $employee->salary = $_POST['salary'] ?? '';
        $employee->hire_date = $_POST['hire_date'] ?? '';
        
        if ($action == 'create') {
            if ($employee->create()) {
                $message = 'Employee record created successfully!';
                $action = 'list';
            } else {
                $message = 'Error creating record.';
            }
        } else {
            $employee->employee_id = $_POST['employee_id'] ?? '';
            if ($employee->update()) {
                $message = 'Employee record updated successfully!';
                $action = 'list';
            } else {
                $message = 'Error updating record.';
            }
        }
    } elseif ($action == 'delete') {
        $employee->employee_id = $_POST['employee_id'] ?? '';
        if ($employee->delete()) {
            $message = 'Record deleted successfully!';
        } else {
            $message = 'Error deleting record.';
        }
        $action = 'list';
    }
}

$page = 'employees';
$page_title = 'Employee Management';
ob_start();
?>

<div class="space-y-6">
    <!-- Page Header -->
    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex justify-between items-center">
            <div>
                <h1 class="text-3xl font-bold text-gray-800">Employee Management</h1>
                <p class="text-gray-600 mt-2">Manage your farm employees</p>
            </div>
            <a href="index.php?page=employees&action=create" 
               class="bg-[#4CAF50] text-white px-6 py-3 rounded-lg hover:bg-[#388E3C] transition">
                <i class="fas fa-plus mr-2"></i>Add Employee
            </a>
        </div>
    </div>

    <?php if ($message): ?>
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
            <?php echo htmlspecialchars($message); ?>
        </div>
    <?php endif; ?>

    <?php if ($action == 'list'): ?>
        <!-- Employees List -->
        <div class="bg-white rounded-lg shadow">
            <div class="p-6">
                <h2 class="text-xl font-semibold text-gray-800 mb-4">All Employees</h2>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Name</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Role</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Contact</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Salary</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Hire Date</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            <?php
                            $stmt = $employee->read();
                            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)):
                            ?>
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                    <?php echo htmlspecialchars($row['name']); ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    <?php echo htmlspecialchars($row['role'] ?? 'N/A'); ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    <?php echo htmlspecialchars($row['contact'] ?? 'N/A'); ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    $<?php echo number_format($row['salary'] ?? 0, 2); ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    <?php echo $row['hire_date'] ? date('M d, Y', strtotime($row['hire_date'])) : 'N/A'; ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                    <a href="index.php?page=employees&action=edit&id=<?php echo $row['employee_id']; ?>" 
                                       class="text-[#4CAF50] hover:text-[#388E3C] mr-3">Edit</a>
                                    <form method="POST" class="inline" onsubmit="return confirm('Are you sure?')">
                                        <input type="hidden" name="employee_id" value="<?php echo $row['employee_id']; ?>">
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
                <?php echo $action == 'create' ? 'Add New Employee' : 'Edit Employee'; ?>
            </h2>
            
            <?php
            $edit_data = null;
            if ($action == 'edit' && isset($_GET['id'])) {
                $employee->employee_id = $_GET['id'];
                $edit_data = $employee->readOne();
            }
            ?>
            
            <form method="POST" class="space-y-6">
                <?php if ($action == 'edit'): ?>
                    <input type="hidden" name="employee_id" value="<?php echo $edit_data['employee_id']; ?>">
                <?php endif; ?>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-700 mb-2">Full Name</label>
                        <input type="text" id="name" name="name" required 
                               value="<?php echo $edit_data ? htmlspecialchars($edit_data['name']) : ''; ?>"
                               class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:border-[#4CAF50]">
                    </div>
                    
                    <div>
                        <label for="role" class="block text-sm font-medium text-gray-700 mb-2">Role</label>
                        <input type="text" id="role" name="role" 
                               value="<?php echo $edit_data ? htmlspecialchars($edit_data['role']) : ''; ?>"
                               class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:border-[#4CAF50]"
                               placeholder="e.g., Farm Worker, Manager">
                    </div>
                    
                    <div>
                        <label for="contact" class="block text-sm font-medium text-gray-700 mb-2">Contact</label>
                        <input type="text" id="contact" name="contact" 
                               value="<?php echo $edit_data ? htmlspecialchars($edit_data['contact']) : ''; ?>"
                               class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:border-[#4CAF50]"
                               placeholder="Phone or Email">
                    </div>
                    
                    <div>
                        <label for="salary" class="block text-sm font-medium text-gray-700 mb-2">Salary ($)</label>
                        <input type="number" id="salary" name="salary" min="0" step="0.01"
                               value="<?php echo $edit_data ? $edit_data['salary'] : ''; ?>"
                               class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:border-[#4CAF50]">
                    </div>
                    
                    <div>
                        <label for="hire_date" class="block text-sm font-medium text-gray-700 mb-2">Hire Date</label>
                        <input type="date" id="hire_date" name="hire_date" 
                               value="<?php echo $edit_data ? $edit_data['hire_date'] : date('Y-m-d'); ?>"
                               class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:border-[#4CAF50]">
                    </div>
                </div>
                
                <div class="flex justify-end space-x-4">
                    <a href="index.php?page=employees" 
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
