<?php
session_start();
require_once __DIR__ . '/../db/db_connect.php';
if (!isset($_SESSION['user'])) {
  header("Location: ../auth/login.php");
  exit;
}

$id = intval($_GET['id'] ?? 0);
$stmt = $pdo->prepare("SELECT * FROM vehicles WHERE id = ?");
$stmt->execute([$id]);
$v = $stmt->fetch();
if (!$v) die('Vehicle not found');
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Book Vehicle</title>
  <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body data-theme="gunmetal-orange">
<div class="container">

  <div class="header">
    <div class="brand"><div class="logo">VR</div><h2>Book Vehicle</h2></div>
    <div style="display:flex;gap:8px;">
      <a href="index.php" class="btn ghost">← Home</a>
      <button id="themeToggle" class="theme-switcher">Change Theme</button>
    </div>
  </div>

  <div class="card" style="padding:20px;">
    <h3><?=htmlspecialchars($v['brand'].' '.$v['model'])?></h3>
    <p style="color:var(--muted)">₹<?=number_format($v['price_per_day'],2)?>/day | <?=htmlspecialchars($v['seats'])?> seats</p>

    <form action="submit_booking.php" method="POST">
      <input type="hidden" name="vehicle_id" value="<?=$v['id']?>">
      <div class="form-row">
        <div class="col">
          <label>Start Date</label>
          <input class="input" type="date" name="start_date" required>
        </div>
        <div class="col">
          <label>End Date</label>
          <input class="input" type="date" name="end_date" required>
        </div>
      </div>
      <div style="margin-top:16px;">
        <button class="btn" type="submit">Confirm Booking</button>
      </div>
    </form>
  </div>
</div>

<script>
const themes=["black-red","teal-navy","royal-gold","gray-blue","gunmetal-orange"];
let current=0;const body=document.body;
document.getElementById("themeToggle").addEventListener("click",()=>{
 current=(current+1)%themes.length;body.dataset.theme=themes[current];
});
</script>
</body>
</html>
