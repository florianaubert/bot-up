<?php
use App\Vote\Configuration\ConfigurationSite;
/** @var int $idQuestion */
?>
<form method="<?= ConfigurationSite::getDebug()?"get":"post"?>" action="controleurFrontal.php">
    <input type="hidden" name="controleur" value="utilisateur">
    <input type="hidden" name="action" value="inscrireParticipant">
    <input type="hidden" name="idQuestion" value="<?= $idQuestion ?>">

    <fieldset class="box">
        <legend class="title is-4">Inscription participant :</legend>

        <div class="field">
            <label class="label">Ajouter un participant</label>
            <div class="control">
                <label class="radio">
                    <input type="radio" name="typeAjout" value="login" checked onclick="toggleInput('login')">
                    Par Login
                </label>
                <label class="radio">
                    <input type="radio" name="typeAjout" value="groupe" onclick="toggleInput('groupe')">
                    Par Groupe
                </label>
            </div>
        </div>

        <div class="field" id="field-login">
            <label class="label" for="loginParticipant_id">Login Participant</label>
            <div class="control">
                <input class="input" type="text" placeholder="Ex: trombettonig" name="loginParticipant"
                       id="loginParticipant_id">
            </div>
        </div>

        <div class="field is-hidden" id="field-groupe">
            <label class="label" for="groupeParticipant_id">Choisir un groupe</label>
            <div class="control">
                <div class="select is-fullwidth">
                    <select style="background: rgba(255, 255, 255, 0.8); color: #86868b; border: 1px solid #e5e5e5;"
                            name="groupeParticipant" id="groupeParticipant_id">
                        <option value="">-- Sélectionner un groupe --</option>
                        <?php if (isset($groupes)): ?>
                            <?php foreach ($groupes as $groupe): ?>
                                <option value="<?= htmlspecialchars($groupe->getNomGroupe()) ?>">
                                    <?= htmlspecialchars($groupe->getNomGroupe()) ?>
                                </option>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </select>
                </div>
                <div class="icon is-small is-left">
                    <i class="fas fa-users"></i>
                </div>
            </div>
        </div>

        <div class="field mt-5">
            <div class="control">
                <button type="submit" class="button is-primary is-fullwidth">
                    <span>Inscrire</span>
                </button>
            </div>
        </div>

        <script>
            function toggleInput(type) {
                const loginField = document.getElementById('field-login');
                const groupeField = document.getElementById('field-groupe');
                const loginInput = document.getElementById('loginParticipant_id');
                const groupeInput = document.getElementById('groupeParticipant_id');

                if (type === 'login') {
                    loginField.classList.remove('is-hidden');
                    groupeField.classList.add('is-hidden');
                    loginInput.required = true;
                    groupeInput.required = false;
                    groupeInput.value = "";
                } else {
                    loginField.classList.add('is-hidden');
                    groupeField.classList.remove('is-hidden');
                    loginInput.required = false;
                    groupeInput.required = true;
                    loginInput.value = "";
                }
            }
        </script>
    </fieldset>
</form>