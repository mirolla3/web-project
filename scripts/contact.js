const form = document.getElementById("contactForm");
const message = document.getElementById("message");
const counter = document.getElementById("counter");

// Live character counter
message.addEventListener("input", () => {
  counter.textContent = message.value.length + " / 1000";
});

function setError(id, text) {
  const input = document.getElementById(id);
  document.getElementById(id + "Error").textContent = text;
  if (text) {
    input.classList.add("invalid");
    input.classList.remove("valid");
  } else {
    input.classList.remove("invalid");
    input.classList.add("valid");
  }
  return text === "";
}

function validate() {
  const name = document.getElementById("name").value.trim();
  const email = document.getElementById("email").value.trim();
  const subject = document.getElementById("subject").value.trim();
  const msg = message.value.trim();
  const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

  const results = [
    setError("name", name.length < 2 ? "Enter your full name (at least 2 characters)." : ""),
    setError("email", !emailPattern.test(email) ? "Enter a valid email address, like name@example.com." : ""),
    setError("subject", subject.length < 3 ? "Enter a subject (at least 3 characters)." : ""),
    setError("message", msg.length < 10 ? "Write at least 10 characters in your message." : "")
  ];
  return results.every(Boolean);
}

form.addEventListener("submit", (e) => {
  if (!validate()) {
    e.preventDefault();
    form.classList.remove("shake");
    void form.offsetWidth; // restart animation
    form.classList.add("shake");
  }
});
