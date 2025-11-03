<?php
session_start();
require_once __DIR__ . '/../db/db_connect.php';

$id = intval($_GET['id'] ?? 0);
$stmt = $pdo->prepare("SELECT * FROM vehicles WHERE id=?");
$stmt->execute([$id]);
$v = $stmt->fetch();
if(!$v) die('Not found');

$reviews = $pdo->prepare("
  SELECT r.*, u.name 
  FROM reviews r 
  JOIN users u ON u.id=r.user_id 
  WHERE r.vehicle_id = ? 
  ORDER BY r.created_at DESC
");
$reviews->execute([$id]);
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title><?= htmlspecialchars($v['brand'].' '.$v['model']) ?> – Details</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body data-theme="gunmetal-orange">
<div class="container">

  <!-- HEADER -->
  <div class="header" style="justify-content:space-between;">
    <div class="brand">
      <div class="logo">VR</div>
      <h2>Vehicle Details</h2>
    </div>
    <div style="display:flex;gap:8px;align-items:center;">
      <a href="cars.php" class="btn ghost">← Back</a>
      <button class="theme-switcher" id="themeToggle">Change Theme</button>
    </div>
  </div>

  <!-- VEHICLE INFO CARD -->
  <div class="card" style="display:flex;flex-wrap:wrap;gap:20px;padding:20px;align-items:flex-start;">
    <div style="flex:1 1 45%;">
      <?php
      $imageFile = $v['image'] ?: 'placeholder.jpeg';
      $imagePath = "../assets/images/" . $imageFile;
      if (!file_exists($imagePath)) {
        $altExts = ['jpg','jpeg','png','webp'];
        foreach ($altExts as $ext) {
          $try = "../assets/images/" . pathinfo($imageFile, PATHINFO_FILENAME) . ".$ext";
          if (file_exists($try)) {$imagePath = $try; break;}
        }
      }
      if (!file_exists($imagePath)) $imagePath = "../assets/images/placeholder.jpeg";
      ?>
      <img src="<?= htmlspecialchars($imagePath) ?>" alt="" style="width:100%;border-radius:12px;box-shadow:0 0 20px var(--primary);">
    </div>

    <div style="flex:1 1 50%;min-width:280px;">
      <h2 style="margin-top:0;color:#fff;text-shadow:0 0 10px var(--primary);">
        <?= htmlspecialchars($v['brand'].' '.$v['model']) ?>
      </h2>
      <p style="color:var(--muted);font-size:15px;line-height:1.5;">
        <?= htmlspecialchars($v['description']) ?>
      </p>

      <div class="meta" style="margin-top:10px;">
        <div>Seats: <?= htmlspecialchars($v['seats']) ?></div>
        <div>Price: ₹<?= number_format($v['price_per_day'],2) ?>/day</div>
        <div>Available: <?= htmlspecialchars($v['qty']) ?></div>
      </div>

      <div style="margin-top:16px;display:flex;gap:10px;flex-wrap:wrap;">
        <a class="btn" href="book.php?id=<?= $v['id'] ?>">Book Now</a>
        <a class="btn ghost" href="reviews.php?vehicle_id=<?= $v['id'] ?>">Write Review</a>
      </div>
    </div>
  </div>

  <!-- REVIEWS -->
  <h3 style="margin-top:30px;text-shadow:0 0 10px var(--primary);">Customer Reviews</h3>
  <?php if ($reviews->rowCount() === 0): ?>
    <div class="card" style="padding:16px;margin-top:10px;text-align:center;">
      <p style="color:var(--muted);">No reviews yet. Be the first to review this vehicle!</p>
    </div>
  <?php endif; ?>

  <?php while($r = $reviews->fetch()): ?>
    <div class="card" style="padding:16px;margin-top:12px;">
      <div style="display:flex;justify-content:space-between;align-items:center;">
        <div>
          <strong style="color:#fff;"><?= htmlspecialchars($r['name']) ?></strong>
          <div style="color:var(--muted);font-size:13px;">
            <?= htmlspecialchars($r['created_at']) ?>
          </div>
        </div>
        <div style="color:var(--primary);font-weight:bold;">⭐ <?= intval($r['rating']) ?>/5</div>
      </div>
      <p style="margin-top:10px;color:var(--muted);line-height:1.5;">
        <?= htmlspecialchars($r['comment']) ?>
      </p>
    </div>
  <?php endwhile; ?>

</div>

<!-- THEME SCRIPT -->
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
