<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register page</title>
    <link rel="stylesheet" href="../register.css">
</head>

<body>
    <div class="cont">
        <form action="" method="post">
            <h1>Register to Homie's</h1>
            <div class="item" id="error">
                error box
            </div>
            <div class="item bt_br">
                Name :
                <br>
                <i class="fa-regular fa-user"></i><input type="text" class="input" placeholder="Enter Your Name here" name="fname">
            </div>
            <input type="hidden" value="true" name="flag">
            <div class="item bt_br">
                Username :
                <br>
                <i class="fa-regular fa-user"></i><input type="text" class="input" placeholder="Type your Username" name="username">
            </div>
            <div class="item bt_br">
                Mobile No :
                <br>
                <i class="fa-regular fa-user"></i><input type="phone" class="input" placeholder="Enter Your Mobile No here" name="phone">
            </div>
            <div class="item bt_br">
                Password :
                <br>
                <i class="fa-solid fa-key" style="color: #0c3588;"></i><input type="Password" class="input" id="pass"placeholder="Enter Your Password here" name="pass">
                <span class="hide"><i class="fa-solid fa-eye" onclick="passs()"></i></span>
            </div>
            <div class="item bt_br">
                Re-Password :
                <br>
                <i class="fa-solid fa-key" style="color: #0c3588;"></i><input type="Password" class="input" id="re_pass"placeholder="Re enter Your Password" name="re_pass">
                <span class="hide"><i class="fa-solid fa-eye" onclick="pas()"></i></span>
            </div>
            <div class="item center">
                <button class="btnn" type="submit">Register Now</button>
            </div>
            <p>or</p>
            <br>
            <p>Already Have a Member.<a href="login.php">Login here</a></p>

        </form>
    </div>

    <script src="https://kit.fontawesome.com/b38889aaa4.js" crossorigin="anonymous"></script>
    <script>
        function passs() {
            pass = document.getElementById('pass');
            if (pass.type == 'password') {
                pass.type = 'text';
            } else {
                document.getElementById('pass').type = 'password';
            }
        }

        function pas() {
            pass = document.getElementById('re_pass');
            if (pass.type == 'password') {
                pass.type = 'text';
            } else {
                document.getElementById('re_pass').type = 'password';
            }
        }
    </script>
</body>

</html>