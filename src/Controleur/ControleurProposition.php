<?php

namespace App\Vote\Controleur;
use App\Vote\Modele\DataObject\Proposition;
use App\Vote\Modele\Repository\PropositionRepository;

class ControleurProposition {

    private static function afficherVue(string $cheminVue, array $parametres = []) : void {
        extract($parametres ); // Crée des variables à partir du tableau $parametres
        require __DIR__."/../vue/$cheminVue"; // Charge la vue
    }

    public static function afficherListe() : void {
        $propositions = new PropositionRepository()->recuperer();
        self::afficherVue('vueGenerale.php', [
            'titre' => 'Liste des propositions',
            'propositions' => $propositions,
            'cheminCorpsVue' => 'proposition/liste.php'
        ]);
    }

    public static function afficherDetail() : void {
        $propositions = (new PropositionRepository())->recuperer();
        $proposition = (new PropositionRepository())->recupererParClePrimaire($_GET['id']);
        if ($proposition==null){
            self::afficherErreur("problème avec la proposition");
        } else {
            self::afficherVue('vueGenerale.php', [
                'titre' => 'Liste des Propositions',
                'propositions' => $propositions,
                'cheminCorpsVue' => 'proposition/detail.php',
                'proposition' => $proposition
            ]);
        }
    }

    public static function afficherFormulaireCreation() : void {
        self::afficherVue('/../vue/vueGenerale.php',
            ["titre" => "Formulaire de création de proposition",
                "cheminCorpsVue" => "/proposition/formulaireCreation.php"]);
    }

    public static function creerDepuisFormulaire() : void {
        $proposition = new Proposition(null);
        $retour = new PropositionRepository()->ajouter($proposition);
        $propositions = new PropositionRepository()->recuperer();
        if ($retour) {
            self::afficherVue('vueGenerale.php', [
                'titre' => 'Liste des Propositions',
                'propositions' => $propositions,
                'cheminCorpsVue' => 'proposition/propositionCree.php'
            ]);
        } else {
            self::afficherErreur('proposition non crée');
        }
    }

    public static function afficherErreur(string $messageErreur = ""){
        self::afficherVue('vueGenerale.php',[
            'titre' => 'Erreur',
            'message' => $messageErreur,
            'cheminCorpsVue' => 'proposition/erreur.php'
        ]);
    }

    public static function supprimer(){
        new PropositionRepository()->supprimerParLogin($_GET['id']);
        $propositions = new PropositionRepository()->recuperer();
        self::afficherVue('vueGenerale.php',[
            'titre' => 'Liste des propositions',
            'propositions' => $propositions,
            'cheminCorpsVue' => 'proposition/propositionSupprime.php'
        ]);
    }

}

?>