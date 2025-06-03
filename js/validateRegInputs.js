//

document.addEventListener("DOMContentLoaded", function () {
    const registerForm = document.getElementById("register-form");
    const formMsg = document.getElementById("form-message");

       if (!registerForm) return;

    registerForm.addEventListener("submit", function (e) {
        let username = registerForm["username"].value;
        let email = registerForm["email"].value;
        let repPassword = registerForm["repPassword"].value;
        let password = registerForm["password"].value;

        let validEmail = /^[a-zA-Z0-9._-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,4}$/;
        let validPassword = /^(?=.*\d).{7,}$/;
        let validUsername = /^(?=.*[A-Z]).{6,20}$/;

        let validationErrors = [];

        if (!validUsername.test(username)) {
            validationErrors.push("Username needs to contain at least 6 characters and at most 20 characters!");
        }

        if (password !== repPassword) {
            validationErrors.push("The password must match the repeated password!");
        }

        if (!validEmail.test(email)) {
            validationErrors.push("Please fill in an valid e-mail adress!");
        }

        if (!validPassword.test(password)) {
            validationErrors.push("Password must be 7 characters or longer, and contain one number!");
        }

        if (validationErrors.length > 0) {
            e.preventDefault();
            formMsg.innerHTML = validationErrors.map(err => `* ${err}`).join("<br>");
        } else {
            formMsg.innerHTML = "";
        }

    });
});