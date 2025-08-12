<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$username = $_SESSION['user_name'] ?? 'User';
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Booking Successful</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta http-equiv="refresh" content="3;url=index.php" />
  <link href="https://fonts.googleapis.com/css2?family=Roboto&display=swap" rel="stylesheet" />
  <style>
    body {
      margin: 0;
      padding: 0;
      font-family: 'Roboto', sans-serif;
      background: #f0f4f8;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
      color: #333;
    }

    .success-box {
      background: #fff;
      padding: 30px 40px;
      border-radius: 10px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
      text-align: center;
    }

    .success-box h2 {
      margin: 0 0 10px;
      color: #28a745;
    }

    .success-box p {
      font-size: 14px;
      color: #555;
    }

    .success-box a {
      color: #007BFF;
      text-decoration: none;
    }

    .success-box a:hover {
      text-decoration: underline;
    }
  </style>
</head>
<body>
  <div class="success-box">
    <h2>✅ Booking Successful!</h2>
    <p>Thank you, <strong><?php echo htmlspecialchars($username); ?></strong>.<br>
    You'll be redirected to the home page shortly.</p>
    <p>If not, <a href="index.php">click here</a>.</p>
  </div>
</body>
</html>
