let correctAnswer = 43; // Matches initial "20 + 23 ="

function generateNewEquation() {
  const a = Math.floor(Math.random() * 20) + 1;
  const b = Math.floor(Math.random() * 90) + 10;
  correctAnswer = a + b;
  document.getElementById("equation-display").textContent = `${a} + ${b} =`;
}

// Generate a fresh random equation as soon as the page loads
document.addEventListener("DOMContentLoaded", generateNewEquation);

document
  .getElementById("signup-form")
  .addEventListener("submit", function (event) {
    const errorBox = document.getElementById("form-error");
    const displayName = document.getElementById("display_name").value.trim();
    const email = document.getElementById("email").value.trim();
    const password = document.getElementById("password").value;
    const confirmPassword = document.getElementById("confirm_password").value;
    const captchaInput = document.getElementById("captcha").value.trim();

    const errors = [];

    // 1. Display Name Validation
    if (displayName.length < 3 || displayName.length > 30) {
      errors.push("Display name must be between 3 and 30 characters.");
    } else if (!/^[a-zA-Z0-9_-]+$/.test(displayName)) {
      errors.push(
        "Display name can only contain letters, numbers, underscores, and hyphens.",
      );
    }

    // 2. Email Validation
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!emailRegex.test(email)) {
      errors.push("Please enter a valid email address.");
    }

    // 3. Password Validation
    if (password.length < 8) {
      errors.push("Password must be at least 8 characters long.");
    }
    if (password !== confirmPassword) {
      errors.push("Passwords do not match.");
    }

    // 4. CAPTCHA Validation
    if (captchaInput === "" || Number(captchaInput) !== correctAnswer) {
      errors.push("Incorrect CAPTCHA answer. Please try again.");
      generateNewEquation();
      document.getElementById("captcha").value = "";
    }

    if (errors.length > 0) {
      event.preventDefault();
      errorBox.innerHTML = errors.join("<br>");
    } else {
      errorBox.textContent = "";
    }
  });
