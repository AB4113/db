<?php
session_start();
require_once '../includes/db.php';
require_once '../includes/functions.php';

checkLogin();

$pageTitle = 'Daily Attendance Reports';

// Get filter parameters
$selected_date = $_GET['date'] ?? date('Y-m-d');
$selected_dept = $_GET['department'] ?? '';

// Build query
$query = "
    SELECT a.*, e.employee_id, e.first_name, e.last_name, d.dept_name, e.position
    FROM attendance a
    JOIN employees e ON a.employee_id = e.id
    LEFT JOIN departments d ON e.department_id = d.id
    WHERE a.attendance_date = ?
";

$params = [$selected_date];

if ($selected_dept) {
    $query .= " AND e.department_id = ?";
    $params[] = $selected_dept;
}

$query .= " ORDER BY a.check_in_time ASC";

$stmt = $conn->prepare($query);
$stmt->execute($params);
$attendance_records = $stmt->fetchAll();

// Get departments for filter
$depts = $conn->query("SELECT * FROM departments ORDER BY dept_name")->fetchAll();

// Calculate statistics
$total_present = count($attendance_records);
$total_on_time = 0;
$total_late = 0;

foreach ($attendance_records as $record) {
    if ($record['check_in_time'] && strtotime($record['check_in_time']) <= strtotime('08:30:00')) {
        $total_on_time++;
    } else {
        $total_late++;
    }
}

include '../includes/header.php';
?>

<div class="container">
    <div class="page-header">
        <h2><i class="fas fa-calendar-day"></i> Daily Attendance Report</h2>
    </div>
    
    <div class="filter-section">
        <form method="GET" class="filter-form">
            <div class="form-group">
                <label>Date:</label>
                <input type="date" name="date" value="<?php echo $selected_date; ?>" onchange="this.form.submit()">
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
    
    <div class="stats-row">
        <div class="stat-box">
            <h4><?php echo $total_present; ?></h4>
            <p>Total Present</p>
        </div>
        <div class="stat-box">
            <h4><?php echo $total_on_time; ?></h4>
            <p>On Time (≤8:30 AM)</p>
        </div>
        <div class="stat-box">
            <h4><?php echo $total_late; ?></h4>
            <p>Late Arrival</p>
        </div>
    </div>
    
    <div class="card">
        <div class="card-header">
            <h3><i class="fas fa-table"></i> Attendance Records for <?php echo formatDate($selected_date); ?></h3>
        </div>
        <div class="card-body">
            <?php if (count($attendance_records) > 0): ?>
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Employee ID</th>
                            <th>Name</th>
                            <th>Department</th>
                            <th>Position</th>
                            <th>Check-in</th>
                            <th>Check-out</th>
                            <th>Hours</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($attendance_records as $record): ?>
                        <tr>
                            <td><?php echo $record['employee_id']; ?></td>
                            <td><?php echo $record['first_name'] . ' ' . $record['last_name']; ?></td>
                            <td><?php echo $record['dept_name'] ?? 'N/A'; ?></td>
                            <td><?php echo $record['position'] ?? 'N/A'; ?></td>
                            <td>
                                <?php 
                                $checkInTime = formatTime($record['check_in_time']);
                                $isLate = $record['check_in_time'] && strtotime($record['check_in_time']) > strtotime('08:30:00');
                                ?>
                                <span class="<?php echo $isLate ? 'text-danger' : ''; ?>">
                                    <?php echo $checkInTime; ?>
                                    <?php if ($isLate): ?><i class="fas fa-exclamation-triangle"></i><?php endif; ?>
                                </span>
                            </td>
                            <td><?php echo formatTime($record['check_out_time']); ?></td>
                            <td>
                                <?php 
                                $hours = calculateWorkHours($record['check_in_time'], $record['check_out_time']);
                                echo $hours > 0 ? number_format($hours, 1) . ' hrs' : '-';
                                ?>
                            </td>
                            <td>
                                <?php
                                $status = getAttendanceStatus($record['check_in_time'], $record['check_out_time']);
                                $statusClass = $status == 'completed' ? 'success' : ($status == 'present' ? 'warning' : 'danger');
                                ?>
                                <span class="badge badge-<?php echo $statusClass; ?>"><?php echo ucfirst($status); ?></span>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p class="no-data">No attendance records found for the selected date and filters.</p>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
