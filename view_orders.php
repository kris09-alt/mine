<?php session_start(); ?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8" />
  <title>View Orders</title>
  <link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@400;600&display=swap" rel="stylesheet">
  <style>
    body {
      background: linear-gradient(180deg, #ffd9ec, #ffe6f2);
      font-family: "Fredoka", sans-serif;
      text-align: center;
      padding: 30px;
      color: #b30059;
    }
    .card {
      background: #fff;
      padding: 20px;
      border-radius: 20px;
      margin: 12px auto;
      max-width: 420px;
      box-shadow: 0 6px 14px rgba(255, 102, 178, 0.25);
      animation: bounceIn 0.8s ease;
    }
    h2 { margin-bottom: 14px; }
    ul { list-style: none; padding: 0; }
    li { padding: 4px 0; }
    .btn {
      display: inline-block;
      background: #ff66b2;
      color: #fff;
      padding: 10px 18px;
      border-radius: 30px;
      text-decoration: none;
      font-weight: 600;
      margin: 6px;
    }
    .btn:hover { transform: scale(1.08); }
    form { display: inline; }
    @keyframes bounceIn {
      0% { transform: scale(0.8); opacity: 0; }
      60% { transform: scale(1.05); opacity: 1; }
      100% { transform: scale(1); }
    }
  </style>
</head>
<body>
  <h2>📋 Your Saved Orders</h2>
  <?php
    if (isset($_SESSION['orders'])) {
        foreach ($_SESSION['orders'] as $order) {
            echo "<div class='card'><ul>";
            foreach ($order as $item) {
                echo "<li>🍽️ $item</li>";
            }
            echo "</ul></div>";
        }
    } else {
        echo "<p>No orders yet 💭</p>";
    }
  ?>
  <h2>💌 Messages</h2>
  <?php
    if (isset($_SESSION['messages'])) {
        foreach ($_SESSION['messages'] as $msg) {
            echo "<div class='card'>$msg</div>";
        }
    } else {
        echo "<p>No messages yet 💭</p>";
    }
  ?>

  <br><br>
  <a href="home.php" class="btn">🏠 Home</a>
  <a href="hoho.php" class="btn">🍴 Order More</a>

  <!-- Clear Orders button -->
  <form method="post">
    <button type="submit" name="clear" class="btn" style="background:#ff99cc;">🗑️ Clear Orders</button>
  </form>

  <?php
    if (isset($_POST['clear'])) {
        unset($_SESSION['orders']);
        unset($_SESSION['messages']);
        echo "<script>alert('All orders and messages cleared!'); window.location.href='view_orders.php';</script>";
    }
  ?>
</body>
</html>
