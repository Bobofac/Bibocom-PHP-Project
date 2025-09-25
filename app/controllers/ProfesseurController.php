<?php
/**
 * Contrôleur ProfesseurController
 * Gère la logique pour les professeurs.
 */
class ProfesseurController extends Controller {
    private $userModel;
    private $professorsPerPage = 5; // Nombre de professeurs par page

    public function __construct() {
        // On s'assure que le modèle User est bien chargé car les professeurs sont des utilisateurs
        $this->userModel = $this->model('User');
    }

    /**
     * Affiche la liste des professeurs avec pagination et filtre.
     */
    public function index() {
        // Récupération du numéro de page actuel (par défaut 1)
        $currentPage = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        // Récupération du terme de recherche (par défaut vide)
        $filter = isset($_GET['filter']) ? trim($_GET['filter']) : '';

        // Calcul de l'offset pour la requête SQL
        $offset = ($currentPage - 1) * $this->professorsPerPage;

        // Récupération des professeurs filtrés et paginés
        $professeurs = $this->userModel->getUsersByRole('professeur', $this->professorsPerPage, $offset, $filter);
        // Récupération du nombre total de professeurs (pour la pagination)
        $totalProfesseurs = $this->userModel->countUsersByRole('professeur', $filter);

        // Calcul du nombre total de pages
        $totalPages = ceil($totalProfesseurs / $this->professorsPerPage);

        // Préparation des données pour la vue
        $data = [
            'professeurs' => $professeurs,
            'currentPage' => $currentPage,
            'totalPages' => $totalPages,
            'filter' => $filter
        ];

        // Chargement de la vue
        $this->view('professeurs/index', $data);
    }
}