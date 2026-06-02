<?php
class User {
    private $conn;
    private $table_name = "felhasznalok";

    public $id;
    public $felhasznalonev;
    public $jelszo;
    public $nev;
    public $tipus; // hallgató/oktató
    public $email;
    public $statusz;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function bejelentkezes($felhasznalonev, $jelszo) {
        $query = "SELECT id, jelszo, tipus, statusz FROM " . $this->table_name .
            " WHERE felhasznalonev = :felhasznalonev";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":felhasznalonev", $felhasznalonev);
        $stmt->execute();

        if($stmt->rowCount() == 1) {
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            if(password_verify($jelszo, $row['jelszo']) && $row['statusz'] == 'aktív') {
                return $row;
            }
        }
        return false;
    }

    public function regisztracio() {
        $query = "INSERT INTO " . $this->table_name .
            " SET felhasznalonev=:felhasznalonev, jelszo=:jelszo, nev=:nev, 
                 tipus=:tipus, email=:email, statusz='aktív'";

        $stmt = $this->conn->prepare($query);

        $this->jelszo = password_hash($this->jelszo, PASSWORD_DEFAULT);

        $stmt->bindParam(":felhasznalonev", $this->felhasznalonev);
        $stmt->bindParam(":jelszo", $this->jelszo);
        $stmt->bindParam(":nev", $this->nev);
        $stmt->bindParam(":tipus", $this->tipus);
        $stmt->bindParam(":email", $this->email);

        return $stmt->execute();
    }
}
?>