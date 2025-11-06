<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SK web</title>
    <style>
    body {
      padding: 0;
      margin: 0;
      background: linear-gradient(135deg, #4dd0e1, #0097a7);
      height: 100vh;
      width: 100vw;
      color: white;
      display: flex;
      justify-content: center;
      align-items: center;
      font-family: 'Segoe UI', sans-serif;
    }

    .back-button {
      display: inline-block;
      padding: 12px 24px;
      background-color: white;
      color: #0097a7;
      text-decoration: none;
      font-weight: bold;
      border-radius: 8px;
      box-shadow: 0 4px 8px rgba(0,0,0,0.2);
      transition: background-color 0.3s ease, color 0.3s ease;
    }

    .back-button:hover {
      background-color: #007c91;
      color: white;
    }
  </style>
</head>
<body>
    
    <a href="login.php" class="back-button">← Back to Login page</a>
    <script>
        window.alert(`<?php 
            session_start();
            $pass = $_SESSION['password'];
            echo "Your password is : '$pass'";
        ?>`);
    </script>
</body>
</html>