document.addEventListener("DOMContentLoaded", function () {
    toggleFacultyField(); 

    let loginForm = document.querySelector("form[action='login.php']");
    let signupForm = document.querySelector("form[action='signup_process.php']");

    if (loginForm) {
        loginForm.addEventListener("submit", function (event) {
            if (!validateLogin()) {
                event.preventDefault(); 
            }
        });
    }

    if (signupForm) {
        signupForm.addEventListener("submit", function (event) {
            if (!validateSignup()) {
                event.preventDefault();
            }
        });
    }

    document.getElementById("userRole")?.addEventListener("change", toggleFacultyField);
    document.getElementById("role")?.addEventListener("change", toggleFacultyField);
});

function toggleFacultyField() {
    let role = document.getElementById("userRole") || document.getElementById("role");
    let facultyField = document.getElementById("faculty");

    if (role && facultyField) {
        if (role.value === "teacher") {
            facultyField.style.display = "none";
            facultyField.removeAttribute("required");
        } else {
            facultyField.style.display = "block";
            facultyField.setAttribute("required", "true");
        }
    }
}

function validateLogin() {
    let userID = document.getElementById("userID").value.trim();
    let username = document.getElementById("username").value.trim();
    let password = document.getElementById("password").value.trim();
    let errorMessage = document.getElementById("error-message");

    if (userID === "" || username === "" || password === "") {
        showError(errorMessage, "All fields are required!");
        return false;
    }

    return true;
}

function validateSignup() {
    let id = document.getElementById("id").value.trim();
    let name = document.getElementById("name").value.trim();
    let email = document.getElementById("email").value.trim();
    let contact = document.getElementById("contact").value.trim();
    let username = document.getElementById("username").value.trim();
    let password = document.getElementById("password").value.trim();
    let errorMessage = document.getElementById("error-message");

    if (!id || !name || !email || !contact || !username || !password) {
        showError(errorMessage, "All fields are required!");
        return false;
    }

    let emailPattern = /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;
    if (!emailPattern.test(email)) {
        showError(errorMessage, "Invalid email format!");
        return false;
    }

    if (!/^\d{10}$/.test(contact)) {
        showError(errorMessage, "Contact number must be 10 digits!");
        return false;
    }

    if (password.length < 6 || !/[A-Za-z]/.test(password) || !/[0-9]/.test(password)) {
        showError(errorMessage, "Password must be at least 6 characters and contain letters & numbers!");
        return false;
    }

    return true;
}

function showError(element, message) {
    if (element) {
        element.textContent = message;
        element.style.display = "block";
    }
}
