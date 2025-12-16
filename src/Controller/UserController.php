<?php
// Contrôleur gérant la logique des utilisateurs

require_once '../config/db.php';
require_once '../src/Model/UserModel.php';
require_once '../src/Model/AvatarModel.php';
require_once '../src/Model/WorldModel.php';

class UserController {
    private $db;
    private $userModel;
    private $avatarModel;
    private $worldModel;

    public function __construct() {
        // Initialisation de la connexion BDD et des modèles
        $database = new Database();
        $this->db = $database->getConnection();
        
        $this->userModel = new UserModel($this->db);
        $this->avatarModel = new AvatarModel($this->db);
        $this->worldModel = new WorldModel($this->db);
    }

    // Affichage de la Landing Page (Accueil)
    public function home() {
        require_once '../src/View/home.php';
    }

    // Affichage de la page de Connexion Admin
    public function adminLogin() {
        // Possibilité d'ajouter ici une logique de vérification de session existante
        require_once '../src/View/admin_login.php';
    }

    // Affichage du formulaire de création d'avatar (anciennement index)
    public function createAvatarForm() {
        // Récupération des données nécessaires pour la vue
        $avatars = $this->avatarModel->findAll();
        $worlds = $this->worldModel->findAll();

        // Inclusion de la vue
        require_once '../src/View/form.php';
    }

    // Traitement du formulaire de création
    public function create() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Récupération des champs
            $username = $_POST['username'] ?? '';
            $password = $_POST['password'] ?? '';
            $idAvatar = $_POST['idAvatar'] ?? null;
            $idWorld = $_POST['idWorld'] ?? null;

            // Validation basique
            if (!empty($username) && !empty($password) && !empty($idAvatar) && !empty($idWorld)) {
                
                // Validation du mot de passe (8 chars, 1 maj, 1 chiffre, 1 spécial)
                if (!preg_match('/^(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{8,}$/', $password)) {
                    $error = "Le mot de passe doit contenir au moins 8 caractères, une majuscule, un chiffre et un caractère spécial.";
                    $this->createAvatarForm(); // Recharge avec erreur
                    return; // Arrêt du script
                }

                // Hachage du mot de passe pour la sécurité (conformément aux contraintes)
                $hashed_password = password_hash($password, PASSWORD_ARGON2ID);

                // Tentative de création
                if ($this->userModel->create($username, $hashed_password, $idAvatar, $idWorld)) {
                    // Redirection vers la page de succès
                    header("Location: index.php?page=success");
                    exit();
                } else {
                    $error = "Erreur lors de l'enregistrement. Ce nom d'utilisateur est peut-être déjà pris.";
                    // On recharge le formulaire avec l'erreur
                    $this->createAvatarForm(); 
                }
            } else {
                $error = "Veuillez remplir tous les champs.";
                $this->createAvatarForm(); // Recharge le formulaire si incomplet
            }
        }
    }

    // Page de succès
    public function success() {
        require_once '../src/View/success.php';
    }
}
