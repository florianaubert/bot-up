<?php

namespace App\Vote\Lib;
require_once __DIR__ . '/../../vendor/autoload.php';

use App\Vote\Modele\DataObject\Question;
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

use App\Vote\Configuration\ConfigurationSite;
use App\Vote\Modele\DataObject\Utilisateur;
use App\Vote\Modele\Repository\UtilisateurRepository;

class VerificationEmail
{
    public static function envoiEmailValidation(Utilisateur $utilisateur): void
    {
        $mail = new PHPMailer(true);

        try {
            $mail->isSMTP();
            $mail->Host = 'in-v3.mailjet.com';
            $mail->SMTPAuth = true;
            $mail->Username = '384b8bf29277251b71be795834f99143';      // Remplace par ta vraie clé
            $mail->Password = '1ae24f56f4b95f9eb88c8d426a0e329b';  // Remplace par ton vrai secret
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port = 587;

            // Expéditeur à valider côté Mailjet !
            $mail->setFrom('botupffq1@gmail.com', 'BotUp');
            $destinataire = $utilisateur->getEmailAValider();
            $mail->addAddress($destinataire);

            $mail->isHTML(true);
            $mail->Subject = "Validation de l'adresse email";

            $loginURL = rawurlencode($utilisateur->getLogin());
            $nonceURL = rawurlencode($utilisateur->getNonce());
            $URLAbsolue = ConfigurationSite::getURLAbsolue();
            $lienValidationEmail = "$URLAbsolue?action=validerEmail&controleur=utilisateur&login=$loginURL&nonce=$nonceURL";
            $corpsEmailHTML = "
        <h1>Bienvenue !</h1>
        <p>Pour valider ton adresse email, clique sur le lien ci-dessous :</p>
        <p><a href=\"$lienValidationEmail\">Valider mon adresse</a></p>
        <p>Si ce mail ne t’était pas destiné, ignore-le.</p>
    ";

        $mail->Body = $corpsEmailHTML;

        $mail->send();

    } catch (Exception $e) {
            error_log("Le mail n'a pas pu être envoyé. Erreur : {$mail->ErrorInfo}");
        }
    }

    public static function traiterEmailValidation($login, $nonce): bool
    {
        $utilisateur = (new UtilisateurRepository())->recupererParClePrimaire([$login]);
        if ($utilisateur == null) {
            return false;
        }
        if ($utilisateur->getNonce() != $nonce) {
            return false;
        }
        $utilisateur->setEmail($utilisateur->getEmailAValider());
        $utilisateur->setEmailAValider("");
        $utilisateur->setNonce("");
        (new UtilisateurRepository())->mettreAJour($utilisateur);
        return true;
    }

    public static function aValideEmail(Utilisateur $utilisateur): bool
    {
        return $utilisateur->getEmail() != "";
    }

    public static function envoiEmailQuestionMailjet(Utilisateur $utilisateur, Question $question): void
    {

        $mail = new PHPMailer(true);

        try {
            $mail->isSMTP();
            $mail->Host = 'in-v3.mailjet.com';
            $mail->SMTPAuth = true;
            $mail->Username = '384b8bf29277251b71be795834f99143'; // Remplace par la clé Mailjet
            $mail->Password = '1ae24f56f4b95f9eb88c8d426a0e329b'; // Remplace par la clé secrète Mailjet
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port = 587;

            $mail->setFrom('botupffq1@gmail.com', 'BotUp');
            $mail->addAddress($utilisateur->getEmail());

            $mail->isHTML(true);
            $mail->Subject = "Vous participez à une nouvelle question";

            $URLAbsolue = ConfigurationSite::getURLAbsolue();
            $lienQuestion = $URLAbsolue . "?action=afficherDetail&id=" . rawurlencode($question->getIdQuestion());
            $corpsEmailHTML = "<h1>Bonjour {$utilisateur->getPrenom()},</h1>";
            $corpsEmailHTML .= "<p>Vous avez été ajouté comme participant pour la question suivante :</p>";
            $corpsEmailHTML .= "<blockquote>{$question->getTitre()}</blockquote>";
            $corpsEmailHTML .= "<p>Consultez la question : <a href=\"$lienQuestion\">Voir la question</a></p>";

        $mail->Body = $corpsEmailHTML;

        $mail->send();

    } catch (Exception $e) {
            error_log("Le mail n'a pas pu être envoyé. Erreur: {$mail->ErrorInfo}");
        }
    }


}