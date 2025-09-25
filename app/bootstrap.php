<?php
// Fichier de démarrage de l'application (bootstrap)

// 1. Chargement de la configuration
require_once 'config/config.php';

// 2. Autoloader pour les classes
// Charge automatiquement les classes depuis les dossiers `libraries`, `controllers` et `models`
spl_autoload_register(function ($className) {
    // Chemin vers les dossiers des classes
    $paths = [
        'libraries/',
        'controllers/',
        'models/'
    ];

    foreach ($paths as $path) {
        $file = APPROOT . '/' . $path . $className . '.php';
        if (file_exists($file)) {
            require_once $file;
            return;
        }
    }
});

// 3. Démarrage de la session
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// 4. Inclusion des helpers ou autres fichiers initiaux si nécessaire
// (Aucun pour le moment)

?>