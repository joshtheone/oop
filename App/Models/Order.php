<?php
class Order {
    public $id;
    public $user_id;
    public $item;

    public function __construct($id = null, $user_id = null, $item = null){
        $this->id = $id;
        $this->user_id = $user_id;
        $this->item = $item;
    }

    public function create(){
        $db = db();
        $sql = "INSERT INTO orders (user_id, item) VALUES (:user_id, :item)";
        $stmt = $db->prepare($sql);
        $stmt->execute([
            ':user_id' => $this->user_id,
            ':item' => $this->item
        ]);
    }

    public function find($id = null) {
        $id = $this->id ?? $id;
        $db = db();
        $sql = "SELECT * FROM orders WHERE id = :id";
        $stmt = $db->prepare($sql);
        $stmt->execute([':id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function all(){
        $db = db();
        $sql = "SELECT * FROM orders";
        $stmt = $db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function delete(){
        $db = db();
        $sql = "DELETE FROM orders WHERE id = :id";
        $stmt = $db->prepare($sql);
        $stmt->execute([':id' => $this->id]);
    }

    public function where($column, $value){
        $db = db();
        $sql = "SELECT * FROM orders WHERE $column = :value";
        $stmt = $db->prepare($sql);
        $stmt->execute([':value' => $value]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
