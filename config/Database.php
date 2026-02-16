<?php
class Database {
    private $host = 'ma-base-test.cx0eyumy6ucm.eu-west-1.rds.amazonaws.com';
    private $db_name = 'ma_base';
    private $username = 'admin';
    private $password = 'votre_mot_de_passe';
    public $conn;

    public function getConnection() {
        $this->conn = null;
        try {
            $options = [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
                // Optionnel: Activer SSL
                PDO::MYSQL_ATTR_SSL_CA => '/path/to/global-bundle.pem',
                PDO::MYSQL_ATTR_SSL_VERIFY_SERVER_CERT => false
            ];
            
            $this->conn = new PDO(
                "mysql:host=" . $this->host . ";dbname=" . $this->db_name . ";charset=utf8mb4",
                $this->username,
                $this->password,
                $options
            );
        } catch(PDOException $e) {
            error_log("Erreur de connexion DB: " . $e->getMessage());
            die("Erreur de connexion: " . $e->getMessage());
        }
        return $this->conn;
    }
}
?>
