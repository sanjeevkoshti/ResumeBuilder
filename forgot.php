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
            margin-left: 200px;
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

        @media (max-width: 768px){
            .form1{
                width: 300px;
                height: 500px;
            }
        }
      
    </style>
</head>
<body>
    <div class="div1">
        <form class="form1" action="forgot.php" method="post">
            <h1 class="h1">Find the Password</h1>
            <label for="name" class="usern">Username</label>
            <input type="text" id="name" name="name" class="user" required>
            <label for="mob" class="mobn">Mobile No</label>
            <input type="text" id="mob" name="mobile" class="mob" required>
            <label for="email" class="useremail">Email</label>
            <input type="email" id="email" name="email" class="email" required>
            <input type="submit" class="submit" value="Check Password" name="sub">
        </form>
    </div>

<?php

session_start();

    include("connection.php");

	if($_SERVER['REQUEST_METHOD'] == "POST")
	{
		//something was posted
		$name = $_POST['name'];
		$mobile = $_POST['mobile'];
		$email = $_POST['email'];

		if(!empty($name) && !is_numeric($name) && !empty($mobile) && !empty($email))
		{
            $query = "select * from users where user_name = '$name' limit 1";
			$result = mysqli_query($con, $query);
            if($result){
                if($result && mysqli_num_rows($result) > 0){

                    $user_data = mysqli_fetch_assoc($result);
                    
                    if($user_data['mobile'] === $mobile && $user_data['email'] === $email){
                        $pass = $user_data['password'];
                        $_SESSION['password'] = $pass;
                        header("Location: forgot1.php");
                        die;
                    }else{
                        $message = "invalid Mobile Number or Email!";
                        echo "<script type='text/javascript'>alert('$message');</script>";
                    }
                }else{
                    $message = "invalid username!";
                    echo "<script type='text/javascript'>alert('$message');</script>";
                }
            }
        }else{
            $message = "Please enter some valid information!";
            echo "<script type='text/javascript'>alert('$message');</script>";
        }
			
	}
?>

</body>
</html>