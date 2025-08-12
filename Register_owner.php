<?php
require 'config.php';
?>

 <?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $success = true;
    $fname = $_POST['fname'];
    $username = $_POST['username'];
    $phone = $_POST['phone'];
    $pass = $_POST['pass'];
    $re_pass = $_POST['re_pass'];
    $pass_hash = '';
    $sql1 = "SELECT * FROM `owners` where username='$username'";
    $result = mysqli_query($conn, $sql1);
    $num = mysqli_fetch_row($result);
    if ($num == NULL){
        if ($success) {
            if ($pass == $re_pass) {
                $pass_hash = password_hash($pass, PASSWORD_DEFAULT);

                $sql = "INSERT INTO `owners`( `fname`, `username`, `password`, `phone`) VALUES ('$fname','$username','$pass_hash','$phone')";

                $result = mysqli_query($conn, $sql);
                if ($result) {
                    header("location: login.php?ex=HQOEYN1193CZQ");
                }
            }
        }
    }else{
        echo 'Fail';
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration page to user</title>
    <link rel="stylesheet" href="Register.css?v= <?php echo time(); ?>">
</head>

<body>
    <div class="cont">
        <form action="Register_owner.php" name="Myform" onsubmit="return validateForm()" method="post">
            <h1>Register to Homie's</h1>
            <div class="item" id="fname">
                Name : <br>
                <i class="fa-regular fa-user"></i>
                <input type="text" name="fname" class="input" placeholder="Enter First Name" required>
                <div class="formerror"></div>
            </div>

            <div class="item" id="phone">
                Mobile No : <br>
                <i class="fa-solid fa-phone"></i>
                <input type="phone" name="phone" class="input" placeholder="Enter Your Mobile No here" required>
                <div class="formerror"></div>
            </div>

            <div class="item" id="username">
                Username : <br>
                <i class="fa-regular fa-user"></i>
                <input type="text" name="username" class="input" placeholder="Enter Your username " required>
                <div class="formerror"></div>
            </div>

            <div class="item" id="password">
                Password : <br>
                <i class="fa-solid fa-key" style="color: #0c3588;"></i>
                <input type="password" name="pass" id="pass" class="input" placeholder="Enter Your Password " required><span class="hide"><i class="fa-solid fa-eye" onclick="passs()"></i></span>
                <div class="formerror"></div>
            </div>

            <div class="item bt_br" id="confirm_password">
                Re-Password : <br>
                <i class="fa-solid fa-key" style="color: #0c3588;"></i>
                <input type="password" id="re_pass" class="input" name="re_pass" placeholder="Enter Your Password Again "
                    required><span class="hide"><i class="fa-solid fa-eye" onclick="pas()"></i></span>
                <div class="formerror"></div>
            </div>
            <div class="item center">
                <button class="btnn" type="submit">Register Now</button>
            </div>
            <p>or</p>
            <br>
            <p>Already Have a Member.<a href="login.php?ex=HQOEYN1193CZQ">Login here</a></p>
        </form>
    </div>

    <!-- ***************************** End of Login form ************************************************** -->
    <script src="https://kit.fontawesome.com/b38889aaa4.js" crossorigin="anonymous"></script>

    <script src="register.js?v= <?php echo time(); ?>"></script>
</body>

</html>