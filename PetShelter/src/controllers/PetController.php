<?php

namespace controllers;

use models\Pet;
use controllers\TwigController;
use DateTime;
use Exception;
use models\FosterCare;
use utils\Request;
use utils\Session;

class PetController extends TwigController
{
    /*
        Handles the petition of list
    */
    public function list(): void
    {
        if(!Session::getInstance()->checkLogged())
            Request::redirectTo('auth');
        try
        {
            $pets = Pet::getAllPets();
            $this->render('listPet.twig', [
                'pets' => $pets, 
                'user' => Session::getInstance()->getUserAuthenticated()
            ]);
        }
        catch (Exception $ex) {
            $this->render('listPet.twig', ['error' => $ex->getMessage()]);
        }
    }

    /*
        Handles the petition of insertion
    */
    public function insertPet(): void
    {
        Pet::insertPet([
            "petName" => Request::get('petName'),
            "speciePet" => Request::get('speciePet'),
            "racePet" => Request::get('racePet'),
            "agePet" => Request::get('agePet'),
            "ageType" => Request::get('ageType'),
            "state" => Request::get('state'),
            "dateInit" => Request::get('dateInit'),
            "dateEnd" => Request::get('dateEnd')
        ]);
        Request::redirectTo('list');
    }


    /*
        Handles the petition of eliminate pets
    */
    public function eliminatePetById(): void
    {
        $idDog = Request::get('idPet');
        Pet::deletePetById($idDog);
        Request::redirectTo('list');
    }

    /*
        Handles the petition of update pets
    */
    public function updatePetById(): void
    {
        if(!Session::getInstance()->checkLogged())
            Request::redirectTo('auth');
        if (Request::get('idPet'))
        {
            $idPet = Request::get('idPet');
            $data = Pet::getPetById($idPet);
            $this->render('updatePet.twig', ["pet" => $data[0]]);
        }
        else
        {
            $id = Request::get('id');
            $pastData = Pet::getPetById($id);
            $dataToUpdate = Request::getChangedData($pastData, $_POST);

            if (is_bool($dataToUpdate))
            {
                $this->render('updatePet.twig', [
                    'error' => "Necesitas cambiar datos para actualizar",
                    "pet" => $pastData[0]
                ]);
            }
            else
            {
                $oldState = strtolower($pastData[0]->state);
                $newState = isset($dataToUpdate['state']) ? strtolower($dataToUpdate['state']) : $oldState;

                if ($oldState === 'acogida' && $newState !== 'acogida')
                {
                    Pet::updatePetById($dataToUpdate, $id);
                    FosterCare::deleteFosterCareById($id);
                }
                else if ($newState == 'acogida' && $oldState != 'acogida')
                {
                    Pet::updatePetById($dataToUpdate, $id);
                    FosterCare::updateFosterCareById($id, $dataToUpdate);
                    Request::redirectTo('list');
                }
                else
                {
                    if(isset($dataToUpdate['dateInit']) || isset($dataToUpdate['dateEnd']))
                        FosterCare::updateFosterCareById($id, $dataToUpdate);
                    Pet::updatePetById($dataToUpdate, $id);
                }
                Request::redirectTo('list');
            }
        }
    }
}
