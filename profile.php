<?php
session_start();
?>
<?php
    if (!isset($_SESSION['user_id'])) {
        die("User not logged in.");
    }

    if(isset($_POST['sub'])){
        header('Location: change_pass.php');
        die;
    }
    $dbhost = 'localhost';
    $dbname = 'airesume';
    $dbuser = 'root';
    $dbpass = '';
    $con = mysqli_connect($dbhost,$dbuser,$dbpass,$dbname);
    if(!$con){
        die("failed to connect!");
    }
    $user_id = $_SESSION['user_id'];
    include("includes/functions.php");
    $query = "select * from users where user_id = '$user_id' limit 1";
    $result = mysqli_query($con, $query);
    
    $user_data = mysqli_fetch_assoc($result);
    $fname = $user_data['full_name'];
    $lname = "";
    $email = $user_data['email'];
    $bio = "";

    $query = "select * from resumes where user_id = '$user_id' limit 1";
    $result = mysqli_query($con, $query);
    
    if($result && mysqli_num_rows($result) > 0){
        $user_data = mysqli_fetch_assoc($result);
        $fname = $user_data['first_name'];
        $lname = $user_data['last_name'];
        $email = $user_data['email'];
        $phone = $user_data['phone'];
        $bio = $user_data['summary'];
    }
    
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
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
            min-height: 100vh;
        }

        header {
            background: linear-gradient(135deg, #4dd0e1, #0097a7);
            min-height: 100vh;
            padding: 1rem 0;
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

        .container {
            max-width: 800px;
            margin: 0 auto;
            padding: 0 2rem;
            margin-top: 8rem;
        }

        .profile-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 3rem;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            margin-bottom: 2rem;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .profile-header {
            text-align: center;
            margin-bottom: 3rem;
        }

        .avatar {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            background: linear-gradient(135deg, #4dd0e1, #0097a7);
            margin: 0 auto 1.5rem;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 3rem;
            color: white;
            box-shadow: 0 8px 25px rgba(77, 208, 225, 0.3);
            transition: transform 0.3s ease;
        }

        .avatar:hover {
            transform: scale(1.05);
        }

        .name {
            color: #333;
            font-size: 2rem;
            font-weight: 600;
            margin-bottom: 0.5rem;
        }

        .email {
            color: #666;
            font-size: 1.1rem;
            margin-bottom: 1rem;
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-group label {
            color: #333;
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 600;
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .form-group input,
        .form-group textarea {
            width: 100%;
            padding: 1rem;
            border: 2px solid #e1e5e9;
            border-radius: 12px;
            font-size: 1rem;
            font-family: inherit;
            transition: all 0.3s ease;
            background: #fafbfc;
        }

        .form-group input:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: #4dd0e1;
            background: white;
            box-shadow: 0 0 0 3px rgba(77, 208, 225, 0.1);
        }

        .form-group textarea {
            height: 100px;
            resize: vertical;
        }

        .btn-primary {
            padding: 1rem 2rem;
            border: none;
            cursor: pointer;
            background: linear-gradient(135deg, #4dd0e1, #0097a7);
            color: white;
            border-radius: 12px;
            font-size: 1rem;
            font-weight: 600;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(77, 208, 225, 0.3);
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(77, 208, 225, 0.4);
            background: linear-gradient(135deg, #26c6da, #00838f);
        }

        .btn-logout {
            background: linear-gradient(135deg, #ef5350, #d32f2f);
            box-shadow: 0 4px 15px rgba(239, 83, 80, 0.3);
        }

        .btn-logout:hover {
            background: linear-gradient(135deg, #e53935, #c62828);
            box-shadow: 0 8px 25px rgba(239, 83, 80, 0.4);
        }

        .button-group {
            display: flex;
            gap: 1rem;
            margin-top: 2rem;
        }

        .section-title {
            font-size: 1.3rem;
            font-weight: 600;
            margin-bottom: 2rem;
            color: #333;
            text-align: center;
            position: relative;
            padding-bottom: 1rem;
        }

        .section-title::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 60px;
            height: 3px;
            background: linear-gradient(90deg, #4dd0e1, #0097a7);
            border-radius: 2px;
        }

        /* Responsive Design */
        @media (max-width: 1024px) {
            .container {
                max-width: 600px;
                padding: 0 1.5rem;
                margin-top: 7rem;
            }
            
            .profile-card {
                padding: 2.5rem;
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
            
            .container {
                margin-top: 9rem;
                padding: 0 1rem;
            }
            
            .profile-card {
                padding: 2rem;
                border-radius: 15px;
            }
            
            .avatar {
                width: 100px;
                height: 100px;
                font-size: 2.5rem;
            }
            
            .name {
                font-size: 1.7rem;
            }
            
            .email {
                font-size: 1rem;
            }
        }

        @media (max-width: 640px) {
            nav {
                padding: 0.8rem 3%;
            }
            
            .container {
                margin-top: 10rem;
                padding: 0 0.8rem;
            }
            
            .profile-card {
                padding: 1.5rem;
            }
            
            .profile-header {
                margin-bottom: 2rem;
            }
            
            .avatar {
                width: 80px;
                height: 80px;
                font-size: 2rem;
            }
            
            .name {
                font-size: 1.5rem;
            }
            
            .section-title {
                font-size: 1.2rem;
                margin-bottom: 1.5rem;
            }
            
            .form-group {
                margin-bottom: 1.2rem;
            }
            
            .form-group input,
            .form-group textarea {
                padding: 0.8rem;
                font-size: 0.9rem;
            }
            
            .button-group {
                flex-direction: column;
            }
            
            .btn-primary {
                width: 100%;
                justify-content: center;
                padding: 0.8rem 1.5rem;
            }
        }

        @media (max-width: 480px) {
            .logo {
                font-size: 1.3rem;
            }
            
            .container {
                margin-top: 11rem;
                padding: 0 0.5rem;
            }
            
            .profile-card {
                padding: 1.2rem;
                border-radius: 12px;
            }
            
            .avatar {
                width: 70px;
                height: 70px;
                font-size: 1.8rem;
            }
            
            .name {
                font-size: 1.3rem;
            }
            
            .email {
                font-size: 0.9rem;
            }
            
            .form-group input,
            .form-group textarea {
                padding: 0.7rem;
                font-size: 0.85rem;
                border-radius: 8px;
            }
            
            .btn-primary {
                padding: 0.7rem 1.2rem;
                font-size: 0.9rem;
            }
        }

        @media (max-width: 360px) {
            .logo {
                font-size: 1.1rem;
            }
            
            .container {
                margin-top: 12rem;
            }
            
            .name {
                font-size: 1.2rem;
            }
            
            .section-title {
                font-size: 1.1rem;
            }
        }

        /* Landscape orientation on mobile */
        @media (max-height: 600px) and (orientation: landscape) {
            nav {
                padding: 0.5rem 3%;
            }
            
            .container {
                margin-top: 6rem;
            }
            
            .profile-header {
                margin-bottom: 1.5rem;
            }
            
            .avatar {
                width: 60px;
                height: 60px;
                font-size: 1.5rem;
            }
            
            .name {
                font-size: 1.2rem;
            }
            
            .section-title {
                margin-bottom: 1rem;
            }
        }
    </style>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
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
                <li><a href="service.php#contact">Contact</a></li>
                <li><a href="service.php">About</a></li>
            </ul>
        </nav>
        <script>
            // Mobile Menu Toggle
            document.getElementById('mobile-menu').addEventListener('click', function() {
                document.querySelector('.nav-links').classList.toggle('active');
            });
        </script>
        <div class="container">
            <div class="profile-card">
                <div class="profile-header">
                    <div class="avatar">👤</div>
                    <div class="name"><?php echo htmlspecialchars($fname);?> <?php echo htmlspecialchars($lname);?></div>
                    <div class="email"><?php echo htmlspecialchars($email); ?></div>
                </div>

                <div class="section-title">Personal Information</div>
                
                <div class="form-group">
                    <label for="name">Full Name</label>
                    <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($fname);?> <?php echo htmlspecialchars($lname);?>" readonly>
                </div>

                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($email); ?>" readonly>
                </div>
                <div class="form-group">
                    <label for="bio">Bio</label>
                    <textarea id="bio" name="bio" readonly><?php echo htmlspecialchars($bio); ?></textarea>
                </div>
                
                <div class="button-group">
                    <a href="logout.php" style="flex: 1; text-decoration: none;">
                        <button class="btn-primary btn-logout" style="width: 30%;">Logout</button>
                    </a>
                </div>
            </div>
        </div>
    </header>
</body>
</html>