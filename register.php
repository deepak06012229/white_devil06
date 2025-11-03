<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Create Account | Vehicle Rental</title>
  <link rel="stylesheet" href="../assets/css/style.css">
  <style>
    body {
      display: flex;
      align-items: center;
      justify-content: center;
      min-height: 100vh;
      margin: 0;
      background: var(--bg-gradient);
      color: #fff;
    }

    .auth-card {
      width: 100%;
      max-width: 450px;
      background: rgba(255, 255, 255, 0.05);
      border: 1px solid rgba(255, 255, 255, 0.2);
      border-radius: 20px;
      box-shadow: 0 0 25px var(--primary);
      padding: 40px 32px;
      text-align: center;
      animation: fadeIn 0.7s ease forwards;
    }

    @keyframes fadeIn {
      from {opacity: 0; transform: translateY(20px);}
      to {opacity: 1; transform: translateY(0);}
    }

    .auth-header {
      display: flex;
      justify-content: center;
      align-items: center;
      gap: 12px;
      margin-bottom: 24px;
    }

    .auth-header .logo {
      width: 56px;
      height: 56px;
      border-radius: 14px;
      background: var(--primary);
      display: flex;
      align-items: center;
      justify-content: center;
      font-weight: bold;
      font-size: 18px;
      color: #fff;
      box-shadow: 0 0 18px var(--primary);
    }

    .auth-header h2 {
      margin: 0;
      font-weight: 700;
      font-size: 24px;
    }

    form {
      display: flex;
      flex-direction: column;
      gap: 16px;
      text-align: left;
    }

    label {
      font-size: 14px;
      font-weight: 600;
      margin-bottom: 4px;
    }

    .input {
      width: 100%;
      padding: 12px 14px;
      border-radius: 10px;
      border: 1px solid rgba(255, 255, 255, 0.25);
      background: rgba(255, 255, 255, 0.1);
      color: #fff;
      font-size: 15px;
      transition: border-color 0.3s, box-shadow 0.3s;
    }

    .input:focus {
      border-color: var(--primary);
      box-shadow: 0 0 12px var(--primary);
      outline: none;
    }

    .btn {
      width: 100%;
      background: var(--primary);
      border: none;
      color: #fff;
      padding: 12px;
      border-radius: 12px;
      font-weight: 600;
      font-size: 15px;
      cursor: pointer;
      transition: all 0.3s ease;
      box-shadow: 0 0 15px var(--primary);
    }

    .btn:hover {
      transform: translateY(-2px);
      box-shadow: 0 0 25px var(--primary);
    }

    .extra {
      text-align: center;
      margin-top: 16px;
      font-size: 14px;
    }

    .extra a {
      color: var(--primary);
      font-weight: 600;
      text-decoration: none;
    }

    .theme-switcher {
      margin-top: 24px;
      width: 100%;
      background: rgba(255, 255, 255, 0.1);
      color: #fff;
      border: 1px solid rgba(255, 255, 255, 0.3);
      padding: 10px;
      border-radius: 10px;
      cursor: pointer;
      transition: all 0.3s ease;
    }

    .theme-switcher:hover {
      background: var(--primary);
      box-shadow: 0 0 18px var(--primary);
    }
  </style>
</head>
<body data-theme="black-red">
  <div class="auth-card">
    <div class="auth-header">
      <div class="logo">VR</div>
      <h2>Create Account</h2>
    </div>

    <form action="register_action.php" method="POST">
      <div>
        <label>Full Name</label>
        <input class="input" type="text" name="name" placeholder="Enter your name" required>
      </div>
      <div>
        <label>Email</label>
        <input class="input" type="email" name="email" placeholder="Enter your email" required>
      </div>
      <div>
        <label>Password</label>
        <input class="input" type="password" name="password" placeholder="Create a password" required>
      </div>
      <div>
        <label>Phone Number</label>
        <input class="input" type="tel" name="phone" placeholder="Enter your phone number" required>
      </div>
      <button class="btn" type="submit">Register</button>
    </form>

    <div class="extra">
      Already have an account? <a href="login.php">Login</a>
    </div>

    <button id="themeToggle" class="theme-switcher">Change Theme</button>
  </div>

  <script>
    const themes = ["black-red","teal-navy","royal-gold","gray-blue","gunmetal-orange"];
    let current = 0; 
    const body = document.body;
    document.getElementById("themeToggle").addEventListener("click",()=>{
      current = (current + 1) % themes.length;
      body.dataset.theme = themes[current];
    });
  </script>
</body>
</html>
