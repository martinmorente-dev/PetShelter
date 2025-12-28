<?php

namespace models;

use utils\DB;
use PDO;
use PDOException;
use utils\Request;

class FosterCare
{

    public private(set) ?int $id;

    public private(set) ?int $petId;

    public private(set) ?string $dateInit {
        get {
            return $this->dateInit ? date("d/m/Y", strtotime($this->dateInit)) : null;
        }
    }

    public private(set) ?string $dateEnd {
        get {
            return $this->dateEnd ? date("d/m/Y", strtotime($this->dateEnd)) : null;
        }

    }


    /*
        Get the foster pet by its id
    
        @param int $idPet
        @retrun bool
    */
    public static function getFosterCareById(int $idPet): bool
    {
        $db = DB::getInstance()->getConection();
        $query = $db->prepare("SELECT 1 FROM foster_care WHERE petId = :idPet");
        $query->bindParam(":idPet", $idPet, PDO::PARAM_INT);
        $query->execute();
        return $query->rowCount() > 0;
    }


    /*
        @param int $idDog
        @param array $dates

        Insert a new foster care pet
    */
    public static function insertFosterCare(int $idPet, array $dates): void
    {
        try {
            $db = DB::getInstance()->getConection();

            $query = $db->prepare("INSERT INTO foster_care (dateInit, dateEnd, petId) VALUES 
            (:dateInit, :dateEnd, :petId)");

            $query->bindParam(":dateInit", $dates['dateInit'], PDO::PARAM_STR);

            $query->bindParam(":dateEnd", $dates['dateEnd'], PDO::PARAM_STR);

            $query->bindParam(":petId", $idPet, PDO::PARAM_INT);

            $query->execute();
        } catch (PDOException $ex) {
            echo "Something went wrong with the petition " . $ex->getMessage();
        }
    }


    /*
        Update the foster care pet

        @param int $idPet
        @param array $data
    */
    public static function updateFosterCareById(int $idPet, array $data): void
    {
        $db = DB::getInstance()->getConection();

        foreach ($data as $column => $item) {
            if ($column == 'dateInit' || $column == 'dateEnd')
                $fosterData[$column] = $item;
        }

        if (!self::getFosterCareById($idPet))
            self::insertFosterCare($idPet, $fosterData);
        if (!empty($fosterData))
        {
            $setClause = [];
            $params = [':petId' => $idPet];

            foreach ($fosterData as $column => $value)
            {
                $setClause[] = "$column = :$column";
                $params[":$column"] = $value;
            }

            $sql = "UPDATE foster_care SET " . implode(', ', $setClause) . " WHERE petId = :petId";
            $query = $db->prepare($sql);
            $query->execute($params);
        }
    }

    /*
        Delete the foster care pet by its id
    
        @param int $id
    */
    public static function deleteFosterCareById(int $id): void
    {
        try {
            $db = DB::getInstance()->getConection();

            $db->beginTransaction();

            $query = $db->prepare('DELETE FROM foster_care WHERE petId = :id');

            $query->bindParam(":id", $id, PDO::PARAM_INT);

            $query->execute();

            $db->commit();
        } catch (PDOException $ex) {
            $db->rollBack();
            throw new PDOException($ex->getMessage());
        }
    }
}
