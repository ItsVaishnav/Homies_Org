<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home Page</title>
    <link rel="stylesheet" href="Components/_nav.css?V = <?php echo time(); ?>">
    <link rel="stylesheet" href="Components/_footer.css?V = <?php echo time(); ?>">
    <style> 
        body{
            background-color: #d3c1e0;
        }
        .container {
            text-align: center;
            margin : 100px 0px;
        }
        .btnn {
            margin-top: 10px;
            padding: 10px 35px;
            background-color: #6E00BE;
            color: white;
            font-weight: bold;
            border: none;
            border-radius: 25px;
            cursor: pointer;
        }
    </style>
</head>

<body>

<?php
    require 'Components/_nav.php';
    ?>


    <div class="container">
        <h1>Welcome To</h1>
        <h1>Homies</h1>
        <a href="index.php?flag=123"><button class="btnn">You Want To Add Flat</button></a>
        <a href="index.php?flag=111"><button class="btnn">You Want To Get Flat </button></a>
    </div>

    <?php
    require 'Components/_footer.php';
    ?>

    <script src="script.js"></script>
</body>

</html>