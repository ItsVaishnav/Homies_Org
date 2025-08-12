<?php
$ex = "";
$check = "";
$id = "";
$verifypass = FALSE;
$verifyuser = FALSE;
require 'config.php';
if (isset($_GET['ex'])) {
    $ex = $_GET['ex'];
}
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="register.css">
    <style>
        #error {
            text-align: center;
            color: orangered;
        }
    </style>
</head>

<body>
    <div class="cont">
        <form action="" method="post">
            <img src="images/login.png" alt="" class="login">
            <div class="item" id="error">
                <?php
                if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                    $username = $_POST['username'];
                    $password = $_POST['pass'];

                    if ($ex == "BKAJBZ11962KL") {
                        $sql = "SELECT * FROM `users` where username='$username'";
                        $result = mysqli_query($conn, $sql);

                        while ($row = mysqli_fetch_assoc($result)) {
                            $id = $row['u_id'];
                            if ($row['username'] == $username) {
                                $verifyuser = true;
                                $id = $row['u_id'];
                            }

                            if ((password_verify($password, $row['password'])) && ($verifyuser)) {
                                $verifypass = true;
                            }
                        }
                        if ($verifyuser) {
                            if ($verifypass) {
                                session_start();
                                $_SESSION["username"] = $username;
                                $_SESSION["id"] = $id;
                                $_SESSION["ex"] = "BKAJBZ11962KL";
                                header("location: index.php?ex=BKAJBZ11962KL");
                            } else {
                                echo "Invalid Password Please try again with different One";
                            }
                        } else {
                            echo "Invalid Username Please try again with different One";
                        }
                    } else if ($ex == "HQOEYN1193CZQ") {
                        $sql = "SELECT * FROM `owners` where username='$username'";
                        $result = mysqli_query($conn, $sql);

                        while ($row = mysqli_fetch_assoc($result)) {
                            $id = $row['o_id'];
                            if ($row['username'] == $username) {
                                $verifyuser = true;
                                $id = $row['o_id'];
                            }

                            if ((password_verify($password, $row['password'])) && ($verifyuser)) {
                                $verifypass = true;
                            }
                        }
                        if ($verifyuser) {
                            if ($verifypass) {
                                session_start();
                                $_SESSION["username"] = $username;
                                $_SESSION["id"] = $id;
                                $_SESSION["ex"] = "HQOEYN1193CZQ";
                                header("location: index.php?ex=HQOEYN1193CZQ");
                            } else {
                                echo "Invalid Password Please try again with different One";
                            }
                        } else {
                            echo "Invalid Username Please try again with different One";
                        }
                    } else {
                        header("location: LoginEntry.php");
                    }
                }
                ?>
            </div>
            <div class="item bt_br">
                Username :
                <br>
                <i class="fa-regular fa-user"></i><input type="text" class="input" placeholder="Type your Username"
                    name="username">
            </div>
            <div class="item bt_br">
                Password :
                <br>
                <i class="fa-solid fa-key" style="color: #0c3588;"></i><input type="Password" class="input" id="pass"
                    placeholder="Type your Password" name="pass">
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