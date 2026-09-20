/* =========================================================
   DELETE SERVER MODAL
   ========================================================= */

document.addEventListener("DOMContentLoaded", () => {
    const deleteServerModal = document.getElementById("deleteServerModal");

    const deleteServerForm = document.getElementById("deleteServerForm");

    const deleteServerCode = document.getElementById("deleteServerCode");

    const closeDeleteServerModal = document.getElementById(
        "closeDeleteServerModal",
    );

    const cancelDeleteServer = document.getElementById("cancelDeleteServer");

    const deleteServerOverlay = document.getElementById("deleteServerOverlay");

    if (!deleteServerModal) {
        return;
    }

    /* =====================================================
       OPEN DELETE MODAL
       ===================================================== */

    document
        .querySelectorAll('.server-action[data-action="delete"]')
        .forEach((button) => {
            button.addEventListener("click", () => {
                const deleteUrl = button.dataset.deleteUrl;

                const serverCode = button.dataset.serverCode || "Server";

                deleteServerCode.textContent = serverCode;

                deleteServerForm.action = deleteUrl;

                deleteServerModal.classList.add("is-open");

                deleteServerModal.setAttribute("aria-hidden", "false");

                document.body.style.overflow = "hidden";
            });
        });

    /* =====================================================
       CLOSE DELETE MODAL
       ===================================================== */

    function closeServerDeleteModal() {
        deleteServerModal.classList.remove("is-open");

        deleteServerModal.setAttribute("aria-hidden", "true");

        document.body.style.overflow = "";
    }

    closeDeleteServerModal?.addEventListener("click", closeServerDeleteModal);

    cancelDeleteServer?.addEventListener("click", closeServerDeleteModal);

    deleteServerOverlay?.addEventListener("click", closeServerDeleteModal);

    /* =====================================================
       ESC KEY
       ===================================================== */

    document.addEventListener("keydown", (event) => {
        if (
            event.key === "Escape" &&
            deleteServerModal.classList.contains("is-open")
        ) {
            closeServerDeleteModal();
        }
    });
});
