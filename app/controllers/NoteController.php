<?php
/**
 * Contrôleur NoteController
 * Gère la logique pour les notes.
 */
class NoteController extends Controller {
    private $noteModel;
    private $userModel;
    private $notesPerPage = 5; // Nombre de notes par page

    public function __construct() {
        $this->noteModel = $this->model('Note');
        $this->userModel = $this->model('User'); // Pour récupérer les étudiants lors de l'ajout d'une note
    }

    /**
     * Affiche la liste des notes avec pagination et filtres.
     */
    public function index() {
        // Récupération du numéro de page actuel (par défaut 1)
        $currentPage = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        // Récupération des termes de recherche
        $filterModule = isset($_GET['module']) ? trim($_GET['module']) : '';
        $filterSemestre = isset($_GET['semestre']) ? trim($_GET['semestre']) : '';

        // Calcul de l'offset pour la requête SQL
        $offset = ($currentPage - 1) * $this->notesPerPage;

        // Récupération des notes filtrées et paginées
        $notes = $this->noteModel->getNotes($this->notesPerPage, $offset, $filterModule, $filterSemestre);
        // Récupération du nombre total de notes (pour la pagination)
        $totalNotes = $this->noteModel->countNotes($filterModule, $filterSemestre);

        // Calcul du nombre total de pages
        $totalPages = ceil($totalNotes / $this->notesPerPage);

        // Préparation des données pour la vue
        $data = [
            'notes' => $notes,
            'currentPage' => $currentPage,
            'totalPages' => $totalPages,
            'filterModule' => $filterModule,
            'filterSemestre' => $filterSemestre
        ];

        // Chargement de la vue
        $this->view('notes/index', $data);
    }

    /**
     * Gère l'ajout d'une nouvelle note.
     */
    public function add() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $_POST = filter_input_array(INPUT_POST, FILTER_UNSAFE_RAW); // Get raw input
            foreach ($_POST as $key => $value) {
                $_POST[$key] = htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
            }

            $data = [
                'user_id' => trim($_POST['user_id']),
                'module' => trim($_POST['module']),
                'note' => trim($_POST['note']),
                'semestre' => trim($_POST['semestre']),
                'user_id_err' => '',
                'module_err' => '',
                'note_err' => '',
                'semestre_err' => ''
            ];

            // Validate data
            if (empty($data['user_id'])) {
                $data['user_id_err'] = 'Veuillez sélectionner un étudiant';
            }
            if (empty($data['module'])) {
                $data['module_err'] = 'Veuillez entrer le module';
            }
            if (empty($data['note'])) {
                $data['note_err'] = 'Veuillez entrer la note';
            } elseif (!is_numeric($data['note']) || $data['note'] < 0 || $data['note'] > 20) {
                $data['note_err'] = 'Veuillez entrer une note valide entre 0 et 20';
            }
            if (empty($data['semestre'])) {
                $data['semestre_err'] = 'Veuillez entrer le semestre';
            }

            // Make sure no errors
            if (empty($data['user_id_err']) && empty($data['module_err']) && empty($data['note_err']) && empty($data['semestre_err'])) {
                if ($this->noteModel->addNote($data)) {
                    header('Location: ' . URLROOT . '/note/index?add=success');
                } else {
                    die('Une erreur est survenue lors de l\'ajout de la note.');
                }
            } else {
                // Load view with errors
                $data['etudiants'] = $this->userModel->getUsersByRole('etudiant');
                $this->view('notes/add', $data);
            }

        } else {
            $etudiants = $this->userModel->getUsersByRole('etudiant');
            $data = [
                'user_id' => '',
                'module' => '',
                'note' => '',
                'semestre' => '',
                'etudiants' => $etudiants
            ];
            $this->view('notes/add', $data);
        }
    }
}