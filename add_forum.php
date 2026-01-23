<?php require_once(__DIR__ . '/mysqli_connect.php'); ?>
<?php
if (!empty($_POST["title"]) && !empty($_POST["category"]) && !empty($_POST["message"])){
    //mise en variables des elements du formulaire
    $title = trim($_POST["title"]);
    $category = trim($_POST["category"]);
    $message = trim($_POST["message"]);
    $author = "default author";
    $date = date("Y/m/d");
    //preparation et envoi de la requête SQL
    $stmt = $mysqli->prepare("INSERT INTO forum (forum_name, forum_description, forum_author, forum_creation_date,forum_type) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssss", $title, $message, $author, $date, $category);
    $stmt->execute();
    //message de confirmation
    $stmt->close();
}
    ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Créer un nouveau sujet - ForumUI</title>
    <link rel="stylesheet" href="style.css">
</head>
<body> 
    <div class="app-container">
<?php require_once(__DIR__ . '/sidebar.php'); ?>    
<?php
//Verifier si l'utilisateur est connécté 
if (isset($_COOKIE['logged_user_name']) && 
isset($_COOKIE['logged_user_email']) && 
isset($_COOKIE['logged_user_password']) && 
isset($_COOKIE['logged_user_id'])) : ?>
<!-- Page créer un nouveau sujet -->
    <main class="main-content">
        <div>
            <header>
                <h1>Créer un nouveau sujet</h1>
                <p class="subtitle">Partagez vos questions ou vos idées avec la communauté.</p>
            </header>
            <div class="add_forum_form">
            <form  method="POST" name="title">
                <div class="category_form_add_forum">
                <div class="titre_form_add_forum"><label><h2>Titre du sujet</h2></label></div>
                  <div><input type="text" name="title" placeholder="Ex: Comment centrer une div en 2026 ?" required></div>
                </div>

                <div class="category_form_add_forum">
                    <div class="titre_form_add_forum"><label><h2>Catégorie (Tag)</h2></label></div>
                    <div><select name="category" required></div>
                        <option value="" disabled selected>Choisir une catégorie...</option>
                        <option value="developpement">Développement</option>
                        <option value="design">Design</option>
                        <option value="general">Général</option>
                    </select>    
                </div>

                <div class="category_form_add_forum">
                    <div class="titre_form_add_forum"><label><h2>Message</h2></label></div>
                <div><textarea name="message" rows="10" placeholder="Décrivez votre sujet en détail..." required></textarea></div>
                </div>
                
                <footer id="footer_add_forum">
                    <a href="index.php" id="btn_annuler_add_forum">Annuler</a>
                    <button type="submit" class="btn-primary" id="btn_publier_le_sujet">Publier le sujet</button>
                </footer>
            </form>
            </div>
        </div>
</main>
<?php 
exit;
else :
?>

<h1>Veuillez vous connecter pour pouvoir créer des nouveaux sujets </h1>

<?php endif;?>

    </div>
</body>
</html>