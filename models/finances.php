<?php
abstract class Finances {
    protected $db;
    protected $table;

    protected $amount;
    protected $desc;
    protected $date;
    protected $category_id;
    protected $user_id;

    public function __construct(
        $table,
        $amount,
        $desc,
        $date,
        $category_id,
        $user_id
    ) {
        $this->db = Database::getConnexion();
        $this->table = $table;
        $this->amount = $amount;
        $this->desc = $desc;
        $this->date = $date;
        $this->category_id = $category_id;
        $this->user_id = $user_id;
    }

    protected function validateAmount() {
        if ($this->amount <= 0) {
            throw new Exception("Montant invalide");
        }
    }

    public function create() {
        $this->validateAmount();

        $sql = "INSERT INTO {$this->table}
                (amount, description, date, category_id, user_id)
                VALUES (?, ?, ?, ?, ?)";
        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            $this->amount,
            $this->desc,
            $this->date,
            $this->category_id,
            $this->user_id
        ]);
    }

    public function getAll() {
        $sql = "SELECT * FROM {$this->table} WHERE user_id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$this->user_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getAmounts() {
        $sql = "SELECT amount FROM {$this->table} WHERE user_id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$this->user_id]);
        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    }

    public function getTotal() {
        $sql = "SELECT SUM(amount) FROM {$this->table} WHERE user_id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$this->user_id]);
        return $stmt->fetchColumn() ?? 0;
    }

    public function delete($id) {
        $sql = "DELETE FROM {$this->table} WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$id]);
    }

    public function update($id){
        $sql= "UPDATE  {$this->table} SET  amount=? , description=?, date=?, category_id=?, user_id=?";
         $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            $this->amount,
            $this->desc,
            $this->date,
            $this->category_id,
            $this->user_id
        ]);
    }
}
