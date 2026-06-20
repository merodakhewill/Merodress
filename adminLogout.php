<?php
session_start();

// Vider toutes les variables de session
$_SESSION = [];

// Détruire la session
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// Détruire la session côté serveur
session_destroy();

// Rediriger vers la page de login admin
header("Location: adminpage.php");
exit;
?>