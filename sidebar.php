<head>
    <link rel="stylesheet" href="style.css">
</head>
<aside class="sidebar">
            <!-- contient tout le menu haut et millieu de la sidebar -->
            <div class="sidebar-top">
                <a href="index.php"><div class="logo">
                    <div class="logo-icon">F</div>
                    <span>VxForum</span>
                </div>

                <nav class="nav-menu">
                    <a href="#" class="nav-item active">
                        <i class="ri-layout-grid-fill"></i> Tout voir
                    </a>
                    
                    <div class="nav-category">CATÉGORIES</div>

                    <a href="#" class="nav-item">
                        <i class="ri-chat-1-line"></i> Général
                    </a>
                    <a href="#" class="nav-item">
                        <i class="ri-code-s-slash-line"></i> Développement
                    </a>
                    <a href="#" class="nav-item">
                        <i class="ri-palette-line"></i> Design
                    </a>
                </nav>
            </div>
            <!-- conteneur bas de la sidebar profil utilisateur-->
             <a href="user_page.php">
            <div class="user-profile">
                <div class="avatar-placeholder">GU</div>
                <div class="user-info">
                    <span class="user-name">
                        <?php 
                        if(isset($_COOKIE['logged_user_name'])){
                            echo $_COOKIE['logged_user_name'];
                        } else {
                            echo "Se connecter";
                        }
                        ?>
                    </span>
                    <span class="user-status"><?php 
                        if(isset($_COOKIE['logged_user_name'])){
                            echo "En ligne";
                        } else {
                            echo "";
                        }
                        ?></span>
                </div>
            </div> </a>
        </aside>