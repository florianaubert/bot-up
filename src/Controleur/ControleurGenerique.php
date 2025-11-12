<?php

namespace App\Vote\Controleur;

use App\Vote\Lib\ConnexionUtilisateur;
use App\Vote\Lib\MessageFlash;

class ControleurGenerique
{
    public static function verifierConnexion(): void
    {
        if (!ConnexionUtilisateur::estConnecte()) {
            MessageFlash::ajouter("warning", "Vous devez vous connecter pour effectuer cette action.");
            self::rediriger("utilisateur", "afficherFormulaireConnexion");
        }
    }

    public static function verifierDeconnexion() : void
    {
        if(ConnexionUtilisateur::estConnecte()) {
            MessageFlash::ajouter("success", "Vous êtes déjà connecté");
            self::rediriger("utilisateur", "afficherDetail",
                ['login'=>ConnexionUtilisateur::getLoginUtilisateurConnecte()]);
        }
    }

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