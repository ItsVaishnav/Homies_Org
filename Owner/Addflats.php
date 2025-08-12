<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register page</title>
    <link rel="stylesheet" href="../register.css">
</head>

<body>
    <div class="cont">
        <form action="" method="post">
            <h1>Register your Flat to Homie's</h1>
            <div class="item bt_br">
                Prime Location :
                <br>
                <i class="fa-regular fa-user"></i><input type="text" class="input" placeholder="Enter Your Area Name only" name="p_location">
            </div>
            <input type="hidden" value="true" name="flag">
            <div class="item bt_br">
                Address :
                <br>
                <i class="fa-regular fa-user"></i><input type="text" class="input" placeholder="Enter your full address" name="address">
            </div>
            <div class="item bt_br">
                Parking :
                <br>
                <i class="fa-regular fa-user"></i><input type="radio" name="parking" id="" value="Yess">Yess <input type="radio" name="parking" id="" value="No"> NO
            </div>
            <div class="item bt_br">
                This is For :
                <br>
                <input type="radio" name="forr" id="" value="girls">Girls <input type="radio" name="forr" id="" value="Boys"> Boys <input type="radio" name="forr" id="" value="Both">Both Girl & boy <input type="radio" name="forr" id="" value="family"> Family
            </div>
            <div class="item bt_br">
                Type :
                <br>
                <input type="radio" name="type" id="" value="1R">1R <input type="radio" name="type" id="" value="1RK"> 1RK <input type="radio" name="type" id="" value="1BHK">1BHK <input type="radio" name="type" id="" value="2BHK"> 2BHK <input type="radio" name="type" id="" value="3BHK"> 3BHK
            </div>
            <div class="item bt_br">
                Avilable :
                <br>
                <i class="fa-regular fa-user"></i><input type="radio" name="avilable" id="" value="Yess">Yess <input type="radio" name="avilable" id="" value="No"> NO
            </div>
            <div class="item bt_br">
                Free On :
                <br>
                <i class="fa-regular fa-user"></i><input type="date" class="input" name="status">
            </div>
            <div class="item bt_br">
                Rent :
                <br>
                <i class="fa-regular fa-user"></i><input type="number" class="input" placeholder="Enter the rent amount" name="rent">
            </div>
            
            <div class="item center">
                <button class="btnn" type="submit">Add Flat</button>
            </div>
            <p>or</p>
            <br>
            <p>Already Have been added click here to check.<a href="#">Click Me</a></p>

        </form>
    </div>

    <script src="https://kit.fontawesome.com/b38889aaa4.js" crossorigin="anonymous"></script>
    <script>
        function passs() {
            pass = document.getElementById('pass');
            if (pass.type == 'password') {
                pass.type = 'text';
            } else {
                document.getElementById('pass').type = 'password';
            }
        }

        function pas() {
            pass = document.getElementById('re_pass');
            if (pass.type == 'password') {
                pass.type = 'text';
            } else {
                document.getElementById('re_pass').type = 'password';
            }
        }
    </script>
</body>

</html>