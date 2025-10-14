<?php
// Utility Functions

function sanitize($data) {
    return htmlspecialchars(strip_tags(trim($data)));
}

function checkLogin() {
    if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
        header("Location: login.php");
        exit();
    }
}

function formatDate($date) {
    return date('M d, Y', strtotime($date));
}

function formatTime($time) {
    if (!$time) return '-';
    return date('h:i A', strtotime($time));
}

function getAttendanceStatus($checkIn, $checkOut) {
    if (!$checkIn && !$checkOut) return 'absent';
    if ($checkIn && !$checkOut) return 'present';
    if ($checkIn && $checkOut) return 'completed';
    return 'unknown';
}

function calculateWorkHours($checkIn, $checkOut) {
    if (!$checkIn || !$checkOut) return 0;
    
    $start = new DateTime($checkIn);
    $end = new DateTime($checkOut);
    $interval = $start->diff($end);
    
    return $interval->h + ($interval->i / 60);
}

function getDepartmentName($conn, $dept_id) {
    $stmt = $conn->prepare("SELECT dept_name FROM departments WHERE id = ?");
    $stmt->execute([$dept_id]);
    $result = $stmt->fetch();
    return $result ? $result['dept_name'] : 'N/A';
}
?>
