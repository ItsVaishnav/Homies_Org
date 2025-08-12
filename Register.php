<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register page</title>
    <style>
        * {
            margin: 0px;
            padding: 0px;
        }

        body {
            background-color: #ceace6;
        }

        .container {
            display: flex;
            flex-direction: column;
            justify-content: space-evenly;
            align-items: center;
            height: 100vh;
        }

        .reg{
            margin: 80px 0px;
        }
        .btn {
            width: 500px;
            padding: 30px;  
            border-radius: 25px;
            background-color:  #6E00BE;
            color: white;
            font-weight: bold;
            font-size: 22px;
            box-shadow: 5px 5px #23023b;
        }

        .btn:hover{
            box-shadow: 0px 0px 5px 5px #23023b;
            cursor: pointer;
        }

        img{
            width: 100px;
            height: 100px;
        }
    </style>
</head>

<body>
    <div class="container">
        <a href="Register_user.php" class="reg"><button class="btn">
            <div><img src="images/searching.png" alt=""></div><div><i class="fa-solid fa-magnifying-glass-location" style="color: #000000;"></i> Searching for Flat's or Room's</div></button></a>
        <a href="Register_owner.php" class="reg"><button class="btn"><div><img src="images/add_home.png" alt=""></div><div><i class="fa-solid fa-address-book" style="color: #000000;"></i > Want to Add Your Flat's Or Room's</div></button></a>
    </div>
    <script src="https://kit.fontawesome.com/b38889aaa4.js" crossorigin="anonymous"></script>
</body>

</html>