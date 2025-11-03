<?php
session_start();
require_once __DIR__ . '/../db/db_connect.php';

$vehicle_id = intval($_GET['vehicle_id'] ?? 0);

$stmt = $pdo->prepare("SELECT * FROM vehicles WHERE id = ?");
$stmt->execute([$vehicle_id]);
$v = $stmt->fetch();
if (!$v) die('Vehicle not found');

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_SESSION['user'])) {
  $rating = intval($_POST['rating']);
  $comment = trim($_POST['comment']);
  $user_id = $_SESSION['user']['id'];
  $pdo->prepare("INSERT INTO reviews (vehicle_id,user_id,rating,comment,created_at) VALUES (?,?,?,?,NOW())")
      ->execute([$vehicle_id, $user_id, $rating, $comment]);
}

$reviews = $pdo->prepare("SELECT r.*, u.name FROM reviews r JOIN users u ON u.id=r.user_id WHERE r.vehicle_id = ? ORDER BY r.created_at DESC");
$reviews->execute([$vehicle_id]);
?>
<!doctype html>
<html lang="en">
<head><meta charset="utf-8"><title>Reviews</title><link rel="stylesheet" href="../assets/css/style.css"></head>
<body data-theme="gunmetal-orange">
<div class="container">
  <div class="header">
    <div class="brand"><div class="logo">VR</div><h2>Reviews</h2></div>
    <div style="display:flex;gap:8px;">
      <a href="car_detail.php?id=<?=$vehicle_id?>" class="btn ghost">← Back</a>
      <button id="themeToggle" class="theme-switcher">Change Theme</button>
    </div>
  </div>

  <div class="card" style="padding:18px;">
    <h3><?=htmlspecialchars($v['brand'].' '.$v['model'])?></h3>
    <p style="color:var(--muted)">Leave a review</p>

    <?php if(isset($_SESSION['user'])): ?>
      <form method="POST">
        <div class="form-row">
          <div class="col"><input class="input" type="number" name="rating" min="1" max="5" placeholder="Rating (1-5)" required></div>
          <div class="col"><textarea class="input" name="comment" placeholder="Your review..." required></textarea></div>
        </div>
        <button class="btn" type="submit" style="margin-top:10px;">Submit Review</button>
      </form>
    <?php else: ?>
      <p><a href="../auth/login.php" class="btn">Sign in</a> to post a review.</p>
    <?php endif; ?>
  </div>

  <h3 style="margin-top:18px;">User Reviews</h3>
  <?php while($r = $reviews->fetch()): ?>
    <div class="card" style="padding:12px;margin-top:8px;">
      <strong><?=htmlspecialchars($r['name'])?></strong> — ⭐ <?=intval($r['rating'])?>/5
      <p style="color:var(--muted)"><?=htmlspecialchars($r['comment'])?></p>
      <div style="font-size:12px;color:var(--muted);"><?=htmlspecialchars($r['created_at'])?></div>
    </div>
  <?php endwhile; ?>
</div>

<script>
const themes=["black-red","teal-navy","royal-gold","gray-blue","gunmetal-orange"];
let current=0;const body=document.body;
document.getElementById("themeToggle").addEventListener("click",()=>{
 current=(current+1)%themes.length;body.dataset.theme=themes[current];
});
</script>
</body></html>
