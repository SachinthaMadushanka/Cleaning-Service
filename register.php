<?php
include 'db_connect.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name     = $_POST['name'];
    $email    = $_POST['email'];
    $phone    = $_POST['phone']; // <-- Get phone number
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    // Check if email already exists
    $checkStmt = $conn->prepare('SELECT id FROM users WHERE email = ?');
    $checkStmt->bind_param('s', $email);
    $checkStmt->execute();
    $checkStmt->store_result();

    if ($checkStmt->num_rows > 0) {
        // Email already exists
        echo "<script>
                alert('This email is already registered!');
                window.location.href = 'register.html';
              </script>";
    } else {
        // Insert new user with phone number
        $stmt = $conn->prepare('INSERT INTO users (name, email, phone_number, password) VALUES (?, ?, ?, ?)');
        $stmt->bind_param('ssss', $name, $email, $phone, $password);
        $stmt->execute();

        echo "<script>
                alert('Registration successful! Please login.');
                window.location.href = 'login.html';
              </script>";
    }

    $checkStmt->close();
    $stmt->close();
    $conn->close();
}
?>
