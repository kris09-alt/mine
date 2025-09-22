<?php session_start(); ?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8" />
  <title>Select Food</title>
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
      padding: 28px;
      border-radius: 24px;
      box-shadow: 0 6px 18px rgba(255, 102, 178, 0.25);
      max-width: 420px;
      margin: auto;
      animation: bounceIn 1s ease;
    }
    h2 { font-size: 20px; margin-bottom: 18px; }
    label {
      display: block;
      background: #ffe6f9;
      margin: 10px auto;
      padding: 12px;
      border-radius: 20px;
      cursor: pointer;
      transition: transform 0.2s;
      font-size: 16px;
      max-width: 280px;
    }
    label:hover { transform: scale(1.05); background: #ffd1f0; }
    input[type="checkbox"] { display: none; }
    input[type="checkbox"]:checked + span {
      font-weight: bold;
      color: #ff3399;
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
    <h2>🍴 Choose your pagkain & drinks :)</h2>
    <form method="post">
      <label><input type="checkbox" name="foods[]" value="Pizzaaa"><span> Pitzaa</span></label>
      <label><input type="checkbox" name="foods[]" value="Burger?"><span> Borger</span></label>
      <label><input type="checkbox" name="foods[]" value="Cake"><span>Cake</span></label>
      <label><input type="checkbox" name="foods[]" value="Inasal?"><span>Inasal??</span></label>
      <label><input type="checkbox" name="foods[]" value="Coke? Bad"><span> Coke? BAD</span></label>
      <label><input type="checkbox" name="foods[]" value="Waterrr"><span> Water</span></label>
	<label><input type="checkbox" name="foods[]" value="Mcdo"><span> mcdo ohh </span></label>
<label><input type="checkbox" name="foods[]" value="shawarma"><span> shawarma </span></label>
<label><input type="checkbox" name="foods[]" value="jollibee yum yum "><span> jollibee yum yum</span></label>
<label><input type="checkbox" name="foods[]" value="sushi ba?"><span> sushi ba? </span></label>
<label><input type="checkbox" name="foods[]" value="ME!!! hihi"><span> ME!!!</span></label>
<label><input type="checkbox" name="foods[]" value="Milktea?"><span>Milktea?</span></label>
      <br>
      <button type="submit" name="save" class="btn">💾 Save</button>
      <button type="submit" name="final" class="btn" style="background:#ff99cc;">✅ leave message</button>
    </form>
    <a href="home.php" class="btn">🏠 Back</a>
    <a href="view_orders.php" class="btn">📋 View Orders</a>
  </div>
</body>
</html>

<?php
if (isset($_POST['save']) || isset($_POST['final'])) {
    if (!isset($_SESSION['orders'])) $_SESSION['orders'] = [];
    if (!empty($_POST['foods'])) {
        $_SESSION['orders'][] = $_POST['foods'];
    }
    if (isset($_POST['final'])) {
        header("Location: message.php");
        exit;
    } else {
        echo "<script>alert('Saved! You can still add more or finalize.');</script>";
    }
}
?>
