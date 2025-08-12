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
            background: rgb(0, 135, 190);
            background: linear-gradient(90deg, rgba(0, 135, 190, 1) 0%, rgba(110, 0, 190, 1) 32%, rgba(178, 0, 190, 1) 84%);
        }

        .container {
            display: flex;
            flex-direction: column;
            justify-content: space-evenly;
            align-items: center;
            padding: 50px;
            height: 100%;
        }

        .reg{
            margin: 80px 0px;
        }
        .btn {
            width: 500px;
            padding: 30px;  
            border-radius: 25px;
            background: rgb(0, 135, 190);
            background: linear-gradient(90deg, rgba(0, 135, 190, 1) 0%, rgba(110, 0, 190, 1) 32%, rgba(178, 0, 190, 1) 84%);
            color: white;
            font-weight: bold;
            font-size: 22px;
        }

        .btn:hover{
            cursor: pointer;
            background: linear-gradient(90deg, rgba(178, 0, 190, 1) 0%, rgba(110, 0, 190, 1) 32%, rgba(0, 135, 190, 1) 84%);
        }
    </style>
</head>

<body>
    <div class="container">
        <a href="login.php?ex=BKAJBZ11962KL" class="reg"><button class="btn"><i class="fa-solid fa-magnifying-glass-location"></i> Searching For Rooms </button></a>
        <a href="login.php?ex=HQOEYN1193CZQ" class="reg"><button class="btn"><i class="fa-solid fa-address-book" ></i > Want to Add Flat's Or Room's</button></a>
    </div>
    <script src="https://kit.fontawesome.com/b38889aaa4.js" crossorigin="anonymous"></script>
</body>

</html>