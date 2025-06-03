// This is the file for client-side validation for the post-form.

   document.addEventListener("DOMContentLoaded", function () {

   const postForm = document.getElementById("post-form");
   const formMsg = document.getElementById("form-message");

   if (!postForm) return;
   
   postForm.addEventListener("submit", function (e) {
   let caption = postForm["caption"].value;
   let postText = postForm["postText"].value;

   let validationErrors = [];

   if (caption.trim().length > 150) {
      validationErrors.push("Caption cannot be longer than 150 characters!");
   }

   if (caption.trim().length <= 0) {
      validationErrors.push("Caption cannot be empty!");
   }

   if (postText.trim().length > 1000) {
      validationErrors.push("The text field cannot be longer than 1000 characters!");
   }

   if (postText.trim().length <= 0) {
      validationErrors.push("The text field cannot be empty!");
   }

        if (validationErrors.length > 0) {
            formMsg.innerHTML = validationErrors.map(err => `* ${err}`).join("<br>");
        } else {
            formMsg.innerHTML = "";
        }

    });
});


