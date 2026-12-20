<?php
session_start();
if (isset($_SESSION['Uid'])) { //Forces us to sign in or be signed in before we can continue on the main page
}else {
    header("Location: signin.php");
    exit;
}

// DATABASE CONNECTION (same one as your signin page)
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

// Available books first (available = 1), unavailable last (available = 0).
// Inside each group the books are in alphabetical order. Only 9 are shown.
$stmt = $pdo->query("
    SELECT Bid, title, image, availablenow
    FROM books
    ORDER BY availablenow DESC, title ASC
    LIMIT 9
");
$books = $stmt->fetchAll(PDO::FETCH_ASSOC);

// split into rows of 3
$rows = array_chunk($books, 3);
?>
<!doctype html>
<html lang="el">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="public/assets/Style.css" rel="stylesheet" type="text/css">
    <title>Δημοτική Βιβλιοθήκη Τρικάλων</title>
</head>
<body>
    <div class="header">
        <div class="navigation">
            <a href="public/index.php">
                <img src="public/assets/LOGO.png" alt="Δημοτική Βιβλιοθήκη Τρικάλων" class="logo">
            </a>
        </div>
        <div class="navigation2">
            <a href="profile.php" class="Userprofile"><img src="public/assets/User.png" style="margin-left: 0.6vw;"></a>
            <a href="logout.php" class="logout-btn">Logout</a>
        </div>
    </div>

    <div class="container1">
        <div class="container4">
            <?php foreach ($rows as $row): ?>
                <div class="rows">
                    <?php foreach ($row as $book): ?>
                        <div class="items <?= $book['availablenow'] ? '' : 'unavailable' ?>">
                            <?php if (!empty($book['image'])): ?>
                                <img src="public/assets/books/<?= htmlspecialchars($book['image']) ?>"
                                     alt="<?= htmlspecialchars($book['title']) ?>" class="book-img">
                            <?php endif; ?>
                            <p class="book-title"><?= htmlspecialchars($book['title']) ?></p>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <footer>
        <div class="footer">
                       <div class="footer-right"> &copy; 2010 - <?php echo date("Y"); ?></div>
            <div class="footer-left"><a href="tel:"> 243102222222</a></div> <!--not puting telephone to avoid issues-->
        </div>
        </div>
    </footer>
</body>
</html>