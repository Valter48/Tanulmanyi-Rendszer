<?php
class UserController {
    private $user;
    private $db;

    public function __construct() {
        require_once __DIR__ . '/../includes/db_connect.php';
        require_once __DIR__ . '/../classes/User.php';

        $database = new Database();
        $this->db = $database->getConnection();
        $this->user = new User($this->db);
    }

    public function bejelentkezesKezeles() {
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $felhasznalonev = $_POST['felhasznalonev'] ?? '';
            $jelszo = $_POST['jelszo'] ?? '';

            $eredmeny = $this->user->bejelentkezes($felhasznalonev, $jelszo);
            if ($eredmeny) {
                session_start();
                $_SESSION['user_id'] = $eredmeny['id'];
                $_SESSION['tipus'] = $eredmeny['tipus'];
                header("Location: ../index.php");
                exit;
            } else {
                return "Hibás felhasználónév vagy jelszó!";
            }
        }
        return null;
    }
}
?>

