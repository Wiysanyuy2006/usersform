<!DOCTYPE html>
<html>
<head>
  <title>Sign Up - Buyam-sellam</title>
  <link rel="stylesheet" href="stylesign.css">
</head>
<body>
  <main>
    <div class="signupform">
      <?php if (isset($_GET['error'])): ?>
        <div class="error"><?php echo htmlspecialchars($_GET['error']); ?></div>
      <?php endif; ?>
      <?php if (isset($_GET['success'])): ?>
        <div class="success"><?php echo htmlspecialchars($_GET['success']); ?></div>
      <?php endif; ?>
      <form action="signup_process.php" method="post">
        <h1>Register</h1>
        <img src="user.png" alt="user icon"><label>Username:</label><br>
        <input type="text" id="user" name="user" required><br><br>
        <img src="padlock.png" alt="password icon">
        <label>Password:</label><br>
        <input type="password" id="pass" name="pass" required><br><br>
        <img src="email.png" alt="email icon">
        <label>Email:</label><br>
        <input type="email" id="mail" name="mail" required><br><br>
        <label>Fullname:</label><br>
        <input type="text" id="Fullname" name="Fullname" required><br><br>
        <button type="submit">Sign Up</button>
      </form>
      <p>Already have an account? <a href="login.php">Login</a></p>  
    </div>
  </main>
</body>
</html>