<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>CleanMaster Services</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="index.css" />
</head>
<body>
  <header>
    <div class="container nav" style="display: flex; align-items: center; justify-content: space-between;">
      <div class="logo" style="display: flex; align-items: center; gap: 15px;">
        CleanMaster
        <?php if (isset($_SESSION['user_name'])): ?>
          <span style="font-weight: normal; font-size: 1rem; margin-left: 10px;">
            Hello, <?= htmlspecialchars($_SESSION['user_name']) ?>
          </span>
        <?php endif; ?>
      </div>
      <nav>
        <ul style="list-style: none; display: flex; gap: 20px; margin: 0; padding: 0; align-items: center;">
          <li><a href="booking.html">Book Service</a></li>
          <?php if (isset($_SESSION['user_id'])): ?>
            <li><a href="logout.php">Logout</a></li>
          <?php else: ?>
            <li><a href="login.html">Login</a></li>
            <li><a href="register.html">Register</a></li>
          <?php endif; ?>
          <li><a href="admin_login.php">Admin Login</a></li>
        </ul>
      </nav>
    </div>
  </header>

  <section class="hero">
    <div class="container">
      <h1>Professional Cleaning Services</h1>
      <p>Reliable and affordable solutions for your home and business.</p>
      <a href="#services" class="btn-primary">View Services</a>
    </div>
  </section>

  <?php if (isset($_SESSION['user_id'])): ?>
  <section class="user-bookings" style="background: #f9f9f9; padding: 40px 0;">
    <div class="container">
      <h2>Your Cleaning Requests</h2>
      <?php
        include 'db_connect.php';
        $user_id = $_SESSION['user_id'];
        $service_names = [
          1 => 'House Cleaning',
          2 => 'Office Cleaning',
          3 => 'Windows and Roof Cleaning',
          4 => 'General Cleaning Services',
          5 => 'Carpet / Sofa Shampooing and Cleaning',
          6 => 'Floor Scrubbing, Polishing, and Cutting'
        ];

        $sql = "SELECT id, service_id, booking_date, booking_time, status FROM bookings WHERE user_id = ? ORDER BY booking_date DESC";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0):
      ?>
        <div style="display: grid; gap: 20px;">
          <?php while ($row = $result->fetch_assoc()): ?>
            <div style="background: white; padding: 20px; border-radius: 10px; box-shadow: 0 2px 5px rgba(0,0,0,0.1);">
              <p><strong>Service:</strong> <?= htmlspecialchars($service_names[$row['service_id']] ?? 'Unknown') ?></p>
              <p><strong>Date:</strong> <?= htmlspecialchars($row['booking_date']) ?></p>
              <p><strong>Time:</strong> <?= htmlspecialchars($row['booking_time']) ?></p>
              <p>
                <strong>Status:</strong>
                <span style="color: <?= $row['status'] === 'done' ? 'green' : 'orange' ?>; font-weight: bold;">
                  <?= ucfirst($row['status']) ?>
                </span>
              </p>
            </div>
          <?php endwhile; ?>
        </div>
      <?php else: ?>
        <p>You have no bookings yet. <a href="booking.html">Book a cleaning service now.</a></p>
      <?php endif; ?>
    </div>
  </section>
  <?php endif; ?>

  <section class="features" id="services">
    <div class="container">
      <h2>Our Cleaning Services</h2>
      <div class="feature-grid">
        <div class="feature">
          <h3>Home Cleaning</h3>
          <p>Thorough and eco-friendly home cleaning for a healthier living space.</p>
        </div>
        <div class="feature">
          <h3>Office Cleaning</h3>
          <p>Keep your workplace spotless and productive with our expert services.</p>
        </div>
        <div class="feature">
          <h3>Deep Cleaning</h3>
          <p>Detailed cleaning services to tackle every corner of your property.</p>
        </div>
        <div class="feature">
          <h3>General Cleaning Service</h3>
          <p>General cleaning includes deep cleaning, vacuuming and dust/dirt/cobwebs removing of all corners of any given facility.</p>
        </div>
        <div class="feature">
          <h3>Carpet/Sofa Shampooing and Cleaning</h3>
          <p>Our high-tech machines especially built for carpet/fabric shampooing are capable of deep removal of dirt and allergens.</p>
        </div>
      </div>
    </div>
  </section>

  <section class="stats">
    <div class="stat">
      <span>1000+</span>
      <p>Happy Clients</p>
    </div>
    <div class="stat">
      <span>500+</span>
      <p>Offices Cleaned</p>
    </div>
    <div class="stat">
      <span>5+</span>
      <p>Years of Experience</p>
    </div>
  </section>

  <section class="news" id="news">
    <div class="container">
      <h2>Latest News</h2>
      <div class="news-grid">
        <article>
          <h3><a href="#">Spring Cleaning Special Offers</a></h3>
          <p>Take advantage of our seasonal discounts and keep your space fresh.</p>
        </article>
        <article>
          <h3><a href="#">New Branch Opened</a></h3>
          <p>We’ve expanded our services to more areas for your convenience.</p>
        </article>
        <article>
          <h3><a href="#">Tips for a Cleaner Home</a></h3>
          <p>Check out our blog for useful advice on everyday cleanliness.</p>
        </article>
      </div>
    </div>
  </section>

  <section class="cta">
    <div class="container">
      <h2>Book Your Cleaning Today!</h2>
      <a href="booking.html" class="btn-primary">Get a Book</a>
    </div>
  </section>

  <footer class="site-footer">
    <div class="container">
      <div class="footer-columns">
        <div>
          <h3>About CleanMaster</h3>
          <p>CleanMaster delivers professional cleaning services to homes and businesses with top-rated results and reliability.</p>
        </div>
        <div>
          <h3>Quick Links</h3>
          <ul>
            <li><a href="#services">Services</a></li>
            <li><a href="#news">News</a></li>
            <li><a href="#contact">Contact</a></li>
          </ul>
        </div>
        <div>
          <h3>Contact</h3>
          <p>Email: support@cleanmaster.lk</p>
          <p>Phone: +94 77 123 4567</p>
        </div>
      </div>
      <p class="footer-copy">&copy; 2025 CleanMaster Services. All rights reserved.</p>
    </div>
  </footer>
</body>
</html>
