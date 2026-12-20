<?php
 session_start();
if (isset($_SESSION['Uid'])) { //Forces us to sign in or be signed in before we can contonue on the main page
}else {
    header("Location: signin.php");
    exit;
}
$role=NULL; 
    try {
    $pdo = new PDO(
        "mysql:host=localhost;dbname=librarys_database;charset=utf8mb4",
        "root",
        "",
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );
} catch (PDOException $e) {
    die("Database connection failed.");
}
      $row['Uid'] = $_SESSION['Uid'];
      $row['role']=$role;
        if($role=='Member'){
        header("Location:public/index.php");
      }

$stmt = $pdo->prepare("
    SELECT b.Borrowid, b.Bid, b.Uid, u.email, b.start_date, b.end_date
    FROM borrowbook b
    JOIN users u ON u.Uid = b.Uid
    WHERE b.active = 1
    ORDER BY b.end_date ASC
");
$stmt->execute();
$activeBorrows = $stmt->fetchAll(PDO::FETCH_ASSOC);



?>
<!doctype html>
<html lang="el">
    
    <link href="public/assets/Style.css" rel="stylesheet" type="text/css">
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <style>
        @media (min-width:1024px) {
            table{
            border: black solid 3px;
            border-radius: 15px;    
            }
            th{
            border: black solid 3px;
            border-radius: 15px;
            }
            td{
            border: black solid 3px;
            border-radius: 15px;
            }
            tr{
                : black solid 3px;
            border-radius: 15px;
            }
        }
        @media((max-width: 1024px) and (min-width: 600px)){

        }
        @media(max-width: 600px){

}
    </style>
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
        <div class="container4">
            <table>
    <tr>
        <th>Borrowid</th><th>Bid</th><th>Uid</th>
        <th>Email</th><th>Start date</th><th>End date</th>
    </tr>
    <?php foreach ($activeBorrows as $row): ?>
        <tr>
            <td><?= htmlspecialchars($row['Borrowid']) ?></td>
            <td><?= htmlspecialchars($row['Bid']) ?></td>
            <td><?= htmlspecialchars($row['Uid']) ?></td>
            <td><?= htmlspecialchars($row['email']) ?></td>
            <td><?= htmlspecialchars($row['start_date']) ?></td>
            <td><?= htmlspecialchars($row['end_date']) ?></td>
        </tr>
    <?php endforeach; ?>
    <?php if (!$activeBorrows): ?>
        <tr><td colspan="6">Δεν υπάρχουν ενεργοί δανεισμοί.</td></tr>
    <?php endif; ?>
</table>
            </div>
        </div>  
    </body>
    <footer>
        <div class="footer">
           <div class="footer-right"> &copy; 2010 - <?php echo date("Y"); ?></div>
            <div class="footer-left"><a href="tel:"> 243102222222</a></div> <!--not puting telephone to avoid issues-->
        </div>
        </footer>   
</html>