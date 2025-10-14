<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle ?? 'Biometric Attendance System'; ?> - Ambo University Referral Hospital</title>
    <link rel="stylesheet" href="/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <header class="main-header">
        <div class="container">
            <div class="header-content">
                <div class="logo">
                    <i class="fas fa-hospital"></i>
                    <div>
                        <h1>Ambo University Referral Hospital</h1>
                        <p>Biometric Attendance Management System</p>
                    </div>
                </div>
                <?php if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in']): ?>
                <nav class="main-nav">
                    <a href="/admin/dashboard.php"><i class="fas fa-dashboard"></i> Dashboard</a>
                    <a href="/admin/employees.php"><i class="fas fa-users"></i> Employees</a>
                    <a href="/admin/reports_daily.php"><i class="fas fa-calendar-day"></i> Daily Reports</a>
                    <a href="/admin/reports_weekly.php"><i class="fas fa-calendar-week"></i> Weekly Reports</a>
                    <a href="/admin/reports_annual.php"><i class="fas fa-calendar"></i> Annual Reports</a>
                    <a href="/admin/logout.php" class="logout-btn"><i class="fas fa-sign-out-alt"></i> Logout</a>
                </nav>
                <?php endif; ?>
            </div>
        </div>
    </header>
    <main class="main-content">
