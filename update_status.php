<?php
include "db.php";

if (isset($_GET['id']) && isset($_GET['status'])) {
    $id = (int) $_GET['id'];
    $status = trim($_GET['status']);

    $allowed_statuses = ["Pending", "Confirmed", "Cancelled"];

    if (in_array($status, $allowed_statuses)) {
        $sql = "UPDATE bookings SET status = ? WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("si", $status, $id);
        $stmt->execute();
    }
}

header("Location: admin.php");
exit;
?>