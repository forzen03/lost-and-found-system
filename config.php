<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "lost_and_found_db";
$port = 3307;//must be delete it in evaluation
$conn = mysqli_connect($host, $user, $pass, $db,$port);

if(!$conn){
    die("Connection Failed: " . mysqli_connect_error());
}
session_start();