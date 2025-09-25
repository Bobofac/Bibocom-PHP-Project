<?php
/*
 * Classe de base pour le routage de l'application
 * Crée les URL et charge le contrôleur principal
 * Format d'URL - /controller/method/params
 */
class Core {
    protected $currentController = 'UserController';
    protected $currentMethod = 'login';
    protected $params = [];

    public function __construct(){
        $url = $this->getUrl();

        // Recherche dans les contrôleurs la première valeur de l'URL
        if(isset($url[0]) && file_exists(APPROOT . '/controllers/' . ucwords($url[0]). 'Controller.php')){
            // Si le contrôleur existe, on le définit comme contrôleur courant
            $this->currentController = ucwords($url[0]). 'Controller';
            // Unset 0 Index
            unset($url[0]);
        }

        // Requiert le contrôleur
        require_once APPROOT . '/controllers/'. $this->currentController . '.php';

        // Instancie la classe du contrôleur
        $this->currentController = new $this->currentController;

        // Vérifie la deuxième partie de l'url (la méthode)
        if(isset($url[1])){
            // Vérifie si la méthode existe dans le contrôleur
            if(method_exists($this->currentController, $url[1])){
                $this->currentMethod = $url[1];
                // Unset 1 index
                unset($url[1]);
            }
        }

        // Récupère les paramètres
        $this->params = $url ? array_values($url) : [];

        // Appelle une callback avec un tableau de paramètres
        call_user_func_array([$this->currentController, $this->currentMethod], $this->params);
    }

    public function getUrl(){
        if(isset($_GET['url'])){
            $url = rtrim($_GET['url'], '/');
            $url = filter_var($url, FILTER_SANITIZE_URL);
            $url = explode('/', $url);
            return $url;
        }
    }
}
?>