<?php
require_once __DIR__ . '/../db/db_connect.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $email = trim($_POST['email']);
  $password = $_POST['password'];

  $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
  $stmt->execute([$email]);
  $user = $stmt->fetch();

  if ($user && password_verify($password, $user['password'])) {
    $_SESSION['user'] = ['id' => $user['id'], 'name' => $user['name'], 'email' => $user['email']];
    header("Location: ../public/index.php");
    exit;
  } else {
    echo "<script>alert('Invalid credentials');window.location='login.php';</script>";
  }
}
?>
