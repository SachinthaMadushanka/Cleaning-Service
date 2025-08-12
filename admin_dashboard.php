<?php
session_start();
include 'db_connect.php';

$loggedIn = isset($_SESSION['admin_id']);

// Redirect if not logged in and you want to protect dashboard (optional)
// if (!$loggedIn) {
//     header("Location: adminlogin.html");
//     exit();
// }

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['booking_id'], $_POST['status'])) {
    $booking_id = $_POST['booking_id'];
    $status = $_POST['status'];

    $stmt = $conn->prepare("UPDATE bookings SET status = ? WHERE id = ?");
    $stmt->bind_param('si', $status, $booking_id);
    $stmt->execute();
}

$search = trim($_GET['search'] ?? '');

$search_query = '';
$params = [];

if ($search !== '') {
    $search_query = " AND u.name LIKE ?";
    $params[] = "%$search%";
}

$total_count = $conn->query("SELECT COUNT(*) AS count FROM bookings")->fetch_assoc()['count'];
$pending_count = $conn->query("SELECT COUNT(*) AS count FROM bookings WHERE status = 'pending'")->fetch_assoc()['count'];
$done_count = $conn->query("SELECT COUNT(*) AS count FROM bookings WHERE status = 'done'")->fetch_assoc()['count'];

$service_names = [
    1 => 'House Cleaning',
    2 => 'Office Cleaning',
    3 => 'Windows and Roof Cleaning',
    4 => 'General Cleaning Services',
    5 => 'Carpet / Sofa Shampooing and Cleaning',
    6 => 'Floor Scrubbing, Polishing, and Cutting'
];

$sql = "SELECT b.id, u.name AS user_name, b.service_id, b.booking_date, b.booking_time, b.status, b.created_at, b.address
        FROM bookings b
        JOIN users u ON b.user_id = u.id
        WHERE 1 $search_query
        ORDER BY b.id ASC";

$stmt = $conn->prepare($sql);

if ($params) {
    $stmt->bind_param(str_repeat("s", count($params)), ...$params);
}

$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<title>Admin Dashboard</title>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>


<style>
    body {
  margin: 0;
  padding: 0;
  font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
  background: linear-gradient(to right, #6a11cb, #2575fc);
  color: #fff;
  min-height: 100vh;
  display: flex;
  justify-content: center;
  align-items: flex-start;
  padding: 30px;
}

.container {
  background-color: #1f1f2e;
  max-width: 1200px;
  width: 100%;
  padding: 30px;
  border-radius: 15px;
  box-shadow: 0 0 30px rgba(0, 0, 0, 0.3);
  box-sizing: border-box;
}

.header {
  font-size: 1.8rem;
  font-weight: bold;
  margin-bottom: 25px;
  display: flex;
  justify-content: space-between;
  align-items: center;
}

.header .buttons {
  display: flex;
  gap: 12px;
}

button, .btn-link {
  background: #8e44ad;
  border: none;
  border-radius: 25px;
  padding: 10px 20px;
  cursor: pointer;
  color: white;
  font-weight: 600;
  text-decoration: none;
  font-size: 1rem;
  transition: 0.3s;
}

button:hover, .btn-link:hover {
  background-color: #732d91;
}

.stats {
  display: flex;
  gap: 20px;
  margin-bottom: 35px;
  flex-wrap: wrap;
}

.stat-box {
  background: #2c2c3a;
  flex: 1 1 150px;
  padding: 20px;
  border-radius: 10px;
  box-shadow: 0 0 15px rgba(0, 0, 0, 0.2);
  font-size: 1.1rem;
  text-align: center;
}

.search-bar {
  margin-bottom: 35px;
}

.search-bar form {
  display: flex;
  max-width: 400px;
  margin: 0 auto;
  background: #333448;
  border-radius: 40px;
  overflow: hidden;
}

.search-bar input[type="text"] {
  flex: 1;
  padding: 14px 18px;
  border: none;
  background: transparent;
  color: white;
  font-size: 1rem;
}

.search-bar input::placeholder {
  color: #aaa;
}

.search-bar button {
  background: #8e44ad;
  border: none;
  padding: 14px 20px;
  font-size: 1.1rem;
  color: white;
}

.table-container {
  overflow-x: auto;
}

table {
  width: 100%;
  border-collapse: collapse;
  margin-top: 20px;
  background: #2c2c3a;
  border-radius: 12px;
  overflow: hidden;
}

th, td {
  padding: 12px 15px;
  text-align: left;
  border-bottom: 1px solid #3a3a4e;
}

th {
  background: #3b3b50;
  color: #eee;
  font-size: 0.95rem;
}

td {
  font-size: 0.9rem;
}

select {
  padding: 6px 10px;
  border-radius: 6px;
  border: none;
  font-size: 0.85rem;
  background: #eee;
  color: #000;
}

#bookingChart {
  background: #2c2c3a;
  border-radius: 12px;
  box-shadow: 0 0 15px rgba(0,0,0,0.2);
  margin-bottom: 40px;
  max-width: 800px;
  height: 300px;
  margin-left: auto;
  margin-right: auto;
}

@media (max-width: 768px) {
  .stats {
    flex-direction: column;
    gap: 15px;
  }

  .header {
    flex-direction: column;
    gap: 10px;
  }

  .search-bar form {
    flex-direction: column;
    border-radius: 12px;
  }

  .search-bar input[type="text"] {
    border-radius: 12px 12px 0 0;
  }

  .search-bar button {
    border-radius: 0 0 12px 12px;
  }
}

</style>
</head>
<body>

<div class="container">

    <div class="header">
        <div class="welcome-text">
            <?php if ($loggedIn): ?>
                Welcome, <?= htmlspecialchars($_SESSION['admin_username']) ?>
            <?php else: ?>
                Welcome, Guest
            <?php endif; ?>
        </div>
        <div class="buttons">
            <?php if ($loggedIn): ?>
                <form method="POST" action="adminlogout.php" style="margin:0;">
                    <button type="submit" aria-label="Logout admin">Logout</button>
                </form>
            <?php else: ?>
                <a href="adminlogin.html" class="btn-link" aria-label="Admin login">Login</a>
            <?php endif; ?>
        </div>
    </div>

    <div class="stats">
        <div class="stat-box">Total Bookings: <strong><?= $total_count ?></strong></div>
        <div class="stat-box">Pending: <strong><?= $pending_count ?></strong></div>
        <div class="stat-box">Done: <strong><?= $done_count ?></strong></div>
    </div>

    <canvas id="bookingChart"></canvas>

    <div class="search-bar">
        <form method="GET" action="">
            <input type="text" name="search" placeholder="Search by user name" value="<?= htmlspecialchars($search) ?>" />
            <button type="submit" aria-label="Search bookings">🔍</button>
        </form>
    </div>

    <div class="table-container">
    <table>
    <thead>
    <tr>
        <th>ID</th>
        <th>User</th>
        <th>Service</th>
        <th>Date</th>
        <th>Time</th>
        <th>Address</th>
        <th>Status</th>
        <th>Created At</th>
        <th>Change Status</th>
    </tr>
    </thead>
    <tbody>
    <?php while ($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?= $row['id'] ?></td>
            <td><?= htmlspecialchars($row['user_name']) ?></td>
            <td><?= $service_names[$row['service_id']] ?? 'Unknown' ?></td>
            <td><?= $row['booking_date'] ?></td>
            <td><?= $row['booking_time'] ?></td>
            <td><?= htmlspecialchars($row['address']) ?></td>
            <td><?= ucfirst(htmlspecialchars($row['status'])) ?></td>
            <td><?= $row['created_at'] ?></td>
            <td>
                <form method="POST" action="" style="display:inline-flex; gap:5px; align-items:center;">
                    <input type="hidden" name="booking_id" value="<?= $row['id'] ?>">
                    <select name="status" aria-label="Change booking status">
                        <option value="pending" <?= $row['status'] == 'pending' ? 'selected' : '' ?>>Pending</option>
                        <option value="done" <?= $row['status'] == 'done' ? 'selected' : '' ?>>Done</option>
                    </select>
                    <button type="submit" aria-label="Update status for booking <?= $row['id'] ?>">Update</button>
                </form>
            </td>
        </tr>
    <?php endwhile; ?>
    </tbody>
    </table>
    </div>

</div>

<script>
    const ctx = document.getElementById('bookingChart').getContext('2d');

    const data = {
        labels: ['Total', 'Pending', 'Done'],
        datasets: [{
            label: 'Bookings Count',
            data: [<?= $total_count ?>, <?= $pending_count ?>, <?= $done_count ?>],
            backgroundColor: ['#a77ddd', '#c39ce0', '#7c5bbe'], // purple shades for bars
            borderRadius: 10,
            barPercentage: 0.6
        }]
    };

    const config = {
        type: 'bar',
        data: data,
        options: {
            responsive: true,
            animation: {
                duration: 1000
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        stepSize: 1,
                        color: '#eee',
                        font: {
                            size: 14
                        }
                    },
                    grid: {
                        color: 'rgba(255, 255, 255, 0.15)'
                    }
                },
                x: {
                    ticks: {
                        color: '#eee',
                        font: {
                            size: 14
                        }
                    },
                    grid: {
                        display: false
                    }
                }
            },
            plugins: {
                legend: {
                    display: false
                }
            }
        }
    };

    new Chart(ctx, config);
</script>

</body>
</html>
