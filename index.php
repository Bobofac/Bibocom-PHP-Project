<?php
// Activer l'affichage des erreurs pour le débogage
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Point d'entrée de l'application (Front Controller)

// 1. Inclusion du fichier de démarrage (bootstrap)
require_once __DIR__ . '/app/bootstrap.php';

// 2. Initialisation de la classe Core pour le routage
$init = new Core();
?>