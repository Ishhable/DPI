<?php
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "dpi_system";

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $product_type = $_POST['product_type'];
    $account_number = $_POST['account_number'];
    $birth_date = $_POST['birth_date'];

    $stmt = $conn->prepare("INSERT INTO enroll_records (product_type, account_number, birth_date) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $product_type, $account_number, $birth_date);

    if ($stmt->execute()) {
        $message = "Information saved successfully.";
    } else {
        $message = "Failed to save information.";
    }

    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>BPI Register to Channel</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Poppins', sans-serif;
}

body {
    background: #f3f4f6;
    color: #1f2937;
}

.top-nav {
    width: 100%;
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 18px 38px;
}

.logo {
    font-size: 28px;
    font-weight: 700;
    color: #ef4444;
}

.nav-links a {
    margin-left: 28px;
    text-decoration: none;
    color: #1f3b57;
    font-weight: 600;
    font-size: 14px;
}

.main-wrapper {
    width: 100%;
    display: flex;
    justify-content: center;
    margin-top: 28px;
    padding: 20px;
}

.content {
    width: 100%;
    max-width: 940px;
}

.breadcrumb {
    font-size: 15px;
    color: #4b5563;
    margin-bottom: 35px;
}

.breadcrumb strong {
    color: #1f3b57;
}

.card {
    background: #fff;
    border-radius: 10px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.06);
    overflow: hidden;
    border: 1px solid #e5e7eb;
}

.stepper {
    display: flex;
    justify-content: center;
    align-items: center;
    padding: 18px 20px;
    border-bottom: 1px solid #d1d5db;
    gap: 12px;
    font-size: 14px;
    color: #1f3b57;
}

.step {
    display: flex;
    align-items: center;
    gap: 8px;
}

.circle {
    width: 24px;
    height: 24px;
    border-radius: 50%;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 13px;
    border: 1px solid #bfc7cf;
    color: #7b8794;
    background: #fff;
}

.step.active .circle {
    background: #6b7c8c;
    color: #fff;
    border: none;
}

.line {
    width: 20px;
    height: 1px;
    background: #d1d5db;
}

.form-area {
    padding: 34px 40px 36px;
    max-width: 470px;
}

.form-area h1 {
    font-size: 22px;
    font-weight: 600;
    margin-bottom: 10px;
    color: #12314d;
}

.form-area .subtext {
    font-size: 15px;
    margin-bottom: 22px;
    color: #374151;
}

.form-area h2 {
    font-size: 16px;
    font-weight: 700;
    margin-bottom: 10px;
    color: #0f172a;
}

.field-wrap {
    margin-bottom: 22px;
}

.label-small {
    font-size: 12px;
    color: #6b7280;
    margin-bottom: 4px;
    display: block;
    padding-left: 14px;
}

select,
input[type="text"],
input[type="date"] {
    width: 100%;
    padding: 16px 15px;
    border: none;
    background: #f3f4f6;
    border-radius: 4px;
    font-size: 16px;
    color: #334155;
    outline: none;
}

.helper {
    margin-top: 8px;
    font-size: 13px;
    color: #334155;
}

.login-btn {
    width: 100%;
    max-width: 276px;
    background: #efc1c6;
    color: #fff;
    border: none;
    border-radius: 4px;
    padding: 14px;
    font-size: 16px;
    font-weight: 600;
    cursor: pointer;
    margin-top: 10px;
}

.login-btn:hover {
    opacity: 0.95;
}

.note {
    margin-top: 18px;
    font-size: 12px;
    color: #4b5563;
    line-height: 1.5;
}

.note a {
    color: #0f8b8d;
    text-decoration: underline;
}

.message {
    margin-bottom: 16px;
    color: green;
    font-size: 14px;
}

@media (max-width: 768px) {
    .form-area {
        max-width: 100%;
        padding: 25px 20px 30px;
    }

    .nav-links a {
        margin-left: 14px;
        font-size: 12px;
    }

    .logo {
        font-size: 22px;
    }

    .stepper {
        flex-wrap: wrap;
    }
}
</style>
</head>
<body>

<div class="top-nav">
    <div class="logo">DPI</div>
    <div class="nav-links">
        <a href="html.php">Home</a>
        <a href="#">Contact Us</a>
        <a href="#">Privacy Policy</a>
    </div>
</div>

<div class="main-wrapper">
    <div class="content">

        <div class="breadcrumb">
            Login &nbsp;›&nbsp; <strong>Register to channel</strong>
        </div>

        <div class="card">
            <div class="stepper">
                <div class="step active"><span class="circle">1</span> Enroll</div>
                <div class="line"></div>
                <div class="step"><span class="circle">2</span> Nominate</div>
                <div class="line"></div>
                <div class="step"><span class="circle">3</span> Verify</div>
            </div>

            <div class="form-area">
                <h1>Enroll in BPI app</h1>
                <p class="subtext">We need some information to verify your identity.</p>

                <?php if (!empty($message)): ?>
                    <div class="message"><?php echo htmlspecialchars($message); ?></div>
                <?php endif; ?>

                <form method="POST">
                    <h2>What type of product do you have with us?</h2>

                    <div class="field-wrap">
                        <label class="label-small">Product</label>
                        <select name="product_type" required>
                            <option value="Deposit account">Deposit account</option>
                            <option value="Savings account">Savings account</option>
                            <option value="Checking account">Checking account</option>
                            <option value="Debit card">Debit card</option>
                            <option value="Credit card">Credit card</option>
                            <option value="Loan">Loan</option>
                        </select>
                        <div class="helper">If you have multiple accounts, just select one.</div>
                    </div>

                    <div class="field-wrap">
                        <h2>Your deposit account number</h2>
                        <input type="text" name="account_number" placeholder="Enter deposit account number" required>
                    </div>

                    <div class="field-wrap">
                        <input type="date" name="birth_date" required>
                    </div>

                    <button type="submit" class="login-btn">Continue</button>

                    <div class="note">
                        This site is protected by reCAPTCHA and the Google
                        <a href="#">Privacy Policy</a> and
                        <a href="#">Terms of Service</a> apply.
                    </div>
                </form>
            </div>
        </div>

    </div>
</div>

</body>
</html>