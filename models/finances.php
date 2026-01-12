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
        $sql = "SELECT t.id, t.amount, t.date, t.description, t.category_id, c.name FROM {$this->table} t
        inner join categories c ON c.id = t.category_id  WHERE user_id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$this->user_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

      public function get($id) {
        $sql = "SELECT * FROM {$this->table} WHERE user_id = ? AND id=?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$this->user_id,$id]);
        return $stmt->fetch();
    }

    public function getAvailableCa(){
        $sql="SELECT * from categories c inner join {$this->table} ON c.id={$this->table}.category_id where user_id=?";
         $stmt = $this->db->prepare($sql);
        $stmt->execute([$this->user_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    public function filter($category_id){
        $sql="SELECT * from {$this->table} inner join categories c ON c.id={$this->table}.category_id  where category_id=? and user_id=?";
         $stmt = $this->db->prepare($sql);
        $stmt->execute([$category_id,$this->user_id]);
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
        var_dump($stmt->execute([$id]));
        return ;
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
