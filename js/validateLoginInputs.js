//

document.addEventListener("DOMContentLoaded", function () {
    const loginForm = document.getElementById("login-form");
    const formMsg = document.getElementById("form-message");

       if (!loginForm) return;

    loginForm.addEventListener("submit", function (e) {
        let username = loginForm["username"].value;
        let password = loginForm["password"].value;

        let validPassword = /^(?=.*\d).{7,}$/;
        let validUsername = /^(?=.*[A-Z]).{6,20}$/;

        let validationErrors = [];

        if (!validUsername.test(username)) {
            validationErrors.push("Username needs to contain at least 6 characters and at most 20 characters!");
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