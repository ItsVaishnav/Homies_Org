<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("location: LoginEntry.php");
}
?>

<?php

$id = $_SESSION['id'];
$ex = $_SESSION['ex'];
require 'config.php';

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $message = $_POST['message'];
    $users_id = $_POST['users_id'];
    $who = $_POST['who'];

    $sql = "INSERT INTO `chat`( `message`, `users_id` , `owner_user`) VALUES ('$message','$users_id','$ex')";
    $result = mysqli_query($conn, $sql);
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <title>hello</title>
    <style>
        * {
            margin: 0px;
            padding: 0px;
        }

        .nav {
            position: sticky;
            top: 0px;
            z-index: 10;
        }

        .header {
            z-index: 5;
            position: sticky;
            top: 0px;
            display: flex;
            /* width: 100%; */
            background: #6E00BE;
        }

        .dp {
            clip-path: circle(50%);
            width: 50px;
            background-color: white;
        }

        .space {
            padding: 10px;
        }

        .Message {
            border-radius: 50px;
            padding: 10px;
            width: 90vw;
        }

        .send {
            border-radius: 40px;
            padding: 10px;
            margin: 0px 5px;
            width: 5vw;
        }

        .Message_send {
            position: fixed;
            top: 85vh;
            display: flex;
            padding: 5px;
        }

        .chat {
            display: flex;
            padding: 5px;
        }

        .mess {
            width: 50vw;
        }

        .right {
            justify-content: flex-end;
            text-align: end;
        }


        .hello {
            width: 100vw;
            height: 70vh;
            overflow-y: auto;
            z-index: -1;
        }

        button:hover {
            cursor: pointer;
        }

        @media (max-width : 768px) {
            .send {
                width: 50px;
            }
        }

        @media (max-width : 768px) AND (min-width : 566px) {
            .Message {
                width: 85vw;
            }
        }

        @media (max-width : 566px) {
            .Message {
                width: 75vw;
            }
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="nav">
            <nav class="header">
                <div class="dp_div space"><img src="images/H.png" alt="" class="dp"></div>
                <div class="profile space">
                    <h2>Homie's</h2>
                    <p>Let's Talk...</p>
                </div>
            </nav>
        </div>

        <div class="hello" id="hello">
            <?php
            $sql = "SELECT * FROM `chat`";
            $result = mysqli_query($conn, $sql);
            while ($row = mysqli_fetch_assoc($result)) {
                $message = $row['message'];
                $u_id = $row['users_id'];
                $who = $row['owner_user'];

                if ($ex == 'BKAJBZ11962KL') {
                    $sql1 = "SELECT * FROM `users` WHERE u_id ='$u_id'";
                    $result1 = mysqli_query($conn, $sql1);
                } else if ($ex == "HQOEYN1193CZQ") {
                    $sql1 = "SELECT * FROM `owners` WHERE o_id ='$u_id'";
                    $result1 = mysqli_query($conn, $sql1);
                }

                while ($row1 = mysqli_fetch_assoc($result1)) {
                    $username = $row1['fname'];

                    if ($id == $u_id && $who == $ex) {
                        echo '<div class="chat right">
                            <div class="mess space">
                            <h3 id="bottom">'.$username.'</h3>
                            ' . $message.'
                            </div>  
                            <div class="profile_div space">
                            <img src="../images/navlogo.jpg" alt="" class="dp">
                            </div>
                        </div>';
                    } else {
                        echo ' <div class="chat">
                        <div class="profile_div space">
                            <img src="../images/navlogo.jpg" alt="" class="dp">
                        </div>
                            <div class="mess space">
                                <h3>' . $username . '</h3>
                                ' . $message . '
                            </div>
                        </div>';
                    }
                }
            }

            ?>
        </div>

        <form action="chat.php" method="POST">
            <div class="Message_send">
                <input type="text" placeholder="Message..." class="Message" name="message">
                <input type="hidden" name="users_id" value="<?php echo $id; ?>">
                <input type="hidden" name="who" value="<?php echo $who; ?>">
                <button type="submit" class="send"><i class="fa-regular fa-paper-plane"></i></button>
            </div>
        </form>
    </div>

    <script>
        var element = document.querySelector('#hello');
        element.scrollTop = element.scrollHeight;
        if (window.history.replaceState) {
            window.history.replaceState(null, null, window.location.href);
        }
    </script>
    <script src="https://kit.fontawesome.com/b38889aaa4.js" crossorigin="anonymous"></script>
</body>

</html>