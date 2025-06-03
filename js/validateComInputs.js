// This is the file for client-side validation for the comment-form.

document.addEventListener("DOMContentLoaded", function () {
    console.log("✅ DOM fully loaded");
    const commentForm = document.getElementById("comment-form");
    const formMsg = document.getElementById("form-message");

    console.log("🧪postForm =", commentForm);
    console.log("🧪 formMsg =", formMsg);

    if (!commentForm) return;

    commentForm.addEventListener("submit", function (e) {
        console.log("🚀 Submit event triggered");
        let commentText = commentForm["commentText"].value;

        let validationErrors = [];

        console.log("✏️ Kommentarvärde:", commentText);
        console.log("📏 Längd:", commentText.length);

        if (commentText.trim().length <= 0) {
            console.log("🧪 Detekterat: tom kommentar");
            validationErrors.push("You must write a comment, to publish a comment!");
        }

        if (commentText.trim().length > 500) {
            validationErrors.push("The text field cannot be longer than 500 characters!");

        }

        if (validationErrors.trim().length > 0) {
            e.preventDefault();
            console.log("❌ Validation failed:", validationErrors);
            formMsg.innerHTML = validationErrors.map(err => `* ${err}`).join("<br>");
        } else {
            console.log("✅ Validation passed");
            formMsg.innerHTML = "";
        }

    });
});