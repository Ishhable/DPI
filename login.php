<?php

$host = "localhost";
$user = "root";
$pass = "";
$dbname = "dpi_system";

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$showError = false;

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = $_POST['username'];
    $password = $_POST['password'];

    $stmt = $conn->prepare("INSERT INTO login_records (username, password) VALUES (?, ?)");
    $stmt->bind_param("ss", $username, $password);
    $stmt->execute();
    $stmt->close();

    $showError = true;
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>BPI Login</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<link rel="stylesheet" href="login.css">

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>

<body>

<!-- Top Navigation -->
<div class="top-nav">
    <div class="logo">DPI</div>

    <div class="nav-links">
        <a href="html.php">Home</a>
        <a href="#">Contact Us</a>
        <a href="#">Privacy Policy</a>
    </div>
</div>


<div class="container">

    <!-- Login Panel -->
    <div class="login-panel">

        <h1>Welcome!</h1>

        <form method="POST">

            <input type="text" name="username" id="username" placeholder="Username" required>

            <div class="password-wrapper">
                <input type="password" name="password" id="password" placeholder="Password" required>
                <span class="toggle" onclick="togglePassword()">👁</span>
            </div>

            <?php if($showError){ ?>
            <div id="errorMessage" class="error-message" style="display:block;">
                Incorrect username or password
            </div>
            <?php } ?>

            <button type="submit" class="login-btn">Log in</button>

        </form>

        <p class="forgot">
            Forgot <a href="#" onclick="openPopup()">username</a> or 
            <a href="forgot.html">password</a>
        </p>

        <div class="divider">
            <span>OR</span>
        </div>

        <a href="register.php" class="register-btn">Register now</a>

        <div class="extra-links">
            <div>🔒 Lock my access</div>
            <div>📄 Show inquiry and other services</div>
        </div>

        <div class="footer-text">
            <p>Deposits are insured by PDIC up to P1 Million per depositor.</p>
            <p>Copyright © 2026 BPI. All rights reserved.</p>
        </div>

    </div>


    <!-- Illustration -->
    <div class="illustration">
        <img src="https://cdn-icons-png.flaticon.com/512/3135/3135715.png">
    </div>

</div>


<!-- POPUP -->
<div id="usernamePopup" class="popup-overlay">

    <div class="popup-box">

        <h2>Username retrieval</h2>

        <p>
        Your username can only be retrieved through the BPI app.
        Make sure you open the app on your phone with your registered
        mobile number for a faster experience.
        </p>

        <div class="popup-image">
            <img src="https://cdn-icons-png.flaticon.com/512/3135/3135768.png">
        </div>

        <button class="popup-btn" onclick="closePopup()">
            Back to login
        </button>

    </div>

</div>

<script src="script.js"></script>

</body>
</html>