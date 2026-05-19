<?php
// Démarrage de la session pour les messages flash
session_start();

// On définit la fonction h() pour la sécurisation de l'affichage (utilisée dans la vue)
if (!function_exists('h')) {
    function h($value) {
        return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
    }
}

// On définit la fonction get_flash() pour que PHP sache ce que c'est à la ligne 39
if (!function_exists('get_flash')) {
    function get_flash() {
        if (isset($_SESSION['flash'])) {
            $flash = $_SESSION['flash'];
            unset($_SESSION['flash']); // On nettoie la session après lecture
            return $flash;
        }
        return null;
    }
}

// Chargement de la configuration de la base de données
$config = require __DIR__ . '/../config/database.php';

// Inclusion des classes POO
require_once __DIR__ . '/../src/Database.php';
require_once __DIR__ . '/../src/RessourceRepository.php';

// Initialisation de la connexion via la classe Database
$database = new Database($config);
$pdo = $database->getConnection();

// Initialisation du Repository avec la connexion PDO
$repository = new RessourceRepository($pdo);

// Récupération des ressources sous forme d'objets
$resources = $repository->findAll();

// Récupération du message flash (La fonction existe désormais plus haut dans le script !)
$flash = get_flash();

// On appelle le fichier de vue pour l'affichage HTML
require_once __DIR__ . '/../views/index.view.php';