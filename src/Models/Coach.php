<?php

namespace Models;

use Exception;
use PDO;

class Coach extends Database {
    private int $id;
    private string $full_name;
    private string $speciality;

    public function getId() {return $this->id;}
    public function getFull_name() {return $this->full_name;}
    public function getSpeciality() {return $this->speciality;}

    public function setFull_name($value) {
		if (empty($value)) throw new Exception("Nom complet est obligatoire");
		$this->full_name = htmlspecialchars($value);
    }
    public function setSpeciality($value) {
		if (empty($value)) throw new Exception("La spécialité est obligatoire");
		$this->speciality = htmlspecialchars($value);
    }

    public function getAll() {
        $queryExecute = $this->db->prepare("SELECT * FROM `coach`");
        $queryExecute->fetch(PDO::FETCH_ASSOC);

        if (!$queryExecute->execute()) {
            throw new Exception("Erreur de connextion avec la base");
        }
    }

    public function addCoach() {
        $queryExecute = $this->db->prepare("INSERT INTO `coach`(`full_name`, `specialty`) VALUES (':full_name',':speciality')");
        $queryExecute->bindValue(':full_name', $this->full_name, PDO::PARAM_STR);
        $queryExecute->bindValue(':speciality', $this->speciality, PDO::PARAM_STR);

        $queryExecute->fetch(PDO::FETCH_ASSOC);

        if (!$queryExecute->execute()) {
            throw new Exception("Erreur de connextion avec la base");
        }

        $this->id = $this->id->lastInsertId(); // -> trust c'est pour mettre un id si j'ai bon mémoire
    }

    public function modiffyCoach() {
        $queryExecute = $this->db->prepare("UPDATE `coach` SET `full_name`=':full_name',`specialty`=':speciality' WHERE :id");
        $queryExecute->bindValue(':full_name', $this->full_name, PDO::PARAM_STR);
        $queryExecute->bindValue(':speciality', $this->speciality, PDO::PARAM_STR);
        $queryExecute->bindValue(':id', $this->id, PDO::PARAM_STR);

        $queryExecute->fetch(PDO::FETCH_ASSOC);

        if (!$queryExecute->execute()) {
            throw new Exception("Erreur de connextion avec la base");
        }
    }

    public function deleteCoach() {
        $queryExecute = $this->db->prepare("DELETE FROM `coach` WHERE :id");
        $queryExecute->bindValue(':id', $this->id, PDO::PARAM_STR);

        $queryExecute->fetch(PDO::FETCH_ASSOC);

        if (!$queryExecute->execute()) {
            throw new Exception("Erreur de connextion avec la base");
        }
    }
}