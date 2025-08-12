<?php
error_reporting(0);
session_start();
echo "<div class='nav_bar'>
<div class='left_part'>
    <img src='images/menu.png' alt='' class='menu' id='menu'>
    <label>Homie's</label>
</div>
<div class='right_part'>
    <ul>
        <a href='index.php'><li>Home</li> </a>";
        if(isset($_SESSION["ex"])){
        if ($_SESSION['ex'] == 'HQOEYN1193CZQ'){
            echo "<a href='Add_home.php'><li>Add Flats</li> </a>";
        }
    }
        echo "
        
        <a href='flats.php'><li>Flat's</li> </a>
        <a href='feedback.php'><li>Feedback</li> </a>
        ";
        if (!isset($_SESSION["username"])){
            echo "<a href='LoginEntry.php'><li>Login</li> </a>";
        }else {
            echo "<a href='logout.php'><li>Logout</li> </a>";
        }
        echo "
        <a href='About_us.php'><li>About us</li> </a>
        <a href='chat.php'><li>Chat</li> </a>
    </ul>
</div>
</div>
<div class='left_nav' id='left_nav'>
    <div class='login'>
        <div class='logo'>
            <img src='images/profile.jfif' alt='' class='profile'>
        </div>
        <div class='name'>
            <h4>";
            if(isset($_SESSION["username"])){
                echo $_SESSION['username'];
            }else{
                echo 'Guest123';
            }
            
            echo "</h4>
            <a href='Register.php'><button>Register</button></a>
        </div>
    </div>
    <ul>
        <li><a href='About_us.php'>About Us</a></li>
        "; 
        if(isset($_SESSION["ex"])){ 
        if ($_SESSION['ex'] == 'HQOEYN1193CZQ'){
            echo "<li><a href='Add_home.php'>Add Flats </a></li>";
        }
    }
        echo "
        <li><a href='flats.php'>Flat's</a></li>
        <li><a href='nearcollage.php'>Near College Area </a></li>
        <li><a href='feedback.php'>Feedback</a></li>
        <li><a href='chat.php'>Chat</a></li>
        ";
        
        if(isset($_SESSION["username"])){
            echo "<li><a href='logout.php'>Logout</a></li>";
        }else{
            echo "<li><a href='LoginEntry.php'>Login </a></li>";
        }
        echo "
    </ul>
</div>";

?>

<!-- <a href=''><li>Hostel's</li> </a> -->