<script>
    document.addEventListener("DOMContentLoaded", function () {
        const sortBtns = document.querySelectorAll('.btn-sort-date');

        if (sortBtns.length > 0) {
            sortBtns.forEach(btn => {
                btn.addEventListener('click', function () {
                    const targetId = this.getAttribute('data-target');
                    const grid = document.getElementById(targetId);
                    const sortIcon = this.querySelector('.sort-icon');

                    if (grid) {
                        const questions = Array.from(grid.children);
                        // Filter to ensure we only reverse question boxes if needed,
                        // but since the grid only contains boxes (or empty state which is a single div),
                        // and we want to reverse the list.

                        // If empty state is present, it's usually the only child, so reversing does nothing.
                        // If questions are present, they are all children.

                        questions.reverse();
                        questions.forEach(question => grid.appendChild(question));

                        // Toggle icon
                        if (sortIcon) {
                            if (sortIcon.textContent.includes('↓')) {
                                sortIcon.textContent = '↑';
                            } else {
                                sortIcon.textContent = '↓';
                            }
                        }
                    }
                });
            });
        }

        const modal = document.getElementById("deleteModal");
        const confirmBtn = document.getElementById("deleteModalConfirm");
        const closeIcon = document.getElementById("deleteModalClose"); // This ID doesn't seem to exist in the HTML provided but was in the script
        const cancelBtn = document.getElementById("deleteModalCancel");
        const modalBg = modal.querySelector(".custom-modal-background");
        // Use event delegation or re-query buttons since they might be dynamic?
        // Actually they are rendered server side so querySelectorAll is fine.
        const deleteButtons = document.querySelectorAll(".btn-delete-question");

        function openModal(url) {
            confirmBtn.setAttribute("href", url);
            modal.classList.add("is-active");
        }

        function closeModal() {
            modal.classList.remove("is-active");
        }

        deleteButtons.forEach(btn => {
            btn.addEventListener("click", function (e) {
                e.preventDefault();
                const url = this.getAttribute("data-href");
                openModal(url);
            });
        });

        [closeIcon, cancelBtn, modalBg].forEach(el => {
            if (el) el.addEventListener("click", closeModal);
        });
    });
</script>