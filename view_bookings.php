<?php
session_start();
require_once __DIR__ . '/../db/db_connect.php';
if (!isset($_SESSION['user'])) {
  header("Location: ../auth/login.php");
  exit;
}

$stmt = $pdo->prepare("SELECT b.*, v.brand, v.model FROM bookings b JOIN vehicles v ON v.id = b.vehicle_id WHERE b.user_id = ? ORDER BY b.created_at DESC");
$stmt->execute([$_SESSION['user']['id']]);
?>
<!doctype html>
<html lang="en">
<head><meta charset="utf-8"><title>My Bookings</title><link rel="stylesheet" href="../assets/css/style.css"></head>
<body data-theme="gunmetal-orange">
<div class="container">

  <div class="header">
    <div class="brand"><div class="logo">VR</div><h2>My Bookings</h2></div>
    <div style="display:flex;gap:8px;">
      <a href="index.php" class="btn ghost">← Home</a>
      <button id="themeToggle" class="theme-switcher">Change Theme</button>
    </div>
  </div>

  <table class="table">
    <tr><th>Vehicle</th><th>Start</th><th>End</th><th>Action</th></tr>
    <?php while($b = $stmt->fetch()): ?>
      <tr>
        <td><?=htmlspecialchars($b['brand'].' '.$b['model'])?></td>
        <td><?=htmlspecialchars($b['start_date'])?></td>
        <td><?=htmlspecialchars($b['end_date'])?></td>
        <td><a href="cancel.php?id=<?=$b['id']?>" class="btn ghost">Cancel</a></td>
      </tr>
    <?php endwhile; ?>
  </table>
</div>

<script>
const themes=["black-red","teal-navy","royal-gold","gray-blue","gunmetal-orange"];
let current=0;const body=document.body;
document.getElementById("themeToggle").addEventListener("click",()=>{
 current=(current+1)%themes.length;body.dataset.theme=themes[current];
});
</script>
</body></html>
