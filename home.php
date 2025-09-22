<?php session_start(); ?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8" />
  <title>Home</title>
  <link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@400;600&display=swap" rel="stylesheet">
  <style>
    body {
      background: linear-gradient(180deg, #ffe6f2, #ffd9ec);
      font-family: "Fredoka", sans-serif;
      color: #b30059;
      text-align: center;
      padding: 30px;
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
    h1 { font-size: 22px; margin-bottom: 10px; }
    p { font-size: 15px; margin-bottom: 18px; }
    .btn {
      display: inline-block;
      background: #ff66b2;
      color: #fff;
      padding: 12px 20px;
      border-radius: 30px;
      text-decoration: none;
      font-weight: 600;
      box-shadow: 0 4px 10px rgba(255, 102, 178, 0.4);
      transition: transform 0.2s;
      margin: 6px;
    }
    .btn:hover { transform: scale(1.08); }
    @keyframes bounceIn {
      0% { transform: scale(0.8); opacity: 0; }
      60% { transform: scale(1.05); opacity: 1; }
      100% { transform: scale(1); }
    }
    .floaty {
      position: fixed;
      top: -10vh;
      font-size: 22px;
      animation: fall linear infinite;
      pointer-events: none;
    }
    @keyframes fall {
      from { transform: translateY(-10vh); opacity: 1; }
      to { transform: translateY(110vh); opacity: 0; }
    }
  </style>
</head>
<body>
  <div class="card">
    <h1>💖 Hi baby kooo 💖</h1>
<p>💖 Hi! I'm very guilty kahapon so I want to treat you with food you like! 💖</p>
<p>💖 I'm sorry talaga kahapon, you felt cold and very eepy,, your my husband and ayoko na ur feeling baddd  💖</p>
<p>💖 pero SUPER thankful ako sayo na hinintay moko, kase iniisip ko na magisa akong uuwi 💖</p>
<p>💖 and nasanay me lagi kitang nakikita before going home 💖</p>
<p>💖 I LOVE YOU 💖</p>

    <a href="hoho.php" class="btn">▶ Play</a>
    <a href="view_orders.php" class="btn" style="background:#ff99cc;">📋 View Orders</a>
  </div>
  <script>
    function spawnHearts() {
      for (let i=0; i<12; i++) {
        const heart = document.createElement("div");
        heart.className = "floaty";
        heart.style.left = Math.random()*100 + "vw";
        heart.style.animationDuration = (3+Math.random()*3)+"s";
        heart.innerHTML = ["💖","💕","🌸"][Math.floor(Math.random()*3)];
        document.body.appendChild(heart);
      }
    }
    window.onload = spawnHearts;
  </script>
</body>
</html>
