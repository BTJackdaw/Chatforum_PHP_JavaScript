//

document.addEventListener("DOMContentLoaded", function () {
    const commentForm = document.getElementById("comment-form");
    const formMsg = document.getElementById("form-message");

       if (!commentForm) return;
       
    commentForm.addEventListener("submit", function (e) {
        let commentText = commentForm["commentText"].value;

        let validationErrors = [];

        if (commentText.length <= 0) {
            validationErrors.push("You must write a comment, to publish a comment!");
        }

        if (commentText.length > 500) {
            validationErrors.push("The text field cannot be longer than 500 characters!");

        }

        if (validationErrors.length > 0) {
            e.preventDefault();
            formMsg.innerHTML = validationErrors.map(err => `* ${err}`).join("<br>");
        } else {
            formMsg.innerHTML = "";
        }

    });
});