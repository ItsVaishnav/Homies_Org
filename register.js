        // This function is for Clearing the error

        function clearErrors() {
            errors = document.getElementsByClassName('formerror');
            console.log(errors);
            var i;

            for (i = 0; i < errors.length; i++) {
                document.getElementsByClassName('formerror')[i].innerHTML = "";
            }
        }

        // This function is for Display The Error 

        function seterror(id, error) {
            element = document.getElementById(id);
            element.getElementsByClassName("formerror")[0].innerHTML = error;
        }

        // This function is for validation  

        function validateForm() {
            var returnval = true;
            clearErrors(); //This function Clear Ths all Previous Errors 

            // Name Validation Here
            var name_p = /^[A-Za-z]+$/;
            var fname = document.forms['Myform']["fname"].value;

            if (fname.length < 3) {
                seterror("fname","*It Should be grater than 3 characters");
                returnval = false;
            }

            if (fname.match(name_p)) {

            } else {
                seterror("fname", "*Name Must be Alphabet [a-z][A-Z]");
                returnval = false;
            }


            // phone validation


            var user_p = /^[789][0-9]{9}/;  // This is for Mob Number 
            var phone = document.forms['Myform']["phone"].value;
            if (phone.length != 10) {
                seterror("phone", "*it Must Be 10 Digits");
                returnval = false;
            }

            if (phone.match(user_p)){
            } else {
                seterror("phone", "*Invalid Phone Number Please try again");
                returnval = false;
            }


            // username Validation 
            // var uname_p = /^[89][0-9]{9}/;  // This is for Mob Number 
            var uname_p = /^[a-z0-9]+$/;
            var username = document.forms['Myform']["username"].value;
            if (username.length < 5) {
                seterror("username", "*it Must Be grater than 5 Characters");
                returnval = false;
            }

            if (username.match(uname_p)) {
            } else {
                seterror("username", "*It Must be in small letters [a-z]");
                returnval = false;
            }

            // var pass_p = /^[a-z]{1,}[A-Z]{1,}[0-9]{1,}[@_\-$!]{1,}$/;
            // var pass_p1 = /^[a-z]{1,}$/;
            // var pass_p2 = /^[A-Z]{1,}$/;
            // var pass_p3 = /^[0-9]+$/;
            // var pass_p4 = /^[a-z]+$/;  
            var pass = document.forms['Myform']["pass"].value;
            var re_pass = document.forms['Myform']["re_pass"].value;
            if (password.length < 8) {
                seterror("password", "*It Must Be 8 Characters");
                returnval = false;
            }
            if (pass.match(/[a-z]/)) {
            }
            else {
                seterror("password", "*It must contain at least one small letter [a-z]");
                returnval = false;
            }

            if (pass.match(/[A-Z]/)) { }
            else {
                seterror("password", "*It must contain at least one Capital letter [A-Z]");
                returnval = false;
            }

            if (pass.match(/[0-9]/)) { }
            else {
                seterror("password", "*It must contain at least one Digit [0-9]");
                returnval = false;
            }

            if (pass.match(/[!@#$%^&*_-]/)) { }
            else {
                seterror("password", "*It must contain at least one Special Character");
                returnval = false;
            }


            if (pass == re_pass) {
            }
            else {
                seterror("confirm_password", "*password Not Match Please re enter the correct password");
                returnval = false;
            }

            return returnval;
        }



        // Show hide password

        function passs() {
            let pass = document.getElementById('pass');
            if (pass.type == 'password') {
                pass.type = 'text';
            } else {
                document.getElementById('pass').type = 'password';
            }
        }

        function pas() {
            let pass = document.getElementById('re_pass');
            if (pass.type == 'password') {
                pass.type = 'text';
            } else {
                document.getElementById('re_pass').type = 'password';
            }
    }
