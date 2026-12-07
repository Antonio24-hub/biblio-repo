<?php
    namespace app\models;
    class Select {
        private $db;


        public function __construct($db) {
            $this-> db= $db;
        }

        
        public function findByEmail($email): ?array
        {
            $stmt = $this->db->prepare("
                SELECT email
                FROM users
                WHERE email = ?
                LIMIT 1
            ");
            $stmt->execute([$email]);
            return $stmt->fetch() ?: null;
        }


        public function envoyerMessage( $message): bool
        {
            $stmt = $this->db->prepare("
                INSERT INTO messages ( message)
                VALUES ( ?)
            ");
            return $stmt->execute([$message]);
        }
    
    //public function filter
}

?>