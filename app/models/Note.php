<?php
/**
 * Modèle Note
 * Gère les interactions avec la table des notes dans la base de données.
 */
class Note {
    private $db;

    /**
     * Constructeur de la classe Note.
     * Initialise la connexion à la base de données.
     */
    public function __construct() {
        $this->db = new Database;
    }

    /**
     * Récupère toutes les notes de la base de données.
     *
     * @return array La liste de toutes les notes.
     */
    public function getNotes($limit = 0, $offset = 0, $filterModule = '', $filterSemestre = '') {
        $sql = 'SELECT notes.*, users.nom as user_nom FROM notes JOIN users ON notes.user_id = users.id';
        $conditions = [];
        if (!empty($filterModule)) {
            $conditions[] = 'module LIKE :filterModule';
        }
        if (!empty($filterSemestre)) {
            $conditions[] = 'semestre LIKE :filterSemestre';
        }

        if (!empty($conditions)) {
            $sql .= ' WHERE ' . implode(' AND ', $conditions);
        }

        $sql .= ' ORDER BY notes.created_at DESC';

        if ($limit > 0) {
            $sql .= ' LIMIT :limit OFFSET :offset';
        }

        $this->db->query($sql);

        if (!empty($filterModule)) {
            $this->db->bind(':filterModule', '%' . $filterModule . '%');
        }
        if (!empty($filterSemestre)) {
            $this->db->bind(':filterSemestre', '%' . $filterSemestre . '%');
        }

        if ($limit > 0) {
            $this->db->bind(':limit', $limit, PDO::PARAM_INT);
            $this->db->bind(':offset', $offset, PDO::PARAM_INT);
        }

        return $this->db->resultSet();
    }

    /**
     * Compte le nombre total de notes, avec des filtres optionnels.
     *
     * @param string $filterModule Le terme de recherche pour filtrer par module.
     * @param string $filterSemestre Le terme de recherche pour filtrer par semestre.
     * @return int Le nombre total de notes.
     */
    public function countNotes($filterModule = '', $filterSemestre = '') {
        $sql = 'SELECT COUNT(*) FROM notes';
        $conditions = [];
        if (!empty($filterModule)) {
            $conditions[] = 'module LIKE :filterModule';
        }
        if (!empty($filterSemestre)) {
            $conditions[] = 'semestre LIKE :filterSemestre';
        }

        if (!empty($conditions)) {
            $sql .= ' WHERE ' . implode(' AND ', $conditions);
        }

        $this->db->query($sql);

        if (!empty($filterModule)) {
            $this->db->bind(':filterModule', '%' . $filterModule . '%');
        }
        if (!empty($filterSemestre)) {
            $this->db->bind(':filterSemestre', '%' . $filterSemestre . '%');
        }

        $row = $this->db->single();
        return $row->{'COUNT(*)'};
    }

    /**
     * Ajoute une nouvelle note à la base de données.
     *
     * @param array $data Contient les données de la nouvelle note (user_id, module, note, semestre).
     * @return bool Retourne true si l'ajout est réussi, sinon false.
     */
    public function addNote($data) {
        $this->db->query('INSERT INTO notes (user_id, module, note, semestre) VALUES (:user_id, :module, :note, :semestre)');

        $this->db->bind(':user_id', $data['user_id']);
        $this->db->bind(':module', $data['module']);
        $this->db->bind(':note', $data['note']);
        $this->db->bind(':semestre', $data['semestre']);

        if ($this->db->execute()) {
            return true;
        } else {
            return false;
        }
    }
}
?>