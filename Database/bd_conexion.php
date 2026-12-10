<?php
//$saludo ="hola";
//echo $saludo;


class Conexion {
    private $host = 'localhost';
    private $db   = 'frozen';
    private $user = 'root';
    private $pass = '';
    private $charset = 'utf8mb4';
    private $pdo;
    private $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ];

    public function conectar() {
        $dsn = "mysql:host={$this->host};dbname={$this->db};charset={$this->charset}";
        try {
            $this->pdo = new PDO($dsn, $this->user, $this->pass, $this->options);
            return $this->pdo;
        } catch (\PDOException $e) {
            throw new \PDOException($e->getMessage(), (int)$e->getCode());
        }
    }
}


$conex = new mysqli("localhost", "root", "", "frozen");

if ($conex->connect_error) {
    die("Error de conexión: " . $conex->connect_error);
}

$conex->set_charset("utf8mb4");
?>
