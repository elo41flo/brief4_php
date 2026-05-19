<?php
// Démarrage de la session pour les messages flash
session_start();

// Sécurité : On définit la fonction d'échappement HTML h() indispensable pour la vue
if (!function_exists('h')) {
    function h($value) {
        return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
    }
}

// Chargement du fichier de configuration pour l'injecter dans Database
$config = require __DIR__ . '/../config/database.php';

require_once __DIR__ . '/../src/Database.php';
require_once __DIR__ . '/../src/RessourceRepository.php';
require_once __DIR__ . '/../src/Ressource.php';
require_once __DIR__ . '/../src/Validator.php';

$errors = [];
$fields = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Récupération des données brutes saisies dans le formulaire
    $fields = $_POST;

    // Instanciation du Validator pour vérifier les champs obligatoires
    $validator = new Validator();

    // Lancement de la validation des données
    if ($validator->validate($fields)) {
        
        $database = new Database($config);
        $repository = new RessourceRepository($database->getConnection());

        $resource = new Ressource();
        $resource->setTitle(trim($fields['title']));
        $resource->setType(trim($fields['type']));
        $resource->setStatus(trim($fields['status']));
        $resource->setBorrower(trim($fields['borrower']));

        // Envoi de l'objet hydraté à la méthode save() du repository
        if ($repository->save($resource)) {
            $_SESSION['flash'] = ['type' => 'success', 'message' => 'Ressource ajoutée avec succès.'];
            header('Location: index.php');
            exit;
        } else {
            $errors[] = "Une erreur est survenue lors de l'enregistrement.";
        }
    } else {
        // En cas d'erreur de saisie, on récupère le tableau d'erreurs généré par le Validator
        $errors = $validator->getErrors();
    }
}

// Appel de la vue HTML pour afficher le formulaire d'ajout
require_once __DIR__ . '/../views/create.view.php';