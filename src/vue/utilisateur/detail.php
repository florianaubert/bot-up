<?php
use App\Vote\Lib\ConnexionUtilisateur;
use App\Vote\Modele\DataObject\Utilisateur;

/** @var Utilisateur $utilisateur */
/** @var array $groupes */
$login = $utilisateur->getLogin();
$loginHTML = htmlspecialchars($login);
$loginURL = urlencode($login);
?>

<div class="columns is-centered">
    <div class="column is-6-desktop is-8-tablet">
        <div class="box has-text-centered">
            <h1 class="title is-3 mb-2"><?= htmlspecialchars($utilisateur->getPrenom() . ' ' . $utilisateur->getNom()) ?></h1>
            <p class="subtitle is-5 has-text-grey mb-4">@<?= $loginHTML ?></p>

            <?php if (ConnexionUtilisateur::estAdministrateur() && $utilisateur->getEstAdmin()): ?>
                <span class="tag is-primary is-light is-medium mb-5">
                    Administrateur
                </span>
            <?php endif; ?>

            <div class="content has-text-left mt-5" style="max-width: 400px; margin: 0 auto;">
                <div class="field is-horizontal">
                    <div class="field-label is-normal">
                        <label class="label">Email</label>
                    </div>
                    <div class="field-body">
                        <div class="field">
                            <div class="control">
                                <p><?= htmlspecialchars($utilisateur->getEmail()) ?></p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="field is-horizontal">
                    <div class="field-label is-normal">
                        <label class="label">Date de naissance</label>
                    </div>
                    <div class="field-body">
                        <div class="field">
                            <div class="control">
                                <p><?= htmlspecialchars($utilisateur->getDateNaissance()->format("d/m/Y")) ?></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <?php if(ConnexionUtilisateur::estUtilisateur($login) || ConnexionUtilisateur::estAdministrateur()): ?>
                <div class="buttons is-centered mt-6">
                    <a class="button is-info is-light" href='controleurFrontal.php?controleur=utilisateur&action=afficherFormulaireMiseAJour&login=<?= $loginURL ?>'>
                        <span>Modifier</span>
                    </a>
                    <a class="button is-danger is-light" id="openDeleteModal">
                        <span>Supprimer</span>
                    </a>
                </div>
            <?php endif; ?>
        </div>

        <?php if (isset($groupes)):
            require __DIR__ . '/../groupe/elements/listeGroupe.php';
        endif; ?>
    </div>
</div>

<div class="custom-modal" id="deleteModal">
    <div class="custom-modal-backdrop"></div>
    <div class="custom-modal-card">
        <h2 class="custom-modal-title">Supprimer le compte</h2>
        <p class="custom-modal-text">
            Êtes-vous sûr de vouloir supprimer ce compte&nbsp;?
        </p>
        <div class="custom-modal-buttons">
            <button class="btn-secondary" id="deleteModalCancel">Annuler</button>
            <a class="btn-danger"
               id="deleteModalConfirm"
               href="controleurFrontal.php?controleur=utilisateur&action=supprimer&login=<?= $loginURL ?>">
                Confirmer
            </a>
        </div>
    </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function () {
        const modal   = document.getElementById("deleteModal");
        const openBtn = document.getElementById("openDeleteModal");
        const cancel  = document.getElementById("deleteModalCancel");
        const backdrop= document.querySelector("#deleteModal .custom-modal-backdrop");

        function openModal() {
            modal.classList.add("is-active");
        }

        function closeModal() {
            modal.classList.remove("is-active");
        }

        openBtn.addEventListener("click", function (e) {
            e.preventDefault();
            openModal();
        });

        cancel.addEventListener("click", closeModal);
        backdrop.addEventListener("click", closeModal);
    });
</script>