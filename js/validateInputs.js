function validLoginInput(username, password){
   let validPassword = /^(?=.*\d).{7,}$/;
   let validUsername = /^(?=.*[A-Z]).{6,20}$/;

   console.log("Line 37 passed");
   var hasValidationError = false;
   
   if(!validUsername.test(username)){
      document.getElementById("form-message").innerHTML ="Username needs to contain at least 6 characters and at most 20 characters!";
      console.log("User name not ok")
      hasValidationError = true;
   }

   if(!validPassword.test(password)){
      console.log("PSW name not ok")
      document.querySelector('.form-message').innerHTML ="Password must be 7 characters or longer, and contain one number!";
      hasValidationError = true;
   }
   
   return !hasValidationError;
}

function validRegInput(username, email, password, repPassword, submit){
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