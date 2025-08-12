<?php
session_start();
include 'db_connect.php';

if (!isset($_SESSION['user_id']) || $_SESSION['is_admin']) {
    header("Location: login.html");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id = $_SESSION['user_id'];
    $service_id = $_POST['service_id'] ?? '';
    $date = $_POST['date'] ?? '';
    $time = $_POST['time'] ?? '';
    $address = trim($_POST['address'] ?? '');

    if (!$service_id || !$date || !$time || !$address) {
        die("Please fill all fields.");
    }

    $stmt = $conn->prepare("INSERT INTO bookings (user_id, service_id, booking_date, booking_time, address) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("iisss", $user_id, $service_id, $date, $time, $address);

    if ($stmt->execute()) {
        header("Location: booking_success.php");
        exit();
    } else {
        die("Booking failed: " . $conn->error);
    }
} else {
    header("Location: index.php");
    exit();
}
