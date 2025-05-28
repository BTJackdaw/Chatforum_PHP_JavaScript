function validateInputs(){
    let validEmail = /^[a-zA-Z0-9._-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,4}$/;
    let validPassword = /[(?=.*\d){7,}]/;

    if(username.length < 6 || username.length > 20 ){
        //<span>Username needs to contain at least 6 characters and at most 20 characters! </span>
    }
    
    if(password !== repPassword){
       // <span class='form-error'>The password must match the repeated password!</span>
    }

    if(!validEmail.test(email)){
       //  <span class='form-error'>Fill in all fields!</span>
    }

    if(!validPassword.test(password)){
       //  <span class='form-error'>Password must be 7 characters or longer, and contain one number! </span>
    }
}