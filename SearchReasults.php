<!-- SELECT * FROM `home` WHERE Prime_Location='Kodoli' AND price<=6000 AND forr='girls'; -->
<?php
require 'config.php';
$count = 0;
?>

<?php
if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $area = $_POST["location"];
    $spec = $_POST["spec"];
    $fo = $_POST["fo"];
    $budget = $_POST["budget"];

    if ($area != "" && $budget != "") {
        $sql = "SELECT * FROM `home` WHERE (Prime_Location='$area' AND forr='$fo') AND (cat='$spec' OR price<=$budget)";
        $result = mysqli_query($conn, $sql);
        $count = mysqli_num_rows($result);
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title></title>
    <link rel="stylesheet" href="index.css?V = <?php echo time(); ?>">
    <link rel="stylesheet" href="SearchResults.css?V = <?php echo time(); ?>">
    <link rel="stylesheet" href="Components/_nav.css?V = <?php echo time(); ?>">
    <link rel="stylesheet" href="Components/_footer.css?V = <?php echo time(); ?>">
    <style>
        .left {
            text-align: center;
        }
    </style>
</head>

<body>
    <?php
    require 'Components/_nav.php';
    ?>
    <form action="SearchReasults.php" method="post">
        <div class="main">
            <div class="search">
                <div>
                    <i class="fa-solid fa-location-dot fa-flip"></i>
                    <input type="text" name="location" id="location" placeholder="Choose Area">
                </div>
                <div>
                    <i class="fa-solid fa-house"></i>
                    <select name="spec" id="">
                        <option value="1RK">1RK</option>
                        <option value="1R">1R</option>
                        <option value="1BHK">1BHK</option>
                        <option value="2BHK">2BHK</option>
                        <option value="3BHK">3BHK</option>
                    </select>
                </div>
                <div>
                    <i class="fa-solid fa-indian-rupee-sign"></i>
                    <input type="number" name="budget" placeholder="Max Budget" id="budget">
                </div>
                <div>
                    <i class="fa-solid fa-children"></i>
                    <select name="fo" id="fo">
                        <option value="all">Both</option>
                        <option value="boys">Boys</option>
                        <option value="girls">Girls</option>
                        <option value="family">Family</option>
                    </select>
                </div>
                <button type="submit">Apply Filter</button>
            </div>
        </div>
    </form>
    <div class="searcharea">
        <div class="search_head">
            <h1>
                <?php

                echo $count; ?> Result's Found || Flates In Satara
            </h1>
        </div>

        <div class="search_body">
            <?php
            if ($_SERVER['REQUEST_METHOD'] == "POST") {
                $area = $_POST["location"];
                $spec = $_POST["spec"];
                $fo = $_POST["fo"];
                $budget = $_POST["budget"];

                if (($area != "") && ($budget != "")) {
                    $sql = "SELECT * FROM `home` WHERE (Prime_Location='$area' AND forr='$fo') AND (cat='$spec' OR price<=$budget)";
                    $result = mysqli_query($conn, $sql);
                    while ($row = mysqli_fetch_assoc($result)) {
                        $idd = $row['o_id'];
                        $name = "";
                        $sqll = "SELECT * FROM `owners` WHERE o_id=$idd";
                        $resultl = mysqli_query($conn, $sqll);
                        while ($roo = mysqli_fetch_assoc($resultl)) {
                            $name = $roo["fname"];
                        }
                        $Address = $row['Address'];
                        $cat = $row['cat'];
                        $forr = $row['forr'];
                        $forr = $row['forr'];
                        $Prime_Location = $row['Prime_Location'];
                        $price = $row['price'];
                        $Parking = $row['Parking'];
                        $img = $row['img'];
                        $f_id = $row['f_id'];
                        if ($count != 0){
                            echo '<a href="details.php?id=' . $f_id . '" class="pro_a">
                            <div class="pro">
                                <div class="pro_img">
                                    <img src="' . $img . '" alt=""
                                        class="pro_img_img">
                                    <h4>Owner : ' . $name . '</h4>
                                </div>
                                    <div class="pro_cont">
                                        <h3>' . $Address . '</h3>
                                        <div class="pro_cont_sec">
                                            <div class="pro_cont_sec_div">
                                                <span class="pro_cont_sub"><i class="fa-solid fa-house"></i> ' . $cat . ' </span>
                                                <span class="pro_cont_sub"><i class="fa-solid fa-children"></i> ' . $forr . '</span>
                                                        <span class="pro_cont_sub"><i class="fa-solid fa-calendar-days"></i> ';
                            if ($Parking == "yes") {
                                echo "Avilable";
                            } else {
                                echo "Not Avilable";
                            }
                            echo '</span>
                                    <span class="pro_cont_sub"><i class="fa-solid fa-car"></i> Avilable </span>
                                </div>
                                    <div class="pro_cont_sec_div">
                                        <span class="pro_cont_sub"><i class="fa fa-hand-o-right"></i> Area : ' . $Prime_Location . ' </span>
                                    </div>
                                </div>
                                            </div>
                                            <div class="pro_detail">
                                                <h1>Rent</h1>
                                                <h1>' . $price . '</h1>
                                                <button class="pro_cont_btn">Owners Contact</button>
                                                <br>
                                                <button class="pro_cont_btn">Save For Later</button>
                                            </div>
                                        </div>
                                    </a>';
                        } else {
                            echo '<div class="no">
                            <div class="imgno">
                                <img src="images/no.png" alt="">
                            </div>
                            <div class="conno">
                                <h1>Oops No Search Results Found </h1>
                                <h2>Please try again with different filters...</h2>
                                <h3>Make sure you have been selected proper Location and the proper budget also with room searching for like(Family , Boys , Girls , For Both).</h3>
                            </div>
                        </div>';
                        }
                    }
                }
            }
            ?>

            <!-- <div class="no">
                <div class="imgno">
                    <img src="images/no.png" alt="">
                </div>
                <div class="conno">
                    <h1>Oops No Search Results Found </h1>
                    <h2>Please try again with different filters...</h2>
                    <h3>Make sure you have been selected proper Location and the proper budget also with room searching
                        for like(Family , Boys , Girls , For Both).</h3>
                </div>
            </div> -->
        </div>
    </div>

    <?php
    require 'Components/_footer.php';
    ?>


    <script src="https://kit.fontawesome.com/b38889aaa4.js" crossorigin="anonymous"></>
    <script src="script.js"></script>
</body>

</html>