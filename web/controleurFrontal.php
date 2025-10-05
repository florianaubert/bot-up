<?php
require_once __DIR__ . '/../src/Lib/Psr4AutoloaderClass.php';
//require_once __DIR__ . '/../src/Controleur/ControleurUtilisateur.php';
use App\Vote\Controleur\ControleurUtilisateur;
// initialisation en activant l'affichage de débogage
$chargeurDeClasse = new App\Vote\Lib\Psr4AutoloaderClass(false);
$chargeurDeClasse->register();
// enregistrement d'une association "espace de nom" → "dossier"
$chargeurDeClasse->addNamespace('App\Vote', __DIR__ . '/../src');
// On récupère l'action passée dans l'URL
$action = isset($_GET['action']) ? $_GET["action"] : "afficherListe";

//$controleur = isset($_GET['controleur'])?$_GET['controleur']:"utilisateur";
$controleur = 'question';
$nomDeClasseControleur = "App\Covoiturage\Controleur\Controleur" . ucfirst($controleur);

//if (class_exists($nomDeClasseControleur)) {
    if (in_array($action, get_class_methods($nomDeClasseControleur))) {
        // Appel de la méthode statique $action de ControleurUtilisateur
        $nomDeClasseControleur::$action();
    } else {
        $nomDeClasseControleur::afficherErreur("Action inexistante");
    }
//} else {
//    $nomDeClasseControleur::afficherErreur("Controleur inexistant");
//}
?>

