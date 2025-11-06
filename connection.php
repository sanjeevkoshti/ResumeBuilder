<?php
    $dbhost = 'localhost';
    $dbname = 'resume_db';
    $dbuser = 'root';
    $dbpass = '';
    $con = mysqli_connect($dbhost,$dbuser,$dbpass,$dbname);
    if(!$con){
        die("failed to connect!");
    }
?>