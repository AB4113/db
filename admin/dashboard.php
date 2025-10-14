<?php
session_start();
require_once '../includes/db.php';
require_once '../includes/functions.php';

checkLogin();

$pageTitle = 'Dashboard';

// Get today's statistics
$today = date('Y-m-d');
$stmt = $conn->prepare("SELECT COUNT(*) as total FROM employees WHERE status = 'active'");
$stmt->execute();
$totalEmployees = $stmt->fetch()['total'];

$stmt = $conn->prepare("SELECT COUNT(*) as present FROM attendance WHERE attendance_date = ? AND check_in_time IS NOT NULL");
$stmt->execute([$today]);
$presentToday = $stmt->fetch()['present'];

$stmt = $conn->prepare("SELECT COUNT(*) as absent FROM employees WHERE status = 'active' AND id NOT IN (SELECT employee_id FROM attendance WHERE attendance_date = ?)");
$stmt->execute([$today]);
$absentToday = $stmt->fetch()['absent'];

$stmt = $conn->prepare("SELECT COUNT(*) as completed FROM attendance WHERE attendance_date = ? AND check_in_time IS NOT NULL AND check_out_time IS NOT NULL");
$stmt->execute([$today]);
$completedToday = $stmt->fetch()['completed'];

// Get recent attendance
$stmt = $conn->prepare("
    SELECT a.*, e.first_name, e.last_name, e.employee_id, d.dept_name 
    FROM attendance a
    JOIN employees e ON a.employee_id = e.id
    LEFT JOIN departments d ON e.department_id = d.id
    WHERE a.attendance_date = ?
    ORDER BY a.check_in_time DESC
    LIMIT 10
");
$stmt->execute([$today]);
$recentAttendance = $stmt->fetchAll();

// Get department statistics
$stmt = $conn->query("
    SELECT d.dept_name, COUNT(e.id) as employee_count
    FROM departments d
    LEFT JOIN employees e ON d.id = e.department_id AND e.status = 'active'
    GROUP BY d.id, d.dept_name
    ORDER BY employee_count DESC
");
$deptStats = $stmt->fetchAll();

include '../includes/header.php';
?>

<div class="container">
    <div class="page-header">
        <h2><i class="fas fa-dashboard"></i> Dashboard</h2>
        <p>Welcome, <?php echo $_SESSION['admin_name']; ?>!</p>
    </div>
    
    <div class="stats-grid">
        <div class="stat-card blue">
            <div class="stat-icon"><i class="fas fa-users"></i></div>
            <div class="stat-info">
                <h3><?php echo $totalEmployees; ?></h3>
                <p>Total Employees</p>
            </div>
        </div>
        
        <div class="stat-card green">
            <div class="stat-icon"><i class="fas fa-check-circle"></i></div>
            <div class="stat-info">
                <h3><?php echo $presentToday; ?></h3>
                <p>Present Today</p>
            </div>
        </div>
        
        <div class="stat-card red">
            <div class="stat-icon"><i class="fas fa-times-circle"></i></div>
            <div class="stat-info">
                <h3><?php echo $absentToday; ?></h3>
                <p>Absent Today</p>
            </div>
        </div>
        
        <div class="stat-card purple">
            <div class="stat-icon"><i class="fas fa-clock"></i></div>
            <div class="stat-info">
                <h3><?php echo $completedToday; ?></h3>
                <p>Completed (Check-out)</p>
            </div>
        </div>
    </div>
    
    <div class="dashboard-grid">
        <div class="card">
            <div class="card-header">
                <h3><i class="fas fa-history"></i> Recent Attendance (Today)</h3>
            </div>
            <div class="card-body">
                <?php if (count($recentAttendance) > 0): ?>
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Employee ID</th>
                                <th>Name</th>
                                <th>Department</th>
                                <th>Check-in</th>
                                <th>Check-out</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($recentAttendance as $record): ?>
                            <tr>
                                <td><?php echo $record['employee_id']; ?></td>
                                <td><?php echo $record['first_name'] . ' ' . $record['last_name']; ?></td>
                                <td><?php echo $record['dept_name'] ?? 'N/A'; ?></td>
                                <td><?php echo formatTime($record['check_in_time']); ?></td>
                                <td><?php echo formatTime($record['check_out_time']); ?></td>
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
                    <p class="no-data">No attendance records for today.</p>
                <?php endif; ?>
            </div>
        </div>
        
        <div class="card">
            <div class="card-header">
                <h3><i class="fas fa-building"></i> Department Statistics</h3>
            </div>
            <div class="card-body">
                <div class="dept-stats">
                    <?php foreach ($deptStats as $dept): ?>
                        <div class="dept-stat-item">
                            <span class="dept-name"><?php echo $dept['dept_name']; ?></span>
                            <span class="dept-count"><?php echo $dept['employee_count']; ?> employees</span>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
