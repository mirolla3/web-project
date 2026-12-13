<<<<<<< HEAD
document.addEventListener("DOMContentLoaded", function () {
    const buttons = document.querySelectorAll(".details-btn");
    buttons.forEach(function (btn) {
        btn.addEventListener("click", function () {
            const targetId = this.getAttribute("data-target");
            const details = document.getElementById(targetId);
            if (details.style.display === "block") {
                details.style.display = "none";
                this.textContent = "Show Bio";
            } else {
                details.style.display = "block";
                this.textContent = "Hide Bio";
            }
        });
    });

    const searchInput = document.getElementById("searchInput");
    if (searchInput) {
        searchInput.addEventListener("keyup", function () {
            const filter = this.value.toLowerCase();
            const cards = document.querySelectorAll(".teacher-card");
            cards.forEach(function (card) {
                const text = card.textContent.toLowerCase();
                card.style.display = text.includes(filter) ? "flex" : "none";
            });
        });
    }
=======
document.addEventListener("DOMContentLoaded", function () {
    const buttons = document.querySelectorAll(".details-btn");
    buttons.forEach(function (btn) {
        btn.addEventListener("click", function () {
            const targetId = this.getAttribute("data-target");
            const details = document.getElementById(targetId);
            if (details.style.display === "block") {
                details.style.display = "none";
                this.textContent = "Show Bio";
            } else {
                details.style.display = "block";
                this.textContent = "Hide Bio";
            }
        });
    });

    const searchInput = document.getElementById("searchInput");
    if (searchInput) {
        searchInput.addEventListener("keyup", function () {
            const filter = this.value.toLowerCase();
            const cards = document.querySelectorAll(".teacher-card");
            cards.forEach(function (card) {
                const text = card.textContent.toLowerCase();
                card.style.display = text.includes(filter) ? "flex" : "none";
            });
        });
    }
>>>>>>> cc5f1c90c7671198d5791e6d04187ed08aa8eabd
});