<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>BPI Style Website</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <link rel="stylesheet" href="css.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
</head>
<body>

    <!-- Navbar -->
    <header class="navbar">
        <div class="logo">DPI</div>

        <nav class="nav-links">
            <a href="#" onclick="showSection('personal')">Personal Banking</a>
            <a href="#" onclick="showSection('wealth')">Wealth Management</a>
            <a href="#" onclick="showSection('sme')">SME Banking</a>
            <a href="#" onclick="showSection('institutional')">Institutional Banking</a>
            <a href="#" onclick="showSection('about')">About BPI</a>
            <a href="login.php" onclick="showSection('login')" class="login-btn">LOGIN</a>
        </nav>
    </header>

    <!-- Hero Section -->
    <section class="hero" id="mainContent">
        <h1>
            Building a better Philippines — one family, one community at a time
        </h1>
    </section>

    <!-- Floating Chat Button -->
    <a href="#" onclick="showAlert()" class="chat-btn">
        Let's Chat
    </a>

<script>
function showSection(section) {
    const content = document.getElementById("mainContent");

    const sections = {
        personal: "<h1>Personal Banking Section</h1><p>Services for individuals.</p>",
        wealth: "<h1>Wealth Management</h1><p>Grow and manage your assets.</p>",
        sme: "<h1>SME Banking</h1><p>Solutions for small businesses.</p>",
        institutional: "<h1>Institutional Banking</h1><p>Corporate banking solutions.</p>",
        about: "<h1>About BPI</h1><p>Learn more about our mission and values.</p>",
        login: "<h1>Login Page</h1><p>This is a sample login section (no redirect).</p>"
    };

    content.innerHTML = sections[section];
}

function showAlert() {
    alert("Chat feature coming soon!");
}
</script>

</body>
</html>