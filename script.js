function setTheme(color, gradient) {
  document.documentElement.style.setProperty("--theme-color", color);
  document.documentElement.style.setProperty("--theme-gradient", gradient);
  document.body.style.background = gradient;
}

function animateRobot(robotId) {
  let robot = document.getElementById(robotId);
  robot.classList.remove("bounce-in");
  void robot.offsetWidth; // restart animation
  robot.classList.add("bounce-in");
}

function animateForm(formId) {
  let form = document.getElementById(formId);
  form.classList.remove("form-animate");
  void form.offsetWidth; // restart animation
  form.classList.add("form-animate");
}

function showLogin() {
  document.getElementById("slider").style.transform = "translateX(0)";
  setTheme("#667eea", "linear-gradient(-45deg, #667eea, #764ba2, #6b8dd6, #a084dc)");

  document.getElementById("loginTab").classList.add("active");
  document.getElementById("registerTab").classList.remove("active");

  animateRobot("robot1");
  animateForm("loginForm");
}

function showRegister() {
  document.getElementById("slider").style.transform = "translateX(-900px)";
  setTheme("#43cea2", "linear-gradient(-45deg, #43cea2, #185a9d, #2ebf91, #1c92d2)");

  document.getElementById("registerTab").classList.add("active");
  document.getElementById("loginTab").classList.remove("active");

  animateRobot("robot2");
  animateForm("registerForm");
}

// Default animation on load
window.onload = () => {
  animateRobot("robot1");
  animateForm("loginForm");
};

// Validate password match
function validatePasswords() {
  const password = document.getElementById("password").value;
  const confirmPassword = document.getElementById("confirmPassword").value;
  const errorMsg = document.getElementById("errorMsg");

  if (password !== confirmPassword) {
    errorMsg.style.display = "block";
    return false;
  } else {
    errorMsg.style.display = "none";
    return true;
  }
}

// Toggle password visibility
function togglePassword(fieldId, icon) {
  const input = document.getElementById(fieldId);
  if (input.type === "password") {
    input.type = "text";
    icon.classList.remove("fa-eye");
    icon.classList.add("fa-eye-slash");
  } else {
    input.type = "password";
    icon.classList.remove("fa-eye-slash");
    icon.classList.add("fa-eye");
  }
}
