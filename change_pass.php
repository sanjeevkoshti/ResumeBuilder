<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SK web</title>
    <style>
        .modal{
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.8);
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 1000;
        }
        .inner{
            background: white;
            padding: 2rem;
            border-radius: 10px;
            width: 90%;
            max-width: 400px;
        }
        .btn {
            padding: 0.5rem 1rem;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 0.9rem;
            font-weight: 500;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }

        .btn-primary {
            background: linear-gradient(135deg, #4dd0e1, #0097a7);
            color: white;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(77, 208, 225, 0.3);
        }

        .btn-secondary {
            background: #f8f9fa;
            color: #666;
            border: 1px solid #ddd;
        }

        .btn-secondary a{
            text-decoration: none;
            color: #666;
        }

        .btn-secondary:hover {
            background: #e9ecef;
        }
    </style>
</head>
<body>
    <div class="modal">
        <div class="inner">
            <form action="change_pass.php" method="post">
                <h3 style="color: #0097a7; margin-bottom: 1.5rem;">Change Password</h3>
                <div class="form-group">
                    <label>Current Password</label>
                    <input type="password" name="oldpass" style="width: 100%; padding: 0.8rem; border: 2px solid #f0f0f0; border-radius: 8px; margin-bottom: 1rem;">
                </div>
                <div class="form-group">
                    <label>New Password</label>
                    <input type="password" name="newpass" style="width: 100%; padding: 0.8rem; border: 2px solid #f0f0f0; border-radius: 8px; margin-bottom: 1rem;">
                </div>
                <div class="form-group">
                    <label>Confirm New Password</label>
                    <input type="password" name="confpass" style="width: 100%; padding: 0.8rem; border: 2px solid #f0f0f0; border-radius: 8px; margin-bottom: 1.5rem;">
                </div>
                <div style="display: flex; gap: 1rem;">
                    <button class="btn btn-primary" name="sub" >🔒 Update Password</button>
                    <button class="btn btn-secondary" onclick="this.closest('.modal').remove()"><a href="profile.php">❌ Cancel</a></button>
                </div>
            </form>
        </div>
    </div>


<?php
    session_start();
    include("connection.php");
    $user_id = $_SESSION['user_id'];

    if($_SERVER['REQUEST_METHOD'] == "POST"){
        if(isset($_POST['sub'])){
            $oldpass = $_POST['oldpass'];
            $newpass = $_POST['newpass'];
            $confpass = $_POST['confpass'];

            if(!empty($oldpass) && !empty($newpass) && !empty($confpass)){
                if($newpass == $confpass){
                    $query = "select * from users where password = '$oldpass' limit 1";
                    $result = mysqli_query($con, $query);
                    if($result && mysqli_num_rows($result) > 0){
                        $query = "update users set password = '$newpass' where user_id = '$user_id'";

                        $res = mysqli_query($con, $query);

                        header("Location: profile.php");
                        die;
                    }else{
                        $message = "Old password is wrong!";
                        echo "<script type='text/javascript'>alert('$message');</script>";   
                    }
                }else{
                    $message = "New password and Old password must be Same!";
                    echo "<script type='text/javascript'>alert('$message');</script>";
                }
            }else{
                $message = "please enter some valid information!";
                echo "<script type='text/javascript'>alert('$message');</script>";
            }
        }
    }
?>

</body>
</html>