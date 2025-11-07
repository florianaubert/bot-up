<?php

namespace App\Vote\Controleur;

use App\Vote\Lib\MessageFlash;

class ControleurGenerique
{
    protected static function afficherVue(string $cheminVue, array $parametres = []) : void {
        $messagesFlash = MessageFlash::lireTousMessages();
        extract($parametres); // Crée des variables à partir du tableau $parametres
        require __DIR__ . "/../vue/$cheminVue"; // Charge la vue
    }

    protected static function redirigerVersURL(string $url) : void {
        header("Location: $url");
        exit();
    }

    public static function rediriger(string $controleur = "", string $action = "", array $query = []) : void
    {
        $tableauQueryString = [];
        if($action != "") {
            $tableauQueryString[] = "action=$action";
        }
        if($controleur != "") {
            $tableauQueryString[] = "controleur=$controleur";
        }
        foreach ($query as $name => $value) {
            $valueURL = rawurlencode($value);
            $tableauQueryString[] = "$name=$valueURL";
        }
        $queryString = !empty($tableauQueryString) ? ("?" . join("&", $tableauQueryString)) : "";
        $url = "controleurFrontal.php" . $queryString;
        self::redirigerVersURL($url);
    }

}