<?php
/**
 * Modèle User
 * Gère les interactions avec la table des utilisateurs dans la base de données.
 */
class User {
    private $db;

    /**
     * Constructeur de la classe User.
     * Initialise la connexion à la base de données.
     */
    public function __construct() {
        // On instancie la classe Database pour avoir accès à la base de données
        $this->db = new Database;
    }

    /**
     * Recherche un utilisateur dans la base de données grâce à son adresse e-mail.
     *
     * @param string $email L'adresse e-mail de l'utilisateur à rechercher.
     * @return object|false Retourne l'objet utilisateur si trouvé, sinon false.
     */
    public function findUserByEmail($email) {
        // Préparation de la requête SQL pour sélectionner l'utilisateur par e-mail
        $this->db->query('SELECT * FROM users WHERE email = :email');
        // Liaison de la valeur de l'e-mail au paramètre de la requête
        $this->db->bind(':email', $email);

        // Exécution de la requête et récupération d'un seul enregistrement
        $row = $this->db->single();

        // Vérification si un utilisateur a été trouvé
        if ($this->db->rowCount() > 0) {
            return $row; // Retourne les données de l'utilisateur
        } else {
            return false; // Aucun utilisateur trouvé
        }
    }

    /**
     * Enregistre un nouvel utilisateur dans la base de données.
     *
     * @param array $data Contient les données du nouvel utilisateur (nom, email, mot de passe, etc.).
     * @return bool Retourne true si l'enregistrement est réussi, sinon false.
     */
    public function register($data) {
        // Préparation de la requête d'insertion
        $this->db->query('INSERT INTO users (nom, email, mot_de_passe, adresse, photo, role) VALUES (:nom, :email, :mot_de_passe, :adresse, :photo, :role)');

        // Liaison des données du formulaire aux paramètres de la requête
        $this->db->bind(':nom', $data['nom']);
        $this->db->bind(':email', $data['email']);
        $this->db->bind(':mot_de_passe', $data['mot_de_passe']);
        $this->db->bind(':adresse', $data['adresse']);
        $this->db->bind(':photo', $data['photo']);
        $this->db->bind(':role', $data['role']);

        // Exécution de la requête
        if ($this->db->execute()) {
            return true; // L'utilisateur a été ajouté avec succès
        } else {
            return false; // Échec de l'ajout de l'utilisateur
        }
    }

    /**
     * Tente de connecter un utilisateur en vérifiant son e-mail et son mot de passe.
     *
     * @param string $email L'adresse e-mail fournie par l'utilisateur.
     * @param string $password Le mot de passe fourni par l'utilisateur.
     * @return object|false Retourne l'objet utilisateur si les identifiants sont corrects, sinon false.
     */
    public function login($email, $password) {
        // Recherche de l'utilisateur par e-mail
        $user = $this->findUserByEmail($email);

        // Si aucun utilisateur n'est trouvé avec cet e-mail, la connexion échoue
        if ($user === false) {
            return false;
        }

        // Vérification du mot de passe fourni avec le mot de passe haché en base de données
        $hashed_password = $user->mot_de_passe;
        if (password_verify($password, $hashed_password)) {
            return $user; // Le mot de passe est correct, retourne l'utilisateur
        } else {
            return false; // Le mot de passe est incorrect
        }
    }

    /**
     * Récupère tous les utilisateurs ayant un rôle spécifique.
     *
     * @param string $role Le rôle des utilisateurs à récupérer.
     * @return array La liste des utilisateurs.
     */
    public function getUsersByRole($role, $limit = 0, $offset = 0, $filter = '') {
        $sql = 'SELECT * FROM users WHERE role = :role';
        if (!empty($filter)) {
            $sql .= ' AND (nom LIKE :filter OR email LIKE :filter OR adresse LIKE :filter)';
        }
        $sql .= ' LIMIT :limit OFFSET :offset';

        $this->db->query($sql);
        $this->db->bind(':role', $role);
        if (!empty($filter)) {
            $this->db->bind(':filter', '%' . $filter . '%');
        }
        $this->db->bind(':limit', $limit, PDO::PARAM_INT);
        $this->db->bind(':offset', $offset, PDO::PARAM_INT);
        return $this->db->resultSet();
    }

    /**
     * Compte le nombre d'utilisateurs ayant un rôle spécifique, avec un filtre optionnel.
     *
     * @param string $role Le rôle des utilisateurs à compter.
     * @param string $filter Le terme de recherche pour filtrer les utilisateurs (nom, email, adresse).
     * @return int Le nombre total d'utilisateurs.
     */
    public function countUsersByRole($role, $filter = '') {
        $sql = 'SELECT COUNT(*) FROM users WHERE role = :role';
        if (!empty($filter)) {
            $sql .= ' AND (nom LIKE :filter OR email LIKE :filter OR adresse LIKE :filter)';
        }
        $this->db->query($sql);
        $this->db->bind(':role', $role);
        if (!empty($filter)) {
            $this->db->bind(':filter', '%' . $filter . '%');
        }
        $row = $this->db->single();
        return $row->{'COUNT(*)'};
    }

    /**
     * Récupère un utilisateur par son ID.
     *
     * @param int $id L'ID de l'utilisateur.
     * @return object|false Retourne l'objet utilisateur si trouvé, sinon false.
     */
    public function getUserById($id) {
        $this->db->query('SELECT * FROM users WHERE id = :id');
        $this->db->bind(':id', $id);
        $row = $this->db->single();
        return $row;
    }

    /**
     * Met à jour les informations d'un utilisateur.
     *
     * @param array $data Les données de l'utilisateur à mettre à jour.
     * @return bool True si la mise à jour a réussi, sinon false.
     */
    public function updateUser($data) {
        $this->db->query('UPDATE users SET nom = :nom, email = :email, adresse = :adresse WHERE id = :id');
        $this->db->bind(':id', $data['id']);
        $this->db->bind(':nom', $data['nom']);
        $this->db->bind(':email', $data['email']);
        $this->db->bind(':adresse', $data['adresse']);

        if ($this->db->execute()) {
            return true;
        } else {
            return false;
        }
    }

    /**
     * Change le mot de passe d'un utilisateur.
     *
     * @param array $data Les données pour le changement de mot de passe (id, nouveau mot de passe).
     * @return bool True si le changement a réussi, sinon false.
     */
    public function changePassword($data) {
        $this->db->query('UPDATE users SET mot_de_passe = :mot_de_passe WHERE id = :id');
        $this->db->bind(':id', $data['id']);
        $this->db->bind(':mot_de_passe', $data['new_password']);

        if ($this->db->execute()) {
            return true;
        } else {
            return false;
        }
    }
}
?>