<?php
require 'config.php';
?>



<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Feedback Page</title>
    <link rel="stylesheet" href="register.css?v = <?php echo time(); ?>">
    <style>
        select{
            width : 90%;
            padding: 10px;
            background: transparent;
        }

        option{
            background: transparent;
        }
        .cont{
            margin: 100px auto;
        }

        form{
            padding: 5px;
        }

        .green{
            padding : 10px;
            color: green;
        }
    </style>
</head>

<body>
    <div class="cont">
        <form action="feedback.php" method="post">
            <h1>Share Your Valuable feedback </h1>

            <p class="green">
            <?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $stars = $_POST['stars'];
    $message = $_POST['message'];

    $sql = "INSERT INTO `feedback`(`username`, `stars`, `message`) VALUES ('$username','$stars','$message')";
    $result = mysqli_query($conn, $sql);
    if($result){
        echo "Thank you for feedback";
    }
}
?>

            </p>

            <div class="item bt_br">
                Username :
                <br>
                <i class="fa-regular fa-user"></i><input type="text" class="input" placeholder="Type your Username" name="username">
            </div>
            <div class="item bt_br">
                Stars :
                <br>
                <i class="fa-solid fa-star fa-beat"></i><select name="stars" >
                    <option >-:Choose the Rating:-</option>
                    <option value="1"> 1 Star ☹️ </option>
                    <option value="2">2 Stars 😐</option>
                    <option value="3">3 Stars 🙂</option>
                    <option value="4">4 Stars 😊</option>
                    <option value="5">5 Stars 😍</option>
                </select>
            </div>
            <div class="item bt_br">
                Message :
                <br>
                <i class="fa-solid fa-message"></i><input type="text" class="input" placeholder="Share your Thought" name="message">
            </div>
            <div class="item center">
                <button class="btnn">Submit</button>
            </div>
            <p>or</p>
            <br>
            <p>Check our more valuable feedbacks <i class="fa-solid fa-comments"></i> shared with another users <a href="checkfeedback.php" class="link">Feedbacks</a></p>
        </form>
    </div>

    <script src="https://kit.fontawesome.com/b38889aaa4.js" crossorigin="anonymous"></script>
</body>

</html>