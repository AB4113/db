<?php
session_start();
require_once '../includes/db.php';
require_once '../includes/functions.php';

checkLogin();

$pageTitle = 'Weekly Attendance Reports';

// Get current week or selected week
$selected_week = $_GET['week'] ?? date('Y-\WW');
list($year, $week_num) = explode('-W', $selected_week);

// Calculate week start and end dates
$dto = new DateTime();
$dto->setISODate($year, $week_num);
$week_start = $dto->format('Y-m-d');
$dto->modify('+6 days');
$week_end = $dto->format('Y-m-d');

$selected_dept = $_GET['department'] ?? '';

// Get employees
$emp_query = "SELECT e.* FROM employees e WHERE e.status = 'active'";
$emp_params = [];

if ($selected_dept) {
    $emp_query .= " AND e.department_id = ?";
    $emp_params[] = $selected_dept;
}

$emp_query .= " ORDER BY e.first_name, e.last_name";
$stmt = $conn->prepare($emp_query);
$stmt->execute($emp_params);
$employees = $stmt->fetchAll();

// Get attendance for the week
$stmt = $conn->prepare("
    SELECT * FROM attendance 
    WHERE attendance_date BETWEEN ? AND ?
");
$stmt->execute([$week_start, $week_end]);
$attendance_data = $stmt->fetchAll(PDO::FETCH_GROUP|PDO::FETCH_ASSOC);

// Get departments
$depts = $conn->query("SELECT * FROM departments ORDER BY dept_name")->fetchAll();

include '../includes/header.php';
?>

<div class="container">
    <div class="page-header">
        <h2><i class="fas fa-calendar-week"></i> Weekly Attendance Report</h2>
    </div>
    
    <div class="filter-section">
        <form method="GET" class="filter-form">
            <div class="form-group">
                <label>Week:</label>
                <input type="week" name="week" value="<?php echo $selected_week; ?>" onchange="this.form.submit()">
            </div>
            
            <div class="form-group">
                <label>Department:</label>
                <select name="department" onchange="this.form.submit()">
                    <option value="">All Departments</option>
                    <?php foreach ($depts as $dept): ?>
                        <option value="<?php echo $dept['id']; ?>" <?php echo $selected_dept == $dept['id'] ? 'selected' : ''; ?>>
                            <?php echo $dept['dept_name']; ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <button type="submit" class="btn btn-primary"><i class="fas fa-filter"></i> Filter</button>
        </form>
    </div>
    
    <div class="card">
        <div class="card-header">
            <h3><i class="fas fa-table"></i> Week <?php echo $week_num; ?> (<?php echo formatDate($week_start); ?> - <?php echo formatDate($week_end); ?>)</h3>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="data-table weekly-table">
                    <thead>
                        <tr>
                            <th>Employee</th>
                            <?php
                            $current_date = new DateTime($week_start);
                            for ($i = 0; $i < 7; $i++) {
                                echo '<th>' . $current_date->format('D, M j') . '</th>';
                                $current_date->modify('+1 day');
                            }
                            ?>
                            <th>Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($employees as $emp): ?>
                        <tr>
                            <td><strong><?php echo $emp['first_name'] . ' ' . $emp['last_name']; ?></strong><br>
                                <small><?php echo $emp['employee_id']; ?></small>
                            </td>
                            <?php
                            $current_date = new DateTime($week_start);
                            $total_present = 0;
                            
                            for ($i = 0; $i < 7; $i++) {
                                $date_key = $current_date->format('Y-m-d');
                                $is_present = false;
                                
                                // Check attendance for this employee on this date
                                $stmt = $conn->prepare("SELECT * FROM attendance WHERE employee_id = ? AND attendance_date = ?");
                                $stmt->execute([$emp['id'], $date_key]);
                                $att = $stmt->fetch();
                                
                                if ($att && $att['check_in_time']) {
                                    $is_present = true;
                                    $total_present++;
                                    echo '<td class="present"><i class="fas fa-check-circle"></i></td>';
                                } else {
                                    echo '<td class="absent"><i class="fas fa-times-circle"></i></td>';
                                }
                                
                                $current_date->modify('+1 day');
                            }
                            ?>
                            <td><strong><?php echo $total_present; ?>/7</strong></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
