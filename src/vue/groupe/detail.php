<?php
/** @var string $nomGroupe */
/** @var string[] $membres */
$nomGroupeHTML = htmlspecialchars($nomGroupe);
$nomGroupeURL = rawurlencode($nomGroupe);
?>

<div class="columns is-centered">
    <div class="column is-6-desktop is-8-tablet">
        <div class="box has-text-centered">
            <h1 class="title is-3 mb-2">Groupe :
                <?= $nomGroupeHTML ?>
            </h1>

            <div class="content has-text-left mt-5">
                <h2 class="subtitle has-text-grey-dark is-5">Membres :</h2>
                <ul>
                    <?php foreach ($membres as $membre): ?>
                        <li>
                            <?= htmlspecialchars($membre) ?>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>

            <div class="buttons is-centered mt-6">
                <a class="button is-info is-light"
                   href='controleurFrontal.php?controleur=groupe&action=afficherFormulaireMiseAJour&nomGroupe=<?= $nomGroupeURL ?>'>
                    <span>Modifier</span>
                </a>
                <a class="button is-danger is-light" id="openDeleteGroupModal">
                    <span>Supprimer</span>
                </a>
            </div>
        </div>
    </div>
</div>

<div class="custom-modal" id="deleteGroupModal">
    <div class="custom-modal-backdrop"></div>
    <div class="custom-modal-card">
        <h2 class="custom-modal-title">Supprimer le groupe</h2>
        <p class="custom-modal-text">
            Êtes-vous sûr de vouloir supprimer ce groupe&nbsp;?
        </p>
        <div class="custom-modal-buttons">
            <button class="btn-secondary" id="deleteGroupModalCancel">Annuler</button>
            <a class="btn-danger"
               href='controleurFrontal.php?controleur=groupe&action=supprimer&nomGroupe=<?= $nomGroupeURL ?>'>
                Confirmer
            </a>
        </div>
    </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function () {
        const modal = document.getElementById("deleteGroupModal");
        const openBtn = document.getElementById("openDeleteGroupModal");
        const cancel = document.getElementById("deleteGroupModalCancel");
        const backdrop = document.querySelector("#deleteGroupModal .custom-modal-backdrop");

        function openModal() {
            modal.classList.add("is-active");
        }

        function closeModal() {
            modal.classList.remove("is-active");
        }

        if (openBtn) {
            openBtn.addEventListener("click", function (e) {
                e.preventDefault();
                openModal();
            });
        }

        if (cancel) cancel.addEventListener("click", closeModal);
        if (backdrop) backdrop.addEventListener("click", closeModal);
    });
</script>