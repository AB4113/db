<?php
session_start();
require_once '../includes/db.php';
require_once '../includes/functions.php';

checkLogin();

$pageTitle = 'Annual Attendance Reports';

// Get selected year
$selected_year = $_GET['year'] ?? date('Y');
$selected_dept = $_GET['department'] ?? '';

// Get monthly statistics
$monthly_stats = [];
for ($month = 1; $month <= 12; $month++) {
    $month_start = "$selected_year-" . str_pad($month, 2, '0', STR_PAD_LEFT) . "-01";
    $month_end = date('Y-m-t', strtotime($month_start));
    
    // Count working days (excluding weekends for simplicity)
    $working_days = 0;
    $current = new DateTime($month_start);
    $end = new DateTime($month_end);
    
    while ($current <= $end) {
        $day_of_week = $current->format('N');
        if ($day_of_week < 6) { // Monday to Friday
            $working_days++;
        }
        $current->modify('+1 day');
    }
    
    // Get attendance count
    $query = "SELECT COUNT(DISTINCT a.attendance_date) as days_with_attendance,
                     COUNT(a.id) as total_attendance
              FROM attendance a
              JOIN employees e ON a.employee_id = e.id
              WHERE a.attendance_date BETWEEN ? AND ?
              AND a.check_in_time IS NOT NULL";
    
    $params = [$month_start, $month_end];
    
    if ($selected_dept) {
        $query .= " AND e.department_id = ?";
        $params[] = $selected_dept;
    }
    
    $stmt = $conn->prepare($query);
    $stmt->execute($params);
    $result = $stmt->fetch();
    
    $monthly_stats[] = [
        'month' => date('F', strtotime($month_start)),
        'working_days' => $working_days,
        'attendance_count' => $result['total_attendance'],
        'days_recorded' => $result['days_with_attendance']
    ];
}

// Get top performers (employees with best attendance)
$query = "
    SELECT e.employee_id, e.first_name, e.last_name, d.dept_name,
           COUNT(a.id) as attendance_days,
           ROUND(COUNT(a.id)::numeric / NULLIF((SELECT COUNT(DISTINCT attendance_date) FROM attendance WHERE EXTRACT(YEAR FROM attendance_date) = ?), 0) * 100, 2) as attendance_rate
    FROM employees e
    LEFT JOIN attendance a ON e.id = a.employee_id AND EXTRACT(YEAR FROM a.attendance_date) = ?
    LEFT JOIN departments d ON e.department_id = d.id
    WHERE e.status = 'active'
";

$params = [$selected_year, $selected_year];

if ($selected_dept) {
    $query .= " AND e.department_id = ?";
    $params[] = $selected_dept;
}

$query .= " GROUP BY e.id, e.employee_id, e.first_name, e.last_name, d.dept_name
            ORDER BY attendance_days DESC
            LIMIT 10";

$stmt = $conn->prepare($query);
$stmt->execute($params);
$top_performers = $stmt->fetchAll();

// Get departments
$depts = $conn->query("SELECT * FROM departments ORDER BY dept_name")->fetchAll();

include '../includes/header.php';
?>

<div class="container">
    <div class="page-header">
        <h2><i class="fas fa-calendar"></i> Annual Attendance Report</h2>
    </div>
    
    <div class="filter-section">
        <form method="GET" class="filter-form">
            <div class="form-group">
                <label>Year:</label>
                <select name="year" onchange="this.form.submit()">
                    <?php for ($y = date('Y'); $y >= date('Y') - 5; $y--): ?>
                        <option value="<?php echo $y; ?>" <?php echo $selected_year == $y ? 'selected' : ''; ?>><?php echo $y; ?></option>
                    <?php endfor; ?>
                </select>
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
            <h3><i class="fas fa-chart-bar"></i> Monthly Breakdown - <?php echo $selected_year; ?></h3>
        </div>
        <div class="card-body">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Month</th>
                        <th>Working Days</th>
                        <th>Days with Attendance</th>
                        <th>Total Attendance Records</th>
                        <th>Coverage</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($monthly_stats as $stat): ?>
                    <tr>
                        <td><strong><?php echo $stat['month']; ?></strong></td>
                        <td><?php echo $stat['working_days']; ?></td>
                        <td><?php echo $stat['days_recorded']; ?></td>
                        <td><?php echo $stat['attendance_count']; ?></td>
                        <td>
                            <?php 
                            $coverage = $stat['working_days'] > 0 ? round(($stat['days_recorded'] / $stat['working_days']) * 100) : 0;
                            $coverageClass = $coverage >= 80 ? 'success' : ($coverage >= 50 ? 'warning' : 'danger');
                            ?>
                            <span class="badge badge-<?php echo $coverageClass; ?>"><?php echo $coverage; ?>%</span>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
    
    <div class="card">
        <div class="card-header">
            <h3><i class="fas fa-trophy"></i> Top 10 Employees by Attendance</h3>
        </div>
        <div class="card-body">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Rank</th>
                        <th>Employee ID</th>
                        <th>Name</th>
                        <th>Department</th>
                        <th>Days Present</th>
                        <th>Attendance Rate</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $rank = 1; foreach ($top_performers as $performer): ?>
                    <tr>
                        <td>
                            <?php if ($rank <= 3): ?>
                                <span class="rank-badge rank-<?php echo $rank; ?>"><?php echo $rank; ?></span>
                            <?php else: ?>
                                <?php echo $rank; ?>
                            <?php endif; ?>
                        </td>
                        <td><?php echo $performer['employee_id']; ?></td>
                        <td><?php echo $performer['first_name'] . ' ' . $performer['last_name']; ?></td>
                        <td><?php echo $performer['dept_name'] ?? 'N/A'; ?></td>
                        <td><?php echo $performer['attendance_days']; ?></td>
                        <td>
                            <span class="badge badge-success"><?php echo $performer['attendance_rate'] ?? 0; ?>%</span>
                        </td>
                    </tr>
                    <?php $rank++; endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
