<?php
    // if(isset($_POST["sub"])){
        session_start();
        include("connection.php");

        if($_SERVER['REQUEST_METHOD'] == "POST")
        {
            //something was posted
            $name = $_POST['name'];
            $password = $_POST['pass'];

            if(!empty($name) && !empty($password) && !is_numeric($name))
            {

                //read from database
                $query = "select * from users where user_name = '$name' limit 1";
                $result = mysqli_query($con, $query);

                if($result)
                {
                    if($result && mysqli_num_rows($result) > 0)
                    {

                        $user_data = mysqli_fetch_assoc($result);
                        
                        if($user_data['password'] === $password)
                        {

                            $_SESSION['user_id'] = $user_data['user_id'];
                            header('Location: home.php');
                            die;
                        }
                    }
                }
                
                $message = "wrong username or password!";
                echo "<script type='text/javascript'>alert('$message');</script>";
            }else
            {
                $message = "wrong username or password!";
                echo "<script type='text/javascript'>alert('$message');</script>";
            }
        }
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SK web</title>
    <style>
        body{
            justify-items: center;
            background-color:rgb(109, 255, 255);
            position: relative;
        }

        .back-button {
            position: absolute;
            top: 20px;
            left: 20px;
            background: linear-gradient(135deg, #4dd0e1, #0097a7);
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 25px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            box-shadow: 0 4px 15px rgba(77, 208, 225, 0.3);
            transition: all 0.3s ease;
            font-family: 'Poppins', sans-serif;
        }

        .back-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(77, 208, 225, 0.4);
            background: linear-gradient(135deg, #26c6da, #00838f);
        }

        .back-button::before {
            content: '←';
            font-size: 16px;
            font-weight: bold;
        }

        .form1{
            background-image: url("backbg.png");
            width: 400px;
            height: 500px;
            border-radius: 10px;
            padding: 10px;
            box-shadow: 0 4px 8px black;
            margin-top: 8%;
        }
        .h1{
            font-family:'Franklin Gothic Medium', 'Arial Narrow', Arial, sans-serif;
            text-align: center;
            
        }
        .usern,.userpass{
            font-weight: bold;
            font-size: 18px;
            margin-bottom: 5px;
            display: inline-block;
            color: #555;
        }
        .user,.password{
            width: 100%;
            padding: 5px;
            margin-bottom: 20px;
            border-radius: 5px;
            border: 1px solid #ddd;
            box-sizing: border-box;
            font-size: 16px;
            outline: none;
            height: 35px;
        }
        .user:hover{
            box-shadow: 0px 0px 10px black;
        }
        .password:hover{
            box-shadow: 0px 0px 10px black;
        }
        .password{
            margin-bottom: 40px;
        }
        .forgot{
            text-shadow: 0px 0px 10px black;
            margin-left: 30px;
            color: rgb(81, 81, 188);
            font-size: 18px;
        }
        .create{
            text-shadow: 0px 0px 10px black;
            margin-left: 150px;
            color: rgb(198, 198, 71);
            font-size: 18px;
        }
        .forgot:hover{
            color: rgb(1, 1, 83);
        }
        .create:hover{
            color: rgb(255, 255, 0);
        }
        .submit{
            width: 100%;
            padding: 5px;
            margin-top: 130px;
            border-radius: 5px;
            border: none;
            box-sizing: border-box;
            font-size: 15px;
            background-color: rgb(5, 255, 172);
            height: 35px;
        }
        .submit:hover{
            cursor: pointer;
            background-color: rgb(4, 204, 138);
            box-shadow: 0px 0px 20px black;
        }

        /* Mobile Responsive Styles */
        @media (max-width: 768px){
            .back-button {
                top: 15px;
                left: 15px;
                padding: 8px 16px;
                font-size: 13px;
            }

            .form1{
                width: 310px;
                height: 500px;
            }
            .forgot{
                margin-left: 15px;
                font-size: 15px;
            }
            .create{
                margin-left: 30px;
                font-size: 15px;
            }
        }

        @media (max-width: 540px) {
            body {
                padding: 10px;
            }

            .form1 {
                width: 90%;
                max-width: 320px;
                height: auto;
                min-height: 450px;
                padding: 15px;
                margin-top: 15%;
            }

            .usern, .userpass {
                font-size: 16px;
            }

            .user, .password {
                height: 40px;
                padding: 8px;
                font-size: 15px;
            }

            .forgot {
                margin-left: 10px;
                font-size: 14px;
            }

            .create {
                margin-left: 20px;
                font-size: 14px;
            }

            .submit {
                height: 45px;
                font-size: 16px;
                margin-top: 80px;
            }
        }

        @media (max-width: 480px){
            .back-button {
                top: 10px;
                left: 10px;
                padding: 6px 12px;
                font-size: 12px;
            }

            .back-button::before {
                font-size: 14px;
            }

            .form1 {
                width: 95%;
                max-width: 300px;
                padding: 12px;
                margin-top: 20%;
            }

            .h1 {
                font-size: 1.5rem;
            }

            .usern, .userpass {
                font-size: 15px;
            }

            .user, .password {
                height: 38px;
                padding: 6px;
                font-size: 14px;
            }

            .forgot {
                margin-left: 5px;
                font-size: 13px;
            }

            .create {
                margin-left: 15px;
                font-size: 13px;
            }

            .submit {
                height: 42px;
                font-size: 15px;
                margin-top: 60px;
            }
        }

        @media (max-width: 360px) {
            .form1 {
                width: 98%;
                max-width: 280px;
                padding: 10px;
            }

            .h1 {
                font-size: 1.3rem;
            }

            .usern, .userpass {
                font-size: 14px;
            }

            .user, .password {
                height: 36px;
                padding: 5px;
                font-size: 13px;
            }

            .forgot, .create {
                font-size: 12px;
            }

            .forgot {
                margin-left: 2px;
            }

            .create {
                margin-left: 10px;
            }

            .submit {
                height: 40px;
                font-size: 14px;
                margin-top: 50px;
            }
        }

        /* Landscape orientation handling */
        @media (max-height: 600px) and (orientation: landscape) {
            .form1 {
                margin-top: 5%;
                height: auto;
                min-height: 400px;
            }

            .submit {
                margin-top: 40px;
            }
        }
      
    </style>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
</head>
<body>
    <button class="back-button" onclick="window.history.back()">
        <i class="fas fa-arrow-left"></i> Back
    </button>
    
    <div class="div1">
        <form class="form1" action="login.php" method="post">
            <h1 class="h1">login</h1>
            <label for="name" class="usern">Username</label>
            <input type="text" id="name" name="name" class="user" required>
            <label for="pass" class="userpass">Password</label>
            <input type="password" id="pass" name="pass" class="password" required>
            <a href="forgot.php" class="forgot">Forgot password</a>
            <a href="signup.php" class="create">Signup</a>
            <input type="submit" class="submit" value="Login" name="sub">
        </form>
    </div>



</body>
</html>