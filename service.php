<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>SK web</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            line-height: 1.6;
            background: linear-gradient(to right, #e0f7fa, #fff);
            color: #333;
        }

        header {
            background: linear-gradient(135deg, #4dd0e1, #0097a7);
            height: 100vh;
            color: white;
            position: relative;
        }

        nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 2rem 5%;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            background: rgba(77, 208, 225, 0.95);
            backdrop-filter: blur(10px);
            z-index: 1000;
            transition: all 0.3s ease;
        }

        .menu-toggle {
            display: none;
            cursor: pointer;
            font-size: 1.5rem;
            color: white;
            order: 2;
        }

        .logo {
            font-size: 1.8rem;
            font-weight: 600;
            letter-spacing: 1px;
            margin-bottom: 0.5rem;
        }

        .nav-links {
            list-style: none;
            display: flex;
            gap: 2rem;
            align-items: center;
        }

        .nav-links li a {
            text-decoration: none;
            color: white;
            font-weight: 500;
            transition: color 0.3s ease;
            white-space: nowrap;
        }

        .nav-links li a:hover {
            color: #ffeb3b;
        }

        .hero {
            text-align: center;
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -35%);
            max-width: 90%;
        }

        .hero h1 {
            font-size: 3.5rem;
            margin-bottom: 1rem;
        }

        .hero h1 span {
            color: #ffeb3b;
        }

        .hero p {
            font-size: 1.2rem;
            margin-bottom: 2rem;
        }

        .btn {
            cursor: pointer;
            padding: 0.8rem 2rem;
            background-color: #ffeb3b;
            color: #000;
            font-size: 1rem;
            text-decoration: none;
            font-weight: bold;
            border: none;
            width: 13rem;
            height: 3.1rem;
            border-radius: 30px;
            transition: background-color 0.3s ease;
            margin: 0 30px;
        }

        .btn:hover {
            background-color: #fbc02d;
        }
        
        .services {
            padding: 5rem 5%;
            background: linear-gradient(135deg, #f5f5f5, #e8f5e8);
        }

        .section-title {
            text-align: center;
            font-size: 2.5rem;
            margin-bottom: 3rem;
            color: #0097a7;
            position: relative;
        }

        .section-title::after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
            width: 80px;
            height: 3px;
            background: linear-gradient(135deg, #4dd0e1, #0097a7);
        }

        .services-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
            max-width: 1200px;
            margin: 0 auto;
        }

        .service-card {
            background: white;
            padding: 2rem;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            text-align: center;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .service-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(135deg, #4dd0e1, #0097a7);
        }

        .service-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
        }

        .service-icon {
            font-size: 3rem;
            margin-bottom: 1rem;
            color: #4dd0e1;
        }

        .service-card h3 {
            font-size: 1.5rem;
            margin-bottom: 1rem;
            color: #0097a7;
        }

        .service-card p {
            color: #666;
            margin-bottom: 1.5rem;
        }

        .service-btn {
            background: linear-gradient(135deg, #4dd0e1, #0097a7);
            color: white;
            padding: 0.8rem 1.5rem;
            border: none;
            border-radius: 25px;
            cursor: pointer;
            font-size: 1.2rem;
            font-weight: 600;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
        }
        
        .service-btn:hover {
            transform: scale(1.05);
            box-shadow: 0 5px 15px rgba(77, 208, 225, 0.3);
        }

        .contact {
            padding: 5rem 5%;
            background: linear-gradient(135deg, #0097a7, #4dd0e1);
            color: white;
        }

        .contact-container {
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 3rem;
            align-items: center;
        }

        .contact-info h2 {
            font-size: 2.5rem;
            margin-bottom: 1rem;
            color: #ffeb3b;
        }

        .contact-info p {
            font-size: 1.1rem;
            margin-bottom: 2rem;
            opacity: 0.9;
        }

        .contact-details {
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }

        .contact-item {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .contact-icon {
            font-size: 1.5rem;
            color: #ffeb3b;
        }

        .contact-form {
            background: rgba(255, 255, 255, 0.1);
            padding: 2rem;
            border-radius: 15px;
            backdrop-filter: blur(10px);
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            color: #ffeb3b;
            font-weight: 600;
        }

        .form-group input,
        .form-group textarea {
            width: 100%;
            padding: 0.8rem;
            border: none;
            border-radius: 8px;
            background: rgba(255, 255, 255, 0.9);
            color: #333;
            font-family: 'Poppins', sans-serif;
        }

        .form-group textarea {
            height: 120px;
            resize: vertical;
        }

        .submit-btn {
            background: #ffeb3b;
            color: #000;
            padding: 0.8rem 2rem;
            border: none;
            border-radius: 25px;
            cursor: pointer;
            font-weight: 600;
            font-size: 1rem;
            transition: all 0.3s ease;
            width: 100%;
        }

        .submit-btn:hover {
            background: #fbc02d;
            transform: translateY(-2px);
        }

        .footer {
            background: #333;
            color: white;
            text-align: center;
            padding: 2rem 5%;
        }

        .footer p {
            opacity: 0.8;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        html {
            scroll-behavior: smooth;
        }

        .social-link {
            color: #e0e0e0;
            font-size: 1.5rem;
            transition: color 0.3s ease;
            text-decoration: none;
            padding: 0.5rem;
            border-radius: 50%;
            background: #2a2a2a;
            width: 50px;
            height: 50px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .social-link:hover {
            color: #ff6b6b;
            background: #333;
        }
        
        .ssl {
            text-decoration: none;
            color: white;
            font-size: 1.1rem;
        }

        /* Responsive Design - Same as Profile Page */
        @media (max-width: 1024px) {
            .hero {
                max-width: 95%;
            }
            
            .hero h1 {
                font-size: 3rem;
            }
            
            .hero p {
                font-size: 1.1rem;
            }
            
            .services {
                padding: 4rem 3%;
            }
            
            .contact {
                padding: 4rem 3%;
            }
        }

        @media (max-width: 768px) {
            .nav-links {
                display: none;
                flex-direction: column;
                position: absolute;
                top: 100%;
                left: 0;
                width: 100%;
                background: rgba(77, 208, 225, 0.98);
                padding: 1rem 0;
                gap: 0;
                box-shadow: 0 10px 15px rgba(0,0,0,0.1);
                order: 3;
            }

            .nav-links.active {
                display: flex;
            }

            .nav-links li {
                width: 100%;
                text-align: center;
            }

            .nav-links li a {
                display: block;
                padding: 1rem;
                width: 100%;
                border-radius: 0;
            }

            .menu-toggle {
                display: block;
            }

            .logo {
                font-size: 1.5rem;
                order: 1;
            }

            .hero {
                margin-top: 6rem;
                top: 50%;
                left: 50%;
                transform: translate(-50%, -50%);
                max-width: 90%;
            }

            .hero h1 {
                font-size: 2.5rem;
                margin-bottom: 0.8rem;
            }

            .hero p {
                font-size: 0.9rem;
                margin-bottom: 1.5rem;
            }

            .btn {
                width: 10rem;
                margin: 0.5rem;
                height: 2.8rem;
                font-size: 0.9rem;
            }

            .services {
                padding: 3rem 2%;
            }

            .services-grid {
                grid-template-columns: 1fr;
                gap: 1.5rem;
            }

            .service-card {
                padding: 1.5rem;
            }

            .contact {
                padding: 3rem 2%;
            }

            .contact-container {
                grid-template-columns: 1fr;
                gap: 2rem;
            }

            .section-title {
                font-size: 2rem;
            }

            .contact-info h2 {
                font-size: 2rem;
            }

            .contact-form {
                padding: 1.5rem;
            }
        }

        @media (max-width: 640px) {
            nav {
                padding: 0.8rem 3%;
            }

            .hero {
                margin-top: 8rem;
            }

            .hero h1 {
                font-size: 2rem;
            }

            .hero p {
                font-size: 0.85rem;
                margin-bottom: 1rem;
            }

            .btn {
                width: 9rem;
                height: 2.5rem;
                font-size: 0.85rem;
                margin: 0.3rem;
            }

            .services {
                padding: 2.5rem 1.5%;
            }

            .service-card {
                padding: 1.2rem;
                border-radius: 12px;
            }

            .service-icon {
                font-size: 2.5rem;
            }

            .service-card h3 {
                font-size: 1.3rem;
            }

            .service-btn {
                font-size: 1rem;
                padding: 0.7rem 1.2rem;
            }

            .contact {
                padding: 2.5rem 1.5%;
            }

            .contact-form {
                padding: 1.2rem;
            }

            .form-group input,
            .form-group textarea {
                padding: 0.7rem;
                font-size: 0.9rem;
            }

            .submit-btn {
                padding: 0.7rem 1.5rem;
                font-size: 0.9rem;
            }

            .section-title {
                font-size: 1.8rem;
                margin-bottom: 2rem;
            }
        }

        @media (max-width: 480px) {
            .logo {
                font-size: 1.3rem;
            }

            .hero {
                margin-top: 9rem;
            }

            .hero h1 {
                font-size: 1.8rem;
            }

            .hero p {
                font-size: 0.8rem;
                margin-bottom: 0.8rem;
            }

            .btn {
                width: 8rem;
                height: 2.3rem;
                font-size: 0.8rem;
            }

            .services {
                padding: 2rem 1%;
            }

            .service-card {
                padding: 1rem;
                border-radius: 10px;
            }

            .service-icon {
                font-size: 2rem;
            }

            .service-card h3 {
                font-size: 1.2rem;
            }

            .service-card p {
                font-size: 0.9rem;
            }

            .service-btn {
                font-size: 0.9rem;
                padding: 0.6rem 1rem;
            }

            .contact {
                padding: 2rem 1%;
            }

            .contact-info h2 {
                font-size: 1.8rem;
            }

            .contact-info p {
                font-size: 1rem;
            }

            .contact-item {
                gap: 0.8rem;
            }

            .social-link {
                width: 40px;
                height: 40px;
                font-size: 1.2rem;
            }

            .section-title {
                font-size: 1.6rem;
            }
        }

        @media (max-width: 360px) {
            .logo {
                font-size: 1.1rem;
            }

            .hero {
                margin-top: 10rem;
            }

            .hero h1 {
                font-size: 1.5rem;
            }

            .hero p {
                font-size: 0.75rem;
            }

            .btn {
                width: 7rem;
                height: 2rem;
                font-size: 0.75rem;
            }

            .section-title {
                font-size: 1.4rem;
            }

            .service-card h3 {
                font-size: 1.1rem;
            }

            .contact-info h2 {
                font-size: 1.6rem;
            }
        }

        /* Landscape orientation on mobile */
        @media (max-height: 600px) and (orientation: landscape) {
            nav {
                padding: 0.5rem 3%;
            }

            .hero {
                margin-top: 4rem;
                top: 50%;
                transform: translate(-50%, -50%);
            }

            .hero h1 {
                font-size: 2rem;
                margin-bottom: 0.5rem;
            }

            .hero p {
                font-size: 0.9rem;
                margin-bottom: 1rem;
            }

            .services {
                padding: 2rem 2%;
            }

            .contact {
                padding: 2rem 2%;
            }
        }
    </style>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
</head>

<body>
    <header>
        <nav>
            <div class="logo">Resume Builder</div>
            <div class="menu-toggle" id="mobile-menu">
                <i class="fas fa-bars"></i>
            </div>
            <ul class="nav-links">
                <li><a href="home.php">Home</a></li>
                <li><a href="service.php#services">Services</a></li>
                <li><a href="#contact">Contact</a></li>
                <li><a href="service.php">About</a></li>
                <li><a href="profile.php">Profile</a></li>
            </ul>
        </nav>
        <script>
            // Mobile Menu Toggle
            document.getElementById('mobile-menu').addEventListener('click', function() {
                document.querySelector('.nav-links').classList.toggle('active');
            });
        </script>
        <div class="hero">
            <form id="myform" action="home1.php" method="post">
                <h1>Welcome to <span>Resume World</span></h1>
                <p>Focus on what makes you unique and valuable.</p>
                <p>Developed a secure and efficient User Management System as part of a Resume Builder web application. This module handles user registration, login and password recovery. Designed intuitive input forms with validation for collecting user details like name, email, mobile number, and password. Ensured data integrity and security using server-side validation in PHP and data storage in MySQL. Implemented session management to track user activity and prevent unauthorized access. Enhanced the user experience with real-time feedback and alert messages for successful actions and error handling.</p>
            </form>
        </div>
    </header>
    
    <section class="services" id="services">
        <h2 class="section-title">Our Services</h2>
        <div class="services-grid">
            <div class="service-card">
                <div class="service-icon">📄</div>
                <h3>Resume Creation</h3>
                <p>Create professional, ATS-friendly resumes with our easy-to-use builder. Choose from multiple templates and customize to match your style.</p>
                <a href="service.php" class="service-btn">Get Started</a>
            </div>
            
            <div class="service-card">
                <div class="service-icon">📊</div>
                <h3>Resume Analysis</h3>
                <p>Get detailed feedback on your resume's effectiveness. Our analysis tool checks for ATS compatibility and suggests improvements.</p>
                <a href="service.php" class="service-btn">Analyze Resume</a>
            </div>
            
            <div class="service-card">
                <div class="service-icon">🔒</div>
                <h3>Secure Storage</h3>
                <p>Store your resumes securely in the cloud. Access your documents from anywhere and never worry about losing your work.</p>
                <a href="service.php" class="service-btn sbs">Learn More</a>
            </div>
        </div>
    </section>
    
    <section class="contact" id="contact">
        <div class="contact-container">
            <div class="contact-info">
                <h2>Need Help? We're Here</h2>
                <p>Have questions about our resume builder? Need help with your resume? We're here to help you succeed in your career journey.</p>
                
                <div class="contact-details">
                    <div class="contact-item">
                        <div class="contact-icon"><a href="mailto:sanjukoshti734@gmail.com" class="social-link" target="_blank"><i class="fa-solid fa-envelope"></i></a></div>
                        <div>
                            <strong>Email:</strong><br>
                            <a href="mailto:sanjukoshti734@gmail.com" class="ssl" target="_blank">koshtisanjeev6@gmail.com</a>
                        </div>
                    </div>
                    
                    <div class="contact-item">
                        <div class="contact-icon"><span class="social-link"><i class="fa-solid fa-mobile-screen"></i></span></div>
                        <div>
                            <strong>Phone:</strong><br>
                            +91 81239 39837
                        </div>
                    </div>
                    
                    <div class="contact-item">
                        <div class="contact-icon"><a href="https://www.instagram.com/mr_san_jeeva9890/" class="social-link" target="_blank"><i class="fa-brands fa-instagram"></i></a></div>
                        <div>
                            <strong>Instagram</strong><br>
                            <a href="https://www.instagram.com/mr_san_jeeva9890/" class="ssl" target="_blank">@mr_san_jeeva9890</a>
                        </div>
                    </div>
                    
                    <div class="contact-item">
                        <div class="contact-icon"><a href="https://www.facebook.com/share/19R3qUDtdZ/" class="social-link" target="_blank"><i class="fa-brands fa-facebook"></i></a></div>
                        <div>
                            <strong>Facebook</strong><br>
                            <a href="https://www.facebook.com/share/19R3qUDtdZ/" class="ssl" target="_blank">Sanju Koshti</a>
                        </div>
                    </div>

                    <div class="contact-item">
                        <div class="contact-icon"><a href="linkedin.com/in/sanjeev-koshti-0bb53b356" class="social-link" target="_blank"><i class="fa-brands fa-linkedin-in"></i></a></div>
                        <div>
                            <strong>Linked in</strong><br>
                            <a href="linkedin.com/in/sanjeev-koshti-0bb53b356" class="ssl" target="_blank">sanjeev koshti</a>
                        </div>
                    </div>
                    
                    <div class="contact-item">
                        <div class="contact-icon"><a href="https://github.com/Sanjukoshti" class="social-link" target="_blank"><i class="fa-brands fa-github"></i></a></div>
                        <div>
                            <strong>Github</strong><br>
                            <a href="https://github.com/Sanjukoshti" class="ssl" target="_blank">Sanjeev koshti</a>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="contact-form">
                <form action="contact.php" method="post">
                    <div class="form-group">
                        <label for="name">Full Name</label>
                        <input type="text" id="name" name="name" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="email">Email Address</label>
                        <input type="email" id="email" name="email" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="subject">Subject</label>
                        <input type="text" id="subject" name="subject" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="message">Message</label>
                        <textarea id="message" name="message" placeholder="Tell us how we can help you..." required></textarea>
                    </div>
                    
                    <button type="submit" class="submit-btn">Send Message</button>
                </form>
            </div>
        </div>
    </section>

    <footer class="footer">
        <p>&copy; 2025 SK Web Resume Builder. All rights reserved. | Built with passion for your career success.</p>
    </footer>

    <script>
        // Smooth scrolling for navigation links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });

        // Navbar background change on scroll
        window.addEventListener('scroll', function() {
            const nav = document.querySelector('nav');
            if (window.scrollY > 100) {
                nav.style.background = 'rgba(0, 151, 167, 0.95)';
            } else {
                nav.style.background = 'rgba(77, 208, 225, 0.95)';
            }
        });

        // Form submission handler
        document.querySelector('.contact-form form').addEventListener('submit', function(e) {
            e.preventDefault();
            
            // Get form data
            const formData = new FormData(this);
            
            // Simple validation
            const name = formData.get('name');
            const email = formData.get('email');
            const subject = formData.get('subject');
            const message = formData.get('message');
            
            if (!name || !email || !subject || !message) {
                alert('Please fill in all fields.');
                return;
            }
            const mailtoLink = `mailto:koshtisanjeev6@gmail.com?subject=Contact from ${name}&body=Name: ${name}%0AEmail: ${email}%0ASubject: ${subject}%0AMessage: ${message}`;
            window.location.href = mailtoLink;
            
            // Simulate form submission
            alert('Thank you for your message! We will get back to you soon.');
            this.reset();
        });
    </script>
</body>

</html>