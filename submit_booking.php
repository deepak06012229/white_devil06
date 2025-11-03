<?php
session_start();
require_once __DIR__ . '/../db/db_connect.php';
if (!isset($_SESSION['user'])) {
  header("Location: ../auth/login.php");
  exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $vehicle_id = intval($_POST['vehicle_id']);
  $start = $_POST['start_date'];
  $end = $_POST['end_date'];
  $user_id = $_SESSION['user']['id'];

  $stmt = $pdo->prepare("INSERT INTO bookings (user_id, vehicle_id, start_date, end_date, created_at) VALUES (?,?,?,?,NOW())");
  $stmt->execute([$user_id, $vehicle_id, $start, $end]);
}

header("Location: view_bookings.php");
exit;
?>
