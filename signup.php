<?php

session_start();

    include("connection.php");

	if($_SERVER['REQUEST_METHOD'] == "POST")
	{
		//something was posted
		$name = $_POST['name'];
		$password = $_POST['pass'];
		$mobile = $_POST['mobile'];
		$email = $_POST['email'];

		if(!empty($name) && !empty($password) && !is_numeric($name) && !empty($mobile) && !empty($email))
		{
            $query = "select * from users where user_name = '$name' limit 1";
			$result = mysqli_query($con, $query);
            if($result && mysqli_num_rows($result) > 0){
                $message = "this user is already exists!";
                echo "<script type='text/javascript'>alert('$message');</script>";
            }else{
                $query = "insert into users (user_name,password,mobile,email) values ('$name','$password','$mobile','$email')";

			    mysqli_query($con, $query);

			    header("Location: login.php");
			    die;
            }
			//save to database
			// $user_id = random_num(20);
			
		}else
		{
            ?>
            <script>
            window.alert(`Please enter some valid information!`);
            </script>
		<?php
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
        .usern,.userpass,.mobn,.useremail{
            font-weight: bold;
            font-size: 18px;
            margin-bottom: 5px;
            display: inline-block;
            color: #555;
        }
        .user,.password,.mob,.email{
            width: 100%;
            padding: 5px;
            margin-bottom: 10px;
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
        .mob:hover{
            box-shadow: 0px 0px 10px black;
        }
        .email:hover{
            box-shadow: 0px 0px 10px black;
        }
        .create{
            text-shadow: 0px 0px 10px black;
            margin-left: 300px;
            margin-top: 50px;
            color: rgb(198, 198, 71);
            font-size: 18px;
        }
        .create:hover{
            color: rgb(255, 255, 0);
        }
        .submit{
            width: 100%;
            padding: 5px;
            margin-top: 50px;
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
            .create{
                margin-left: 7rem;
                margin-top: 20rem;
                font-size: 0.9rem;
            }
            .submit{
                margin-top: 3rem;
            }
            .email{
                margin-bottom: 2rem;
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
                min-height: 520px;
                padding: 15px;
                margin-top: 15%;
            }

            .usern, .userpass, .mobn, .useremail {
                font-size: 16px;
            }

            .user, .password, .mob, .email {
                height: 40px;
                padding: 8px;
                font-size: 15px;
                margin-bottom: 12px;
            }

            .email {
                margin-bottom: 15px;
            }

            .create {
                margin-left: 60%;
                margin-top: 15px;
                font-size: 14px;
            }

            .submit {
                height: 45px;
                font-size: 16px;
                margin-top: 25px;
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
                min-height: 500px;
            }

            .h1 {
                font-size: 1.5rem;
            }

            .usern, .userpass, .mobn, .useremail {
                font-size: 15px;
            }

            .user, .password, .mob, .email {
                height: 38px;
                padding: 6px;
                font-size: 14px;
                margin-bottom: 10px;
            }

            .email {
                margin-bottom: 12px;
            }

            .create {
                margin-left: 55%;
                margin-top: 10px;
                font-size: 13px;
            }

            .submit {
                height: 42px;
                font-size: 15px;
                margin-top: 20px;
            }
        }

        @media (max-width: 360px) {
            .form1 {
                width: 98%;
                max-width: 280px;
                padding: 10px;
                min-height: 480px;
            }

            .h1 {
                font-size: 1.3rem;
            }

            .usern, .userpass, .mobn, .useremail {
                font-size: 14px;
            }

            .user, .password, .mob, .email {
                height: 36px;
                padding: 5px;
                font-size: 13px;
                margin-bottom: 8px;
            }

            .email {
                margin-bottom: 10px;
            }

            .create {
                margin-left: 50%;
                margin-top: 8px;
                font-size: 12px;
            }

            .submit {
                height: 40px;
                font-size: 14px;
                margin-top: 15px;
            }
        }

        /* Landscape orientation handling */
        @media (max-height: 600px) and (orientation: landscape) {
            .form1 {
                margin-top: 5%;
                height: auto;
                min-height: 450px;
            }

            .create {
                margin-top: 10px;
            }

            .submit {
                margin-top: 15px;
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
        <form class="form1" action="signup.php" method="post">
            <h1 class="h1">Signup</h1>
            <label for="name" class="usern">Username</label>
            <input type="text" id="name" name="name" class="user" required>
            <label for="pass" class="userpass">Password</label>
            <input type="password" id="pass" name="pass" class="password" required>
            <label for="mob" class="mobn">Mobile No</label>
            <input type="text" id="mob" name="mobile" class="mob" required>
            <label for="email" class="useremail">Email</label>
            <input type="email" id="email" name="email" class="email" required>
            <a href="login.php" class="create">Login</a>
            <input type="submit" class="submit" value="Signup" name="sub">
        </form>
    </div>



</body>
</html>