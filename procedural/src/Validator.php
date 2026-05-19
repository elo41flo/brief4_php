<?php
// Fichier : src/Validator.php

class Validator {
    // Propriété privée pour accumuler les messages d'erreur rencontrés
    private $errors = [];

    // Méthode pour valider les données d'un formulaire de ressource
    public function validate(array $data) {
        // On s'assure de repartir avec un tableau d'erreurs vide à chaque validation
        $this->errors = [];

        // Vérification du titre
        $title = trim($data['title'] ?? '');
        if (empty($title)) {
            $this->errors[] = "Le titre est obligatoire.";
        }

        // Vérification du type
        $type = trim($data['type'] ?? '');
        if (empty($type)) {
            $this->errors[] = "Le type de ressource est obligatoire.";
        }

        // Vérification du statut
        $status = trim($data['status'] ?? '');
        if (empty($status)) {
            $this->errors[] = "Le statut est obligatoire.";
        }

        // Retourne true s'il n'y a aucune erreur, sinon false
        return empty($this->errors);
    }

    // Getter pour récupérer la liste des erreurs depuis l'extérieur de la classe
    public function getErrors() {
        return $this->errors;
    }
}