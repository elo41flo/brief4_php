<?php
require_once __DIR__ . '/Ressource.php';

class RessourceRepository {
    // Propriété privée pour stocker la connexion PDO
    private PDO $pdo;

    // Le constructeur reçoit l'instance PDO de la base de données
    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
    }

    // Méthode pour récupérer toutes les ressources (utile pour l'index)
    public function findAll(): array {
        $sql = 'SELECT * FROM resources ORDER BY created_at DESC';
        $statement = $this->pdo->query($sql);
        // On utilise la classe avec deux "s" pour le mapping PDO
        return $statement->fetchAll(PDO::FETCH_CLASS, 'Ressource');
    }

    // Récupérer une ressource unique par son ID pour alimenter le formulaire de modification
    public function findById(int $id): ?Ressource {
        // Requête SQL pour cibler une ligne précise via son identifiant unique
        $sql = 'SELECT * FROM resources WHERE id = :id LIMIT 1';
        
        // Utilisation d'une requête préparée pour sécuriser le paramètre ID passé par l'URL
        $statement = $this->pdo->prepare($sql);
        $statement->execute(['id' => $id]);
        
        // CORRECTION ICI : On utilise 'Ressource' (deux "s") pour correspondre à ton entité
        return $statement->fetchObject('Ressource') ?: null;
    }

    // Mettre à jour les données d'une ressource existante
    public function update(Ressource $resource): bool {
        // Requête de mise à jour des champs modifiables
        $sql = 'UPDATE resources 
                SET title = :title, type = :type, status = :status, borrower = :borrower 
                WHERE id = :id';
        
        $statement = $this->pdo->prepare($sql);
        
        // Exécution de la requête avec les données extraites de l'objet Ressource via ses getters
        return $statement->execute([
            'title'    => $resource->getTitle(),
            'type'     => $resource->getType(),
            'status'   => $resource->getStatus(),
            'borrower' => $resource->getBorrower() ?: null, // Assure le passage à NULL si le champ est vidé
            'id'       => $resource->getId() // L'identifiant sert de condition dans le WHERE
        ]);
    }

    // Supprimer définitivement une ressource de la base
    public function delete(int $id): bool {
        // Requête de suppression ciblée
        $sql = 'DELETE FROM resources WHERE id = :id';
        
        $statement = $this->pdo->prepare($sql);
        
        // Exécution de la suppression sécurisée
        return $statement->execute(['id' => $id]);
    }
}