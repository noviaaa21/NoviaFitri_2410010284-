<?php
session_start();
if ($_SESSION['user']!='' and $_SESSION['level']!='') {
    echo "selamat datang ". $_SESSION['user']." level ". $_SESSION['level'];
    echo "<br/><a href ='logout.php' ><button>logout</button> </a"; 
} else {
    echo "Anda tidak diperbolehkan mengakses halaman ini.";
    echo'<meta http-equiv="refresh" content="3;url=login.php">';
    //header("Location: login.php") ;
}
?>