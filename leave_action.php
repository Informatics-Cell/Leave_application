<?php
require __DIR__ . '/config.php';

$leave_id = $_GET['id'] ?? 0;
$action   = $_GET['action'] ?? '';

$leave = $mysqli->query("SELECT * FROM leave_applications WHERE id=$leave_id")->fetch_assoc();
if (!$leave) die("Leave not found");

if ($action == 'approve') {
    // Deduct balance
    $emp_id = $leave['employee_id'];
    $days   = $leave['days_taken'];
    $type   = $leave['leave_type'];

    $column = '';
    if ($type == 'Sick Leave') $column = 'sick_leave';
    elseif ($type == 'Casual Leave') $column = 'casual_leave';
    elseif ($type == 'Earned Leave') $column = 'earned_leave';
    elseif ($type == 'Restricted Holiday') $column = 'restricted_holiday';

    if ($column) {
        $mysqli->query("UPDATE leave_balances SET $column = $column - $days WHERE employee_id='$emp_id'");
    }

    $mysqli->query("UPDATE leave_applications SET status='Approved' WHERE id=$leave_id");
    echo "✅ Leave Approved";
}

elseif ($action == 'decline') {
    $mysqli->query("UPDATE leave_applications SET status='Declined' WHERE id=$leave_id");
    echo "❌ Leave Declined";
}

else {
    echo "Invalid action";
}
