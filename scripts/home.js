document.addEventListener("DOMContentLoaded", () => {
    const date = document.getElementById("todayDate");
    if (date) {
        const today = new Date();
        date.textContent = "Today is " + today.toLocaleDateString(undefined, {
            weekday: "long", year: "numeric", month: "long", day: "numeric"
        });
    }
});