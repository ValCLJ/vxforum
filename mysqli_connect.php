<?php
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

$host = "192.168.86.37";   // IP publique du serveur MySQL
$user = "valentin";        // utilisateur MySQL
$pass = "root";            // mot de passe MySQL
$db   = "vxforum";         // nom de la base
$port = 3306;              // port MySQL

$mysqli = new mysqli($host, $user, $pass, $db) or die ("Erreur de connexion  ");
$mysqli->set_charset("utf8mb4");
?>