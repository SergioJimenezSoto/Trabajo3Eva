<?php
class GestorPDO {
    private $db;

    public function __construct() {
        $this->db = Conexion::getInstancia();
    }

    public function obtenerPublicaciones() {
        $stmt = $this->db->query("SELECT * FROM publicaciones");
        $resultados = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $objetos = [];

        foreach ($resultados as $res) {
            // Aquí aplicamos la lógica de herencia: convertimos cada fila en un objeto
            if ($res['tipo'] === 'Libro') {
                $objetos[] = new Libro($res['id'], $res['titulo'], $res['precio'], $res['dato_extra']);
            } else {
                $objetos[] = new Revista($res['id'], $res['titulo'], $res['precio'], $res['dato_extra']);
            }
        }
        return $objetos;
    }

    // ... (Mantén el resto de métodos: crear, editar, eliminar, registrarUsuario, verificarUsuario, actualizarColor)
    
    public function obtenerPublicacion($id) {
        $stmt = $this->db->prepare("SELECT * FROM publicaciones WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function crearPublicacion($tipo, $titulo, $precio, $dato_extra) {
        $stmt = $this->db->prepare("INSERT INTO publicaciones (tipo, titulo, precio, dato_extra) VALUES (?, ?, ?, ?)");
        return $stmt->execute([$tipo, $titulo, $precio, $dato_extra]);
    }

    public function editarPublicacion($id, $titulo, $precio, $dato_extra) {
        $stmt = $this->db->prepare("UPDATE publicaciones SET titulo = ?, precio = ?, dato_extra = ? WHERE id = ?");
        return $stmt->execute([$titulo, $precio, $dato_extra, $id]);
    }

    public function eliminarPublicacion($id) {
        $stmt = $this->db->prepare("DELETE FROM publicaciones WHERE id = ?");
        return $stmt->execute([$id]);
    }

    public function registrarUsuario($username, $password) {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $this->db->prepare("INSERT INTO usuarios (username, password) VALUES (?, ?)");
        return $stmt->execute([$username, $hash]);
    }

    public function verificarUsuario($username, $password) {
        $stmt = $this->db->prepare("SELECT * FROM usuarios WHERE username = ?");
        $stmt->execute([$username]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($user && password_verify($password, $user['password'])) {
            return $user;
        }
        return false;
    }

    public function actualizarColor($username, $color) {
        $stmt = $this->db->prepare("UPDATE usuarios SET color_fondo = ? WHERE username = ?");
        return $stmt->execute([$color, $username]);
    }
}