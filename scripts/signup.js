styles > signup.css
const form = document.querySelector("form");

form.addEventListener("submit", function(e) {
    const password = document.querySelector('input[name="password"]').value;
    const phone = document.querySelector('input[name="phone"]').value;
    const grade = document.querySelector('select[name="grade"]').value;

    if (password.length < 6) {
        e.preventDefault();
        alert("Password must be at least 6 characters!");
        return;
    }

    if (phone.length < 10) {
        e.preventDefault();
        alert("Please enter a valid phone number!");
        return;
    }

    if (grade === "") {
        e.preventDefault();
        alert("Please choose a Grade!");
        return;
    }

    alert("Registration data is valid! Sending to server...");
});