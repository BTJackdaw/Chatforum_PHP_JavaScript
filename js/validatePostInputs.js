//
   document.addEventListener("DOMContentLoaded", function () {
      console.log("✅ DOM fully loaded");
   const postForm = document.getElementById("post-form");
   const formMsg = document.getElementById("form-message");

      console.log("🧪 postForm =", postForm);
    console.log("🧪 formMsg =", formMsg);

   if (!postForm) return;
   
   postForm.addEventListener("submit", function (e) {
      console.log("🚀 Submit event triggered");
   let caption = postForm["caption"].value;
   let postText = postForm["postText"].value;

   let validationErrors = [];

   if (caption.length > 150) {
      validationErrors.push("Caption cannot be longer than 150 characters!");
   }

   if (caption.length <= 0) {
      validationErrors.push("Caption cannot be empty!");
   }

   if (postText.length > 1000) {
      validationErrors.push("The text field cannot be longer than 1000 characters!");
   }

   if (postText.length <= 0) {
      validationErrors.push("The text field cannot be empty!");
   }

        if (validationErrors.length > 0) {
            e.preventDefault();
            formMsg.innerHTML = validationErrors.map(err => `* ${err}`).join("<br>");
        } else {
            formMsg.innerHTML = "";
        }

    });
});


