<!--connection à la base de données-->
<?php
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

$host = "192.168.86.37";   // IP publique du serveur MySQL
$user = "valentin";        // utilisateur MySQL
$pass = "root"; // mot de passe MySQL
$db   = "vxforum";           // nom de la base
$port = 3306;              // port MySQL

$mysqli = new mysqli($host, $user, $pass, $db) or die ("Erreur de connexion  ");
$mysqli->set_charset("utf8mb4");
?>
<?php 
$ForumSql = "SELECT * FROM forum";
if ($query = $mysqli->prepare($ForumSql)) {
$query->bind_result($forum_id, $forum_name, $forum_description, $forum_author, $forum_date, $forum_type);
$query->execute();
} else {
   echo "Erreur de préparation de la requête : " . $mysqli->error;
}
?>
<!--head html-->
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ForumUI Clone</title>
    <link href="https://cdn.jsdelivr.net/npm/remixicon@3.5.0/fonts/remixicon.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <!--conteneur div contenant l'ensemble de la page-->
    <div class="app-container">
        <!-- inclusion de la sidebar-->
        <?php require_once(__DIR__ . '/sidebar.php'); ?>
        
        <!-- conteneur global partie droite de la page -->
        <main class="main-content">
            <!-- header de la partie principale-->
            <header class="header">
                <div>
                    <h1>Discussions</h1>
                    <p class="subtitle">Échangez avec la communauté.</p>
                </div>
                <a href="add_forum.php">
                <button class="btn-primary" >
                    <i class="ri-add-circle-line"></i> Nouveau Sujet
                </button> </a>
            </header>
            <!-- liste des discussions-->
            <div class="discussion-list">

                <article class="card">
                    <div class="card-header">
                        <div class="meta-left">
                            <span class="badge badge-blue">GENERAL</span>
                            <span class="date"><i class="ri-time-line"></i> 25 oct., 10:00</span>
                        </div>
                        <div class="meta-right">
                            <div class="avatar-mini">AD</div>
                        </div>
                    </div>
                    <h2 class="card-title">Bienvenue sur le nouveau forum moderne</h2>
                    <p class="card-desc">Nous avons refait le design complet avec PHP et Tailwind CSS.</p>
                    <div class="card-footer">
                        <span><i class="ri-chat-3-line"></i> 12</span>
                        <span><i class="ri-eye-line"></i> 340</span>
                    </div>
                </article>

                <article class="card">
                    <div class="card-header">
                        <div class="meta-left">
                            <span class="badge badge-green">DEV</span>
                            <span class="date"><i class="ri-time-line"></i> 26 oct., 14:30</span>
                        </div>
                        <div class="meta-right">
                            <div class="avatar-mini">BC</div>
                        </div>
                    </div>
                    <h2 class="card-title">Comment intégrer PHP avec MySQL proprement ?</h2>
                    <p class="card-desc">Je cherche les meilleures pratiques pour utiliser PDO.</p>
                    <div class="card-footer">
                        <span><i class="ri-chat-3-line"></i> 5</span>
                        <span><i class="ri-eye-line"></i> 120</span>
                    </div>
                </article>

                <article class="card">
                    <div class="card-header">
                        <div class="meta-left">
                            <span class="badge badge-purple">DESIGN</span>
                            <span class="date"><i class="ri-time-line"></i> 27 oct., 09:15</span>
                        </div>
                        <div class="meta-right">
                            <div class="avatar-mini">CD</div>
                        </div>
                    </div>
                    <h2 class="card-title">Les tendances UI de 2024</h2>
                    <p class="card-desc">Le Glassmorphism est-il toujours à la mode ou passe-t-on au Bento Grids ?</p>
                    <div class="card-footer">
                        <span><i class="ri-chat-3-line"></i> 2</span>
                        <span><i class="ri-eye-line"></i> 85</span>
                    </div>
                </article>

            </div>
        </main>
    </div>

</body>
</html>