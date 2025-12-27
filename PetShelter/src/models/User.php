<?php

namespace models;

use Error;
use Exception;
use utils\DB;
use utils\Session;
use PDO;
use PDOException;


class User
{

    /*
        Returns true if the password given is the same at the one hashed

        @string $password
        @string hash
        @return bool
    */
    private static function checkPassword(string $password, string $hash): bool
    {
        return password_verify($password, $hash);
    }


    /*
        Returns the user given by his nickname

        @string $nickname
        @return array or false
    */
    private static function getPasswordByNickname(string $nickname): array | false
    {
        $found = false;

        try
        {
            $pdo = DB::getInstance()->getConection();
            
            $stmt = $pdo->prepare("SELECT password FROM user WHERE nickname = :nickname");

            $stmt->execute(['nickname' => $nickname]);
            
            $found = $stmt->fetch(PDO::FETCH_ASSOC);
        }
        catch (PDOException $ex)
        {
            throw $ex;
        }
        return $found;
    }

    /*
        Return true if the nickname & password given are correct

        @string $nickname;
        @string $password
        @return bool
    */
    public static function checkUserByNicknameAndPassword(string $nickname, string $password): bool
    {
        $result = false;

        try
        {

            $pdo = DB::getInstance()->getConection();

            $hash = self::getPasswordByNickname($nickname);

            if(is_bool($hash))
                self::errorLogin();

            $stmt = $pdo->prepare("SELECT * FROM user where nickname = :nickname");

            $stmt->execute(["nickname" => $nickname]);

            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($user && self::checkPassword($password, $hash['password']))
            {
                Session::getInstance()->createSession($user['nickname']);
                $result = true;
            }
            else
                self::errorLogin();
        }
        catch (PDOException $ex)
        {
            die("Error al intentar procesar la petición " . $ex->getMessage());
        }
        return $result;
    }

    /*
        Throws an error if fails the login

        @return void
    */
    private static function errorLogin(): void
    {
        throw new Exception('Credenciales incorrectas');
    }
}