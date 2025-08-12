<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Check Feedbacks</title>
    <style>
        body{
            background-color: #e5c1ff;
        }
        *{
            margin: 0px;
            padding: 0px;
        }
        th , td , tr {
            padding : 10px;
            text-align: center;
            border: 2px solid rgb(189, 16, 189);
        }

        table{
            width: 90%;
        }
        .feedbacks{
            display: flex;
            justify-content: center;
            align-items: center;
        }

        h1{
            text-align: center;
            background-color: #b44aff;
            padding: 10px;
        }
    </style>
</head>
<body>
    <div class="heading">
        <h1>This Things inspires us to provide Services more better and better</h1>
    </div>
    <div class="feedbacks">
        <table>
            <tr>
                <th>Sr.No</th>
                <th>Usernames</th>
                <th>Rating</th>
                <th>Our Insperation</th>
            </tr>
            <?php
                require 'config.php';
                $sql = "SELECT * FROM `feedback`";
                $result = mysqli_query($conn , $sql );
                $count = 0;
                while ($row = mysqli_fetch_assoc($result)) {
                    $count+=1;
                    echo '
                    <tr>
                        <td>'.$row['id'].'.</td>
                        <td>'.$row['username'].'</td>
                        <td>';
                        // <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-regular fa-star"></i>
                        for ($i=1; $i <= $row['stars']; $i++) { 
                            echo '<i class="fa-solid fa-star"></i>';
                        }
                        for ($i=1; $i <= 5-$row['stars']; $i++) { 
                            echo '<i class="fa-regular fa-star"></i>';
                        }
                        echo '</td>
                        <td>'.$row['message'].' 
                        </td>
                    </tr>';
                }
            ?>
        </table>
    </div>

    <script src="https://kit.fontawesome.com/b38889aaa4.js" crossorigin="anonymous"></script>
</body>
</html>