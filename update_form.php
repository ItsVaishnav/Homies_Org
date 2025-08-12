<?php

session_start();
require 'config.php';
$id='';
$ex = $_SESSION['ex'];
if((isset($_SESSION['username']))  && ($ex == "HQOEYN1193CZQ")){
}else{
    header('location: index.php');
}
$id=$_GET['id'];
if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $p_location = $_POST['Prime_Location'];
    $p_location = str_replace("<","&lt",$p_location);
    $p_location = str_replace(">","&gt",$p_location);
    
    $Address = $_POST['Address'];
    $Address = str_replace("<","&lt",$Address);
    $Address = str_replace(">","&gt",$Address);
    $Address = $conn->real_escape_string($Address);

    $parking = $_POST['parking'];

    $forr = $_POST['forr'];

    $cat = $_POST['cat'];

    $Avilable = $_POST['Avilable'];

    $free = $_POST['free'];

    $rent = $_POST['rent'];

    $o_id = $_SESSION['id'];

    $filename1 = $_FILES["img"]["name"];
    $filename2 = $_FILES["img1"]["name"];
    $filename3 = $_FILES["img2"]["name"];
    $filename4 = $_FILES["img3"]["name"];
    $filename5 = $_FILES["img4"]["name"];


    $tmp_filename1 = $_FILES["img"]["tmp_name"];
    $tmp_filename2 = $_FILES["img1"]["tmp_name"];
    $tmp_filename3 = $_FILES["img2"]["tmp_name"];
    $tmp_filename4 = $_FILES["img3"]["tmp_name"];
    $tmp_filename5 = $_FILES["img4"]["tmp_name"];


    $img = "flat_images/" . $filename1;
    $img1 = "flat_images/" . $filename2;
    $img2 = "flat_images/" . $filename3;
    $img3 = "flat_images/" . $filename4;
    $img4 = "flat_images/" . $filename5;

    move_uploaded_file($tmp_filename1, $img);
    move_uploaded_file($tmp_filename2, $img1);
    move_uploaded_file($tmp_filename3, $img2);
    move_uploaded_file($tmp_filename4, $img3);
    move_uploaded_file($tmp_filename5, $img4);



    $sql = "UPDATE `home` SET `Address`='$Address',`Prime_Location`='$p_location',`Parking`='$parking',`forr`='$forr',`cat`='$cat',`Status`='$free',`o_id`='$o_id',`price`='$rent',`Avilable`='$Avilable',`img`='$img',`img1`='$img1',`img2`='$img2',`img3`='$img3',`img4`='$img4' WHERE f_id=$id";
    $result = mysqli_query($conn,$sql);
    if($result){
        echo "Success";
        // header("location: index.php");
    }else{
        header("location: index.php");
    }
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Status</title>
    <style>
        .btnn{
    margin-top: 10px;
    padding: 10px 35px;
    color: white;
    font-weight: bold;
    border: none;
    border-radius: 25px;
    cursor: pointer;
    background-color: orangered;
}
    </style>
</head>
<body>
    <h1>The Details has been updated successfully</h1>
    <a href="details.php?id=<?php echo $id; ?>"><button class="btnn">Click here to check Details</button></a>
</body>
</html>
