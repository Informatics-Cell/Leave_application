<?php
require __DIR__ . '/config.php';

$empFilter = strtoupper(trim($_GET['employee_id'] ?? ''));
if ($empFilter) {
    $stmt = $mysqli->prepare("SELECT id, employee_id, leave_type, start_date, end_date, reason, applied_at
                              FROM leave_applications WHERE employee_id = ?
                              ORDER BY applied_at DESC");
    $stmt->bind_param('s', $empFilter);
} else {
    $stmt = $mysqli->prepare("SELECT id, employee_id, leave_type, start_date, end_date, reason, applied_at
                              FROM leave_applications ORDER BY applied_at DESC");
}
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Leave Applications</title>
<style>
  body{font-family:Arial,sans-serif;background:#f5f7fb;margin:0}
  .wrap{max-width:1100px;margin:4vh auto;background:#fff;border-radius:14px;box-shadow:0 10px 30px rgba(0,0,0,.08);padding:20px}
  h2{margin:0 0 12px}
  form{display:flex;gap:10px;align-items:center;margin-bottom:10px}
  input[type="text"]{padding:8px 10px;border:1px solid #d6d9e0;border-radius:10px}
  button{padding:9px 14px;border:0;border-radius:10px;background:#0d6efd;color:#fff;cursor:pointer}
  table{width:100%;border-collapse:collapse;margin-top:10px}
  th,td{border:1px solid #eceff4;padding:10px;text-align:left}
  th{background:#0d6efd;color:#fff}
  tr:nth-child(even){background:#f9fbff}
  .muted{color:#666}
</style>
</head>
<body>
  <div class="wrap">
    <h2>Leave Applications</h2>
    <form method="get">
      <label for="employee_id">Filter by Employee ID:</label>
      <input id="employee_id" name="employee_id" type="text" value="<?= htmlspecialchars($empFilter) ?>" placeholder="e.g., EMP001">
      <button type="submit">Filter</button>
      <a href="view_leaves.php" style="margin-left:8px">Clear</a>
    </form>
    <table>
      <thead>
        <tr>
          <th>#</th>
          <th>Employee ID</th>
          <th>Type</th>
          <th>Start</th>
          <th>End</th>
          <th>Total Leave Days</th>
          <th>Reason</th>
          <th>Applied At</th>
        </tr>
      </thead>
      <tbody>
        <?php 
        $count = 1;
        while($row = $result->fetch_assoc()): 
            // calculate leave days
            $start = new DateTime($row['start_date']);
            $end   = new DateTime($row['end_date']);
            $days  = $start->diff($end)->days + 1; // +1 to include both start & end date
        ?>
          <tr>
            <td><?= $count++ ?></td>
            <td><?= htmlspecialchars($row['employee_id']) ?></td>
            <td><?= htmlspecialchars($row['leave_type']) ?></td>
            <td><?= htmlspecialchars($row['start_date']) ?></td>
            <td><?= htmlspecialchars($row['end_date']) ?></td>
            <td><?= $days ?></td>
            <td><?= nl2br(htmlspecialchars($row['reason'] ?? '')) ?></td>
            <td><?= htmlspecialchars($row['applied_at']) ?></td>
          </tr>
        <?php endwhile; $stmt->close(); ?>
      </tbody>
    </table>
  </div>
</body>
</html>
