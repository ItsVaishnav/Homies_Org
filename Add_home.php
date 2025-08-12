<?php
    require 'config.php';
    session_start();
    $ex = $_SESSION['ex'];
    if((isset($_SESSION['username']))  && ($ex == "HQOEYN1193CZQ")){
    }else{
        header('location: index.php');
    }
?>

<?php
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


        $sql = "INSERT INTO `home`(`Address`, `Prime_Location`, `Parking`, `forr`, `cat`, `Status`, `o_id`, `price`, `Avilable`, `img`, `img1`, `img2`, `img3`, `img4`) VALUES ('$Address','$p_location','$parking','$forr','$cat','$free','$o_id','$rent','$Avilable','$img','$img1','$img2','$img3','$img4')";
        $result = mysqli_query($conn,$sql);
        if($result){
            echo "Success";
        }
    }
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="stylesheet" href="Add_home.css?v=<?php echo time(); ?>" />
    <title>Registraion Form</title>
</head>

<body>
    <form action="Add_home.php" class="form" method="POST" enctype="multipart/form-data">
        <h1 class="text-center">Joining with Homie's</h1>
        <!-- Progress bar -->
        <div class="progressbar">
            <div class="progress" id="progress"></div>

            <div class="progress-step progress-step-active" data-title="Address"></div>
            <div class="progress-step" data-title="Resources"></div>
            <div class="progress-step" data-title="Status"></div>
            <div class="progress-step" data-title="Payment"></div>
        </div>

        <!-- Steps -->
        <div class="form-step form-step-active">
            <div class="input-group">
                <label for="Prime_Location"><i class="fa-solid fa-tag"></i> Prime Location</label>
                <input type="text" name="Prime_Location" id="Prime_Location" />
            </div>
            <div class="input-group">
                <label for="Address"><i class="fa-solid fa-map-location-dot"></i> Address</label>
                <textarea name="Address" id="Address" cols="30" rows="10"></textarea>
            </div>
            <div class="">
                <a href="#" class="btn btn-next width-50 ml-auto">Next</a>
            </div>
        </div>
        <div class="form-step">
            <div class="input-group">
                <label for="Parking"><i class="fa-solid fa-car"></i> Parking</label>
                <input type="radio" name="parking" id="parking" value="yes" class="radio"> Yess
                <input type="radio" name="parking" id="parking" value="no" class="radio"> No
            </div>
            <div class="input-group">
                <label for="forr"><i class="fa-solid fa-user-group"></i> Allow For</label>
                <input type="radio" name="forr" id="forr" value="boys" class="radio"> Boys
                <input type="radio" name="forr" id="forr" value="girls" class="radio"> Girls
                <input type="radio" name="forr" id="forr" value="family" class="radio"> Family
                <input type="radio" name="forr" id="forr" value="all" class="radio"> For All
            </div>
            <div class="input-group">
                <label for="cat"><i class="fa-solid fa-rug"></i> Category</label>
                <input type="radio" name="cat" id="forr" value="1R" class="radio"> 1R
                <input type="radio" name="cat" id="forr" value="1RK" class="radio"> 1RK
                <input type="radio" name="cat" id="forr" value="1BHK" class="radio"> 1BHK
                <input type="radio" name="cat" id="forr" value="2BHK" class="radio"> 2BHK
                <input type="radio" name="cat" id="forr" value="3BHK" class="radio"> 3BHK
            </div>
            <div class="btns-group">
                <a href="#" class="btn btn-prev">Previous</a>
                <a href="#" class="btn btn-next">Next</a>
            </div>
        </div>
        <div class="form-step">
            <div class="input-group">
                <label for="Avilable Now"><i class="fa-regular fa-circle-check"></i> Avilable Now</label>
                <input type="radio" name="Avilable" id="Avilabley" value="yes" class="radio" onchange="showw()">
                Yess
                <input type="radio" name="Avilable" id="Avilable" value="no" class="radio" onchange="showw()"> No
            </div>
            <div class="input-group" id="hidd">
                <label for="dob"><i class="fa-solid fa-calendar-days"></i> When it will be Avilable</label>
                <input type="date" name="free" id="dob" value="--"/>
            </div>
            <div class="input-group">
                <label for="img"><i class="fa-regular fa-image"></i> Choose the Thumnel Image</label>
                <input type="file" name="img" id="img" />
            </div>
            <div class="input-group">
            </div>
            <div class="btns-group">
                <a href="#" class="btn btn-prev">Previous</a>
                <a href="#" class="btn btn-next">Next</a>
            </div>
        </div>
        <div class="form-step">
            <div class="input-group">
                <label for="rent"><i class="fa-solid fa-indian-rupee-sign"></i> Rent</label>
                <input type="number" name="rent" id="rent" />
            </div>
            <div class="input-group">
                <label for="img"><i class="fa-regular fa-image"></i> Choose Multiple Images</label>
                <input type="file" name="img1" id="img1" />
                <input type="file" name="img2" id="img2" />
                <input type="file" name="img3" id="img3" />
                <input type="file" name="img4" id="img4" />
            </div>
            <div class="btns-group">
                <a href="#" class="btn btn-prev">Previous</a>
                <input type="submit" value="Submit" class="btn" />
            </div>
        </div>
    </form>

    <script src="Add_home.js" defer></script>
    <script src="https://kit.fontawesome.com/b38889aaa4.js" crossorigin="anonymous"></script>
    <script>
        
    </script>
</body>

</html>