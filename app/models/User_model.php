<?php

class User_model {
    private $dbh;
    private $stmt;

    public function __construct()
    {
        $dsn = 'mysql:host=localhost;dbname=phpmvc';

        try {
            $this->dbh = new PDO($dsn, 'root', '');
            $this->dbh->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch(PDOException $e) {
            die($e->getMessage());
        }
    }

    // --- INI FUNGSI YANG HILANG/ERROR TADI ---
    public function getUserByUsername($username)
    {
        $query = "SELECT * FROM user WHERE username = :username";
        
        $this->stmt = $this->dbh->prepare($query);
        $this->stmt->bindValue(':username', $username);
        $this->stmt->execute();
        
        // Mengembalikan 1 baris data user (atau false jika tidak ketemu)
        return $this->stmt->fetch(PDO::FETCH_ASSOC);
    }
}