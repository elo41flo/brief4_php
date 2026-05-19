<?php

class Ressource {
    // Propriétés privées correspondantes aux colonnes de ta table SQL
    private $id;
    private $title;
    private $type;
    private $status;
    private $borrower;
    private $created_at;

    public function getId() {
        return $this->id;
    }

    public function getTitle() {
        return $this->title;
    }

    public function getType() {
        return $this->type;
    }

    public function getStatus() {
        return $this->status;
    }

    public function getBorrower() {
        return $this->borrower;
    }

    public function getCreatedAt() {
        return $this->created_at;
    }

    public function setId($id) {
        $this->id = $id;
    }

    public function setTitle($title) {
        $this->title = $title;
    }

    public function setType($type) {
        $this->type = $type;
    }

    public function setStatus($status) {
        $this->status = $status;
    }

    public function setBorrower($borrower) {
        $this->borrower = $borrower;
    }

    public function setCreatedAt($created_at) {
        $this->created_at = $created_at;
    }
}