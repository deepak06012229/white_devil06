<?php
session_start();
require_once __DIR__ . '/../db/db_connect.php';

$q = $_GET['q'] ?? '';
$type = $_GET['type'] ?? '';

$sql = "SELECT * FROM vehicles WHERE 1";
$params = [];

if ($q) {
  $sql .= " AND (brand LIKE ? OR model LIKE ?)";
  $params[] = "%$q%";
  $params[] = "%$q%";
}

if ($type) {
  $sql .= " AND type = ?";
  $params[] = $type;
}

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Available Vehicles</title>
  <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body data-theme="gunmetal-orange">
<div class="container">

  <div class="header">
    <div class="brand">
      <div class="logo">VR</div>
      <h2>Available Vehicles</h2>
    </div>
    <div style="display:flex;gap:8px;">
      <a href="index.php" class="btn ghost">← Home</a>
      <button id="themeToggle" class="theme-switcher">Change Theme</button>
    </div>
  </div>

  <form method="GET" class="search-bar">
    <input type="text" name="q" value="<?=htmlspecialchars($q)?>" placeholder="Search by brand or model...">
    <select name="type">
      <option value="">All Types</option>
      <option value="car" <?=$type==='car'?'selected':''?>>Car</option>
      <option value="bike" <?=$type==='bike'?'selected':''?>>Bike</option>
    </select>
    <button class="btn" type="submit">Search</button>
  </form>

  <div class="grid">
    <?php while($v = $stmt->fetch()): ?>
      <div class="card">
        <div class="img">
          <img src="vehicle-rent/assets/images/<?=htmlspecialchars($v['image'] ?: 'placeholder.png')?>" alt="">
        </div>
        <div class="body">
          <h3><?=htmlspecialchars($v['brand'].' '.$v['model'])?></h3>
          <p><?=htmlspecialchars($v['description'])?></p>
          <div class="meta">
            <div><?=htmlspecialchars($v['seats'])?> seats</div>
            <div>₹<?=number_format($v['price_per_day'],2)?>/day</div>
            <div><?=htmlspecialchars($v['qty'])?> available</div>
          </div>
          <div style="margin-top:12px;">
            <a class="btn" href="car_detail.php?id=<?=$v['id']?>">View</a>
            <a class="btn ghost" href="book.php?id=<?=$v['id']?>">Book</a>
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
