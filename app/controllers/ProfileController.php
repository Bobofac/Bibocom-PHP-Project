<?php
/**
 * Contrôleur ProfileController
 * Gère la logique pour le profil utilisateur.
 */
class ProfileController extends Controller {
    private $userModel;

    public function __construct() {
        $this->userModel = $this->model('User');
    }

    /**
     * Affiche le profil de l'utilisateur connecté.
     */
    public function index() {
        // Vérifie si l'utilisateur est connecté
        if (!isset($_SESSION['user_id'])) {
            header('Location: ' . URLROOT . '/user/login');
            exit();
        }

        // Récupère les informations de l'utilisateur connecté
        $user = $this->userModel->getUserById($_SESSION['user_id']);

        // Charge la vue du profil avec les données de l'utilisateur
        $this->view('profile/index', ['user' => $user]);
    }

    /**
     * Gère la modification des informations du profil.
     */
    public function edit() {
        if (!isset($_SESSION['user_id'])) {
            header('Location: ' . URLROOT . '/user/login');
            exit();
        }

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $_POST = filter_input_array(INPUT_POST, FILTER_UNSAFE_RAW); // Get raw input
            foreach ($_POST as $key => $value) {
                $_POST[$key] = htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
            }

            $data = [
                'id' => $_SESSION['user_id'],
                'nom' => trim($_POST['nom']),
                'email' => trim($_POST['email']),
                'adresse' => trim($_POST['adresse']),
                'nom_err' => '',
                'email_err' => '',
                'adresse_err' => ''
            ];

            if (empty($data['nom'])) {
                $data['nom_err'] = 'Veuillez entrer votre nom';
            }

            if (empty($data['email'])) {
                $data['email_err'] = 'Veuillez entrer votre email';
            } else {
                $user = $this->userModel->getUserById($data['id']);
                if ($user->email != $data['email'] && $this->userModel->findUserByEmail($data['email'])) {
                    $data['email_err'] = 'Cet email est déjà pris';
                }
            }

            if (empty($data['adresse'])) {
                $data['adresse_err'] = 'Veuillez entrer votre adresse';
            }

            if (empty($data['nom_err']) && empty($data['email_err']) && empty($data['adresse_err'])) {
                if ($this->userModel->updateUser($data)) {
                    $_SESSION['user_email'] = $data['email'];
                    $_SESSION['user_nom'] = $data['nom'];
                    header('Location: ' . URLROOT . '/profile/index?update=success');
                } else {
                    die('Une erreur est survenue lors de la mise à jour du profil.');
                }
            } else {
                $this->view('profile/edit', $data);
            }

        } else {
            $user = $this->userModel->getUserById($_SESSION['user_id']);
            $data = [
                'nom' => $user->nom,
                'email' => $user->email,
                'adresse' => $user->adresse,
                'nom_err' => '',
                'email_err' => '',
                'adresse_err' => ''
            ];
            $this->view('profile/edit', $data);
        }
    }

    public function changePassword() {
        if (!isset($_SESSION['user_id'])) {
            header('Location: ' . URLROOT . '/user/login');
            exit();
        }

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $_POST = filter_input_array(INPUT_POST, FILTER_UNSAFE_RAW); // Get raw input
            foreach ($_POST as $key => $value) {
                $_POST[$key] = htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
            }

            $data = [
                'id' => $_SESSION['user_id'],
                'old_password' => trim($_POST['old_password']),
                'new_password' => trim($_POST['new_password']),
                'confirm_new_password' => trim($_POST['confirm_new_password']),
                'old_password_err' => '',
                'new_password_err' => '',
                'confirm_new_password_err' => ''
            ];

            $user = $this->userModel->getUserById($data['id']);

            if (!password_verify($data['old_password'], $user->mot_de_passe)) {
                $data['old_password_err'] = 'Ancien mot de passe incorrect';
            }

            if (empty($data['new_password'])) {
                $data['new_password_err'] = 'Veuillez entrer un nouveau mot de passe';
            } elseif (strlen($data['new_password']) < 6) {
                $data['new_password_err'] = 'Le nouveau mot de passe doit contenir au moins 6 caractères';
            }

            if (empty($data['confirm_new_password'])) {
                $data['confirm_new_password_err'] = 'Veuillez confirmer le nouveau mot de passe';
            } else {
                if ($data['new_password'] != $data['confirm_new_password']) {
                    $data['confirm_new_password_err'] = 'Les mots de passe ne correspondent pas';
                }
            }

            if (empty($data['old_password_err']) && empty($data['new_password_err']) && empty($data['confirm_new_password_err'])) {
                $data['new_password'] = password_hash($data['new_password'], PASSWORD_DEFAULT);
                if ($this->userModel->changePassword($data)) {
                    header('Location: ' . URLROOT . '/profile/index?password_change=success');
                } else {
                    die('Une erreur est survenue lors du changement de mot de passe.');
                }
            } else {
                $this->view('profile/change_password', $data);
            }

        } else {
            $data = [
                'old_password' => '',
                'new_password' => '',
                'confirm_new_password' => '',
                'old_password_err' => '',
                'new_password_err' => '',
                'confirm_new_password_err' => ''
            ];
            $this->view('profile/change_password', $data);
        }
    }
}