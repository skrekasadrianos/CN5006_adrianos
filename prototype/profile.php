<?php
 session_start();
if (isset($_SESSION['Uid'])) { //Forces us to sign in or be signed in before we can contonue on the main page
} else {
    header("Location: ../signin.php");
    exit;
}

?>
<!doctype html>
<html lang="el">
    
    <link href="public/assets/Style.css" rel="stylesheet" type="text/css">
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    
    <head>
    <title>Δημοτική Βιβλιοθήκη Τρικάλων</title>
    </head>
    <body>
    <div class="header">
        <div class="navigation">
        <a href="public/index.php">
    <img src="public/assets/LOGO.png" alt="Δημοτική Βιβλιοθήκη Τρικάλων" class="logo">
</a></div>
    <div class="navigation2">
    <a href="profile.php" class="Userprofile"><img src="public/assets/User.png" style="margin-left: 0.6vw;"> </a>
     <a href="logout.php" class="logout-btn">Logout</a>
       </p>
</div>
    </div>
    <div class="container1">
        <p> </p>
        <div class="container2">
            This page is currently unavailble due to maintenance
            </div>  
        <div class="container3">
           
        </div>   
        </div>
    </body>
    <footer>
        <div class="footer">
            <p>Δημοτική Βιβλιοθήκη Τρικάλων</p>
        </div>
        </footer>   
</html>