<?php
/** @var string $nomGroupe */
/** @var string $membres */
$nomGroupeHTML = htmlspecialchars($nomGroupe);
$nomGroupeURL = rawurlencode($nomGroupe);
?>

<div class="columns is-centered">
    <div class="column is-6-desktop is-8-tablet">
        <div class="box">
            <h1 class="title is-3 has-text-centered mb-5">Mise à jour du groupe</h1>

            <form action="controleurFrontal.php" method="post">
                <input type="hidden" name="controleur" value="groupe">
                <input type="hidden" name="action" value="mettreAJour">
                <input type="hidden" name="nomGroupe" value="<?= $nomGroupeHTML ?>">

                <div class="field">
                    <label class="label">Nom du groupe</label>
                    <div class="control">
                        <input class="input" type="text" value="<?=$nomGroupeHTML ?>" readonly>
                    </div>
                </div>

                <div class="field">
                    <label class="label">Membres (logins séparés par des virgules)</label>
                    <div class="control">
                        <textarea class="textarea" name="utilisateurs"
                                  placeholder="user1, user2, ..."><?= htmlspecialchars($membres) ?></textarea>
                    </div>
                </div>

                <div class="field is-grouped is-grouped-centered mt-5">
                    <div class="control">
                        <button class="button is-primary" type="submit">Mettre à jour</button>
                    </div>
                    <div class="control">
                        <a class="button is-light"
                           href="controleurFrontal.php?controleur=groupe&action=afficherDetail&nomGroupe=<?= $nomGroupeURL ?>">Annuler</a>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>