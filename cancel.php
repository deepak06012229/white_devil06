<?php
session_start();
require_once __DIR__ . '/../db/db_connect.php';
if (!isset($_SESSION['user'])) {
  header("Location: ../auth/login.php");
  exit;
}

$booking_id = intval($_GET['id'] ?? 0);

if ($booking_id) {
  $stmt = $pdo->prepare("DELETE FROM bookings WHERE id = ? AND user_id = ?");
  $stmt->execute([$booking_id, $_SESSION['user']['id']]);
  $msg = "Booking cancelled successfully!";
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Cancel Booking</title>
  <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body data-theme="gunmetal-orange">
<div class="container">
  <div class="header">
    <div class="brand"><div class="logo">VR</div><h2>Cancel Booking</h2></div>
    <div style="display:flex;gap:8px;">
      <a href="view_bookings.php" class="btn ghost">← Back</a>
      <button id="themeToggle" class="theme-switcher">Change Theme</button>
    </div>
  </div>

  <div class="card" style="padding:20px;">
    <h3><?= isset($msg) ? $msg : 'No booking selected.' ?></h3>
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
