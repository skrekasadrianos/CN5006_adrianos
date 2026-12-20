<?php
session_start();

// If already logged in, send the user to the correct page
if (isset($_SESSION['Uid'])) {
    header("Location: public/index.php");
    exit;
}

const LIBRARIAN_CODE = 'LIBR2026';
const MEMBER_CODE    = 'MEMB2026';   // Checks for code for sign up

$message = "";
$success = false;
$form = "";
$register_email = "";
$register_username = "";

// DATABASE CONNECTION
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

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // LOGIN PROCESS STARTS HERE
    if (isset($_POST['login'])) {
        $form = 'login';
        $login_email    = trim($_POST['login_email'] ?? '');
        $login_password = $_POST['login_password'] ?? '';

        if (!empty($login_email) && !empty($login_password)) { // check for email in the database and returns the row of the email
            $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");   
            $stmt->execute([$login_email]);
            $row = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($row && password_verify($login_password, $row['password'])) {  // check typed password against stored hash
                session_regenerate_id(true);
                $_SESSION['Uid'] = $row['Uid'];
                header("Location: public/index.php");
                exit;
            } else {
                $success = false;
                $message = "Μη έγκυρο email ή κωδικός πρόσβασης.";
            }
        } else {
            $success = false;
            $message = "Συμπληρώστε και τα δύο πεδία.";
        }
    }
    // LOGIN PROCESS ENDS HERE 

    //  REGISTER PROCESS STARTS HERE
    if (isset($_POST['register'])) {
        $form = 'register';
        $register_email           = trim($_POST['register_email'] ?? '');
        $register_username        = trim($_POST['register_username'] ?? '');
        $register_password        = $_POST['register_password'] ?? '';
        $register_verify_password = $_POST['register_verify_password'] ?? '';
        $register_role            = $_POST['register_role'] ?? '';
        $register_rolepassword    = $_POST['register_rolepassword'] ?? '';

        if (!filter_var($register_email, FILTER_VALIDATE_EMAIL) || $register_username === "") {
            $message = "Εισάγετε έγκυρο email και όνομα χρήστη.";

        } elseif (!in_array($register_role, ['Member', 'Librarian'], true)) {
            $message = "Επιλέξτε ρόλο.";

        } elseif (strlen($register_password) < 6 || strlen($register_password) > 80) {
            $message = "Ο κωδικός πρόσβασης πρέπει να έχει από 6 έως 80 χαρακτήρες.";

        } elseif ($register_password !== $register_verify_password) {
            $message = "Οι κωδικοί δεν ταιριάζουν.";

        } elseif (!hash_equals(
                    $register_role === 'Librarian' ? LIBRARIAN_CODE : MEMBER_CODE,
                    $register_rolepassword
                  )) {
            $message = "Λάθος κωδικός εγγραφής για τον ρόλο που επιλέξατε.";

        } else {
            $stmt = $pdo->prepare("SELECT COUNT(*) FROM users WHERE email = ?");
            $stmt->execute([$register_email]);
            if ($stmt->fetchColumn() > 0) {
                $message = "Αυτό το email είναι ήδη εγγεγραμμένο.";
            } else {
                    $hash = password_hash($register_password, PASSWORD_DEFAULT);
                    $stmt = $pdo->prepare("INSERT INTO users (username, email, password, role) VALUES (?, ?, ?, ?)");
                    $stmt->execute([$register_username, $register_email, $hash, $register_role]);
                    $message = "Η εγγραφή ολοκληρώθηκε. Μπορείτε να συνδεθείτε.";
                    $success=true;
                    $register_email = "";
                    $register_username = "";
                }
            }
        }
    }
    // REGISTER PROCESS ENDS HERE 
?>
<!doctype html>
<html lang="el">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Δημοτική Βιβλιοθήκη Τρικάλων</title>
    <link href="public/assets/Style.css" rel="stylesheet" type="text/css">
</head>
<body>
    <div class="header">
        <a href="/public/index.php">
    <img src="public/assets/LOGO.png" alt="Δημοτική Βιβλιοθήκη Τρικάλων" class="logo">
</a>
    </div>

    <div class="container1">
        <div class="container2">
            <p class="containertitle">Σύνδεση</p>
            <form method="post">   
                <input type="email" id="login_email" name="login_email" placeholder="Email"><br>
                <input type="password" id="login_password" name="login_password" placeholder="Password"><br>
                <?php if ($message !== "" && $form === 'login'): ?>
    <p class="message error"><?= htmlspecialchars($message) ?></p>
<?php endif; ?>
                <input type="submit" id="login_btn" name="login" value="Σύνδεση" class="button1" disabled>
            </form>
        </div>

        <div class="container3">
            <p class="containertitle">Εγγραφή</p>
            <form method="post" id="register_form">
                <input type="email" name="register_email" placeholder="Email"
                       value="<?= htmlspecialchars($register_email) ?>" required><br>
                <input type="text" name="register_username" placeholder="Username"
                       value="<?= htmlspecialchars($register_username) ?>" maxlength="50" required><br>
                <input type="password" name="register_password" placeholder="Password"
                       minlength="6" maxlength="80" required><br>
                <input type="password" name="register_verify_password" placeholder="Verify password"
                       minlength="6" maxlength="80" required><br>

                <select name="register_role" id="register_role" required>
                    <option value="Member">Member</option>
                    <option value="Librarian">Librarian</option>
                </select><br>

                <input type="password" name="register_rolepassword" id="register_rolepassword"
                       placeholder="Role password" required><br>
<?php if ($message !== "" && $form === 'register'): ?>
    <p class="message <?= $success ? 'success' : 'error' ?>">
        <?= htmlspecialchars($message) ?>
    </p>
<?php endif; ?>
                <input type="submit" id="register_btn" name="register" value="Εγγραφή" class="button2" disabled>
            </form>
        </div>
    </div>

    <div class="footer">
           <div class="footer-right"> &copy; 2010 - <?php echo date("Y"); ?></div>
            <div class="footer-left"><a href="tel:"> 243102222222</a></div> <!--not puting telephone to avoid issues-->
        </div>
    </div>

    <script>
    // LOGIN: button stays disabled until both fields are filled
    const email = document.getElementById('login_email');
    const pass  = document.getElementById('login_password');
    const btn   = document.getElementById('login_btn');

    function check() {
        btn.disabled = !(email.value.trim() !== '' && pass.value !== '');
    }
    email.addEventListener('input', check);
    pass.addEventListener('input', check);

    // REGISTER: button stays disabled until every box is filled
    const regFields = document.querySelectorAll(
        '#register_form input:not([type="submit"]), #register_form select'
    );
    const regBtn = document.getElementById('register_btn');

    function checkRegister() {
        regBtn.disabled = ![...regFields].every(f => f.value.trim() !== '');
    }
    regFields.forEach(f => {
        f.addEventListener('input', checkRegister);
        f.addEventListener('change', checkRegister);
    });
    </script>
</body>
</html>
