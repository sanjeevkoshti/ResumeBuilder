<?php
/**
 * Home Page - Professional Resume Builder
 * Main dashboard after login
 */

require_once 'config/database.php';
require_once 'includes/functions.php';

// Check if user is logged in
requireLogin();

// Get user information
$userName = $_SESSION['user_name'] ?? 'User';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Home - Resume Builder</title>
    <link rel="stylesheet" href="assets/css/main-styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
</head>

<body>
    <header>
        <nav>
            <div class="logo">Resume Builder</div>
            <div class="menu-btn" id="menuBtn">
                <i class="fas fa-bars"></i>
            </div>
            <ul class="nav-links">
                <li><a href="home.php">Home</a></li>
                <li><a href="service.php#services">Services</a></li>
                <li><a href="service.php#contact">Contact</a></li>
                <li><a href="service.php">About</a></li>
                <li><a href="profile.php">Profile</a></li>
            </ul>
        </nav>
        <div class="hero">
            <h1>Welcome to <span>Resume World</span></h1>
            <p>Hello, <?php echo htmlspecialchars($userName); ?>! Focus on what makes you unique and valuable.</p>
            <div class="button-container">
                <a href="resume_create1.html" class="btn">Create Resume</a>
                <a href="resume_view1.html" class="btn">View Resume</a>
            </div>
        </div>
    </header>
    <script>
        // Mobile Menu Toggle
        document.getElementById('menuBtn').addEventListener('click', function() {
            document.querySelector('.nav-links').classList.toggle('active');
        });
    </script>
</body>
</html>