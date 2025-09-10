<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'vendor/autoload.php'; // include PHPMailer

// Database connection
$mysqli = new mysqli("localhost", "root", "", "your_db");

// Employee applying leave (normally from session/form)
$employee_id = "EMP001"; // Replace with session/form input
$leave_reason = "Medical Leave";
$days_taken   = 3;
$start_date   = "2025-09-10";
$end_date     = "2025-09-12";

// Fetch employee + approvers from DB
$sql = "SELECT name, employee_email, approver1_email, approver2_email 
        FROM employees WHERE employee_id=?";
$stmt = $mysqli->prepare($sql);
$stmt->bind_param("s", $employee_id);
$stmt->execute();
$result = $stmt->get_result();
$emp = $result->fetch_assoc();

if(!$emp){
    die("❌ Employee not found");
}

$empName    = $emp['name'];
$empEmail   = $emp['employee_email'];
$approver1  = $emp['approver1_email'];
$approver2  = $emp['approver2_email'];

// Approve/Decline links
$approveLink = "http://localhost/leave_system/approve.php?emp_id=$employee_id&status=approve";
$declineLink = "http://localhost/leave_system/approve.php?emp_id=$employee_id&status=decline";

// Setup PHPMailer
$mail = new PHPMailer(true);

try {
    // SMTP Config
    $mail->isSMTP();
    $mail->Host       = 'smtp.gmail.com';       // or your SMTP server
    $mail->SMTPAuth   = true;
    $mail->Username   = 'informatics@avmc.edu.in';  // your Gmail/SMTP username
    $mail->Password   = 'brsg orqe lisv uqul';    // Gmail App password
    $mail->SMTPSecure = 'tls';
    $mail->Port       = 587;

    // Sender (system email)
    $mail->setFrom('informatics@avmc.edu.in', 'Leave Management System');

    // Receivers (approvers)
    $mail->addAddress($approver1);
    $mail->addAddress($approver2);

    // CC (employee gets copy)
    $mail->addCC($empEmail);

    // Reply-To → Employee’s own email
    $mail->addReplyTo($empEmail, $empName);

    // Mail Content
    $mail->isHTML(true);
    $mail->Subject = "Leave Request from $empName ($employee_id)";

    $mail->Body = "
        <h3>Leave Application</h3>
        <p><b>Employee:</b> $empName ($employee_id)</p>
        <p><b>Reason:</b> $leave_reason</p>
        <p><b>Duration:</b> $start_date to $end_date ($days_taken days)</p>
        <p>
            <a href='$approveLink' style='padding:10px;background:green;color:white;text-decoration:none;border-radius:5px;'>Approve</a>
            &nbsp;&nbsp;
            <a href='$declineLink' style='padding:10px;background:red;color:white;text-decoration:none;border-radius:5px;'>Decline</a>
        </p>
        <br>
        <p style='font-size:12px;color:#555;'>This is an automated leave request email.</p>
    ";

    $mail->send();
    echo "✅ Leave request email sent to Approver1, Approver2, and Employee (CC)";
} catch (Exception $e) {
    echo "❌ Mail Error: {$mail->ErrorInfo}";
}
