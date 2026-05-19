<?php
// Démarrage de la session pour enregistrer le message de confirmation (flash)
session_start();

// Chargement du fichier de configuration pour l'injecter dans Database
$config = require __DIR__ . '/../config/database.php';

require_once __DIR__ . '/../src/Database.php';
require_once __DIR__ . '/../src/RessourceRepository.php';

// Sécurité : On accepte uniquement les requêtes provenant d'un formulaire soumis en POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Récupération et validation de l'ID envoyé par le formulaire caché de l'index
    $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

    // Si l'ID est un entier valide, on procède à la suppression
    if ($id) {
        $database = new Database($config);
        $repository = new RessourceRepository($database->getConnection());

        // Appel de la méthode de suppression (avec l'orthographe RessourceRepository)
        if ($repository->delete($id)) {
            // Configuration du message de succès en session
            $_SESSION['flash'] = ['type' => 'success', 'message' => 'Ressource supprimée avec succès.'];
        } else {
            // Configuration du message d'erreur si la requête SQL échoue
            $_SESSION['flash'] = ['type' => 'error', 'message' => 'Impossible de supprimer la ressource.'];
        }
    } else {
        // Message si l'ID transmis est corrompu ou invalide
        $_SESSION['flash'] = ['type' => 'error', 'message' => 'Identifiant de ressource invalide.'];
    }
}

// Redirection systématique vers la page d'accueil pour réafficher le tableau à jour
header('Location: index.php');
exit;

?>