// This is the file for client-side validation for the post-form.

// An event listener that awaits that the complete singularPost page is loaded.
// When the page is loaded, it will try to fetch the comment-forms data and it's form messages.
document.addEventListener("DOMContentLoaded", function () {
   const postForm = document.getElementById("post-form");
   const formMsg = document.getElementById("form-message");

   // Since I include this script in the layout, I'll need to make sure the page actually sends a post-form, or else an 
   // error will occur in the console. Since it cannot find the form named "post-form" anywhere else.
   if (!postForm) return;

   // An event listener that awaits the submit btn in the post-form
   postForm.addEventListener("submit", function (e) {
      let caption = postForm["caption"].value;  // Assigns the values of the form-inputs to new variables I can use in JS.
      let postText = postForm["postText"].value;

      // Creates an array that will contain all the error messages.
      let validationErrors = [];

      // If the user input for caption, is longer than 150 characters, push an error message into the validationError array.
      if (caption.trim().length > 150) {
         validationErrors.push("Caption cannot be longer than 150 characters!");
      }

      // If the user input for caption, is empty, push an error message into the validationError array.
      if (caption.trim().length <= 0) {
         validationErrors.push("Caption cannot be empty!");
      }

      // If the user input for postText, is longer than 1000 characters, push an error message into the validationError array.
      if (postText.trim().length > 1000) {
         validationErrors.push("The text field cannot be longer than 1000 characters!");
      }

      // If the user input for postText, is empty, push an error message into the validationError array.
      if (postText.trim().length <= 0) {
         validationErrors.push("The text field cannot be empty!");
      }

      // If the validationError is non-empty prevent submit of comment-form, and display form-message.
      if (validationErrors.length > 0) {
         formMsg.innerHTML = validationErrors.map(err => `* ${err}`).join("<br>"); // Gives the format (* error 1 * error 2 etc.)
      } else {
         formMsg.innerHTML = ""; // If no errors occured in the array, the form-message will be empty, and the submit will be successful.
      }

   });
});


