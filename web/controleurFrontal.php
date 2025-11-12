<?php
require_once __DIR__ . '/../src/Lib/Psr4AutoloaderClass.php';

use App\Vote\Controleur\ControleurGenerique;
use App\Vote\Controleur\ControleurQuestion;
use App\Vote\Lib\MessageFlash;

// initialisation en activant l'affichage de débogage
$chargeurDeClasse = new App\Vote\Lib\Psr4AutoloaderClass(false);
$chargeurDeClasse->register();

// enregistrement d'une association "espace de nom" → "dossier"
$chargeurDeClasse->addNamespace('App\Vote', __DIR__ . '/../src');

// On récupère l'action et le controleur passés dans l'URL
$action = $_REQUEST['action'] ?? "afficherListe";
$controleur = $_REQUEST['controleur'] ?? 'question';
$nomDeClasseControleur = "App\Vote\Controleur\Controleur" . ucfirst($controleur);

if (class_exists($nomDeClasseControleur)) {
    if (in_array($action, get_class_methods($nomDeClasseControleur))) {
        // Appel de la méthode statique $action de ControleurUtilisateur
        $nomDeClasseControleur::$action();
    } else {
        MessageFlash::ajouter('danger', 'Action inexistante !');
        ControleurGenerique::rediriger();
    }
} else {
    MessageFlash::ajouter('danger', 'Controleur inexistant !');
    ControleurGenerique::rediriger();
}
?>

