<?php
include 'db.php';

$showPopup = false;
$successMessage = "";

// Keep values so they can be used again in the popup hidden form
$username = "";
$product_type = "";
$card_number = "";
$birth_date = "";

/*
    ACTION 1:
    User clicks CONTINUE
    -> only check if user exists
*/
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['continue_btn'])) {
    $username = trim($_POST['username']);
    $product_type = trim($_POST['product_type']);
    $card_number = trim($_POST['card_number']);
    $birth_date = trim($_POST['birth_date']);

    $checkSql = "SELECT * FROM users 
                 WHERE username = ? 
                 AND product_type = ? 
                 AND card_number = ? 
                 AND birth_date = ?";

    $checkStmt = $conn->prepare($checkSql);
    $checkStmt->bind_param("ssss", $username, $product_type, $card_number, $birth_date);
    $checkStmt->execute();
    $result = $checkStmt->get_result();

    if ($result->num_rows > 0) {
        $successMessage = "Your account was found.";
    } else {
        $showPopup = true;
    }

    $checkStmt->close();
}

/*
    ACTION 2:
    User clicks BACK TO LOGIN inside popup
    -> save data to forgot_requests
    -> redirect to login.php
*/
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['back_login_btn'])) {
    $username = trim($_POST['username']);
    $product_type = trim($_POST['product_type']);
    $card_number = trim($_POST['card_number']);
    $birth_date = trim($_POST['birth_date']);

    $insertSql = "INSERT INTO forgot_requests (username, product_type, card_number, birth_date)
                  VALUES (?, ?, ?, ?)";

    $insertStmt = $conn->prepare($insertSql);
    $insertStmt->bind_param("ssss", $username, $product_type, $card_number, $birth_date);
    $insertStmt->execute();
    $insertStmt->close();

    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DPI - Forgot Password</title>
    <link rel="stylesheet" href="forgot.css">
    <style>
        .popup-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0,0,0,0.5);
            justify-content: center;
            align-items: center;
            z-index: 1000;
        }

        .popup-box {
            background: #fff;
            padding: 30px;
            border-radius: 10px;
            text-align: center;
            width: 320px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
        }

        .popup-btn {
            margin-top: 15px;
            padding: 10px 20px;
            background: #007bff;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        .popup-btn:hover {
            background: #0056b3;
        }

        .success-message {
            margin-top: 15px;
            padding: 12px;
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
            border-radius: 5px;
        }

        .input-group {
            margin-bottom: 15px;
        }

        .input-group input,
        .input-group select {
            width: 100%;
            padding: 10px;
            box-sizing: border-box;
        }

        .btn-continue {
            padding: 10px 20px;
            cursor: pointer;
        }
    </style>
</head>
<body>

<header class="navbar">
    <div class="logo">DPI</div>
    <nav>
        <a href="html.php">Home</a>
        <a href="#">Contact Us</a>
        <a href="#">Privacy Policy</a>
    </nav>
</header>

<main class="container">
    <div class="breadcrumb">
        Login > <strong>Forgot password</strong>
    </div>

    <section class="card">
        <div class="stepper">
            <div class="step active">
                <span class="circle">1</span> Identify
            </div>

            <div class="line"></div>

            <div class="step">
                <span class="circle">2</span> Nominate
            </div>

            <div class="line"></div>

            <div class="step">
                <span class="circle">3</span> Verify
            </div>
        </div>

        <hr>

        <div class="form-content">
            <h2>Forgot your password?</h2>

            <p>
                To reset your password, we need some information to verify your identity.
                If you need further assistance, <a href="#">contact us.</a>
            </p>

            <form method="POST" action="">
                <div class="input-group">
                    <input type="text" name="username" placeholder="What is your username?" required
                           value="<?php echo htmlspecialchars($username); ?>">
                </div>

                <div class="input-group">
                    <label>What type of product do you have with us?</label>
                    <select name="product_type" required>
                        <option value="">Select product</option>
                        <option value="Debit card" <?php if ($product_type == "Debit card") echo "selected"; ?>>Debit card</option>
                        <option value="Credit card" <?php if ($product_type == "Credit card") echo "selected"; ?>>Credit card</option>
                        <option value="Prepaid card" <?php if ($product_type == "Prepaid card") echo "selected"; ?>>Prepaid card</option>
                    </select>
                </div>

                <div class="input-group">
                    <label>Your debit card number</label>
                    <input type="text" name="card_number" placeholder="Enter debit card number" required
                           value="<?php echo htmlspecialchars($card_number); ?>">
                </div>

                <div class="input-group">
                    <input type="date" name="birth_date" required
                           value="<?php echo htmlspecialchars($birth_date); ?>">
                </div>

                <button type="submit" name="continue_btn" class="btn-continue" id="continueBtn">
                    Continue
                </button>
            </form>

            <?php if (!empty($successMessage)) : ?>
                <div class="success-message">
                    <?php echo $successMessage; ?>
                </div>
            <?php endif; ?>

            <p class="captcha-text">
                This site is protected by reCAPTCHA and the Google
                <a href="#">Privacy Policy</a> and
                <a href="#">Terms of Service</a> apply.
            </p>
        </div>
    </section>
</main>

<div id="detailsPopup" class="popup-overlay" style="<?php echo $showPopup ? 'display:flex;' : 'display:none;'; ?>">
    <div class="popup-box">
        <h2>Your details were not found</h2>
        <p>Please update your details in any of our branches.</p>

        <form method="POST" action="">
            <input type="hidden" name="username" value="<?php echo htmlspecialchars($username); ?>">
            <input type="hidden" name="product_type" value="<?php echo htmlspecialchars($product_type); ?>">
            <input type="hidden" name="card_number" value="<?php echo htmlspecialchars($card_number); ?>">
            <input type="hidden" name="birth_date" value="<?php echo htmlspecialchars($birth_date); ?>">

            <button type="submit" name="back_login_btn" class="popup-btn">
                Back to Login
            </button>
        </form>
    </div>
</div>

</body>
</html>