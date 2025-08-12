<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About As</title>
    <link rel="stylesheet" href="https://www.google.com/search?sca_esv=575400399&rlz=1C1UEAD_enIN1070IN1070&sxsrf=AM9HkKkHKAXFPhwTXf0AroZclVIODdRpuA:1697872153903&q=images+related+to+phishing&tbm=isch&source=lnms&sa=X&ved=2ahUKEwjel-3UyoaCAxVSxjgGHWQICrUQ0pQJegQICxAB&biw=1536&bih=746&dpr=1.25">
    <link rel="stylesheet" href="Components/_nav.css?V = <?php echo time(); ?>">
    <link rel="stylesheet" href="Components/_footer.css?V = <?php echo time(); ?>">
    <style>
        *{
    margin: 0px;
    padding: 0px;
    box-sizing: border-box;
    font-family: 'Roboto',sans-serif;
}

body{
    background-color: #efddfc;
}

.heading{
    width: 50%;
    display: flex;
    justify-content: center;
    align-items: center;
    flex-direction: column;
    text-align: center;
    margin: 20px auto;
    transition: 0.5s ease;
}

.heading h1{
    font-size: 50px;
    color: #000;
    margin-top: 60px;
    margin-bottom: 25px;
}
.heading p{
    font-size: 18px;
    color: black;
    padding: 10px 20px;
}
.container{
    width: 90%;
    margin: 0 auto;
    margin-bottom: 10px 20px;
}

.About{
    display: flex;
    justify-content: space-evenly;
    align-items: center;
    flex-wrap: wrap;
}
.img{
    flex: 1;
    margin-right: 40px;
    overflow: hidden;
    display: flex;
    justify-content: center;
}
.img img{
    width: 300px;
    filter: drop-shadow(0px 0px 20px black);
    height: auto;
    display: block;
    transition: 0.5s ease;
}
.img:hover img{
    transform: scale(1.2);
}
.content{
    flex: 1;
    font-family: Georgia ;

}
.content h2{
    font-size: 23px;
    margin-bottom: 18px;
    color: black;
}
.content p{
    font-size: 18px;
    line-height: 1.5;
    color: black;
}
.content .Read-More{
    display: inline-block;
    padding: 10px 20px;
    color: #fff;
    background-color: #4caf50;
    font-size: 19px;
    text-decoration: none;
    border-radius: 15px;
    transition: 0.3s ease;
}
.content .Read-More:hover{
    background-color: #3e8e41;
}

.space{
    padding: 0px 50px;
}

p{
    margin: 10px 0px;
}
    </style>
</head>
<body>

    <?php
    require 'Components/_nav.php';
    ?>

    <div class="heading">
        <h1>About Us</h1>
        <!-- <p> ----- </p> -->
    </div>
    <div class="container">
        <section class="About">
            <div class="img">
                <img src="images/about_us.png" alt="">
            </div>
            <div class="content">
                <h2>All About Homies</h2>
                <p><span class="space"></span>Welcome to our renting house website—a virtual gateway to your next home! Explore a curated selection of rental properties, each accompanied by detailed descriptions, high-quality images, and, in many cases, virtual tours. Our user-friendly platform simplifies the rental process, offering tools for seamless property search, contacting landlords, and even estimating rental costs. Find the perfect place to call home with convenience at your fingertips.
                    </p>
                    <p><span class="space"></span>
                A user visiting the website can see the nearable rooms , PG’s , Hostels , Flats according to the area of they looking.  This is a platform for the both tenant and for the rentee.	
                    This website will try to bring on efficiency and easiness in the searching of the rooms , PG’s , Hostels , Flats in their area .
                    </p>
            </div>
        </section>
    </div>
    <?php
    require 'Components/_footer.php';
    ?>
</body>
</html>