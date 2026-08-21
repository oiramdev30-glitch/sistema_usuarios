<?php
//======================================
// Modelo para la tabla usuarios
// Incluye métodos con filtros y orden para paginación
//=================================
require_once __DIR__ . '/Database.php';

class Usuario
{
    private PDO $conexion;

    public function __construct()
    {
        $this->conexion = Database::getInstancia()->getConexion();
    }

    // ============================================
    // CRUD BÁSICO
    // ============================================

    public function crear(string $nombre, string $correo, string $password, string $rol): bool
    {
        $sql = "INSERT INTO usuarios (nombre, correo, password, rol)
                VALUES (:nombre, :correo, :password, :rol)";
        $stmt = $this->conexion->prepare($sql);
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt->bindParam(':nombre', $nombre);
        $stmt->bindParam(':correo', $correo);
        $stmt->bindParam(':password', $hash);
        $stmt->bindParam(':rol', $rol);
        return $stmt->execute();
    }

    public function obtenerTodos(): array
    {
        $sql = "SELECT id, nombre, correo, rol, fecha_creacion
                FROM usuarios ORDER BY id DESC";
        $stmt = $this->conexion->query($sql);
        return $stmt->fetchAll();
    }

    public function obtenerPorId(int $id): array|false
    {
        $sql = "SELECT id, nombre, correo, rol FROM usuarios WHERE id = :id";
        $stmt = $this->conexion->prepare($sql);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch();
    }

    public function obtenerPorCorreo(string $correo): array|false
    {
        $sql = "SELECT * FROM usuarios WHERE correo = :correo";
        $stmt = $this->conexion->prepare($sql);
        $stmt->bindParam(':correo', $correo);
        $stmt->execute();
        return $stmt->fetch();
    }

    public function actualizar(int $id, string $nombre, string $correo, string $rol): bool
    {
        $sql = "UPDATE usuarios SET nombre = :nombre, correo = :correo, rol = :rol WHERE id = :id";
        $stmt = $this->conexion->prepare($sql);
        $stmt->bindParam(':nombre', $nombre);
        $stmt->bindParam(':correo', $correo);
        $stmt->bindParam(':rol', $rol);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        return $stmt->execute();
    }

    public function actualizarPassword(int $id, string $password): bool
    {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $sql = "UPDATE usuarios SET password = :password WHERE id = :id";
        $stmt = $this->conexion->prepare($sql);
        $stmt->bindParam(':password', $hash);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        return $stmt->execute();
    }

    public function eliminar(int $id): bool
    {
        $sql = "DELETE FROM usuarios WHERE id = :id";
        $stmt = $this->conexion->prepare($sql);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        return $stmt->execute();
    }

    public function correoExiste(string $correo, ?int $excluirId = null): bool
    {
        $sql = "SELECT id FROM usuarios WHERE correo = :correo";
        if ($excluirId !== null) {
            $sql .= " AND id != :id";
        }
        $stmt = $this->conexion->prepare($sql);
        $stmt->bindParam(':correo', $correo);
        if ($excluirId !== null) {
            $stmt->bindParam(':id', $excluirId, PDO::PARAM_INT);
        }
        $stmt->execute();
        return $stmt->fetch() !== false;
    }

    // ============================================
    // MÉTODOS CON FILTROS Y ORDEN (para paginación)
    // ============================================

    /**
     * Cuenta el total de usuarios que coinciden con los filtros
     */
    public function contarFiltrados(string $busqueda = '', string $rol = ''): int
    {
        $sql = "SELECT COUNT(*) as total FROM usuarios";
        $where = [];
        $params = [];

        if ($busqueda !== '') {
            $where[] = "(nombre LIKE :busqueda OR correo LIKE :busqueda)";
            $params[':busqueda'] = '%' . $busqueda . '%';
        }
        if ($rol !== '') {
            $where[] = "rol = :rol";
            $params[':rol'] = $rol;
        }
        if (!empty($where)) {
            $sql .= " WHERE " . implode(' AND ', $where);
        }

        $stmt = $this->conexion->prepare($sql);
        foreach ($params as $key => $value) {
            $stmt->bindValue($key, $value);
        }
        $stmt->execute();
        $resultado = $stmt->fetch();
        return (int) $resultado['total'];
    }

    /**
     * Obtiene un rango de usuarios aplicando filtros y orden
     */
    public function obtenerPaginadosFiltrados(
        int $inicio,
        int $cantidad,
        string $busqueda = '',
        string $rol = '',
        string $ordenColumna = 'id',
        string $ordenDireccion = 'DESC'
    ): array {
        // Construir WHERE
        $sql = "SELECT id, nombre, correo, rol, fecha_creacion FROM usuarios";
        $where = [];
        $params = [];

        if ($busqueda !== '') {
            $where[] = "(nombre LIKE :busqueda OR correo LIKE :busqueda)";
            $params[':busqueda'] = '%' . $busqueda . '%';
        }
        if ($rol !== '') {
            $where[] = "rol = :rol";
            $params[':rol'] = $rol;
        }
        if (!empty($where)) {
            $sql .= " WHERE " . implode(' AND ', $where);
        }

        // Validar columna de orden (seguridad)
        $columnasPermitidas = ['id', 'nombre', 'correo', 'rol'];
        if (!in_array($ordenColumna, $columnasPermitidas)) {
            $ordenColumna = 'id';
        }
        $ordenDireccion = strtoupper($ordenDireccion) === 'ASC' ? 'ASC' : 'DESC';
        $sql .= " ORDER BY $ordenColumna $ordenDireccion";

        // LIMIT
        $sql .= " LIMIT :inicio, :cantidad";

        $stmt = $this->conexion->prepare($sql);
        foreach ($params as $key => $value) {
            $stmt->bindValue($key, $value);
        }
        $stmt->bindParam(':inicio', $inicio, PDO::PARAM_INT);
        $stmt->bindParam(':cantidad', $cantidad, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }
}