<?php

namespace App\Vote\Lib;

use App\Vote\Modele\HTTP\Session;

class MessageFlash
{

    // Les messages sont enregistrés en session associée à la clé suivante
    private static string $cleFlash = "_messagesFlash";

    /**
     * Récupère le  tableau à deux dimensions correspondant à la clé
     * self::$cleFlash stocké en session puis ajoute une entrée
     * contenant $message au sous-tableau correspondant à la clé $type.
     * Enregistre ensuite ce tableau dans la session (en écrasant l'ancien).
     *
     * $type parmi "success", "info", "warning" ou "danger".
     *
     * Attention : si le tableau stockant les messages flashs n'existe
     * pas en session, il faut le créer.
     */
    public static function ajouter(string $type, string $message): void
    {
        $session = Session::getInstance();
        $flashs = $session->contient(self::$cleFlash) ? $session->lire(self::$cleFlash) : [];
        if (!isset($flashs[$type])) {
            $flashs[$type] = [];
        }
        $flashs[$type][] = $message;
        $session->enregistrer(self::$cleFlash, $flashs);
    }


    /**
     * Renvoie true si le tableau à deux dimensions stockant les messages
     * flashs en session contient une entrée $type, correspondant à
     * un sous-tableau, et que ce tableau n'est pas vide.
     * Renvoie false sinon.
     */
    public static function contientMessage(string $type): bool
    {
        $session = Session::getInstance();
        $flashs = $session->lire(self::$cleFlash) ?? [];
        return isset($flashs[$type]) && !empty($flashs[$type]);
    }

    /**
     * Renvoie un tableau (à une dimension) contenant tous les messages
     * du type $type, correspondant aux données du tableau de l'entrée
     * $type dans le tableau à deux dimensions stockant les messages
     * flashs en session.
     * Attention : la lecture doit détruire tous les messages de ce
     * type, donc, supprimer l'entrée $type du tableau stockant les
     * messages flashs, puis enregistrer de nouveau le tableau en session.
     * @return string[]
     */
    public static function lireMessages(string $type): array
    {
        $session = Session::getInstance();
        $flashs = $session->lire(self::$cleFlash) ?? [];
        $messages = $flashs[$type] ?? [];
        unset($flashs[$type]);
        $session->enregistrer(self::$cleFlash, $flashs);
        return $messages;
    }


    /**
     * Renvoie un tableau (à deux dimensions) contenant tous les messages
     * flashs, correspondant aux données du tableau stockant tous les
     * messages flashs en session.
     * Attention : la lecture doit détruire tous les messages, donc, supprimer
     * le tableau stockant les messages flashs en session.
     * @return string[][]
     */
    public static function lireTousMessages() : array
    {
        $session = Session::getInstance();
        $flashs = $session->lire(self::$cleFlash) ?? [];
        $session->enregistrer(self::$cleFlash, []);
        return $flashs;
    }
}