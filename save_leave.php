<?php
require __DIR__ . '/config.php';

$employee_id  = $_POST['employee_id'] ?? '';
$leave_type   = $_POST['leave_type'] ?? '';
$start_date   = $_POST['start_date'] ?? '';
$end_date     = $_POST['end_date'] ?? '';
$days_taken   = (int)($_POST['days_taken'] ?? 0);
$reason       = $_POST['reason'] ?? '';
$from_session = $_POST['from_session'] ?? 'Full Day';
$to_session   = $_POST['to_session'] ?? 'Full Day';

if ($employee_id === '' || $leave_type === '' || $start_date === '' || $end_date === '' || $days_taken <= 0) {
    die("⚠️ All required fields must be filled. <a href='apply_leave.php?employee_id=$employee_id'>Go Back</a>");
}


$stmt = $mysqli->prepare("
    SELECT COUNT(*) as overlap FROM leave_applications
    WHERE employee_id = ?
    AND (start_date <= ? AND end_date >= ?)
");
$stmt->bind_param("sss", $employee_id, $end_date, $start_date);
$stmt->execute();
$result = $stmt->get_result()->fetch_assoc();
$stmt->close();

if ($result['overlap'] > 0) {
    $message = urlencode("⚠️ You already have a leave applied in this date range.");
    header("Location: apply_leave.php?employee_id=$employee_id&error=1&message=$message");
    exit;
}

$balance = $mysqli->query("SELECT * FROM leave_balances WHERE employee_id='$employee_id'")->fetch_assoc();
$available = 0;
if ($leave_type === "Sick Leave") $available = $balance['sick_leave'];
elseif ($leave_type === "Casual Leave") $available = $balance['casual_leave'];
elseif ($leave_type === "Earned Leave") $available = $balance['earned_leave'];
elseif ($leave_type === "Restricted Holiday") $available = $balance['restricted_holiday'];

if ($days_taken > $available) {
    $message = urlencode("⚠️ You only have $available days available for $leave_type.");
    header("Location: apply_leave.php?employee_id=$employee_id&error=1&message=$message");
    exit;
}

$stmt = $mysqli->prepare("
    INSERT INTO leave_applications
    (employee_id, leave_type, start_date, end_date, days_taken, from_session, to_session, reason)
    VALUES (?, ?, ?, ?, ?, ?, ?, ?)
");
$stmt->bind_param("ssssisss", $employee_id, $leave_type, $start_date, $end_date, $days_taken, $from_session, $to_session, $reason);
$stmt->execute();
$stmt->close();

$column = '';
if ($leave_type === "Sick Leave") $column = 'sick_leave';
elseif ($leave_type === "Casual Leave") $column = 'casual_leave';
elseif ($leave_type === "Earned Leave") $column = 'earned_leave';
elseif ($leave_type === "Restricted Holiday") $column = 'restricted_holiday';

if ($column) {
    $mysqli->query("UPDATE leave_balances SET $column = $column - $days_taken WHERE employee_id='$employee_id'");
}

// Redirect back with success
header("Location: apply_leave.php?employee_id=$employee_id&success=1");
exit;
