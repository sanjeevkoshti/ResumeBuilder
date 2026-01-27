<?php
/**
 * Services Page - Professional Resume Builder
 * For authenticated users (Dark Theme)
 */
require_once 'config/database.php';
require_once 'includes/functions.php';

// Check if user is logged in
requireLogin();

$userName = $_SESSION['user_name'] ?? $_SESSION['full_name'] ?? 'User';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About & Services - Resume Builder</title>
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
                <li><a href="#services"><i class="fas fa-concierge-bell"></i> Services</a></li>
                <li><a href="#contact"><i class="fas fa-envelope"></i> Contact</a></li>
                <li><a href="#about"><i class="fas fa-info-circle"></i> About</a></li>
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

    <!-- Hero / About Section -->
    <section class="hero" id="about">
        <div class="hero-content animate-fade-in">
            <h1 class="hero-title">
                Welcome to <span>Resume World</span>
            </h1>
            <p class="hero-subtitle">Focus on what makes you unique and valuable.</p>
            <div style="max-width: 700px; margin: 0 auto; text-align: left; color: var(--text-muted); line-height: 1.8;">
                <p>
                    We developed a secure and efficient User Management System as part of our Resume Builder web application. 
                    This module handles user registration, login and password recovery. Our intuitive input forms with validation 
                    collect user details like name, email, mobile number, and password. We ensure data integrity and security 
                    using server-side validation in PHP and data storage in MySQL.
                </p>
                <p style="margin-top: 1rem;">
                    Our session management tracks user activity and prevents unauthorized access. We enhance the user experience 
                    with real-time feedback and alert messages for successful actions and error handling.
                </p>
            </div>
        </div>
    </section>

    <!-- Services Section -->
    <section class="services-section" id="services">
        <div class="section-header">
            <h2 class="section-title">Our Services</h2>
            <p class="section-subtitle">Professional tools to help you stand out in your career journey</p>
        </div>
        <div class="services-grid">
            <a href="resume_create1.html" class="card" style="text-decoration: none;">
                <span class="card-icon">📄</span>
                <h3 class="card-title">Resume Creation</h3>
                <p class="card-text">Create professional, ATS-friendly resumes with our easy-to-use builder. Choose from multiple templates and customize to match your style.</p>
                <span class="btn btn-primary">Get Started</span>
            </a>
            
            <a href="resume_view1.html" class="card" style="text-decoration: none;">
                <span class="card-icon">📊</span>
                <h3 class="card-title">Resume Analysis</h3>
                <p class="card-text">Get detailed feedback on your resume's effectiveness. Our analysis tool checks for ATS compatibility and suggests improvements.</p>
                <span class="btn btn-primary">Analyze Resume</span>
            </a>
            
            <a href="profile.php" class="card" style="text-decoration: none;">
                <span class="card-icon">🔒</span>
                <h3 class="card-title">Secure Storage</h3>
                <p class="card-text">Store your resumes securely in the cloud. Access your documents from anywhere and never worry about losing your work.</p>
                <span class="btn btn-primary">Learn More</span>
            </a>
        </div>
    </section>

    <!-- Contact Section -->
    <section class="contact-section" id="contact">
        <div class="contact-container">
            <div class="contact-info">
                <h2>Need Help? We're Here</h2>
                <p>Have questions about our resume builder? Need help with your resume? We're here to help you succeed in your career journey.</p>
                
                <div class="contact-details">
                    <div class="contact-item">
                        <a href="mailto:koshtisanjeev6@gmail.com" class="contact-icon">
                            <i class="fas fa-envelope"></i>
                        </a>
                        <div class="contact-text">
                            <strong>Email</strong><br>
                            <a href="mailto:koshtisanjeev6@gmail.com">koshtisanjeev6@gmail.com</a>
                        </div>
                    </div>
                    
                    <div class="contact-item">
                        <span class="contact-icon">
                            <i class="fas fa-phone"></i>
                        </span>
                        <div class="contact-text">
                            <strong>Phone</strong><br>
                            +91 81239 39837
                        </div>
                    </div>
                    
                    <div class="contact-item">
                        <a href="https://www.instagram.com/mr_san_jeeva9890/" target="_blank" class="contact-icon">
                            <i class="fab fa-instagram"></i>
                        </a>
                        <div class="contact-text">
                            <strong>Instagram</strong><br>
                            <a href="https://www.instagram.com/mr_san_jeeva9890/" target="_blank">@mr_san_jeeva9890</a>
                        </div>
                    </div>
                    
                    <div class="contact-item">
                        <a href="https://www.facebook.com/share/19R3qUDtdZ/" target="_blank" class="contact-icon">
                            <i class="fab fa-facebook"></i>
                        </a>
                        <div class="contact-text">
                            <strong>Facebook</strong><br>
                            <a href="https://www.facebook.com/share/19R3qUDtdZ/" target="_blank">Sanju Koshti</a>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="contact-form">
                <h3 style="color: var(--text-white); margin-bottom: 1.5rem;">Send us a Message</h3>
                <form id="contactForm">
                    <div class="form-group">
                        <label class="form-label" for="contactName">Your Name</label>
                        <input type="text" id="contactName" class="form-input" placeholder="Enter your name" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="contactEmail">Email Address</label>
                        <input type="email" id="contactEmail" class="form-input" placeholder="Enter your email" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="contactMessage">Message</label>
                        <textarea id="contactMessage" class="form-input" placeholder="Your message..." style="min-height: 120px;" required></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary" style="width: 100%;">
                        <i class="fas fa-paper-plane"></i> Send Message
                    </button>
                </form>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <p class="footer-text">© 2026 Resume Builder. All rights reserved.</p>
        <div class="footer-links">
            <a href="#about">About</a>
            <a href="#contact">Contact</a>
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

        // Contact Form Handler
        document.getElementById('contactForm').addEventListener('submit', function(e) {
            e.preventDefault();
            alert('Thank you for your message! We will get back to you soon.');
            this.reset();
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