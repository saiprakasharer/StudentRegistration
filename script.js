document.getElementById("registrationForm")?.addEventListener("submit", function(event) {
    const name = document.querySelector('[name="name"]').value.trim();
    const phone = document.querySelector('[name="phone"]').value;

    if (name.length < 3) {
        event.preventDefault();
        alert("Please enter a valid full name.");
        return;
    }

    if (!/^[0-9]{10}$/.test(phone)) {
        event.preventDefault();
        alert("Please enter a valid 10-digit phone number.");
        return;
    }

    const button = this.querySelector("button");
    button.textContent = "Registering...";
    button.disabled = true;
});