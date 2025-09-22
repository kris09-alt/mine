<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8" />
  <title>Bye Bye</title>
  <link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@400;600&display=swap" rel="stylesheet">
  <style>
    body {
      background: linear-gradient(180deg, #ffe6f2, #ffd9ec);
      font-family: "Fredoka", sans-serif;
      color: #b30059;
      text-align: center;
      padding: 40px;
    }
    h1 {
      font-size: 26px;
      animation: bounce 1s infinite alternate;
    }
    @keyframes bounce {
      from { transform: translateY(0); }
      to { transform: translateY(-10px); }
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
  <h1>👋 Bye bye baby!! THank you for ordering FOOD will give it to you ASAP!!!! i hope ur happy with mini game!!💖</h1>
  <script>
    function spawnHearts() {
      for (let i=0; i<15; i++) {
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
