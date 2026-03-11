<?php
include "db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $full_name = trim($_POST["full_name"]);
    $email = trim($_POST["email"]);
    $phone = trim($_POST["phone"]);
    $service_name = trim($_POST["service_name"]);
    $booking_date = $_POST["booking_date"];
    $booking_time = $_POST["booking_time"];

    $allowed_hours = [
        "10:00",
        "11:00",
        "12:00",
        "13:00",
        "14:00",
        "15:00",
        "16:00",
        "17:00",
        "18:00",
        "19:00",
        "20:00",
        "21:00"
    ];

    if (
        empty($full_name) ||
        empty($email) ||
        empty($phone) ||
        empty($service_name) ||
        empty($booking_date) ||
        empty($booking_time)
    ) {
        $message = "All fields are required.";
    } else {
        $today = date("Y-m-d");
        $day_of_week = date("w", strtotime($booking_date)); // 0 = Sunday

        if ($booking_date < $today) {
            $message = "Past dates are not allowed.";
        } elseif ($day_of_week == 0) {
            $message = "Bookings are not available on Sundays.";
        } elseif (!in_array($booking_time, $allowed_hours)) {
            $message = "Bookings are only available from 10:00 to 21:00, with 1-hour intervals.";
        } else {
            $check_sql = "SELECT id FROM bookings WHERE booking_date = ? AND booking_time = ?";
            $stmt = $conn->prepare($check_sql);
            $stmt->bind_param("ss", $booking_date, $booking_time);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($result->num_rows > 0) {
                $message = "This time slot is already booked.";
            } else {
                $insert_sql = "INSERT INTO bookings (full_name, email, phone, service_name, booking_date, booking_time) VALUES (?, ?, ?, ?, ?, ?)";
                $stmt = $conn->prepare($insert_sql);
                $stmt->bind_param("ssssss", $full_name, $email, $phone, $service_name, $booking_date, $booking_time);

                if ($stmt->execute()) {
                    $message = "Your appointment has been booked successfully!";
                } else {
                    $message = "An error occurred while booking the appointment.";
                }
            }
        }
    }
} else {
    $message = "Invalid request.";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Booking Status</title>
  <link rel="stylesheet" href="style.css" />
</head>
<body>

  <div class="message-box">
    <h2>Booking Status</h2>
    <p><?php echo htmlspecialchars($message); ?></p>
    <a href="index.html">Back to Booking Form</a>
  </div>

</body>
</html>