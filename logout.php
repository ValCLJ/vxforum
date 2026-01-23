<?php 
//suppression des cookies
    setcookie(
    'logged_user_name',
    '',
    [
        'expires' => time() - 3600, 
        'secure' => true, 
        'httponly' => true,
    ]
);
setcookie(
    'logged_user_email',
    '',
    [
        'expires' => time() - 3600, 
        'secure' => true, 
        'httponly' => true,
    ]
);
setcookie(
    'logged_user_password',
    '',
    [
        'expires' => time() - 3600, 
        'secure' => true, 
        'httponly' => true,
    ]
);
setcookie(
    'logged_user_id',
    '',
    [
        'expires' => time() - 3600, 
        'secure' => true, 
        'httponly' => true,
    ]
);

header('Location: index.php');
?>