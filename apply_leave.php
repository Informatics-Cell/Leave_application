<?php
require __DIR__ . '/config.php';

$employee_id = $_GET['employee_id'] ?? '';
$emp = $mysqli->query("SELECT * FROM employees WHERE employee_id='$employee_id'")->fetch_assoc();
$balance = $mysqli->query("SELECT * FROM leave_balances WHERE employee_id='$employee_id'")->fetch_assoc();

if (!$emp) {
    die("⚠️ Invalid Employee ID. <a href='index.php'>Go Back</a>");
}

// Check flags from URL
$showSuccess = isset($_GET['success']) && $_GET['success'] == 1;
$showError   = isset($_GET['error']) && $_GET['error'] == 1;
$errorMsg    = isset($_GET['message']) ? $_GET['message'] : '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Apply for Leave</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"> 
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background: linear-gradient(135deg, #74ABE2, #5563DE);
            padding: 15px;
        }
        .form-box {
            max-width: 500px;
            width: 100%;
            background: #fff;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 6px 18px rgba(0,0,0,0.2);
        }
        h2, h3 { text-align: center; margin: 10px 0; font-size: 20px; }
        p { font-size: 14px; margin-bottom: 15px; text-align: center; }

        .row { margin-bottom: 12px; }
        label { font-size: 14px; margin-bottom: 5px; display: block; font-weight: bold; }
        input, select, textarea {
            width: 100%;
            padding: 8px;
            border-radius: 6px;
            border: 1px solid #ccc;
            font-size: 14px;
        }
        textarea { height: 60px; }

        .btn {
            width: 100%;
            padding: 12px;
            border: none;
            border-radius: 6px;
            background: #5563DE;
            color: white;
            font-size: 15px;
            cursor: pointer;
        }
        .btn:hover { background: #3f4ec1; }

        table { width: 100%; border-collapse: collapse; margin-top: 12px; font-size: 14px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: center; }
        th { background: #5563DE; color: white; }

        #notification {
            position: fixed;
            top: 20px;
            right: 20px;
            color: white;
            padding: 12px 20px;
            border-radius: 5px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.2);
            display: none;
            z-index: 9999;
        }

        .row.two-col {
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
        }
        .row.two-col .col {
            flex: 1;
            min-width: 150px;
            display: flex;
            flex-direction: column;
        }
        @media (max-width: 600px) {
            .form-box { padding: 15px; }
            h2, h3 { font-size: 18px; }
            input, select, textarea { font-size: 13px; }
        }
    </style>
</head>
<body>
<div class="form-box">
    <h2>Apply for Leave</h2>
    <p><b>Employee ID:</b> <?= htmlspecialchars($emp['employee_id']) ?> <br>
       <b>Name:</b> <?= htmlspecialchars($emp['name']) ?></p>

    <form method="post" action="save_leave.php" onsubmit="return validateForm()">
        <input type="hidden" name="employee_id" value="<?= htmlspecialchars($emp['employee_id']) ?>">

        <div class="row">
            <label>Leave Type</label>
            <select name="leave_type" id="leave_type" required>
                <option value="">-- Select --</option>
                <option value="Sick Leave">Sick Leave</option>
                <option value="Casual Leave">Casual Leave</option>
                <option value="Earned Leave">Earned Leave</option>
                <option value="Restricted Holiday">Restricted Holiday</option>
            </select>
        </div>

        <div class="row two-col">
            <div class="col">
                <label>Start Date</label>
                <input type="date" name="start_date" id="start_date" onchange="calculateDays()" required>
            </div>
            <div class="col">
                <label>End Date</label>
                <input type="date" name="end_date" id="end_date" onchange="calculateDays()" required>
            </div>
        </div>

        <div class="row">
            <label>Total Leave Days</label>
            <input type="text" name="days_taken" id="days_taken" readonly>
        </div>

        <div class="row two-col" id="sessionRow" style="display:none;">
            <div class="col">
                <label>From Session</label>
                <select name="from_session" id="from_session">
                    <option value="">-- Select --</option>
                    <option>First Half</option>
                    <option>Second Half</option>
                </select>
            </div>
            <div class="col">
                <label>To Session</label>
                <select name="to_session" id="to_session">
                    <option value="">-- Select --</option>
                    <option>First Half</option>
                    <option>Second Half</option>
                </select>
            </div>
        </div>

        <div class="row">
            <label>Reason</label>
            <textarea name="reason"></textarea>
        </div>

        <button type="submit" class="btn">Submit</button>
    </form>

    <h3>Leave Balance</h3>
    <table>
        <tr><th>Sick</th><th>Casual</th><th>Earned</th><th>Restricted</th></tr>
        <tr>
            <td><?= $balance['sick_leave'] ?></td>
            <td><?= $balance['casual_leave'] ?></td>
            <td><?= $balance['earned_leave'] ?></td>
            <td><?= $balance['restricted_holiday'] ?></td>
        </tr>
    </table>
    <div style="margin-top:15px; text-align:center;">
        <a href="view_leaves.php?employee_id=<?= urlencode($emp['employee_id']) ?>" 
           style="display:inline-block; padding:12px 20px; background:#5563DE; color:#fff; text-decoration:none; border-radius:6px; font-size:15px;">
           📄 View My Leaves
        </a>
    </div>
</div>

<div id="notification"
     style="<?= ($showSuccess || $showError) ? 'display:block;' : 'display:none;' ?>;
            background: <?= $showError ? '#E74C3C' : '#4BB543' ?>;">
    <?= $showSuccess ? '✅ Leave Applied Successfully!' : ($showError ? $errorMsg : '') ?>
</div>

<script>
function calculateDays() {
    let start = document.getElementById("start_date").value;
    let end = document.getElementById("end_date").value;
    if (start && end) {
        let d1 = new Date(start);
        let d2 = new Date(end);
        let diff = (d2 - d1) / (1000 * 60 * 60 * 24) + 1;
        let days = diff > 0 ? diff : 0;
        document.getElementById("days_taken").value = days;

        if (days === 0.5) {
            document.getElementById("sessionRow").style.display = "flex";
        } else {
            document.getElementById("sessionRow").style.display = "none";
        }
    }
}

function validateForm() {
    let start = document.getElementById("start_date").value;
    let end = document.getElementById("end_date").value;
    let days = parseFloat(document.getElementById("days_taken").value) || 0;

    if (!start || !end) {
        showNotification("⚠️ Please select both start and end dates.", true);
        return false;
    }

    let today = new Date();
    today.setHours(0,0,0,0);
    let d1 = new Date(start);
    let d2 = new Date(end);

    if (d1 < today) {
        showNotification("⚠️ Start date cannot be in the past.", true);
        return false;
    }
    if (d2 < d1) {
        showNotification("⚠️ End date cannot be before start date.", true);
        return false;
    }

    if (days === 0.5) {
        let from = document.getElementById("from_session").value;
        let to   = document.getElementById("to_session").value;
        if (!from || !to) {
            showNotification("⚠️ Please select session details for half-day leave.", true);
            return false;
        }
    }

    return true;
}

function showNotification(msg, isError = false) {
    let notif = document.getElementById("notification");
    notif.innerText = msg;
    notif.style.background = isError ? '#E74C3C' : '#4BB543';
    notif.style.display = 'block';
    setTimeout(() => { notif.style.display = 'none'; }, 4000);
}

if (<?= ($showSuccess || $showError) ? 'true' : 'false' ?>) {
    let notif = document.getElementById("notification");
    setTimeout(() => { notif.style.display = "none"; }, 4000);
}
</script>
</body>
</html>
