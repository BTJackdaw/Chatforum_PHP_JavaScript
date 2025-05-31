function validateLoginInputs() {
   let username = document.forms["login-form"]["username"].value;
   let password = document.forms["login-form"]["password"].value;

   let validPassword = /^(?=.*\d).{7,}$/;
   let validUsername = /^(?=.*[A-Z]).{6,20}$/;

   var validationError = false;

   if (!validUsername.test(username)) {
      document.getElementById("form-message").innerHTML = "Username needs to contain at least 6 characters and at most 20 characters!";
      validationError = true;
   }

   if (!validPassword.test(password)) {
      document.querySelector('.form-message').innerHTML = "Password must be 7 characters or longer, and contain one number!";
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

   var validationError = false;

   if (!validUsername.test(username)) {
      document.querySelector('.form-message').innerHTML = "Username needs to contain at least 6 characters and at most 20 characters!";
      validationError = false;
      return validationError;
   }

   if (password !== repPassword) {
      document.querySelector('.form-message').innerHTML = "The password must match the repeated password!";
      validationError = false;
      return validationError;
   }

   if (!validEmail.test(email)) {
      document.querySelector('.form-message').innerHTML = "Fill in all fields!";
      validationError = false;
      return validationError;
   }

   if (!validPassword.test(password)) {
      document.querySelector('.form-message').innerHTML = "Password must be 7 characters or longer, and contain one number!";
      validationError = false;
      return validationError;
   }

   return !validationError;
}

function validatePostInputs() {
   let caption = document.forms["post-form"]["caption"].value;
   let postText = document.forms["post-form"]["postText"].value;

   let validationError = false;

   if (caption === emptyInput || postText === emptyInput) {
      document.querySelector('.form-message').innerHTML = "Fill in all fields!";
      validationError = true;
      return validationError;
   }

   if (caption.length > 150) {
      document.querySelector('.form-message').innerHTML = "Caption cannot be longer than 150 characters!";
      validationError = true;
      return validationError;
   }

   if(caption.length <= 0){
       document.querySelector('.form-message').innerHTML = "Caption cannot be empty!";
      validationError = true;
      return validationError;     
   }

   if(postText.length > 1000){
       document.querySelector('.form-message').innerHTML = "The textfield cannot be longer than 1000 characters!";
      validationError = true;
      return validationError;     
   }

      if(postText.length <= 0){
       document.querySelector('.form-message').innerHTML = "The textfield cannot be empty!";
      validationError = true;
      return validationError;     
   }

   return !validationError;

}

function validatePicture(){
   var pictureInput = document.getElementById('post-picture');
   var picturePath = pictureInput.value;
   var allowedFileTypes = /(\.jpg|\.jpeg|\.png|\.gif)$/i; // Explains what filetypes are allowed.

   let validationError = false;

   // If the filetype isn't a jpg,jpeg,png or gif, the post-pictures path will be removed (therefore it cannot get stored).
   if(!allowedFileTypes.exec(picturePath)){
      alert('Invalid file type, use jpg, please use jpeg, png or gif');
      picturePath.value = '';   // Prevents unvalid file types to be attached (removes them from the post-picture input).
      let validationError = true;
   }

   return !validationError;
}