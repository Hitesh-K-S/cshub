function togglePassword() {
    var passwordField = document.getElementById("password");
    var confirmPasswordField = document.getElementById("confirmPassword");
    
    if (passwordField.type === "password") {
        passwordField.type = "text";
        confirmPasswordField.type = "text";
    } else {
        passwordField.type = "password";
        confirmPasswordField.type = "password";
    }
}

document.getElementById("registrationForm").addEventListener("input", function (event) {
    validateInput(event.target);
});

function validateInput(inputElement) {
    var errorContainer = document.getElementById("errorContainer");
    errorContainer.innerHTML = "";

    if (inputElement.validity.patternMismatch) {
        showError(inputElement.title);
    } else if (inputElement.type === "email" && !inputElement.validity.valid) {
        showError("Invalid email address");
    } else if (inputElement.type === "password" && inputElement.validity.tooShort) {
        showError("Password should be at least 8 characters");
    } else if (inputElement.type === "password" && inputElement.name === "confirmPassword") {
        var password = document.getElementById("password").value;
        var confirmPassword = inputElement.value;
        if (password !== confirmPassword) {
            showError("Passwords do not match");
        }
    }
}

function showError(message) {
    var errorContainer = document.getElementById("errorContainer");
    errorContainer.innerHTML = message;
}
