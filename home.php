<?php
/**
 * Home Page - Professional Resume Builder
 * Main dashboard after login (Dark Theme)
 */

require_once 'config/database.php';
require_once 'includes/functions.php';

// Check if user is logged in
requireLogin();

// Get user information
$userName = $_SESSION['user_name'] ?? $_SESSION['full_name'] ?? 'User';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home - Resume Builder</title>
    <link rel="stylesheet" href="assets/css/dark-theme.css?v=1.5">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar">
        <div class="navbar-container">
            <a href="home.php" class="navbar-logo">
                <i class="fas fa-file-alt"></i> Resume Builder
            </a>
            <ul class="navbar-menu" id="navMenu">
                <li class="menu-close-container">
                    <button class="menu-close" onclick="toggleMenu(false)" aria-label="Close menu">
                        <i class="fas fa-times"></i>
                    </button>
                </li>
                <li><a href="home.php"><i class="fas fa-home"></i> Home</a></li>
                <li><a href="service.php#services"><i class="fas fa-concierge-bell"></i> Services</a></li>
                <li><a href="service.php#contact"><i class="fas fa-envelope"></i> Contact</a></li>
                <li><a href="service.php"><i class="fas fa-info-circle"></i> About</a></li>
            </ul>
            <a href="profile.php" class="navbar-cta"><i class="fas fa-user"></i> Profile</a>
            <div class="navbar-actions">
                <button class="menu-toggle" id="menuToggle" aria-label="Toggle menu">
                    <i class="fas fa-bars"></i>
                </button>
            </div>
        </div>
    </nav>
    <div class="menu-backdrop" id="menuBackdrop" onclick="toggleMenu(false)"></div>

    <!-- Hero Section -->
    <section class="hero">
        <div class="hero-content animate-fade-in">
            <h1 class="hero-title">
                Welcome to <span>Resume World</span>
            </h1>
            <p class="hero-subtitle">
                Hello, <strong><?php echo htmlspecialchars($userName); ?></strong>! 
                Focus on what makes you unique and valuable. Create and manage your professional resumes.
            </p>
            <div class="hero-buttons">
                <a href="resume_create1.html" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Create Resume
                </a>
                <a href="resume_view1.html" class="btn btn-secondary">
                    <i class="fas fa-eye"></i> View Resume
                </a>
            </div>
        </div>
    </section>

    <!-- Quick Actions -->
    <section class="services-section">
        <div class="section-header">
            <h2 class="section-title">Quick Actions</h2>
            <p class="section-subtitle">Everything you need to build your perfect resume</p>
        </div>
        <div class="services-grid">
            <a href="resume_create1.html" class="card" style="text-decoration: none;">
                <span class="card-icon">✍️</span>
                <h3 class="card-title">Create New Resume</h3>
                <p class="card-text">Start building a new professional resume from scratch with our guided form.</p>
            </a>
            <a href="resume_view1.html" class="card" style="text-decoration: none;">
                <span class="card-icon">📋</span>
                <h3 class="card-title">View & Download</h3>
                <p class="card-text">Preview your resume with different templates and download as PDF.</p>
            </a>
            <a href="profile.php" class="card" style="text-decoration: none;">
                <span class="card-icon">👤</span>
                <h3 class="card-title">My Profile</h3>
                <p class="card-text">View and manage your account information and preferences.</p>
            </a>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <p class="footer-text">© 2026 Resume Builder. All rights reserved.</p>
        <div class="footer-links">
            <a href="service.php">About</a>
            <a href="service.php#contact">Contact</a>
            <a href="logout.php">Logout</a>
        </div>
    </footer>

    <style>
        /* Mobile Menu Styles */
        .menu-backdrop {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(15, 23, 42, 0.5);
            backdrop-filter: blur(10px);
            z-index: 998;
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s ease;
        }

        .menu-backdrop.active {
            opacity: 1;
            visibility: visible;
        }

        @media (max-width: 768px) {
            .navbar-menu {
                z-index: 999;
            }
        }
    </style>

    <script>
        // Mobile Menu Functions
        function toggleMenu(show) {
            const navMenu = document.getElementById('navMenu');
            const backdrop = document.getElementById('menuBackdrop');
            const toggleIcon = document.querySelector('#menuToggle i');
            
            if (show === undefined) show = !navMenu.classList.contains('active');

            if (show) {
                navMenu.classList.add('active');
                backdrop.classList.add('active');
                toggleIcon.classList.replace('fa-bars', 'fa-times');
                document.body.style.overflow = 'hidden';
            } else {
                navMenu.classList.remove('active');
                backdrop.classList.remove('active');
                toggleIcon.classList.replace('fa-times', 'fa-bars');
                document.body.style.overflow = '';
            }
        }

        document.getElementById('menuToggle').addEventListener('click', () => toggleMenu());

        // Close menu when clicking a link
        document.querySelectorAll('.navbar-menu a').forEach(link => {
            link.addEventListener('click', () => toggleMenu(false));
        });
    </script>
    <!-- Chatbot -->
    <div class="chatbot-container">
        <button class="chatbot-toggle" id="chatbotToggle">
            <i class="fas fa-robot"></i>
        </button>
        <div class="chatbot-window" id="chatbotWindow">
            <div class="chatbot-header">
                <h3><i class="fas fa-robot"></i> Resume AI</h3>
                <button class="chatbot-close" id="chatbotClose"><i class="fas fa-times"></i></button>
            </div>
            <div class="chatbot-messages" id="chatbotMessages">
                <div class="message bot">Hello! I'm your Resume AI assistant. How can I help you today?</div>
            </div>
            <div class="chatbot-input-area">
                <input type="text" class="chatbot-input" id="chatbotInput" placeholder="Type a message...">
                <button class="chatbot-send" id="chatbotSend"><i class="fas fa-paper-plane"></i></button>
            </div>
        </div>
    </div>
    <script src="assets/js/resume-ai.js?v=1.5"></script>
</body>

</html>