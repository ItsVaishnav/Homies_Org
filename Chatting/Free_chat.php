<?php
session_start();
// if(!isset($_SESSION['loggedin']))
// {
//     header("location: ../Login.php");
// }
?>

<!-- if0_34733037
    zR8VXdvpYBYkrqN
    vgchat.free.nf -->

<?php

$id = $_SESSION['user_id'];
require '../config.php';

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $message = $_POST['message'];
    $users_id = $_POST['users_id'];

    $sql = "INSERT INTO `chat`( `message`, `users_id`) VALUES ('$message','$users_id')";
    $result = mysqli_query($conn, $sql);
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <link rel="icon" href="../images/Website_icon.png" type="image/x-icon">
    <title>Free Chat</title>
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
            background: rgb(255, 126, 79);
        }

        .dp {
            clip-path: circle(50%);
            width: 50px;
        }

        .space {
            padding: 10px;
        }

        .Message {
            border-radius: 50px;
            padding: 10px;
            width: 70vw;
        }

        .send {
            border-radius: 40px;
            padding: 10px;
            margin: 0px 5px;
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
    </style>
</head>

<body>
    <div class="container">
        <div class="nav">
            <nav class="header">
                <div class="dp_div space"><img src="../images/navlogo.jpg" alt="" class="dp"></div>
                <div class="profile space">
                    <h2>Exploring The Forts</h2>
                    <p>Let's Talk...</p>
                </div>
            </nav>
        </div>

        <div class="hello" id="hello">

        <a href="#bottom">Bottom</a>
            <?php
            // $sql = "SELECT * FROM `chat`";
            // $result = mysqli_query($conn, $sql);
            // while ($row = mysqli_fetch_assoc($result)) {
            //     $message = $row['message'];
            //     $u_id = $row['users_id'];
            //     $sql1 = "SELECT * FROM `users` WHERE Id ='$u_id'";
            //     $result1 = mysqli_query($conn, $sql1);
            //     while ($row1 = mysqli_fetch_assoc($result1)) {
            //         $username = $row1['username'];
            //     }
            //     if ($id != $u_id) {
            //         echo ' <div class="chat">
            //         <div class="profile_div space">
            //             <img src="../images/navlogo.jpg" alt="" class="dp">
            //         </div>
            //             <div class="mess space">
            //                 <h3>' . $username . '</h3>
            //                 ' . $message . '
            //             </div>
            //         </div>';
            //     } else {
            //         echo '<div class="chat right">
            //         <div class="mess space">
            //         <h3 id="bottom">' . $username . '</h3>
            //         ' . $message . '
            //         </div>
            //         <div class="profile_div space">
            //             <img src="../images/navlogo.jpg" alt="" class="dp">
            //         </div>
            // </div>';
            //     }
            // }

            ?>
            
        </div>
        
        <form action="Free_chat.php" method="POST">
            <div class="Message_send">
                <input type="text" placeholder="Message..." class="Message" name="message">
                <input type="hidden" name="users_id" value="<?php echo $id; ?>">
                <button type="submit" class="send"><i class="material-icons">&#xe163;</i></button>
            </div>
        </form>
    </div>

    <script>
        var element = document.querySelector('#hello');
        element.scrollTop = element.scrollHeight;
    </script>
    
</body>

</html>