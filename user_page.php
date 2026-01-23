<?php 
require_once(__DIR__ . "/mysqli_connect.php");

//verification de l'existence des cookies du compte
if( !isset($_COOKIE['logged_user_name']) or 
!isset($_COOKIE['logged_user_email']) or 
!isset($_COOKIE['logged_user_password']) or 
!isset($_COOKIE['logged_user_id'])){
    require_once(__DIR__ . '/login.php');
} else {
    require_once(__DIR__ . '/profile.php');
}







?>
