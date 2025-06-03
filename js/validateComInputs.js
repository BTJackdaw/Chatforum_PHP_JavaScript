// This is the file for client-side validation for the comment-form.

// An event listener that awaits that the complete singularPost page is loaded.
// When the page is loaded, it will try to fetch the comment-forms data and it's form messages.
document.addEventListener("DOMContentLoaded", function () {
    const commentForm = document.getElementById("comment-form");
    const formMsg = document.getElementById("form-message");

    // Since I include this script in the layout, I'll need to make sure the page actually sends a comment-form, or else an 
    // error will occur in the console. Since it cannot find the form named "comment-form" anywhere else.
    if (!commentForm) return;

    // An event listener that awaits the submit btn in the comment-form
    commentForm.addEventListener("submit", function (e) {
        let commentText = commentForm["commentText"].value; // Assigns the value of the comment-input to a new variable I can use in JS.

        // Creates an array that will contain all the error messages.
        let validationErrors = [];

        // If the user input, is empty, push an error message into the validationError array.
        if (commentText.trim().length <= 0) {
            validationErrors.push("You must write a comment, to publish a comment!");
        }

        // If the user input, is longer than 500 characters, push an error message into the validationError array.
        if (commentText.trim().length > 500) {
            validationErrors.push("The text field cannot be longer than 500 characters!");

        }

        // If the validationError is non-empty prevent submit of comment-form, and display form-message.
        if (validationErrors.length > 0) {
            e.preventDefault();
            formMsg.innerHTML = validationErrors.map(err => `* ${err}`).join("<br>"); // Gives the format (* error 1 * error 2 etc.)
        } else {
            formMsg.innerHTML = ""; // If no errors occured in the array, the form-message will be empty, and the submit will be successful.
        }

    });
});