<?php
use App\Vote\Lib\ConnexionUtilisateur;
use App\Vote\Modele\DataObject\Utilisateur;

/** @var Utilisateur $utilisateur */
$login = $utilisateur->getLogin();
$prenomHTML = htmlspecialchars($utilisateur->getPrenom());
$nomHTML = htmlspecialchars($utilisateur->getNom());
$loginHTML = htmlspecialchars($login);
$loginURL = urlencode($login);
?>

<div class="box">
    <p class="title is-5"> <?php echo "$prenomHTML $nomHTML de login $loginHTML"; ?> </p>

    <?php
    if(ConnexionUtilisateur::estUtilisateur($login) || ConnexionUtilisateur::estAdministrateur()) {
        echo "<div class='buttons'>
                <a class='button is-primary mt-4' href='controleurFrontal.php?controleur=utilisateur&action=afficherFormulaireMiseAJour&login=$loginURL'>Modifier</a>
                <a class='button is-primary mt-4' href='controleurFrontal.php?controleur=utilisateur&action=supprimer&login=$loginURL'>Supprimer</a></p>
              </div>";
    }
    ?>
</div>