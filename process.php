<?php
session_start();

$username = $_POST['username'];

if(isset($_COOKIE['banned_user']) && $_COOKIE['banned_user'] == $username){
    echo "<script>alert('You are banned for 3 days'); window.location='index.php';</script>";
    exit();
}

if($username == "admin"){

    setcookie("banned_user", $username, time() + (60*60*24*3)); 

    echo "<script>alert('You are banned for 3 days'); window.location='index.php';</script>";
}

else{

    $_SESSION['user'] = $username;

    header("location: home.php");
}
?>