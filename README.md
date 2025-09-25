# Application de Gestion Scolaire - Bibocom Digital

## Description du Projet
Cette application web est un système de gestion scolaire développé pour Bibocom Digital. Elle permet la gestion des utilisateurs (étudiants et professeurs), des notes, et offre une interface claire avec des fonctionnalités d'inscription, de connexion, de gestion de profil, de listes paginées et filtrées.

## Fonctionnalités Implémentées
- **Inscription et Authentification :** Les utilisateurs peuvent s'inscrire avec un formulaire en deux étapes (informations personnelles + rôle) et se connecter.
- **Gestion des Utilisateurs :** Distinction entre étudiants et professeurs.
- **Gestion des Professeurs :** Liste paginée et filtrable des professeurs, avec des placeholders pour voir le profil, modifier et supprimer.
- **Gestion des Étudiants :** Liste paginée et filtrable des étudiants, avec des placeholders pour voir le profil, modifier et supprimer.
- **Gestion des Notes :** Liste paginée et filtrable des notes, avec la possibilité d'ajouter de nouvelles notes.
- **Gestion du Profil :** Les utilisateurs peuvent consulter et modifier leurs informations de profil, ainsi que changer leur mot de passe.
- **Interface Utilisateur :** Sidebar de navigation, formulaires stylisés, tables paginées et filtrables.
- **Animations :** Utilisation de GSAP pour des animations subtiles à l'apparition des éléments de l'interface.

## Technologies Utilisées
- **Backend :** PHP (avec architecture MVC)
- **Base de données :** MySQL (via PDO)
- **Frontend :** HTML5, CSS3
- **JavaScript :** GSAP (pour les animations)

## Installation et Configuration
Suivez ces étapes pour configurer le projet sur votre machine locale.

### Prérequis
- XAMPP (ou un environnement LAMP/WAMP/MAMP équivalent) installé et configuré.
- Un navigateur web moderne.

### Étapes d'Installation
1.  **Cloner le dépôt (ou télécharger les fichiers) :**
    Déplacez tous les fichiers du projet dans le répertoire `htdocs` de votre installation XAMPP (par exemple, `C:\xampp\htdocs\bibocom-project`).

2.  **Configuration de la Base de Données :**
    a.  Démarrez Apache et MySQL via le panneau de contrôle de XAMPP.
    b.  Ouvrez votre terminal ou invite de commande.
    c.  Naviguez jusqu'au répertoire racine de votre projet (`C:\xampp\htdocs\bibocom-project`).
    d.  Exécutez le script SQL pour créer la base de données et les tables :
        ```bash
        C:\xampp\mysql\bin\mysql -u root -p < database.sql
        ```
        (Entrez votre mot de passe MySQL si vous en avez un, par défaut il est vide).

3.  **Accès à l'Application :**
    Ouvrez votre navigateur web et accédez à l'URL suivante :
    ```
    http://localhost/bibocom-project/public/
    ```

## Structure des Dossiers
```
bibocom-project/
├── app/
│   ├── config/             # Fichiers de configuration (ex: base de données)
│   │   └── config.php
│   ├── controllers/        # Contrôleurs (logique métier)
│   │   ├── EtudiantController.php
│   │   ├── NoteController.php
│   │   ├── ProfesseurController.php
│   │   ├── ProfileController.php
│   │   └── UserController.php
│   ├── libraries/          # Classes utilitaires (ex: connexion DB)
│   │   └── Database.php
│   ├── models/             # Modèles (interaction avec la DB)
│   │   ├── Note.php
│   │   └── User.php
│   └── views/              # Vues (interface utilisateur)
│       ├── includes/       # En-têtes, pieds de page, sidebar
│       │   ├── footer.php
│       │   ├── header.php
│       │   └── sidebar.php
│       ├── notes/          # Vues spécifiques aux notes
│       │   ├── add.php
│       │   └── index.php
│       ├── pages/          # Vues des pages générales
│       │   └── index.php
│       ├── professeurs/    # Vues spécifiques aux professeurs
│       │   └── index.php
│       ├── profile/        # Vues spécifiques au profil utilisateur
│       │   ├── change_password.php
│       │   ├── edit.php
│       │   └── index.php
│       └── users/          # Vues spécifiques aux utilisateurs (connexion, inscription)
│           ├── login.php
│           └── register.php
├── public/                 # Point d'entrée public de l'application
│   ├── css/                # Fichiers CSS
│   │   └── style.css
│   ├── images/             # Images et logo
│   │   └── logo.svg
│   ├── js/                 # Fichiers JavaScript
│   │   └── app.js
│   ├── uploads/            # Dossier pour les photos de profil uploadées
│   └── index.php           # Le contrôleur frontal
└── database.sql            # Script de création de la base de données
```

## Utilisation
Après l'installation, vous pouvez :
- Vous inscrire en tant qu'étudiant ou professeur.
- Vous connecter avec vos identifiants.
- Naviguer entre les différentes sections (Accueil, Professeurs, Étudiants, Notes, Profil).
- Ajouter des notes.
- Filtrer et paginer les listes de professeurs, étudiants et notes.
- Mettre à jour votre profil et changer votre mot de passe.

## Contact
Pour toute question ou suggestion, veuillez contacter [Votre Nom/Email].
