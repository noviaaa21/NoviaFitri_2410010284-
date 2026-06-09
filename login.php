<?php
$servername = "localhost";
$username = "root";
$password = "";
$database = "akademik";
 
$conn = mysqli_connect($servername, $username, $password, $database);

$user = $_POST['user'];
$pass = $_POST['pass'];

$result = mysqli_query($conn, "SELECT * FROM user where username ='$user' and password ='$pass'");
$row=mysqli_fetch_array($result);

if ($row) {
    session_start();
    $_SESSION['user']=$row['username'];
    $_SESSION['level']=$row['level'];
    header("Location: home.php"); 
} else {
    echo "Username atau password yang anda masukkan salah.";
    echo'<meta http-equiv="refresh" content="3;url=index.php">';
    //header("Location: index.php");
    
}