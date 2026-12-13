// Ask for confirmation before sending a course registration request.
document.addEventListener("DOMContentLoaded", function () {
    const registrationForms = document.querySelectorAll(".register-form");

    registrationForms.forEach(function (form) {
        form.addEventListener("submit", function (event) {
            const confirmed = window.confirm("Do you want to send a registration request for this course?");

            if (!confirmed) {
                event.preventDefault();
            }
        });
    });
});
