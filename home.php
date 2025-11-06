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
            flex-wrap: wrap;
        }

        .logo {
            font-size: 1.8rem;
            font-weight: 600;
            letter-spacing: 1px;
            margin-bottom: 1rem;
        }

        .nav-links {
            list-style: none;
            display: flex;
            gap: 2rem;
            flex-wrap: wrap;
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
            transform: translate(-50%, -50%);
            width: 90%;
            max-width: 800px;
        }

        .hero h1 {
            font-size: clamp(2rem, 5vw, 3.5rem);
            margin-bottom: 1rem;
            line-height: 1.2;
        }

        .hero h1 span {
            color: #ffeb3b;
        }

        .hero p {
            font-size: clamp(1rem, 2.5vw, 1.2rem);
            margin-bottom: 2rem;
            max-width: 600px;
            margin-left: auto;
            margin-right: auto;
        }

        .button-container {
            display: flex;
            justify-content: center;
            gap: 1rem;
            flex-wrap: wrap;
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
            min-width: 13rem;
            height: 3.1rem;
            border-radius: 30px;
            transition: background-color 0.3s ease;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .btn:hover {
            background-color: #fbc02d;
        }

        /* Small tablets and large phones */
        @media (max-width: 1024px) {
            nav {
                padding: 1.5rem 3%;
            }
            
            .nav-links {
                gap: 1.5rem;
            }
            
            .hero {
                width: 95%;
            }
        }

        /* Tablets */
        @media (max-width: 768px) {
            nav {
                padding: 1rem 3%;
            }
            
            .logo {
                font-size: 1.5rem;
                margin-bottom: 0.5rem;
            }
            
            .nav-links {
                gap: 1rem;
                font-size: 0.9rem;
            }
            
            .hero {
                top: 55%;
                width: 95%;
            }
            
            .hero p {
                margin-bottom: 2.5rem;
            }
            
            .button-container {
                gap: 0.8rem;
            }
            
            .btn {
                min-width: 11rem;
                height: 2.8rem;
                font-size: 0.9rem;
            }
        }

        /* Small tablets and large phones */
        @media (max-width: 640px) {
            nav {
                flex-direction: column;
                gap: 1rem;
                padding: 1rem 5%;
            }
            
            .logo {
                margin-bottom: 0;
                order: 1;
            }
            
            .nav-links {
                order: 2;
                justify-content: center;
                gap: 0.8rem;
                font-size: 0.8rem;
            }
            
            .hero {
                top: 60%;
            }
            
            .button-container {
                flex-direction: column;
                align-items: center;
            }
            
            .btn {
                width: 100%;
                max-width: 250px;
                margin: 0;
            }
        }

        /* Mobile phones */
        @media (max-width: 480px) {
            nav {
                padding: 0.8rem 3%;
            }
            
            .logo {
                font-size: 1.3rem;
            }
            
            .nav-links {
                flex-wrap: wrap;
                justify-content: center;
                gap: 0.5rem;
                font-size: 0.75rem;
            }
            
            .nav-links li {
                margin: 0.2rem;
            }
            
            .hero {
                top: 65%;
                width: 100%;
                padding: 0 1rem;
            }
            
            .hero p {
                margin-bottom: 2rem;
            }
            
            .btn {
                padding: 0.7rem 1.5rem;
                height: 2.5rem;
                font-size: 0.85rem;
                max-width: 200px;
            }
        }

        /* Very small phones */
        @media (max-width: 360px) {
            .logo {
                font-size: 1.1rem;
            }
            
            .nav-links {
                font-size: 0.7rem;
                gap: 0.3rem;
            }
            
            .hero {
                top: 70%;
            }
            
            .btn {
                font-size: 0.8rem;
                padding: 0.6rem 1rem;
                height: 2.3rem;
                max-width: 180px;
            }
        }

        /* Landscape orientation on mobile */
        @media (max-height: 500px) and (orientation: landscape) {
            header {
                height: auto;
                min-height: 100vh;
            }
            
            nav {
                padding: 0.5rem 3%;
            }
            
            .hero {
                position: static;
                transform: none;
                padding: 2rem 1rem;
                margin-top: 1rem;
            }
            
            .hero h1 {
                font-size: 2rem;
                margin-bottom: 0.5rem;
            }
            
            .hero p {
                font-size: 0.9rem;
                margin-bottom: 1.5rem;
            }
            
            .btn {
                height: 2.5rem;
                font-size: 0.85rem;
            }
        }
    </style>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
</head>

<body>
    <header>
        <nav>
            <div class="logo">Resume Builder</div>
            <ul class="nav-links">
                <li><a href="home.php">Home</a></li>
                <li><a href="service.php#services">Services</a></li>
                <li><a href="service.php#contact">Contact</a></li>
                <li><a href="service.php">About</a></li>
                <li><a href="logout.php">Logout</a></li>
                <li><a href="profile.php">Profile</a></li>
            </ul>
        </nav>
        <div class="hero">
            <form action="home.php" method="post">
                <h1>Welcome to <span>Resume World</span></h1>
                <p>Focus on what makes you unique and valuable.</p>
                <div class="button-container">
                    <input type="submit" value="Create Resume" name="create" class="btn">
                    <input type="submit" value="View Resume" name="view" class="btn">
                </div>
            </form>
        </div>
    </header>
    <script>
        // Note: PHP code should be in a separate PHP file or at the top of the document
        // This is just a placeholder for the frontend functionality
        
        // JavaScript equivalent for form handling (for demonstration)
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.querySelector('form');
            
            form.addEventListener('submit', function(e) {
                e.preventDefault();
                
                const createBtn = document.querySelector('input[name="create"]');
                const viewBtn = document.querySelector('input[name="view"]');
                
                if (e.submitter === createBtn) {
                    // Simulate redirect to create resume page
                    //alert('Redirecting to Resume Creation Page...');
                    window.location.href = 'resume_create1.html';
                } else if (e.submitter === viewBtn) {
                    // Simulate redirect to view resume page
                    //alert('Redirecting to Resume View Page...');
                    window.location.href = 'resume_view1.html';
                }
            });
        });
        
        /*
        PHP code should be placed at the top of your actual PHP file:
        
        // <?php
        //     if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        //         if(isset($_POST["create"])){
        //             header('Location: resume_create1.html');
        //             exit();
        //         }
        //         if(isset($_POST["view"])){
        //             header('Location: resume_view1.html');
        //             exit();
        //         }
        //     }
        // ?>
        */
    </script>
</body>
</html>