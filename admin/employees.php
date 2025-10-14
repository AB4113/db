<?php
session_start();
require_once '../includes/db.php';
require_once '../includes/functions.php';

checkLogin();

$pageTitle = 'Employee Management';

// Handle Add Employee
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_employee'])) {
    $employee_id = sanitize($_POST['employee_id']);
    $first_name = sanitize($_POST['first_name']);
    $last_name = sanitize($_POST['last_name']);
    $email = sanitize($_POST['email']);
    $phone = sanitize($_POST['phone']);
    $department_id = intval($_POST['department_id']);
    $position = sanitize($_POST['position']);
    $biometric_id = 'BIO' . time() . rand(100, 999); // Simulated biometric ID
    
    try {
        $stmt = $conn->prepare("INSERT INTO employees (employee_id, first_name, last_name, email, phone, department_id, position, biometric_id) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$employee_id, $first_name, $last_name, $email, $phone, $department_id, $position, $biometric_id]);
        $success = "Employee added successfully!";
    } catch(PDOException $e) {
        $error = "Error adding employee: " . $e->getMessage();
    }
}

// Handle Edit Employee
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['edit_employee'])) {
    $id = intval($_POST['id']);
    $employee_id = sanitize($_POST['employee_id']);
    $first_name = sanitize($_POST['first_name']);
    $last_name = sanitize($_POST['last_name']);
    $email = sanitize($_POST['email']);
    $phone = sanitize($_POST['phone']);
    $department_id = intval($_POST['department_id']);
    $position = sanitize($_POST['position']);
    
    try {
        $stmt = $conn->prepare("UPDATE employees SET employee_id = ?, first_name = ?, last_name = ?, email = ?, phone = ?, department_id = ?, position = ? WHERE id = ?");
        $stmt->execute([$employee_id, $first_name, $last_name, $email, $phone, $department_id, $position, $id]);
        $success = "Employee updated successfully!";
    } catch(PDOException $e) {
        $error = "Error updating employee: " . $e->getMessage();
    }
}

// Handle Delete Employee
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $stmt = $conn->prepare("UPDATE employees SET status = 'inactive' WHERE id = ?");
    $stmt->execute([$id]);
    header("Location: employees.php");
    exit();
}

// Get employee for editing
$edit_employee = null;
if (isset($_GET['edit'])) {
    $edit_id = intval($_GET['edit']);
    $stmt = $conn->prepare("SELECT * FROM employees WHERE id = ? AND status = 'active'");
    $stmt->execute([$edit_id]);
    $edit_employee = $stmt->fetch();
}

// Get all employees
$stmt = $conn->query("
    SELECT e.*, d.dept_name 
    FROM employees e
    LEFT JOIN departments d ON e.department_id = d.id
    WHERE e.status = 'active'
    ORDER BY e.created_at DESC
");
$employees = $stmt->fetchAll();

// Get departments for dropdown
$depts = $conn->query("SELECT * FROM departments ORDER BY dept_name")->fetchAll();

include '../includes/header.php';
?>

<div class="container">
    <div class="page-header">
        <h2><i class="fas fa-users"></i> Employee Management</h2>
        <button class="btn btn-primary" onclick="document.getElementById('addModal').style.display='block'">
            <i class="fas fa-plus"></i> Add New Employee
        </button>
    </div>
    
    <?php if (isset($success)): ?>
        <div class="alert alert-success">
            <i class="fas fa-check-circle"></i> <?php echo $success; ?>
        </div>
    <?php endif; ?>
    
    <?php if (isset($error)): ?>
        <div class="alert alert-error">
            <i class="fas fa-exclamation-circle"></i> <?php echo $error; ?>
        </div>
    <?php endif; ?>
    
    <div class="card">
        <div class="card-header">
            <h3><i class="fas fa-list"></i> All Employees</h3>
        </div>
        <div class="card-body">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Employee ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Department</th>
                        <th>Position</th>
                        <th>Biometric ID</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($employees as $emp): ?>
                    <tr>
                        <td><?php echo $emp['employee_id']; ?></td>
                        <td><?php echo $emp['first_name'] . ' ' . $emp['last_name']; ?></td>
                        <td><?php echo $emp['email'] ?? 'N/A'; ?></td>
                        <td><?php echo $emp['phone'] ?? 'N/A'; ?></td>
                        <td><?php echo $emp['dept_name'] ?? 'N/A'; ?></td>
                        <td><?php echo $emp['position'] ?? 'N/A'; ?></td>
                        <td><code><?php echo $emp['biometric_id']; ?></code></td>
                        <td>
                            <a href="?edit=<?php echo $emp['id']; ?>" class="btn btn-sm btn-primary">
                                <i class="fas fa-edit"></i>
                            </a>
                            <a href="?delete=<?php echo $emp['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">
                                <i class="fas fa-trash"></i>
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Add Employee Modal -->
<div id="addModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3><i class="fas fa-user-plus"></i> Add New Employee</h3>
            <span class="close" onclick="document.getElementById('addModal').style.display='none'">&times;</span>
        </div>
        <form method="POST">
            <div class="form-row">
                <div class="form-group">
                    <label>Employee ID *</label>
                    <input type="text" name="employee_id" required>
                </div>
                <div class="form-group">
                    <label>First Name *</label>
                    <input type="text" name="first_name" required>
                </div>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label>Last Name *</label>
                    <input type="text" name="last_name" required>
                </div>
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email">
                </div>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label>Phone</label>
                    <input type="tel" name="phone">
                </div>
                <div class="form-group">
                    <label>Department *</label>
                    <select name="department_id" required>
                        <option value="">Select Department</option>
                        <?php foreach ($depts as $dept): ?>
                            <option value="<?php echo $dept['id']; ?>"><?php echo $dept['dept_name']; ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            
            <div class="form-group">
                <label>Position *</label>
                <input type="text" name="position" required>
            </div>
            
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="document.getElementById('addModal').style.display='none'">Cancel</button>
                <button type="submit" name="add_employee" class="btn btn-primary">
                    <i class="fas fa-save"></i> Save Employee
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Edit Employee Modal -->
<?php if ($edit_employee): ?>
<div id="editModal" class="modal" style="display:block;">
    <div class="modal-content">
        <div class="modal-header">
            <h3><i class="fas fa-user-edit"></i> Edit Employee</h3>
            <a href="employees.php" class="close">&times;</a>
        </div>
        <form method="POST">
            <input type="hidden" name="id" value="<?php echo $edit_employee['id']; ?>">
            
            <div class="form-row">
                <div class="form-group">
                    <label>Employee ID *</label>
                    <input type="text" name="employee_id" value="<?php echo $edit_employee['employee_id']; ?>" required>
                </div>
                <div class="form-group">
                    <label>First Name *</label>
                    <input type="text" name="first_name" value="<?php echo $edit_employee['first_name']; ?>" required>
                </div>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label>Last Name *</label>
                    <input type="text" name="last_name" value="<?php echo $edit_employee['last_name']; ?>" required>
                </div>
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" value="<?php echo $edit_employee['email'] ?? ''; ?>">
                </div>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label>Phone</label>
                    <input type="tel" name="phone" value="<?php echo $edit_employee['phone'] ?? ''; ?>">
                </div>
                <div class="form-group">
                    <label>Department *</label>
                    <select name="department_id" required>
                        <option value="">Select Department</option>
                        <?php foreach ($depts as $dept): ?>
                            <option value="<?php echo $dept['id']; ?>" <?php echo $edit_employee['department_id'] == $dept['id'] ? 'selected' : ''; ?>>
                                <?php echo $dept['dept_name']; ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            
            <div class="form-group">
                <label>Position *</label>
                <input type="text" name="position" value="<?php echo $edit_employee['position'] ?? ''; ?>" required>
            </div>
            
            <div class="form-group">
                <label>Biometric ID (Read-only)</label>
                <input type="text" value="<?php echo $edit_employee['biometric_id']; ?>" disabled>
            </div>
            
            <div class="modal-footer">
                <a href="employees.php" class="btn btn-secondary">Cancel</a>
                <button type="submit" name="edit_employee" class="btn btn-primary">
                    <i class="fas fa-save"></i> Update Employee
                </button>
            </div>
        </form>
    </div>
</div>
<?php endif; ?>

<?php include '../includes/footer.php'; ?>
