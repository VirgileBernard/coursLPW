<?php
require_once 'MonPDO.class.php';
require_once 'Animal.class.php';

class AnimalDAO {
    private $pdo;

    public function __construct() {
        $this->pdo = PDOFactory::getConnection();
    }

    public function getAnimauxBD() {
        $stmt = $this->pdo->query("SELECT * FROM animal");
        $animaux = [];

        while ($row = $stmt->fetch()) {
            $id = $row['IdAnimal'];
            $type = $this->getTypeAnimal($id);
            $images = $this->getImagesAnimal($id);

            $animal = new Animal(
                $id,
                $row['Nom'],
                $row['Age'],
                $row['Sexe'],
                $type,
                $images
            );
            $animaux[] = $animal;
        }

        return $animaux;
    }

    public function getTypeAnimal($idAnimal) {
        $stmt = $this->pdo->prepare("
            SELECT t.Libelle 
            FROM type t 
            JOIN animal a ON t.IdType = a.NumType 
            WHERE a.IdAnimal = ?
        ");
        $stmt->execute([$idAnimal]);
        return $stmt->fetchColumn();
    }

    public function getImagesAnimal($idAnimal) {
        $stmt = $this->pdo->prepare("
            SELECT i.Url 
            FROM image i 
            JOIN image_animal ia ON i.IdImage = ia.NumImage 
            WHERE ia.NumAnimal = ?
        ");
        $stmt->execute([$idAnimal]);
        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    }
}
?>
