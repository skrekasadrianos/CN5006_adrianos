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
    
    <link href="assets/Style.css" rel="stylesheet" type="text/css">
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    
    <head>
    <title>Δημοτική Βιβλιοθήκη Τρικάλων</title>
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
      integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="">
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
        integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
    </head>
    <body>
    <div class="header">
        <div class="navigation">
        <a href="index.php">
    <img src="assets/LOGO.png" alt="Δημοτική Βιβλιοθήκη Τρικάλων" class="logo">
</a></div>
    <div class="navigation2">
    <a href="../profile.php" class="Userprofile"><img src="assets/User.png" style="margin-left: 0.6vw;"> </a>
     <a href="../logout.php" class="logout-btn">Logout</a>
       </p>
</div>
    </div>
    <div class="container1">
        <a>
           
        </a>
        <div class="container2">
             <a class="tobooks" href="../books.php"></a>
             <a class="toreserverd" href="../rented.php"></a>
            </div>  
        <div class="container3">
           <div id="map"></div>
           <script>
    const lat = 39.5557;
    const lng = 21.7679;
    const map = L.map('map').setView([lat, lng], 16);
    L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
    }).addTo(map);

    L.marker([lat, lng]).addTo(map)
        .bindPopup('<b>Δημοτική Βιβλιοθήκη Τρικάλων</b><br>Διεύθυνση της βιβλιοθήκης')
        .openPopup();
</script>
        </div>   
        </div>
    </body>
    <footer>
        <div class="footer">
                       <div class="footer-right"> &copy; 2010 - <?php echo date("Y"); ?></div>
            <div class="footer-left"><a href="tel:"> 243102222222</a></div> <!--not puting telephone to avoid issues-->
        </div>
        </div>
        </footer>   
</html>