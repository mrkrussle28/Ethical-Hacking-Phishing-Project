function generateNewEquation() {
  const a = Math.floor(Math.random() * 20) + 1;
  const b = Math.floor(Math.random() * 90) + 10;
  document.getElementById("equation-display").textContent = `${a} + ${b} =`;
}

document.querySelector("form").addEventListener("submit", function (event) {
  const userAnswer = document.getElementById("captcha-answer").value;
  const errorMessage = document.getElementById("captcha-error");

  if (userAnswer === "" || Number(userAnswer) !== correctAnswer) {
    event.preventDefault();

    errorMessage.textContent = "Incorrect CAPTCHA. Please try again.";

    generateCaptcha();
    document.getElementById("captcha-answer").value = "";
  } else {
    errorMessage.textContent = "";
  }
});
