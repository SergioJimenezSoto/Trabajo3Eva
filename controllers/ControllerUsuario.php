<?php
class ControllerUsuario {
    private $gestor;

    public function __construct() {
        $this->gestor = new GestorPDO();
    }

    public function login() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $user = $this->gestor->verificarUsuario($_POST['username'], $_POST['password']);
            if ($user) {
                $_SESSION['usuario'] = $user['username'];
                // Al entrar, activamos la cookie con el color que el usuario tenga guardado[cite: 1]
                setcookie('color_fondo', $user['color_fondo'], time() + 86400, "/");
                header('Location: index.php');
                exit();
            } else {
                $error = "Usuario o contraseña incorrectos.";
                require 'views/login.php';
            }
        } else {
            require 'views/login.php';
        }
    }

    public function registro() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                $this->gestor->registrarUsuario($_POST['username'], $_POST['password']);
                header('Location: index.php?controller=Usuario&action=login');
                exit();
            } catch (PDOException $e) {
                $error = "El nombre de usuario ya existe.";
                require 'views/registro.php';
            }
        } else {
            require 'views/registro.php';
        }
    }

    public function logout() {
        session_destroy();
        setcookie('color_fondo', '', time() - 3600, "/");
        header('Location: index.php');
        exit();
    }

    public function cambiarColor() {
        if (isset($_SESSION['usuario']) && $_SERVER['REQUEST_METHOD'] === 'POST') {
            $color = $_POST['color_fondo'];
            // Ahora este nombre coincide exactamente con el del modelo[cite: 1]
            $this->gestor->actualizarColor($_SESSION['usuario'], $color);
            // Guardamos el cambio en la cookie para que sea inmediato[cite: 1]
            setcookie('color_fondo', $color, time() + 86400, "/");
            header('Location: index.php');
            exit();
        }
    }
}