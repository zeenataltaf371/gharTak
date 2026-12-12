// GharTak - Separate JavaScript File (Module 2 & 4 Compliance)

document.addEventListener("DOMContentLoaded", function () {
    // 1. Initialize Johar Town Map if map container exists
    const mapElement = document.getElementById("joharMap");
    if (mapElement && typeof L !== "undefined") {
        const map = L.map("joharMap").setView([31.4697, 74.2728], 14);
        L.tileLayer("https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png", {
            attribution: "&copy; OpenStreetMap contributors"
        }).addTo(map);

        const hubs = [
            { name: "G1 Market Service Hub", coords: [31.4685, 74.2680], info: "Electricians & AC Technicians" },
            { name: "Allah Hoo Chowk Zone", coords: [31.4735, 74.2795], info: "Plumbers & Hardware Shops" },
            { name: "Shaukat Khanum Road Zone", coords: [31.4620, 74.2650], info: "Carpenters & Home Repair" }
        ];

        hubs.forEach(function (hub) {
            L.marker(hub.coords).addTo(map).bindPopup(`<b>${hub.name}</b><br>${hub.info}`);
        });
    }

    // 2. Client-Side Form Validation (Register & Login Forms)
    const authForm = document.getElementById("authForm");
    if (authForm) {
        authForm.addEventListener("submit", function (e) {
            let isValid = true;
            document.querySelectorAll(".error-msg").forEach(el => el.textContent = "");

            const emailInput = document.getElementById("email");
            const passInput = document.getElementById("password");
            const confirmInput = document.getElementById("confirm_password");

            if (emailInput && !emailInput.value.includes("@")) {
                document.getElementById("emailError").textContent = "Please enter a valid email address.";
                isValid = false;
            }

            if (passInput && passInput.value.length < 6) {
                document.getElementById("passError").textContent = "Password must be at least 6 characters.";
                isValid = false;
            }

            if (confirmInput && passInput.value !== confirmInput.value) {
                document.getElementById("confirmError").textContent = "Passwords do not match.";
                isValid = false;
            }

            if (!isValid) {
                e.preventDefault();
            }
        });
    }
});
// GharTak - Separate JavaScript File (Module 2 & 4 Compliance)
document.addEventListener("DOMContentLoaded", function () {
    // 1. Johar Town Map
    const mapElement = document.getElementById("joharMap");
    if (mapElement && typeof L !== "undefined") {
        const map = L.map("joharMap").setView([31.4697, 74.2728], 14);
        L.tileLayer("https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png", {
            attribution: "&copy; OpenStreetMap contributors"
        }).addTo(map);

        const hubs = [
            { name: "G1 Market Service Hub", coords: [31.4685, 74.2680], info: "Electricians & AC Technicians" },
            { name: "Allah Hoo Chowk Zone", coords: [31.4735, 74.2795], info: "Plumbers & Hardware Shops" },
            { name: "Shaukat Khanum Road Zone", coords: [31.4620, 74.2650], info: "Carpenters & Home Repair" }
        ];

        hubs.forEach(function (hub) {
            L.marker(hub.coords).addTo(map).bindPopup(`<b>${hub.name}</b><br>${hub.info}`);
        });
    }

    // 2. DOM Manipulation: Show/Hide Provider Fields on Register Page
    const roleSelect = document.getElementById("role");
    const providerFields = document.getElementById("providerFields");
    if (roleSelect && providerFields) {
        roleSelect.addEventListener("change", function () {
            providerFields.style.display = (this.value === "provider") ? "block" : "none";
        });
    }

    // 3. Client-Side Form Validation
    const authForm = document.getElementById("authForm");
    if (authForm) {
        authForm.addEventListener("submit", function (e) {
            let isValid = true;
            document.querySelectorAll(".error-msg").forEach(el => el.textContent = "");

            const emailInput = document.getElementById("email");
            const passInput = document.getElementById("password");
            const confirmInput = document.getElementById("confirm_password");

            if (emailInput && !emailInput.value.includes("@")) {
                document.getElementById("emailError").textContent = "Please enter a valid email address.";
                isValid = false;
            }

            if (passInput && passInput.value.length < 6) {
                document.getElementById("passError").textContent = "Password must be at least 6 characters.";
                isValid = false;
            }

            if (confirmInput && passInput.value !== confirmInput.value) {
                document.getElementById("confirmError").textContent = "Passwords do not match.";
                isValid = false;
            }

            if (!isValid) {
                e.preventDefault();
            }
        });
    }
    // 4. Live Search Filter on Requests List (No Page Reload)
    const liveSearch = document.getElementById("liveSearchInput");
    const requestCards = document.querySelectorAll(".request-card");
    if (liveSearch && requestCards.length > 0) {
        liveSearch.addEventListener("input", function () {
            const term = this.value.toLowerCase();
            requestCards.forEach(function (card) {
                const text = card.textContent.toLowerCase();
                card.style.display = text.includes(term) ? "flex" : "none";
            });
        });
    }
});