<?php
session_start();

$errors = [
  'login'    => $_SESSION['login_error'] ?? '',
  'register' => $_SESSION['register_error'] ?? ''
];
$success     = $_SESSION['register_success'] ?? '';
$activeForm  = $_SESSION['active_form'] ?? 'login';

session_unset();

function showError($error) {
  return !empty($error) ? "<p class='error-message'>$error</p>" : '';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login & Register</title>
  <link rel="stylesheet" href="style.css">
  <!-- Font Awesome for eye icon -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body id="pageBody">

  <!-- Header Section with Logo + Department -->
  <header class="page-header">
    <img src="college-logo.png" alt="College Logo" class="college-logo">
    <h1 class="dept-title">ROBOTICS AND AUTOMATION</h1>
  </header>

  <div class="wrapper">
    <div class="container" id="slider">

      <!-- LOGIN VIEW -->
      <div class="panel">
        <img src="robot1.png" alt="Login Robot" id="robot1" class="robot">
        <div class="welcome-text">Welcome Back</div>
      </div>
      <div class="panel">
        <div class="tabs">
          <div class="tab <?= $activeForm === 'login' ? 'active' : '' ?>" onclick="showLogin()">Login</div>
          <div class="tab <?= $activeForm === 'register' ? 'active' : '' ?>" onclick="showRegister()">Register</div>
        </div>

        <div class="form-container" id="loginForm" style="<?= $activeForm === 'login' ? '' : 'display:none;' ?>">
          <h2>Login</h2>
          <?php if (!empty($errors['login'])) echo showError($errors['login']); ?>
          <?php if (!empty($success)) echo "<p class='success-message'>$success</p>"; ?>
          <form action="auth.php" method="post">
            <input 
              type="email" 
              name="email"
              class="input-box" 
              placeholder="Enter your college email" 
              pattern="[a-zA-Z0-9._%+-]+@rajalakshmi\.edu\.in" 
              required>

            <!-- Password with toggle -->
            <div class="password-container">
              <input 
                type="password" 
                id="loginPassword" 
                name="password"
                class="input-box" 
                placeholder="Password" 
                required>
              <i class="fa-solid fa-eye toggle-password" onclick="togglePassword('loginPassword', this)"></i>
            </div>

            <button type="submit" name="login" class="btn">Login</button>
          </form>
        </div>
      </div>

      <!-- REGISTER VIEW -->
      <div class="panel">
        <div class="tabs">
          <div class="tab <?= $activeForm === 'login' ? 'active' : '' ?>" onclick="showLogin()">Login</div>
          <div class="tab <?= $activeForm === 'register' ? 'active' : '' ?>" onclick="showRegister()">Register</div>
        </div>

        <div class="form-container" id="registerForm" style="<?= $activeForm === 'register' ? '' : 'display:none;' ?>">
          <h2>Register</h2>
          <?php if (!empty($errors['register'])) echo showError($errors['register']); ?>
          <form action="auth.php" method="post" onsubmit="return validatePasswords()">
            <input type="text" name="fullname" class="input-box" placeholder="Full Name" required>
            <input 
              type="email" 
              name="email"
              class="input-box" 
              placeholder="College Email (rollnumber@rajalakshmi.edu.in)" 
              pattern="[a-zA-Z0-9._%+-]+@rajalakshmi\.edu\.in" 
              required>
            <input type="text" name="username" class="input-box" placeholder="Username" required>

            <!-- Password with toggle -->
            <div class="password-container">
              <input 
                type="password" 
                id="password" 
                name="password"
                class="input-box" 
                placeholder="Password" 
                required>
              <i class="fa-solid fa-eye toggle-password" onclick="togglePassword('password', this)"></i>
            </div>

            <!-- Confirm Password with toggle -->
            <div class="password-container">
              <input 
                type="password" 
                id="confirmPassword" 
                name="confirm_password"
                class="input-box" 
                placeholder="Confirm Password" 
                required>
              <i class="fa-solid fa-eye toggle-password" onclick="togglePassword('confirmPassword', this)"></i>
            </div>

            <p id="errorMsg" style="color:red; font-size:14px; display:none;">
              Passwords do not match!
            </p>
            <button type="submit" name="register" class="btn">Register</button>
          </form>
        </div>
      </div>

      <div class="panel">
        <img src="robot2.png" alt="Register Robot" id="robot2" class="robot">
        <div class="welcome-text">Join Us Today!</div>
      </div>

    </div>
  </div>

  <script>
    // Toggle Password
    function togglePassword(fieldId, icon) {
      let field = document.getElementById(fieldId);
      if (field.type === "password") {
        field.type = "text";
        icon.classList.remove("fa-eye");
        icon.classList.add("fa-eye-slash");
      } else {
        field.type = "password";
        icon.classList.remove("fa-eye-slash");
        icon.classList.add("fa-eye");
      }
    }

    // Password Match Validation
    function validatePasswords() {
      let pass = document.getElementById("password").value;
      let confirm = document.getElementById("confirmPassword").value;
      let errorMsg = document.getElementById("errorMsg");

      if (pass !== confirm) {
        errorMsg.style.display = "block";
        return false; // stop form submission
      }
      errorMsg.style.display = "none";
      return true;
    }

    // Tab Switching
    function showLogin() {
      document.getElementById("loginForm").style.display = "block";
      document.getElementById("registerForm").style.display = "none";
    }
    function showRegister() {
      document.getElementById("loginForm").style.display = "none";
      document.getElementById("registerForm").style.display = "block";
    }
  </script>
</body>
</html>
