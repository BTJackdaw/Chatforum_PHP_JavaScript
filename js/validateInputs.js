function validateLoginInputs(){
   let username = document.forms["login-form"]["username"].value;
   let password = document.forms["login-form"]["password"].value;

   let validPassword = /^(?=.*\d).{7,}$/;
   let validUsername = /^(?=.*[A-Z]).{6,20}$/;

   var hasValidationError = false;
   
   if(!validUsername.test(username)){
      document.getElementById("form-message").innerHTML ="Username needs to contain at least 6 characters and at most 20 characters!";
      hasValidationError = true;
   }

   if(!validPassword.test(password)){
      document.querySelector('.form-message').innerHTML ="Password must be 7 characters or longer, and contain one number!";
      hasValidationError = true;
   }
   
   return !hasValidationError;
}

function validateRegInputs(){
   let username = document.forms["register-form"]["username"].value;
   let email = document.forms["register-form"]["email"].value;
   let password = document.forms["register-form"]["password"].value;
   let repPassword = document.forms["register-form"]["repPassword"].value;

   let validEmail = /^[a-zA-Z0-9._-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,4}$/;
   let validPassword = /^(?=.*\d).{7,}$/;
   let validUsername = /^(?=.*[A-Z]).{6,20}$/;

   var valError = false;

   if(!validUsername.test(username)){
      document.querySelector('.form-message').innerHTML ="Username needs to contain at least 6 characters and at most 20 characters!";
      valError = false;
      return valError;
   }

   if(password !== repPassword){
      document.querySelector('.form-message').innerHTML ="The password must match the repeated password!";
      valError = false;
      return valError;
   }

   if(!validEmail.test(email)){
      document.querySelector('.form-message').innerHTML ="Fill in all fields!";
      valError = false;
      return valError;
   }

   if(!validPassword.test(password)){
      document.querySelector('.form-message').innerHTML ="Password must be 7 characters or longer, and contain one number!";
      valError = false;
      return valError;
   }

   return !valError;
}