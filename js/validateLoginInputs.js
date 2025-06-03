// This is the file for client-side validation for the login-form.

// An event listener that awaits that the complete login page is loaded.
// When the page is loaded, it will try to fetch the login-forms data and it's form messages.
document.addEventListener("DOMContentLoaded", function () {
    const loginForm = document.getElementById("login-form");
    const formMsg = document.getElementById("form-message");

    // Since I include this script in the layout, I'll need to make sure the page actually sends a login-form, or else an 
    // error will occur in the console. Since it cannot find the form named "login-form" anywhere else.
    if (!loginForm) return;

    // An event listener that awaits the submit btn in the login-form
    loginForm.addEventListener("submit", function (e) {
        let username = loginForm["username"].value;     // Assigns the values of the form-inputs to new variables I can use in JS.
        let password = loginForm["password"].value;

        // Shows what format a password and username should have.
        let validPassword = /^(?=.*\d).{7,}$/; // One digit and at least 7 characters.
        let validUsername = /^(?=.*[A-Z]).{6,20}$/; // One uppercase letter and at least 6 characters at most 20.

        // Creates an array that will contain all the error messages.
        let validationErrors = [];

        // If the user input, doesn't conform to the validUsername format push en error message into the validationError array.
        if (!validUsername.test(username)) {
            validationErrors.push("Username needs to contain at least 6 characters and at most 20 characters!");
        }

        // If the user input, doesn't conform to the validPassword format push en error message into the validationError array.
        if (!validPassword.test(password)) {
            validationErrors.push("Password must be 7 characters or longer, and contain one number!");
        }

        // If the validationError is non-empty prevent submit of login-form, and display form-message.
        if (validationErrors.length > 0) {
            e.preventDefault();
            formMsg.innerHTML = validationErrors.map(err => `* ${err}`).join("<br>"); // Gives the format (* error 1 * error 2 etc.)
        } else {
            formMsg.innerHTML = ""; //If no errors occured in the array, the form-message will be empty, and the submit will be successful.
        }
    });
});