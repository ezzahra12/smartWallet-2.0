<?php

class Category {
    private $db;

    public function __construct() {
        $this->db = Database::getConnexion();
    }

    public function getAll() {
        return $this->db
            ->query("SELECT * FROM categories")
            ->fetchAll();
    }
}
