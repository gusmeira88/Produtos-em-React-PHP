<?php
class Database {
    private $host = 'localhost';
    private $db_name = 'produto_crud';
    private $username = 'root';
    private $password = ''; // XAMPP usa senha vazia por padrão
    private $conn;

    public function connect() {
        if ($this->conn === null) {
            try {
                $this->conn = new PDO(
                    "mysql:host=$this->host;dbname=$this->db_name;charset=utf8",
                    $this->username,
                    $this->password,
                    [
                        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                        PDO::ATTR_EMULATE_PREPARES => false
                    ]
                );
            } catch(PDOException $e) {
                die("Erro de conexão: " . $e->getMessage());
            }
        }
        return $this->conn;
    }

    //  testar conexão
    public function testConnection() {
        try {
            $conn = $this->connect();
            return ['success' => true, 'message' => 'Conectado ao banco com sucesso!'];
        } catch(Exception $e) {
            return ['success' => false, 'error' => $e->getMessage()];
        }
    }
}
?>