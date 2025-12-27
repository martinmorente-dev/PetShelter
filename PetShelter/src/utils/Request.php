<?php

namespace utils;

use DateTime;

final class Request
{
    private function __construct() {}

    private function __clone() {}


    /*
        Return the constructed route

        @string url
        @return string
    */

    private static function constructRoute(string $url): string
    {
        return "http://" . $_SERVER['HTTP_HOST'] .  "/" . $url;
    }

    /*
        Redirect the petition an specify URL

        @string $url
        @return never
    */
    private static function redirect(string $url): never
    {
        header('Location: ' . $url);
        exit();
    }


    /*

        Return the data given by it's key

        @string $key
        @return string | null
    */
    public static function get(string $key): ?string
    {
        return $_GET[$key] ?? $_POST[$key] ?? null;
    }


    /*
        Return to the specify direction

        @string url
        @return void
    */
    public static function redirectTo(string $url): void
    {
        self::constructRoute($url) |> self::redirect(...);
    }

    /*
        Check if the given method is correct 

        @string $method
        @return bool
    */
    public static function isMethod(string $method): bool
    {
        return $method == strtolower($_SERVER['REQUEST_METHOD']);
    }


    /*
        Returns only the data changed

        @param array $pastData
        @param array $dataSended
        @return array | false
    */
    public static function getChangedData(array $pastData, array $dataSended): array | false
    {

        $old = get_object_vars($pastData[0]);
        unset($old['id']);
        unset($dataSended['id']);

        if ($dataSended['state'] != 'acogida') unset($old['fosterCares']);
        else {
            foreach (['dateInit', 'dateEnd'] as $campo)
                if (empty($dataSended[$campo])) {
                    unset($dataSended[$campo]);
                    unset($old[$campo]);
                }
        }
        $changed = array_diff_assoc($dataSended, $old);


        return empty($changed) ? false : $changed;
    }


    /*
        Return the clause of the update

        @param array $data
        @return string
    */
    public static function setUpdateClause(array $data): string
    {
        $parts = [];

        foreach ($data as $column => $item) {
            if ($column != 'dateInit' || $column != 'dateEnd')
                $parts[] = "$column = :$column";
        }

        return implode(", ", $parts);
    }
}
