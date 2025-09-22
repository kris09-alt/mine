<?php session_start(); ?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8" />
  <title>Leave a Message</title>
  <link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@400;600&display=swap" rel="stylesheet">
  <style>
    body {
      background: linear-gradient(180deg, #ffe6f2, #ffd9ec);
      font-family: "Fredoka", sans-serif;
      text-align: center;
      padding: 30px;
      color: #b30059;
    }
    .card {
      background: #fff;
      padding: 28px;
      border-radius: 24px;
      box-shadow: 0 6px 18px rgba(255, 102, 178, 0.25);
      max-width: 420px;
      margin: auto;
      animation: bounceIn 1s ease;
    }
    textarea {
      width: 90%;
      height: 80px;
      border-radius: 18px;
      border: 2px solid #ffb3d9;
      padding: 10px;
      font-family: inherit;
      font-size: 14px;
      margin-bottom: 14px;
    }
    .btn {
      display: inline-block;
      background: #ff66b2;
      color: #fff;
      padding: 12px 20px;
      border-radius: 30px;
      text-decoration: none;
      font-weight: 600;
      margin: 6px;
    }
    .btn:hover { transform: scale(1.08); }
    @keyframes bounceIn {
      0% { transform: scale(0.8); opacity: 0; }
      60% { transform: scale(1.05); opacity: 1; }
      100% { transform: scale(1); }
    }
  </style>
</head>
<body>
  <div class="card">
    <h2>💌 Leave me a message, it's ok if hate message since i've made u feel bad huhu</h2>
    <form method="post">
      <textarea name="message" placeholder="Type your message..."></textarea><br>
      <button type="submit" name="submit" class="btn">📩 Submit</button>
    </form>
    <a href="view_orders.php" class="btn">📋 View Orders</a>
    <a href="bye.php" class="btn" style="background:#ff99cc;">🚪 Exit</a>
  </div>
</body>
</html>

<?php
if (isset($_POST['submit']) && !empty($_POST['message'])) {
    if (!isset($_SESSION['messages'])) $_SESSION['messages'] = [];
    $_SESSION['messages'][] = $_POST['message'];
    echo "<script>alert('Message saved na! 💖');</script>";
}
?>
