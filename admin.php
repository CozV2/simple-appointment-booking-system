<?php
include "db.php";

$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$date_filter = isset($_GET['booking_date']) ? $_GET['booking_date'] : '';

$sql = "SELECT * FROM bookings WHERE 1=1";
$params = [];
$types = "";

if (!empty($search)) {
    $sql .= " AND full_name LIKE ?";
    $params[] = "%" . $search . "%";
    $types .= "s";
}

if (!empty($date_filter)) {
    $sql .= " AND booking_date = ?";
    $params[] = $date_filter;
    $types .= "s";
}

$sql .= " ORDER BY booking_date ASC, booking_time ASC";

$stmt = $conn->prepare($sql);

if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}

$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Admin Panel - Appointments</title>
  <link rel="stylesheet" href="style.css" />
</head>
<body>

  <div class="table-container">
    <h1>Appointments Management</h1>

    <form method="GET" class="admin-filters">
  <input type="text" name="search" placeholder="Search by name" value="<?php echo htmlspecialchars($search); ?>">
  <input type="date" name="booking_date" value="<?php echo htmlspecialchars($date_filter); ?>">
  <button type="submit">Filter</button>
  <a href="admin.php" class="reset-btn">Reset</a>
</form>

    <table>
      <tr>
        <th>ID</th>
        <th>Full Name</th>
        <th>Email</th>
        <th>Phone</th>
        <th>Service</th>
        <th>Date</th>
        <th>Time</th>
        <th>Status</th>
        <th>Created At</th>
        <th>Actions</th>
      </tr>

      <?php if ($result->num_rows > 0): ?>
        <?php while ($row = $result->fetch_assoc()): ?>
          <tr>
            <td><?php echo $row["id"]; ?></td>
            <td><?php echo htmlspecialchars($row["full_name"]); ?></td>
            <td><?php echo htmlspecialchars($row["email"]); ?></td>
            <td><?php echo htmlspecialchars($row["phone"]); ?></td>
            <td><?php echo htmlspecialchars($row["service_name"]); ?></td>
            <td><?php echo $row["booking_date"]; ?></td>
            <td><?php echo substr($row["booking_time"], 0, 5); ?></td>
            <td>
              <span class="status-badge status-<?php echo strtolower($row["status"]); ?>">
                <?php echo htmlspecialchars($row["status"]); ?>
              </span>
            </td>
            <td><?php echo $row["created_at"]; ?></td>
            <td class="actions">

<a class="btn-confirm"
href="update_status.php?id=<?php echo $row['id']; ?>&status=Confirmed">
✔
</a>

<a class="btn-pending"
href="update_status.php?id=<?php echo $row['id']; ?>&status=Pending">
⏳
</a>

<a class="btn-cancel"
href="update_status.php?id=<?php echo $row['id']; ?>&status=Cancelled">
✖
</a>

<a class="btn-delete"
href="delete_booking.php?id=<?php echo $row['id']; ?>"
onclick="return confirm('Delete this booking?');">
🗑
</a>

</td>
          </tr>
        <?php endwhile; ?>
      <?php else: ?>
        <tr>
          <td colspan="10">No appointments found.</td>
        </tr>
      <?php endif; ?>
    </table>
  </div>

</body>
</html>