<?php
/**
 * Contrôleur EtudiantController
 * Gère la logique pour les étudiants.
 */
class EtudiantController extends Controller {
    private $userModel;
    private $studentsPerPage = 5; // Nombre d'étudiants par page

    public function __construct() {
        // On s'assure que le modèle User est bien chargé car les étudiants sont des utilisateurs
        $this->userModel = $this->model('User');
    }

    /**
     * Affiche la liste des étudiants avec pagination et filtre.
     */
    public function index() {
        // Récupération du numéro de page actuel (par défaut 1)
        $currentPage = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        // Récupération du terme de recherche (par défaut vide)
        $filter = isset($_GET['filter']) ? trim($_GET['filter']) : '';

        // Calcul de l'offset pour la requête SQL
        $offset = ($currentPage - 1) * $this->studentsPerPage;

        // Récupération des étudiants filtrés et paginés
        $etudiants = $this->userModel->getUsersByRole('etudiant', $this->studentsPerPage, $offset, $filter);
        // Récupération du nombre total d'étudiants (pour la pagination)
        $totalEtudiants = $this->userModel->countUsersByRole('etudiant', $filter);

        // Calcul du nombre total de pages
        $totalPages = ceil($totalEtudiants / $this->studentsPerPage);

        // Préparation des données pour la vue
        $data = [
            'etudiants' => $etudiants,
            'currentPage' => $currentPage,
            'totalPages' => $totalPages,
            'filter' => $filter
        ];

        // Chargement de la vue
        $this->view('etudiants/index', $data);
    }
}