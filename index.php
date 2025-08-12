<!DOCTYPE html>
<html lang="en">
<!-- if0_35655693_homies	if0_35655693	BOVwBLMZYPBANz8	sql205.infinityfree.com       

if0_35655693  -->
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@500&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Caveat&display=swap" rel="stylesheet">
    <title>Find a home you'll love</title>
    <link rel="stylesheet" href="index.css?V = <?php echo time(); ?>">
    <link rel="stylesheet" href="Components/_nav.css?V = <?php echo time(); ?>">
    <link rel="stylesheet" href="Components/_footer.css?V = <?php echo time(); ?>">
</head>

<body>
    <?php
        require 'config.php';
        require 'Components/_nav.php';
    ?>

    <div class="main">
        <div class="search_section">
            <form class="search_part" method="POST" action="SearchReasults.php">
                <h1>Find a home you'll <label>love</label></h1>
                <div class="search">
                    <i class="fa-solid fa-location-dot fa-flip"></i>
                    <input type="text" name="location" id="location" placeholder="Your Location" value="">
                    <i class="fa-solid fa-children"></i>
                    <select name="fo" id="fo">
                        <option value="all">For All</option>
                        <option value="boys">Boys</option>
                        <option value="girls">Girls</option>
                        <option value="family">Family</option>
                    </select>
                    <i class="fa-solid fa-indian-rupee-sign"></i>
                    <input type="number" name="budget" placeholder="Budget" id="budget" value="">

                    <!-- Hidden -->
                    <select name="spec" id="" style="display:none;">
                        <option value="">Choose Room</option>
                        <option value="1R">1R</option>
                        <option value="1RK">1RK</option>
                        <option value="1BHK">1BHK</option>
                        <option value="2BHK">2BHK</option>
                        <option value="3BHK">3BHK</option>
                    </select>
                    <button type="submit">Search</button>
                </div>
                <div class="anim">
                    <h1 data-text="Lets_Go_With_Homie's...">Lets_Go_With_Homie's...</h1>
                </div>
            </form>
            <div class="slider_part">
                <div class="slid">
                    <!-- Slideshow container -->
                    <div class="slideshow-container">
                        <!-- Full-width images with number and caption text -->
                        <div class="mySlides fade">
                            <div class="numbertext">1 / 3</div>
                            <img src="images/slide_1.jfif"
                                style="width:100%">
                        </div>

                        <div class="mySlides fade">
                            <div class="numbertext">2 / 3</div>
                            <img src="images/slide_2.jfif"
                                style="width:100%">
                        </div>

                        <div class="mySlides fade">
                            <div class="numbertext">3 / 3</div>
                            <img src="images/slide_3.jfif"
                                style="width:100%">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="cards">
        <h1>Popular Properties</h1>
        <div class="content">
        <?php
            $sql = "SELECT * From `home` LIMIT 4";
            $result = mysqli_query($conn, $sql);
            while ($row = mysqli_fetch_assoc($result)) {
            echo '<a href="details.php?id='.$row['f_id'].'" class="card">
                <div class="item">
                    <img src="'.$row['img'].'"
                        alt="'.$row['img'].'">
                </div>
                <div class="info">
                    <h3><i class="fa-solid fa-house"></i> <label>'.$row['cat'].'</label></h3>
                    <h3><i class="fa-solid fa-children"></i> <label>'.$row['forr'].'</label></h3>
                    <h3><i class="fa-solid fa-check-to-slot"></i> Status : <label>';
                    if($row['Avilable']=='yes'){
                        echo 'Avilable Now';
                    }else{
                        echo ''.$row['Status'].'';
                    }
                    echo '</label></h3>
                    <h4><i class="fa-solid fa-location-dot fa-flip"></i> '.$row['Prime_Location'].'</h4>
                </div>
            </a>';
            }
            ?>
        </div>
    </div>

    <?php
    require 'Components/_footer.php';
    ?>

    <script src="https://kit.fontawesome.com/b38889aaa4.js" crossorigin="anonymous"></script>
    <script src="script.js"></script>

    <!-- Slider Script -->
    <script>
        let slideIndex = 0;
        showSlides();

        function showSlides() {
            let i;
            let slides = document.getElementsByClassName("mySlides");
            for (i = 0; i < slides.length; i++) {
                slides[i].style.display = "none";
            }
            slideIndex++;
            if (slideIndex > slides.length) {
                slideIndex = 1
            }
            slides[slideIndex - 1].style.display = "block";
            setTimeout(showSlides, 3000); // Change image every 3 seconds
        }
    </script>
</body>

</html>