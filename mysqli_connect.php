<?php
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

$host = "ssh valentin@88.186.122.250";   // IP publique du serveur MySQL
$user = "valentin";        // utilisateur MySQL
$pass = "root";            // mot de passe MySQL
$db   = "vxforum";         // nom de la base
$port = 63306;              // port MySQL

$mysqli = new mysqli($host, $user, $pass, $db) or die ("Erreur de connexion ");
$mysqli->set_charset("utf8mb4");
?>