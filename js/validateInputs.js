/* This file is used to collect allt the different JavaScript validation for all form inputs. (Part of the client-side validation) */

function validateLoginInputs() {
   let username = document.forms["login-form"]["username"].value;
   let password = document.forms["login-form"]["password"].value;

   let validPassword = /^(?=.*\d).{7,}$/;
   let validEmail = /^[a-zA-Z0-9._-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,4}$/;
   let validUsername = /^(?=.*[A-Z]).{6,20}$/;

   let formMsg = document.querySelector('#form-message');
   formMsg.innerHTML = ""; // Clear previous error messages!

   var validationError = false;

   if (!validUsername.test(username)) {
      formMsg.innerHTML = "Username needs to contain at least 6 characters and at most 20 characters!";
      validationError = true;
   }

   if (!validEmail.test(email)) {
      formMsg.innerHTML = "Fill in an email!";
      validationError = false;
      return validationError;
   }

   if (!validPassword.test(password)) {
      formMsg.innerHTML = "Password must be 7 characters or longer, and contain one number!";
      validationError = true;
   }

   return !validationError;
}

function validateRegInputs() {
   let username = document.forms["register-form"]["username"].value;
   let email = document.forms["register-form"]["email"].value;
   let password = document.forms["register-form"]["password"].value;
   let repPassword = document.forms["register-form"]["repPassword"].value;

   let validEmail = /^[a-zA-Z0-9._-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,4}$/;
   let validPassword = /^(?=.*\d).{7,}$/;
   let validUsername = /^(?=.*[A-Z]).{6,20}$/;

   let formMsg = document.querySelector('#form-message');
   formMsg.innerHTML = ""; // Clear previous error messages!

   var validationError = false;

   if (!validUsername.test(username)) {
      formMsg.innerHTML = "Username needs to contain at least 6 characters and at most 20 characters!";
      validationError = false;
      return validationError;
   }

   if (password !== repPassword) {
      formMsg.innerHTML = "The password must match the repeated password!";
      validationError = false;
      return validationError;
   }

   if (!validEmail.test(email)) {
      formMsg.innerHTML = "Fill in an email!";
      validationError = false;
      return validationError;
   }

   if (!validPassword.test(password)) {
      formMsg.innerHTML = "Password must be 7 characters or longer, and contain one number!";
      validationError = false;
      return validationError;
   }

   return !validationError;
}

function validatePostInputs() {
   console.log("Formulär skickas?");
   let caption = document.forms["post-form"]["caption"].value;
   let postText = document.forms["post-form"]["postText"].value;

   let formMsg = document.querySelector('#form-message');
   formMsg.innerHTML = ""; // Clear previous error messages!

   let validationError = false;

   if (caption === "" || postText === "") {
      formMsg.innerHTML = "Fill in all fields!";
      validationError = true;
      return validationError;
   }

   if (caption.length > 150) {
      formMsg.innerHTML = "Caption cannot be longer than 150 characters!";
      validationError = true;
      return validationError;
   }

   if (caption.length <= 0) {
      formMsg.innerHTML = "Caption cannot be empty!";
      validationError = true;
      return validationError;
   }

   if (postText.length > 1000) {
      formMsg.innerHTML = "The textfield cannot be longer than 1000 characters!";
      validationError = true;
      return validationError;
   }

   if (postText.length <= 0) {
      formMsg.innerHTML = "The textfield cannot be empty!";
      validationError = true;
      return validationError;
   }

   return !validationError;

}

function validateCommentInputs() {
   let commentText = document.forms["comment-form"]["commentText"].value;

   let formMsg = document.querySelector('#form-message');
   formMsg.innerHTML = ""; // Clear previous error messages!

   let validationError = false;

   if (commentText.length <= 0) {
      formMsg.innerHTML = "You must write a comment, to publish a comment!";
      validationError = true;
      return validationError;
   }

   if (commentText.length > 500) {
      formMsg.innerHTML = "The textfield cannot be longer than 500 characters!";
      validationError = true;
      return validationError;
   }

   return !validationError;
}