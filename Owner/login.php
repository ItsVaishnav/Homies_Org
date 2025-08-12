<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="../register.css">
</head>

<body>
    <div class="cont">
        <form action="" method="post">
            <img src="images/login.png" alt="" class="login">
            <div class="item" id="error">
                error box
            </div>
            <div class="item bt_br">
                Username :
                <br>
                <i class="fa-regular fa-user"></i><input type="text" class="input" placeholder="Type your Username" name="username">
            </div>
            <div class="item bt_br">
                Password :
                <br>
                <i class="fa-solid fa-key" style="color: #0c3588;"></i><input type="Password" class="input" id="pass"placeholder="Type your Password" name="pass">
                <span class="hide"><i class="fa-solid fa-eye" onclick="passs()"></i></span>
            </div>
            <div class="item center">
                <button class="btnn">Login</button>
            </div>
            <p>or</p>
            <br>
            <p>If not a Member then Click Here.<a href="Register.php" class="link"> Register Now </a></p>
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
    </script>
</body>

</html>