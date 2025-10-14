<?php
session_start();
require_once 'includes/db.php';
require_once 'includes/functions.php';

$pageTitle = 'Biometric Attendance System';
$message = '';
$messageType = '';

// Handle attendance marking
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $action = $_POST['action'] ?? '';
    $biometric_id = sanitize($_POST['biometric_id']);
    
    // Simulate biometric scan - find employee
    $stmt = $conn->prepare("SELECT * FROM employees WHERE biometric_id = ? AND status = 'active'");
    $stmt->execute([$biometric_id]);
    $employee = $stmt->fetch();
    
    if ($employee) {
        $today = date('Y-m-d');
        $current_time = date('H:i:s');
        
        // Check if attendance record exists for today
        $stmt = $conn->prepare("SELECT * FROM attendance WHERE employee_id = ? AND attendance_date = ?");
        $stmt->execute([$employee['id'], $today]);
        $attendance = $stmt->fetch();
        
        if ($action == 'check_in') {
            if (!$attendance) {
                // Create new attendance record
                $stmt = $conn->prepare("INSERT INTO attendance (employee_id, attendance_date, check_in_time, status) VALUES (?, ?, ?, 'present')");
                $stmt->execute([$employee['id'], $today, $current_time]);
                $message = "Welcome, " . $employee['first_name'] . "! Check-in successful at " . formatTime($current_time);
                $messageType = 'success';
            } else {
                $message = "You have already checked in today at " . formatTime($attendance['check_in_time']);
                $messageType = 'warning';
            }
        } elseif ($action == 'check_out') {
            if ($attendance && $attendance['check_in_time'] && !$attendance['check_out_time']) {
                $stmt = $conn->prepare("UPDATE attendance SET check_out_time = ? WHERE id = ?");
                $stmt->execute([$current_time, $attendance['id']]);
                $message = "Goodbye, " . $employee['first_name'] . "! Check-out successful at " . formatTime($current_time);
                $messageType = 'success';
            } elseif ($attendance && $attendance['check_out_time']) {
                $message = "You have already checked out today at " . formatTime($attendance['check_out_time']);
                $messageType = 'warning';
            } else {
                $message = "Please check in first before checking out!";
                $messageType = 'error';
            }
        }
    } else {
        $message = "Biometric ID not recognized! Please contact administrator.";
        $messageType = 'error';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle; ?> - Ambo University Referral Hospital</title>
    <link rel="stylesheet" href="/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="attendance-page">
    <div class="attendance-container">
        <div class="attendance-header">
            <i class="fas fa-hospital"></i>
            <h1>Ambo University Referral Hospital</h1>
            <h2>Biometric Attendance System</h2>
            <p class="datetime"><?php echo date('l, F j, Y - h:i A'); ?></p>
        </div>
        
        <?php if ($message): ?>
            <div class="alert alert-<?php echo $messageType; ?> alert-large">
                <i class="fas fa-<?php echo $messageType == 'success' ? 'check-circle' : ($messageType == 'warning' ? 'exclamation-triangle' : 'times-circle'); ?>"></i>
                <?php echo $message; ?>
            </div>
        <?php endif; ?>
        
        <div class="attendance-actions">
            <div class="action-card check-in-card">
                <div class="action-icon">
                    <i class="fas fa-sign-in-alt"></i>
                </div>
                <h3>Check In</h3>
                <p>Scan your fingerprint to check in</p>
                <form method="POST">
                    <input type="hidden" name="action" value="check_in">
                    <div class="biometric-input">
                        <i class="fas fa-fingerprint"></i>
                        <input type="text" name="biometric_id" placeholder="Enter or Scan Biometric ID" required autofocus>
                    </div>
                    <button type="submit" class="btn btn-check-in">
                        <i class="fas fa-fingerprint"></i> Check In
                    </button>
                </form>
            </div>
            
            <div class="action-card check-out-card">
                <div class="action-icon">
                    <i class="fas fa-sign-out-alt"></i>
                </div>
                <h3>Check Out</h3>
                <p>Scan your fingerprint to check out</p>
                <form method="POST">
                    <input type="hidden" name="action" value="check_out">
                    <div class="biometric-input">
                        <i class="fas fa-fingerprint"></i>
                        <input type="text" name="biometric_id" placeholder="Enter or Scan Biometric ID" required>
                    </div>
                    <button type="submit" class="btn btn-check-out">
                        <i class="fas fa-fingerprint"></i> Check Out
                    </button>
                </form>
            </div>
        </div>
        
        <div class="admin-link">
            <a href="/admin/login.php">
                <i class="fas fa-user-shield"></i> Admin Login
            </a>
        </div>
        
        <footer class="attendance-footer">
            <p>&copy; <?php echo date('Y'); ?> Ambo University Referral Hospital. All Rights Reserved.</p>
            <p class="powered-by">Powered by <strong>Abenezer Beyene</strong></p>
        </footer>
    </div>
    
    <script>
        setTimeout(function() {
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(alert => {
                alert.style.transition = 'opacity 0.5s';
                alert.style.opacity = '0';
                setTimeout(() => alert.remove(), 500);
            });
        }, 5000);
    </script>
</body>
</html>
