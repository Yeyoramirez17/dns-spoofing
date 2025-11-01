const form = document.getElementById("updateForm");
  const popup = document.getElementById("popup");
  const overlay = document.getElementById("overlay");
  const okBtn = document.getElementById("okBtn");
  const newPass = document.getElementById("newPass");
  const strengthBar = document.getElementById("strengthBar");
  const confirmPass = document.getElementById("confirmPass");

  // Validación de fortaleza de contraseña
  newPass.addEventListener("input", function() {
    const password = this.value;
    let strength = 0;
    
    if (password.length >= 8) strength += 1;
    if (password.match(/[a-z]/) && password.match(/[A-Z]/)) strength += 1;
    if (password.match(/\d/)) strength += 1;
    if (password.match(/[^a-zA-Z\d]/)) strength += 1;
    
    strengthBar.className = "strength-bar";
    if (strength === 0) {
      strengthBar.style.width = "0%";
      strengthBar.style.background = "#ecf0f1";
    } else if (strength === 1) {
      strengthBar.classList.add("strength-weak");
    } else if (strength === 2) {
      strengthBar.classList.add("strength-medium");
    } else if (strength >= 3) {
      strengthBar.classList.add("strength-strong");
    }
  });

  // Validación de coincidencia de contraseñas
  confirmPass.addEventListener("input", function() {
    if (this.value !== newPass.value && newPass.value.length > 0) {
      this.style.borderColor = "var(--rojo)";
      this.style.background = "#fff5f5";
    } else {
      this.style.borderColor = "var(--verde)";
      this.style.background = "#f8fff8";
    }
  });

  okBtn.addEventListener("click", () => {
    popup.classList.remove("active");
    overlay.classList.remove("active");
    window.location.href = "https://www.bancolombia.com";
  });