<?php
    session_start();
    require 'config.php';
    $id='';
    $ex = $_SESSION['ex'];
    
    $id=$_GET['id'];

    $Address='';
    $Prime_Location='';
    $Parking='';
    $forr='';
    $cat='';
    $Status='';
    $o_id='';
    $price='';
    $Avilable='';
    $img='';
    $img1='';
    $img2='';
    $img3='';
    $img4='';
    
    $sqlfet = "SELECT * FROM home where f_id=$id";
    $fetresult = mysqli_query($conn , $sqlfet);
    while ($row = mysqli_fetch_assoc($fetresult)) {
         $row['Parking'];
         $Address= $row['Address'];
         $Prime_Location= $row['Prime_Location'];
         $Parking= $row['Parking'];
         $forr=$row['forr'];
         $cat=$row['cat'];
         $Status=$row['Status'];
         $o_id=$row['o_id'];
         $price=$row['price'];
         $Avilable=$row['Avilable'];
         $img=$row['img'];
         $img1=$row['img1'];
         $img2=$row['img2'];
         $img3=$row['img3'];
         $img4=$row['img4'];
    }

    if(($_SESSION['id'] == $o_id)  && ($ex == "HQOEYN1193CZQ")){
    }else{
        header('location: details.php?id='.$id.'');
    }

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="Add_home.css?v=<?php echo time(); ?>" />
    <title>Update Flat</title>
    <?php
        echo '<script>';
        echo  'let b = "'.$Address.'";
            console.log("H"+b);
            
        </script>';
    ?>
    <style>
        .orangered{
            color: orangered;
            text-align: center;
        }
    </style>
</head>
<body>
    <form action="update_form.php?id=<?php echo $id; ?>" class="form" method="POST" enctype="multipart/form-data">
        <h1 class="text-center">Updating the details</h1>
        <p class="orangered">Please Re Upload All the Images</p>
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
                <input type="text" name="Prime_Location" id="Prime_Location" value="<?php echo $Prime_Location; ?>"/>
            </div>
            <div class="input-group">
                <label for="Address"><i class="fa-solid fa-map-location-dot"></i> Address</label>
                <textarea name="Address" id="Address" cols="30" rows="10" value="<?php echo $Addtress; ?>" ></textarea>
            </div>
            <div class="">
                <a href="#" class="btn btn-next width-50 ml-auto">Next</a>
            </div>
        </div>
        <div class="form-step">
            <div class="input-group">
                <label for="Parking"><i class="fa-solid fa-car"></i> Parking</label>
                <input type="radio" name="parking" id="parking" value="yes" class="radio" <?php if($Parking == 'yes'){
                    echo 'checked';
                } ?>> Yess
                <input type="radio" name="parking" id="parking" value="no" class="radio" <?php if($Parking == 'no'){
                    echo 'checked';
                } ?>> No
            </div>
            <div class="input-group">
                <label for="forr"><i class="fa-solid fa-user-group"></i> Allow For</label>

                <input type="radio" name="forr" id="forr" value="boys" class="radio" <?php if($forr == 'boys'){
                    echo 'checked';
                } ?>> Boys
                <input type="radio" name="forr" id="forr" value="girls" class="radio" <?php if($forr == 'girls'){
                    echo 'checked';
                } ?>> Girls
                <input type="radio" name="forr" id="forr" value="family" class="radio" <?php if($forr == 'family'){
                    echo 'checked';
                } ?>> Family
                <input type="radio" name="forr" id="forr" value="all" class="radio" <?php if($forr == 'all'){
                    echo 'checked';
                } ?>> For All

            </div>
            <div class="input-group">
                <label for="cat"><i class="fa-solid fa-rug"></i> Category</label>
                <input type="radio" name="cat" id="forr" value="1R" class="radio" <?php if($cat == '1R'){
                    echo 'checked';
                } ?>> 1R
                <input type="radio" name="cat" id="forr" value="1RK" class="radio" <?php if($cat == '1RK'){
                    echo 'checked';
                } ?>> 1RK
                <input type="radio" name="cat" id="forr" value="1BHK" class="radio" <?php if($cat == '1BHK'){
                    echo 'checked';
                } ?>> 1BHK
                <input type="radio" name="cat" id="forr" value="2BHK" class="radio" <?php if($cat == '2BHK'){
                    echo 'checked';
                } ?>> 2BHK
                <input type="radio" name="cat" id="forr" value="3BHK" class="radio" <?php if($cat == '3BHK'){
                    echo 'checked';
                } ?>> 3BHK
            </div>
            <div class="btns-group">
                <a href="#" class="btn btn-prev">Previous</a>
                <a href="#" class="btn btn-next">Next</a>
            </div>
        </div>
        <div class="form-step">
            <div class="input-group">
                <label for="Avilable Now"><i class="fa-regular fa-circle-check"></i> Avilable Now</label>
                <input type="radio" name="Avilable" id="Avilabley" value="yes" class="radio" onchange="showw()" <?php if($Avilable == 'yes'){
                    echo 'checked';
                } ?>>
                Yess
                <input type="radio" name="Avilable" id="Avilable" value="no" class="radio" onchange="showw()" <?php if($Avilable == 'no'){
                    echo 'checked';
                } ?>> No
            </div>
            <div class="input-group" id="hidd">
                <label for="dob"><i class="fa-solid fa-calendar-days"></i> When it will be Avilable</label>
                <input type="date" name="free" id="dob" value="<?php echo $Status; ?>"/>
            </div>
            <div class="input-group">
                <label for="img"><i class="fa-regular fa-image"></i>* Choose the Thumnel Image</label>
                <input type="file" name="img" id="img" value="<?php echo $img; ?>" required />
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
                <input type="number" name="rent" id="rent" value="<?php echo $price; ?>"/>
            </div>
            <div class="input-group">
                <label for="img"><i class="fa-regular fa-image"></i>* Choose Multiple Images</label>
                <input type="file" name="img1" id="img1" value="<?php echo $img1; ?>" required />
                <input type="file" name="img2" id="img2" value="<?php echo $img2; ?>" required />
                <input type="file" name="img3" id="img3" value="<?php echo $img3; ?>" required />
                <input type="file" name="img4" id="img4" value="<?php echo $img4; ?>" required />
            </div>
            <div class="btns-group">
                <a href="#" class="btn btn-prev">Previous</a>
                <input type="submit" value="Submit" class="btn" />
            </div>
        </div>
    </form>

    <script src="Add_home.js" defer></>
    <script src="https://kit.fontawesome.com/b38889aaa4.js" crossorigin="anonymous"></script>

    <script>
        let x = document.getElementById("Address").value=b;
        console.log(x);
    </script>
</body>
</html>