<?php
session_start();

if (isset($_GET['action'])) {
    
    // ... Ta logique de connexion (email/password) ...
    $_SESSION['user_id'] = 1;
    $_SESSION['user_name'] = "Candidat E-DEC";

    // Valeur de secours : l'index
    $redirectTo = "index.php"; 

    // Si le formulaire nous a envoyé une destination (ex: demande-en-ligne.php)
    if (isset($_POST['redirect_to']) && !empty($_POST['redirect_to'])) {
        $redirectTo = $_POST['redirect_to'];
    }

    // Redirection finale
    header("Location: " . $redirectTo);
    exit();

} else {
    header("Location: index.php");
    exit();
}