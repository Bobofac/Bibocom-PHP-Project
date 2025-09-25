<?php
/*
 * Classe de base pour les contrôleurs
 * Charge les modèles et les vues
 */
class Controller {
    // Charge le modèle
    public function model($model){
        // Requiert le fichier du modèle
        require_once APPROOT . '/models/' . $model . '.php';

        // Instancie le modèle
        return new $model();
    }

    // Charge la vue
    public function view($view, $data = []){
        // Vérifie si le fichier de la vue existe
        if(file_exists(APPROOT . '/views/' . $view . '.php')){
            require_once APPROOT . '/views/' . $view . '.php';
        } else {
            // Si la vue n'existe pas
            die('La vue n\'existe pas');
        }
    }
}
?>