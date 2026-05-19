<?php
// Démarrage de la session pour pouvoir stocker et afficher les messages flash
session_start();

// Sécurité : On définit la fonction d'échappement HTML h() indispensable pour la vue
if (!function_exists('h')) {
    function h($value) {
        return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
    }
}

// Chargement du fichier de configuration pour l'injecter dans Database
$config = require __DIR__ . '/../config/database.php';

// CORRECTION : Orthographe des classes avec deux "s"
require_once __DIR__ . '/../src/Database.php';
require_once __DIR__ . '/../src/RessourceRepository.php';

// Sécurisation et récupération de l'identifiant passé dans l'URL (ex: edit.php?id=3)
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

// Si l'ID est absent ou n'est pas un entier valide, on redirige vers l'index
if (!$id) {
    header('Location: index.php');
    exit;
}

// Initialisation des classes avec injection de la configuration
$database = new Database($config);
$repository = new RessourceRepository($database->getConnection());

// Recherche de la ressource en base de données via la méthode de ton repository
$resource = $repository->findById($id);

// Si aucune ressource ne correspond à cet ID, on informe l'utilisateur et on redirige
if (!$resource) {
    $_SESSION['flash'] = ['type' => 'error', 'message' => 'Ressource introuvable.'];
    header('Location: index.php');
    exit;
}

// Tableau destiné à stocker les messages d'erreur de validation du formulaire
$errors = [];

// Traitement de la soumission du formulaire (Méthode POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Récupération des données du formulaire en nettoyant les espaces superflus
    $title = trim($_POST['title'] ?? '');
    $type = trim($_POST['type'] ?? '');
    $status = trim($_POST['status'] ?? '');
    $borrower = trim($_POST['borrower'] ?? '');

    // Validation des données obligatoires (serveur minimale)
    if (empty($title)) {
        $errors[] = "Le titre est obligatoire.";
    }
    if (empty($type)) {
        $errors[] = "Le type de ressource est obligatoire.";
    }
    if (empty($status)) {
        $errors[] = "Le statut est obligatoire.";
    }

    // Si le formulaire est valide (aucune erreur détectée)
    if (empty($errors)) {
        // On modifie l'état de notre objet existant avec les nouvelles valeurs saisies
        $resource->setTitle($title);
        $resource->setType($type);
        $resource->setStatus($status);
        $resource->setBorrower($borrower);

        // Envoi de l'objet modifié à la méthode de mise à jour du repository
        if ($repository->update($resource)) {
            // Message flash de confirmation en session
            $_SESSION['flash'] = ['type' => 'success', 'message' => 'Ressource modifiée avec succès.'];
            
            // Redirection immédiate vers la liste des ressources
            header('Location: index.php');
            exit;
        } else {
            $errors[] = "Une erreur est survenue lors de l'enregistrement.";
        }
    }
}

// Appel de la vue HTML pour l'affichage de la page de modification
require_once __DIR__ . '/../views/edit.view.php';