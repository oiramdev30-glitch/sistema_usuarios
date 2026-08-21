<?php
/**
 * Conexión a BD usando patrón Singleton
 */
require_once __DIR__ . '/../config/config.php';

    // ==========================================
    // CONEXIÓN A BASE DE DATOS CON PATRÓN SINGLETON
    // Una sola instancia para toda la aplicación
    // ==========================================
class Database
{
    private static ?Database $instancia = null;
    private PDO $conexion;
     //=============================================
     // Constructor privado - evita que se cree más de una instancia
     // Solo se llama desde getInstancia()
     //=============================================
    private function __construct()
    {
        $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=' . DB_CHARSET;

        try {
            $this->conexion = new PDO($dsn, DB_USER, DB_PASS, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ]);
        } catch (PDOException $e) {
            die('Error de conexión: ' . $e->getMessage());
        }
    }

    public static function getInstancia(): Database
    {
        if (self::$instancia === null) {
            self::$instancia = new Database();
        }
        return self::$instancia;
    }

    public function getConexion(): PDO
        // Devuelve el objeto PDO listo para ejecutar consultas
    {
        return $this->conexion;
    }

    private function __clone() {}
}