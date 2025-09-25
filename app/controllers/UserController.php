<?php
/**
 * Contrôleur UserController
 * Gère la logique métier pour tout ce qui concerne les utilisateurs (inscription, connexion, etc.).
 */
class UserController extends Controller {
    private $userModel;

    /**
     * Constructeur de la classe UserController.
     * Initialise le modèle User pour interagir avec la base de données.
     */
    public function __construct() {
        $this->userModel = $this->model('User');
    }

    /**
     * Affiche la page d'accueil.
     * Si l'utilisateur n'est pas connecté, il est redirigé vers la page de connexion.
     */
    public function index() {
        // Vérifie si l'utilisateur est connecté
        if (!isset($_SESSION['user_id'])) {
            header('Location: ' . URLROOT . '/user/login');
            exit();
        }
        // Charge la vue de la page d'accueil
        $this->view('pages/index');
    }

    /**
     * Gère l'inscription d'un nouvel utilisateur.
     * Affiche le formulaire d'inscription et traite les données soumises.
     */
    public function register() {
        $data = [
            'nom' => '',
            'email' => '',
            'mot_de_passe' => '',
            'confirm_mot_de_passe' => '',
            'adresse' => '',
            'photo' => '',
            'role' => '',
            'nom_err' => '',
            'email_err' => '',
            'mot_de_passe_err' => '',
            'confirm_mot_de_passe_err' => '',
            'adresse_err' => '',
            'photo_err' => ''
        ];

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $_POST = filter_input_array(INPUT_POST, FILTER_UNSAFE_RAW); // Get raw input
            foreach ($_POST as $key => $value) {
                $_POST[$key] = htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
            }

            $data = [
                'nom' => trim($_POST['nom']),
                'email' => trim($_POST['email']),
                'mot_de_passe' => trim($_POST['mot_de_passe']),
                'confirm_mot_de_passe' => trim($_POST['confirm_mot_de_passe']),
                'adresse' => trim($_POST['adresse']),
                'photo' => '',
                'role' => trim($_POST['role']),
                'nom_err' => '',
                'email_err' => '',
                'mot_de_passe_err' => '',
                'confirm_mot_de_passe_err' => '',
                'adresse_err' => '',
                'photo_err' => ''
            ];

            if (empty($data['nom'])) {
                $data['nom_err'] = 'Veuillez entrer votre nom';
            }

            if (empty($data['email'])) {
                $data['email_err'] = 'Veuillez entrer votre email';
            } else {
                if ($this->userModel->findUserByEmail($data['email'])) {
                    $data['email_err'] = 'Cet email est déjà pris';
                }
            }

            if (empty($data['mot_de_passe'])) {
                $data['mot_de_passe_err'] = 'Veuillez entrer un mot de passe';
            } elseif (strlen($data['mot_de_passe']) < 6) {
                $data['mot_de_passe_err'] = 'Le mot de passe doit contenir au moins 6 caractères';
            }

            if (empty($data['confirm_mot_de_passe'])) {
                $data['confirm_mot_de_passe_err'] = 'Veuillez confirmer le mot de passe';
            } else {
                if ($data['mot_de_passe'] != $data['confirm_mot_de_passe']) {
                    $data['confirm_mot_de_passe_err'] = 'Les mots de passe ne correspondent pas';
                }
            }

            if (empty($data['adresse'])) {
                $data['adresse_err'] = 'Veuillez entrer votre adresse';
            }

            if (isset($_FILES['photo']) && $_FILES['photo']['error'] == 0) {
                $photo_name = $_FILES['photo']['name'];
                $photo_tmp_name = $_FILES['photo']['tmp_name'];
                $photo_size = $_FILES['photo']['size'];
                $photo_error = $_FILES['photo']['error'];
                $photo_type = $_FILES['photo']['type'];

                $photo_ext = explode('.', $photo_name);
                $photo_actual_ext = strtolower(end($photo_ext));

                $allowed = array('jpg', 'jpeg', 'png');

                if (in_array($photo_actual_ext, $allowed)) {
                    if ($photo_error === 0) {
                        if ($photo_size < 1000000) { // 1MB
                            $photo_new_name = uniqid('', true) . "." . $photo_actual_ext;
                            $photo_destination = 'public/uploads/' . $photo_new_name;
                            move_uploaded_file($photo_tmp_name, $photo_destination);
                            $data['photo'] = $photo_new_name;
                        } else {
                            $data['photo_err'] = "Votre fichier est trop volumineux !";
                        }
                    } else {
                        $data['photo_err'] = "Il y a eu une erreur lors de l'upload de votre fichier !";
                    }
                } else {
                    $data['photo_err'] = "Vous ne pouvez pas uploader des fichiers de ce type !";
                }
            }

            if (empty($data['nom_err']) && empty($data['email_err']) && empty($data['mot_de_passe_err']) && empty($data['confirm_mot_de_passe_err']) && empty($data['adresse_err']) && empty($data['photo_err'])) {
                $data['mot_de_passe'] = password_hash($data['mot_de_passe'], PASSWORD_DEFAULT);

                if ($this->userModel->register($data)) {
                    header('Location: ' . URLROOT . '/user/login?register=success');
                    exit();
                } else {
                    header('Location: ' . URLROOT . '/user/register?error=registrationfailed');
                    exit();
                }
            } else {
                $this->view('users/register', $data);
            }
        } else {
            $this->view('users/register', $data);
        }
    }

    /**
     * Gère la connexion d'un utilisateur.
     * Affiche le formulaire de connexion et traite les données soumises.
     */
    public function login() {
        $data = [
            'email' => '',
            'mot_de_passe' => '',
            'email_err' => '',
            'mot_de_passe_err' => ''
        ];

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $_POST = filter_input_array(INPUT_POST, FILTER_UNSAFE_RAW); // Get raw input
            foreach ($_POST as $key => $value) {
                $_POST[$key] = htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
            }
            $data = [
                'email' => trim($_POST['email']),
                'mot_de_passe' => trim($_POST['mot_de_passe']),
                'email_err' => '',
                'mot_de_passe_err' => ''
            ];

            if (empty($data['email'])) {
                $data['email_err'] = 'Veuillez entrer votre email';
            }

            if (empty($data['mot_de_passe'])) {
                $data['mot_de_passe_err'] = 'Veuillez entrer votre mot de passe';
            }

            if ($this->userModel->findUserByEmail($data['email'])) {
                // User found
            } else {
                // User not found
                $data['email_err'] = 'Aucun utilisateur trouvé';
            }

            if (empty($data['email_err']) && empty($data['mot_de_passe_err'])) {
                $loggedInUser = $this->userModel->login($data['email'], $data['mot_de_passe']);

                if ($loggedInUser) {
                    $this->createUserSession($loggedInUser);
                } else {
                    $data['mot_de_passe_err'] = 'Mot de passe incorrect';
                    $this->view('users/login', $data);
                }
            } else {
                $this->view('users/login', $data);
            }
        } else {
            $this->view('users/login', $data);
        }
    }

    /**
     * Crée une session pour l'utilisateur connecté.
     * @param object $user L'objet utilisateur contenant les informations à stocker en session.
     */
    public function createUserSession($user) {
        $_SESSION['user_id'] = $user->id;
        $_SESSION['user_email'] = $user->email;
        $_SESSION['user_nom'] = $user->nom;
        $_SESSION['user_role'] = $user->role;
        header('Location: ' . URLROOT);
        exit();
    }

    /**
     * Gère la déconnexion de l'utilisateur.
     * Détruit la session et redirige vers la page de connexion.
     */
    public function logout() {
        unset($_SESSION['user_id']);
        unset($_SESSION['user_email']);
        unset($_SESSION['user_nom']);
        unset($_SESSION['user_role']);
        session_destroy();
        header('Location: ' . URLROOT . '/user/login');
        exit();
    }
}