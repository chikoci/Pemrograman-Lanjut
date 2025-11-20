<?php

class User_model {
    protected $db;

    public function __construct($db) {
        $this->db = $db;
    }

    public function getUserByNim($nim) {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE nim = ?");
        $stmt->execute([$nim]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
?>