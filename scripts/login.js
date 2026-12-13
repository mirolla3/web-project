document.addEventListener("DOMContentLoaded", () => {
    const loginForm = document.querySelector(".login-container form");
    const emailInput = document.getElementById("email");
    const passwordInput = document.getElementById("password");
    const submitBtn = loginForm ? loginForm.querySelector('button[type="submit"]') : null;

    // 1. إضافة زرار Show / Hide للباسورد تلقائياً
    if (passwordInput) {
        const wrapper = document.createElement("div");
        wrapper.className = "password-wrapper";

        const toggleBtn = document.createElement("button");
        toggleBtn.type = "button";
        toggleBtn.className = "toggle-password";
        toggleBtn.textContent = "Show";
        toggleBtn.setAttribute("aria-label", "Show or hide password");

        passwordInput.parentNode.insertBefore(wrapper, passwordInput);
        wrapper.appendChild(passwordInput);
        wrapper.appendChild(toggleBtn);

        toggleBtn.addEventListener("click", () => {
            const isPassword = passwordInput.type === "password";
            passwordInput.type = isPassword ? "text" : "password";
            toggleBtn.textContent = isPassword ? "Hide" : "Show";
        });
    }

    // 2. إخفاء رسالة الخطأ أول ما الطالب يبدأ يعدّل بياناته
    const errorMsg = document.querySelector(".error-msg");
    [emailInput, passwordInput].forEach((input) => {
        if (input && errorMsg) {
            input.addEventListener("input", () => {
                errorMsg.style.display = "none";
            });
        }
    });