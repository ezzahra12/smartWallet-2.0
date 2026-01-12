<?php

class Stats {
    private $db;

    public function __construct($pdo) {
        $this->db = $pdo;
    }

    public function totalIncomes($user_id) {
        $stmt = $this->db->prepare(
            "SELECT SUM(amount) FROM incomes WHERE user_id = ?"
        );
        $stmt->execute([$user_id]);
        return $stmt->fetchColumn();
    }

    public function totalExpenses($user_id) {
        $stmt = $this->db->prepare(
            "SELECT SUM(amount) FROM expenses WHERE user_id = ?"
        );
        $stmt->execute([$user_id]);
        return $stmt->fetchColumn();
    }

    public function balance($user_id) {
        return $this->totalIncomes($user_id)- $this->totalExpenses($user_id);
    }
}
