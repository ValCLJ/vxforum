<?php 
//connection BDD mysqli
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

$host = "88.186.122.250";   // IP publique du serveur MySQL
$user = "valentin";        // utilisateur MySQL
$pass = "root";            // mot de passe MySQL
$db   = "vxlog";         // nom de la base
$port = 60000;              // port MySQL

$mysqli = new mysqli($host, $user, $pass, $db) or die("Erreur de connexion  ");
$mysqli->set_charset("utf8mb4");

//recuperation de la table users 
$sql_users = "SELECT * FROM users";
$users_statement = $mysqli->prepare($sql_users);
$users_statement->execute();
$result = $users_statement->get_result();
$users = $result->fetch_all(MYSQLI_ASSOC);

//recuperation des infos du formulaire de connection
$login_infos = $_POST;

$email = $login_infos["email"];
$password = $login_infos["password"];

//criteres d'acceptation des infos de connection (pas vide)
if (empty($email) or empty($password)){
    header('Location: login.php');
    die();
} else {
    foreach ($users as $user){
        if ($email === $user['Email'] && $password === $user['Password']){
            setcookie(
                'logged_user_name',
                $user['Name'], 
                [
                    'expires' => time() + 365*24*3600, 
                    'secure' => true, 
                    'httponly' => true,
                ]
            );
            setcookie(
                'logged_user_email',
                $user['Email'], 
                [
                    'expires' => time() + 365*24*3600, 
                    'secure' => true, 
                    'httponly' => true,
                ]
            );
            setcookie(
                'logged_user_password',
                $user['Password'], 
                [
                    'expires' => time() + 365*24*3600, 
                    'secure' => true, 
                    'httponly' => true,
                ]
            );
            setcookie(
                'logged_user_id',
                $user['User_Id'], 
                [
                    'expires' => time() + 365*24*3600, 
                    'secure' => true, 
                    'httponly' => true,
                ]
            );
            header('Location: index.php');
            exit;
        }
    }
}




?>