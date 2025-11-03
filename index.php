<?php
session_start();
require_once __DIR__ . '/../db/db_connect.php';
$user = $_SESSION['user'] ?? null;
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Vehicle Rental</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body data-theme="gunmetal-orange">
<div class="container">

  <div class="header">
    <div class="brand">
      <div class="logo">VR</div>
      <div>
        <h1 style="margin:0">Vehicle Rental</h1>
        <div style="color:var(--muted);font-size:13px">Rent cars & bikes — quick, safe, local</div>
      </div>
    </div>

    <div style="display:flex; gap:10px; align-items:center;">
      <?php if($user): ?>
        <div style="text-align:right;">
          <div style="font-weight:600;"><?= htmlspecialchars($user['name']) ?></div>
          <a class="btn ghost" href="view_bookings.php">My Bookings</a>
        </div>
        <a class="btn" href="../auth/logout.php">Logout</a>
      <?php else: ?>
        <a class="btn" href="../auth/login.php">Sign in</a>
        <a class="btn ghost" href="../auth/register.php">Register</a>
      <?php endif; ?>
      <button class="theme-switcher" id="themeToggle">Change Theme</button>
    </div>
  </div>

  <form action="cars.php" method="GET" class="search-bar" style="margin-bottom:12px;">
    <input name="q" placeholder="Search by brand or model (e.g. Corolla)" />
    <select name="type">
      <option value="">All types</option>
      <option value="car">Car</option>
      <option value="bike">Bike</option>
    </select>
    <button class="btn" type="submit">Search</button>
  </form>

  <h2>Available Picks</h2>
  <div class="grid">
    <?php
    $stmt = $pdo->query("SELECT * FROM vehicles ORDER BY created_at DESC LIMIT 6");
    while($v = $stmt->fetch()):
      $imageFile = $v['image'] ?: 'placeholder.jpeg';
      $imagePath = "../assets/images/" . $imageFile;
      if (!file_exists($imagePath)) {
        $altExts = ['jpg','jpeg','png','webp'];
        foreach ($altExts as $ext) {
          $try = "../assets/images/" . pathinfo($imageFile, PATHINFO_FILENAME) . ".$ext";
          if (file_exists($try)) {$imagePath = $try; break;}
        }
      }
      if (!file_exists($imagePath)) $imagePath = "../assets/images/placeholder.png";
    ?>
      <div class="card">
        <div class="img"><img src="<?= htmlspecialchars($imagePath) ?>" alt=""></div>
        <div class="body">
          <h3><?= htmlspecialchars($v['brand'].' '.$v['model']) ?></h3>
          <p><?= htmlspecialchars($v['description']) ?></p>
          <div class="meta">
            <div><?= htmlspecialchars($v['seats']) ?> seats</div>
            <div>₹<?= number_format($v['price_per_day'],2) ?>(/day)</div>
            <div><?= htmlspecialchars($v['qty']) ?> available</div>
          </div>
          <div style="margin-top:12px;">
            <a class="btn" href="car_detail.php?id=<?= $v['id'] ?>">View</a>
            <a class="btn ghost" href="cars.php?type=<?= $v['type'] ?>">More</a>
          </div>
        </div>
      </div>
    <?php endwhile; ?>
  </div>
</div>

<script>
const themes = ["black-red","teal-navy","royal-gold","gray-blue","gunmetal-orange"];
let current = 0;
const body = document.body;
body.dataset.theme = themes[current];
document.getElementById("themeToggle").addEventListener("click",()=>{
  current = (current + 1) % themes.length;
  body.dataset.theme = themes[current];
});
</script>
</body>
</html>
