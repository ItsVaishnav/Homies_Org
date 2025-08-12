<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Details Page</title>
    <link rel="stylesheet" href="index.css?V = <?php echo time(); ?>">
    <link rel="stylesheet" href="Components/_nav.css?V = <?php echo time(); ?>">
    <link rel="stylesheet" href="Components/_footer.css?V = <?php echo time(); ?>">
    <link rel="stylesheet" href="details.css?V = <?php echo time(); ?>">
    <style>
        #contactt {
            visibility: hidden;
        }
    </style>
</head>

<body>
    <?php
    require 'Components/_nav.php';
    require 'config.php';
    error_reporting(0);
    session_start();
    $u_id=$_SESSION['id'];
    $ex=$_SESSION['ex'];
    ?>

    <div class="main_body">

        <?php
        if (isset($_GET['id'])) {
            $id = $_GET['id'];
            $sql = "SELECT * FROM `home` WHERE f_id=$id LIMIT 1";
            $result = mysqli_query($conn, $sql);
            while ($row = mysqli_fetch_assoc($result)) {
                $idd = $row['o_id'];
                $name = "";
                $phone = "";
                $sqll = "SELECT * FROM `owners` WHERE o_id=$idd";
                $resultl = mysqli_query($conn, $sqll);
                while ($roo = mysqli_fetch_assoc($resultl)) {
                    $name = $roo["fname"];
                    $phone = $roo["phone"];
                }
                $Address = $row['Address'];
                $cat = $row['cat'];
                $forr = $row['forr'];
                $Prime_Location = $row['Prime_Location'];
                $rent = $row['price'];
                $Parking = $row['Parking'];
                $img = $row['img'];
                $img1 = $row['img1'];
                $img2 = $row['img2'];
                $img3 = $row['img3'];
                $img4 = $row['img4'];
                $Status = $row['Status'];
                $Avilable = $row['Avilable'];

                if ($Avilable == 'yes') {
                    $Status = "Avilable Now";
                }

                echo '<div class="heading_sec">
                        <h1>' . $Prime_Location . '</h1>
                    </div>
                    <div class="image_sec center">
                        <!-- Container for the image gallery -->
                        <div class="container">
            
                            <!-- Full-width images with number text -->
                            <div class="mySlides">
                                <div class="numbertext">1 / 5</div>
                                <img src="' . $img . '" style="width:100%" class="img_">
                            </div>
            
                            <div class="mySlides">
                                <div class="numbertext">2 / 5</div>
                                <img src="' . $img1 . '" style="width:100%" class="img_">
                            </div>
            
                            <div class="mySlides">
                                <div class="numbertext">3 / 5</div>
                                <img src="' . $img2 . '" style="width:100%" class="img_">
                            </div>
            
                            <div class="mySlides">
                                <div class="numbertext">4 / 5</div>
                                <img src="' . $img3 . '" style="width:100%;" class="img_">
                            </div>
            
                            <div class="mySlides">
                                <div class="numbertext">5 / 5</div>
                                <img src="' . $img4 . '" style="width:100%" class="img_">
                            </div>
            
                            <!-- Next and previous buttons -->
                            <a class="prev" onclick="plusSlides(-1)">&#10094;</a>
                            <a class="next" onclick="plusSlides(1)">&#10095;</a>
            
                            <!-- Image text -->
                            <div class="caption-container">
                                <p id="caption"></p>
                            </div>
            
                            <!-- Thumbnail images -->
                            <div class="row">
                                <div class="column">
                                    <img class="demo cursor" src="' . $img . '" style="width:100%; height:100px;"
                                        onclick="currentSlide(1)" alt="' . $img . '">
                                </div>
                                <div class="column">
                                    <img class="demo cursor" src="' . $img1 . '" style="width:100%; height:100px;"
                                        onclick="currentSlide(2)" alt="' . $img1 . '">
                                </div>
                                <div class="column">
                                    <img class="demo cursor" src="' . $img2 . '" style="width:100%; height:100px;"
                                        onclick="currentSlide(3)" alt="' . $img2 . '">
                                </div>
                                <div class="column">
                                    <img class="demo cursor" src="' . $img3 . '" style="width:100%; height:100px;"
                                        onclick="currentSlide(4)" alt="' . $img3 . '">
                                </div>
                                <div class="column">
                                    <img class="demo cursor" src="' . $img4 . '" style="width:100%; height:100px;"
                                        onclick="currentSlide(5)" alt="' . $img4 . '">
                                </div>
                                
                            </div>
                        </div>
                    </div>
                    <div class="main_data">
                        <div class="center">
                            <div class="details">
                                <h2>' . $Address . '</h2>
                                <div class="details_main">
                                    <div class="upper center">
                                        <span class="parts_">
                                            <i class="fa-solid fa-house"></i> Specification : ' . $cat . '
                                        </span>
                                        <span class="parts_">
                                            <i class="fa-solid fa-children"></i> Allow For : ' . $forr . '
                                        </span>
                                        <span class="parts_">
                                            <i class="fa-solid fa-calendar-days"></i> Status : ' . $Status . '
                                        </span>
                                        <span class="parts_">
                                            <i class="fa-solid fa-car"></i> Parking : ' . $Parking . '
                                        </span>
                                    </div>
                                    <div class="upper center">
                                        <span class="parts_">Rating :
                                            <i class="fa-solid fa-star fa-beat" ></i>
                                            <i class="fa-solid fa-star fa-beat" ></i>
                                            <i class="fa-solid fa-star fa-beat" ></i>
                                            <i class="fa-solid fa-star fa-beat" ></i>
                                            <i class="fa-regular fa-star" ></i>
                                        </span>
                                        <span class="parts_">
                                            <i class="fa fa-hand-o-right"></i> Area : ' . $Prime_Location . '
                                        </span>
                                        <span class="parts_">
                                            Rent : <i class="fa-solid fa-indian-rupee-sign" ></i> ' . $rent . '
                                        </span>
                                        <span class="parts_">
                                        <i class="fa-solid fa-user-tie" ></i> Owner : ' . $name . '
                                        </span>
                                    </div>
                                    <div class="upper center">
                                        <button class="btnn" onclick="contact()"><i class="fa-solid fa-phone" ></i> Contact Owner</button>
                                        <form action="wishlist.php?f_id='.$id.'" method="post">
                                        <button class="btnn" type="sumbit"><i class="fa-regular fa-heart" ></i> Save For Later</button>
                                        </form>';
                                        if($_SESSION['ex']=="HQOEYN1193CZQ"){

                                            echo '<a href="update.php?id='.$id.'">
                                            <button class="btnn orangered" ><i class="fa-regular fa-pen-to-square"></i> Edit </button>
                                            </a>';
                                        }
                                        echo'
                                    </div>
                                    <div class="upper center" >
                                    <span class="parts_" id="contactt"> <i class="fa-solid fa-phone" ></i> Mob No : ' . $phone . ' </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>';
            }
        } else {
            header("Location: SearchReasults.php");
        }
        ?>
    </div>

    <?php
    require 'Components/_footer.php';
    ?>

    <script src="https://kit.fontawesome.com/b38889aaa4.js" crossorigin="anonymous"></script>
    <script src="script.js"></script>
    <script src="details.js"></script>


    <script>
        let x = true;
        function contact() {
            if (x) {
                document.getElementById("contactt").style.visibility = "Visible";
                x = false;
            } else {
                document.getElementById("contactt").style.visibility = "hidden";
                x = true;
            }
        }
    </script>

    <script>

    </script>
</body>

</html>