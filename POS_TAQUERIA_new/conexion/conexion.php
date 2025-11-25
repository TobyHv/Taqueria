    <?php
    class Database {
        private $host = "localhost";
        private $db_name = "taqueria";
        private $username = "root";
        private $password = "";
        public $conexion;

       public function getConnection(): PDO {
    $this->conexion = null;

    try {
        $this->conexion = new PDO(
            "mysql:host={$this->host};dbname={$this->db_name};charset=utf8mb4",
            $this->username,
            $this->password
        );
        $this->conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    } catch (PDOException $exception) {
        echo "Error de conexión: " . $exception->getMessage();
    }

    return $this->conexion;
}
}
    ?>



