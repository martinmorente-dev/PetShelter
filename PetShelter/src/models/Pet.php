<?php

namespace models;

use Exception;
use utils\DB;
use PDO;
use PDOException;
use models\FosterCare;
use utils\Request;

class Pet
{

    public private(set) int $id;

    public private(set) string $name {
        get => ucfirst($this->name);
    }

    public private(set) string $specie {
        get => ucfirst($this->specie);
    }

    public private(set) string $race {
        get => ucfirst($this->race);
    }

    public private(set) int $age;

    public private(set) string $ageType;

    public string $virtualAgeType {
        get {
            return match ($this->ageType) {
                'anio' => 'Año',
                'dia' => 'Día',
                'mes' => 'Mes',
            };
        }
    }

    public private(set) string $state;

    public string $virtualState {
        get => ucfirst(str_replace('_', ' ', $this->state));
    }

    public private(set) array $fosterCares = [];

    public function setFosterCares(array $data): void
    {
        $this->fosterCares = $data;
    }

    public function getFosterCares(): array
    {
        return $this->fosterCares;
    }


    /*
        Get all the pets of the DB

        @return array | false
    */
    public static function getAllPets(): array | false
    {
        $pets = false;

        try {
            $db = DB::getInstance()->getConection();

            $query = $db->query("SELECT * from pet");

            $pets = $query->fetchAll(PDO::FETCH_CLASS, Pet::class);

            if (empty($pets))
                throw new Exception('No hay animales registrados');

            foreach ($pets as $pet) {
                $query = $db->prepare("SELECT * FROM foster_care WHERE petId = :id");

                $id = $pet->id;

                $query->bindParam(":id", $id, PDO::PARAM_INT);

                $query->execute();

                $pet->setFosterCares($query->fetchAll(PDO::FETCH_CLASS, FosterCare::class));
            }
        } catch (PDOException $ex) {
            echo "Something went wrong with the petition " . $ex->getCode();
        } catch (Exception $ex) {
            throw new Exception($ex->getMessage());
        }
        return $pets;
    }

    /*
        Insert the dog data into the DB

        @array $dataPet
    */
    public static function insertPet(array $dataPet): void
    {
        try {
            $db = DB::getInstance()->getConection();

            $query = $db->prepare("INSERT INTO pet (name, specie, race, age, ageType, state) VALUES 
            (:name, :specie, :race, :age, :ageType, :state)");

            $query->bindParam(":name", $dataPet['petName'], PDO::PARAM_STR);

            $query->bindParam(":specie", $dataPet['speciePet'], PDO::PARAM_STR);

            $query->bindParam(":race", $dataPet['racePet'], PDO::PARAM_STR);

            $query->bindParam(":age", $dataPet['agePet'], PDO::PARAM_INT);

            $query->bindParam(":ageType", $dataPet['ageType'], PDO::PARAM_STR);

            $query->bindParam(":state", $dataPet['state'], PDO::PARAM_STR);

            $query->execute();

            if ($dataPet['state'] == 'acogida')
                FosterCare::insertFosterCare($db->lastInsertId(), ["dateInit" => $dataPet['dateInit'], "dateEnd" => $dataPet['dateEnd']]);
        } catch (PDOException $ex) {
            echo "Something went wrong with the petition " . $ex->getMessage();
        }
    }


    /*
        Delete Pet by it's id

        @int $idDog
    */
    public static function deletePetById(int $idPet): void
    {
        try {
            $db = DB::getInstance()->getConection();

            $db->beginTransaction();

            $query = $db->prepare('DELETE FROM pet WHERE id = :id');

            $query->bindParam(":id", $idPet, PDO::PARAM_INT);

            $query->execute();

            $db->commit();
        } catch (PDOException $ex) {
            $db->rollBack();
            throw new PDOException($ex->getMessage());
        }
    }

    /*
        Get the pet by it's id

        @param int $petId
        @return array
    */
    public static function getPetById(int $petId): array
    {
        try {
            $db = DB::getInstance()->getConection();

            $query = $db->prepare("SELECT * FROM pet WHERE id = :id");

            $query->bindParam(":id", $petId, PDO::PARAM_INT);

            $query->execute();

            $pets = $query->fetchAll(PDO::FETCH_CLASS, Pet::class);

            $query = $db->prepare("SELECT * FROM foster_care WHERE petId = :id");

            $query->bindParam(":id", $petId, PDO::PARAM_INT);

            $query->execute();

            $pets[0]->setFosterCares($query->fetchAll(PDO::FETCH_CLASS, FosterCare::class));

            return $pets;
        } catch (PDOException $ex) {
            throw new PDOException($ex->getMessage());
        }
    }

    /*
        Update Pet By Id
    */
    public static function updatePetById(array $data, int $id): void
    {
        $db = DB::getInstance()->getConection();

        foreach($data as $column => $item)
        {
            if($column == 'dateInit' || $column == 'dateEnd')
                unset($data[$column]);
        }

        $petData = $data;

        if(!empty($petData))
        {
            $clause = Request::setUpdateClause($petData);

            $query = $db->prepare("UPDATE pet SET $clause WHERE id = :id");

            $query->bindParam(":id", $id, PDO::PARAM_INT);

            foreach ($petData as $column => $item)
            {
                if (is_numeric($item))
                    $query->bindValue(":$column", (int)$item, PDO::PARAM_INT);
                else
                    $query->bindValue(":$column", $item, PDO::PARAM_STR);
            }
            $query->execute();
        }
    }
}
