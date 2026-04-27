document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('registerForm');
    const passwordInput = document.getElementById('password');
    const errorDiv = document.getElementById('error-message');

    form.addEventListener('submit', function(e) {
        errorDiv.textContent = "";

        if (passwordInput.value.length < 8) {
            e.preventDefault();
            errorDiv.textContent = "Password minimal harus 8 karakter!";
            passwordInput.style.borderColor = "red";
            return;
        }
    });
});