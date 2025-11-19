FFQ1

Explications sur l'installation du site en local :
il faut ouvrir un terminal à la racine du projet et effectuer la commande : composer install
cela doit créer le dossier vendor/ nécessaire au bon fonctionnement de PHPMailer
si il y a un problème de css, il faut peut être exécuter la commande suivante pour recompiler le css mais ce n'est pas nécessaire normalement : npx sass ressources/scss/style.scss ressources/css/style.css --watch


URL du site sur webinfo :
https://webinfo.iutmontp.univ-montp2.fr/~guibalf/saeS3/sae3a/web/controleurFrontal.php?controleur=question&action=afficherListe


Quelques comptes utiles pour l'application :
login       mdp
admin       admin
aubertf     aubertf
guibalf     guibalf


Notre application à la fin du sprint 2 permet de :
Utilisateur:
- créer un utilisateur
- se connecter
- consulter son profil
- modifier son profil (en tant que titulaire du compte)
- supprimer son profil (en tant que titulaire du compte) 
- se déconnecter

Question:
- créer une question
- modifier une question (en tant qu'organisateur)
- supprimer une question (en tant qu'organisateur)
- inscrire des participants (en tant qu'organisateur)
- voir le détail d'une question

Proposition:
- créer une proposition
- modifier une proposition (en tant qu'auteur ou co auteur)
- supprimer une proposition (en tant qu'auteur ou co auteur)
- inscrire des co auteurs (en tant qu'auteur ou co auteur)

Vote:
- voter avec l'algo jugement majoritaire
- voter avec l'algo vote de préférence
- afficher les résultats selon l'algo de la question

Le site alerte aussi les utilisateurs par mail pour leur demander de vérifier leur mail. Les utilisateurs sont aussi informés par mail si ils ont été inscrits comme Participant à une question
Lors de la création d'une question, on peut déterminer les dates de la phase de rédaction, et les dates de la phase de vote. On peut choisir un nombre variable de sections pour la section, de même pour les mentions si l'on choisit jugement majoritaire comme type de scrutin.


Répartition Travail Sprint 2 :
Aubert Florian              27%
Brossard Elliot             13%
Guibal Florian              33%
Prudhomme Gateau Timothé    27%

