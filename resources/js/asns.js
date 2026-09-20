document.addEventListener("DOMContentLoaded", () => {
    const page = document.querySelector(".asns-page");

    if (!page) {
        return;
    }

    const searchInput = document.getElementById("asnSearch");
    const statusFilter = document.getElementById("asnStatusFilter");
    const tableBody = document.getElementById("asnTableBody");
    const resultCount = document.getElementById("asnResultCount");

    const statCards = document.querySelectorAll(".asn-stats .stat-card");

    const addModal = document.getElementById("addAsnModal");
    const viewModal = document.getElementById("viewAsnModal");
    const editModal = document.getElementById("editAsnModal");

    const addButton = document.getElementById("openAddAsnModal");

    const editForm = document.getElementById("editAsnForm");
    const viewEditButton = document.getElementById("viewAsnEditBtn");

    const successMessage = document.querySelector(".success-message");

    if (!tableBody) {
        return;
    }

    /* =========================================================
       SUCCESS MESSAGE
    ========================================================= */

    if (successMessage) {
        setTimeout(() => {
            successMessage.remove();
        }, 4000);
    }

    /* =========================================================
       MODAL HELPERS
    ========================================================= */

    function closeModal(modal) {
        if (modal?.open) {
            modal.close();
        }
    }

    function closeAllModals() {
        closeModal(addModal);
        closeModal(viewModal);
        closeModal(editModal);
    }

    document.querySelectorAll("[data-close-modal]").forEach((button) => {
        button.addEventListener("click", () => {
            const modalId = button.dataset.closeModal;

            const modal = document.getElementById(modalId);

            closeModal(modal);
        });
    });

    [addModal, viewModal, editModal].forEach((modal) => {
        modal?.addEventListener("click", (event) => {
            if (event.target === modal) {
                closeModal(modal);
            }
        });
    });

    /* =========================================================
       ADD ASN
    ========================================================= */

    addButton?.addEventListener("click", () => {
        closeAllModals();

        addModal?.showModal();
    });

    /* =========================================================
       VIEW ASN
    ========================================================= */

    let selectedAsnData = null;

    document.querySelectorAll(".view-asn-btn").forEach((button) => {
        button.addEventListener("click", () => {
            selectedAsnData = button.dataset;

            document.getElementById("viewAsnNumber").textContent =
                button.dataset.asn || "-";

            document.getElementById("viewAsnName").textContent =
                button.dataset.name || "-";

            document.getElementById("viewAsnOrganization").textContent =
                button.dataset.organization || "-";

            document.getElementById("viewAsnDescription").textContent =
                button.dataset.description || "-";

            document.getElementById("viewAsnNotes").textContent =
                button.dataset.notes || "-";

            const status = button.dataset.status || "";

            document.getElementById("viewAsnStatus").innerHTML = `
                    <span class="status-badge status-${status}">
                        ${status.toUpperCase()}
                    </span>
                `;

            closeAllModals();

            viewModal?.showModal();
        });
    });

    /* =========================================================
       EDIT ASN
    ========================================================= */

    function openEditModal(button) {
        if (!button || !editForm) {
            return;
        }

        editForm.action = button.dataset.updateUrl;

        document.getElementById("edit_asn_id").value = button.dataset.id || "";

        document.getElementById("edit_asn").value = button.dataset.asn || "";

        document.getElementById("edit_name").value = button.dataset.name || "";

        document.getElementById("edit_organization").value =
            button.dataset.organization || "";

        document.getElementById("edit_status").value =
            button.dataset.status || "active";

        document.getElementById("edit_description").value =
            button.dataset.description || "";

        document.getElementById("edit_notes").value =
            button.dataset.notes || "";

        closeAllModals();

        editModal?.showModal();
    }

    document.querySelectorAll(".edit-asn-btn").forEach((button) => {
        button.addEventListener("click", () => {
            openEditModal(button);
        });
    });

    /* =========================================================
       VIEW → EDIT
    ========================================================= */

    viewEditButton?.addEventListener("click", () => {
        if (!selectedAsnData) {
            return;
        }

        const editButton = document.querySelector(
            `.edit-asn-btn[data-id="${selectedAsnData.id}"]`,
        );

        if (editButton) {
            openEditModal(editButton);
        }
    });

    /* =========================================================
       SEARCH + FILTER
    ========================================================= */

    function setActiveCard(index) {
        statCards.forEach((card, cardIndex) => {
            card.classList.toggle("active-filter", cardIndex === index);
        });
    }

    function filterAsns() {
        const searchValue = (searchInput?.value || "").toLowerCase().trim();

        const statusValue = statusFilter?.value || "";

        const rows = tableBody.querySelectorAll("tr[data-status]");

        let visibleCount = 0;

        rows.forEach((row) => {
            const rowStatus = row.dataset.status || "";

            const rowSearch = row.dataset.search || "";

            const matchesSearch =
                searchValue === "" || rowSearch.includes(searchValue);

            const matchesStatus =
                statusValue === "" || rowStatus === statusValue;

            if (matchesSearch && matchesStatus) {
                row.style.display = "";

                visibleCount++;
            } else {
                row.style.display = "none";
            }
        });

        if (resultCount) {
            resultCount.textContent = `Showing ${visibleCount} ASN(s)`;
        }
    }

    function setStatusFilter(status, cardIndex) {
        if (statusFilter) {
            statusFilter.value = status;
        }

        setActiveCard(cardIndex);

        filterAsns();
    }

    searchInput?.addEventListener("input", filterAsns);

    statusFilter?.addEventListener("change", () => {
        const status = statusFilter.value;

        if (status === "") {
            setActiveCard(0);
        } else if (status === "active") {
            setActiveCard(1);
        } else if (status === "inactive") {
            setActiveCard(2);
        }

        filterAsns();
    });

    /* =========================================================
       STAT CARDS
    ========================================================= */

    statCards[0]?.addEventListener("click", () => {
        setStatusFilter("", 0);
    });

    statCards[1]?.addEventListener("click", () => {
        setStatusFilter("active", 1);
    });

    statCards[2]?.addEventListener("click", () => {
        setStatusFilter("inactive", 2);
    });

    /* =========================================================
       DELETE CONFIRMATION
    ========================================================= */

    /* =========================================================
   DELETE ASN CONFIRMATION MODAL
========================================================= */

    const deleteModal = document.getElementById("deleteAsnModal");
    const deleteForm = document.getElementById("deleteAsnForm");
    const deleteResourceName = document.getElementById("deleteAsnResourceName");

    function closeDeleteModal() {
        if (deleteModal?.open) {
            deleteModal.close();
        }
    }

    document.querySelectorAll(".delete-asn-form").forEach((form) => {
        form.addEventListener("submit", (event) => {
            event.preventDefault();

            const name = form.dataset.asnName || "this ASN";

            const number = form.dataset.asnNumber || "";

            const resourceText = number ? `${name} (ASN ${number})` : name;

            if (deleteResourceName) {
                deleteResourceName.textContent = resourceText;
            }

            if (deleteForm) {
                deleteForm.action = form.action;
            }

            closeAllModals();

            deleteModal?.showModal();
        });
    });

    /* CLOSE DELETE MODAL */

    deleteModal?.addEventListener("click", (event) => {
        if (event.target === deleteModal) {
            closeDeleteModal();
        }
    });

    /* =========================================================
       INITIAL STATE
    ========================================================= */

    setActiveCard(0);

    filterAsns();

    /* =========================================================
       REOPEN MODAL AFTER VALIDATION ERROR
    ========================================================= */

    const openModal = page.dataset.openModal;

    if (openModal === "add") {
        addModal?.showModal();
    }

    if (openModal === "edit") {
        const editId = page.dataset.editAsnId;

        if (editId) {
            const editButton = document.querySelector(
                `.edit-asn-btn[data-id="${editId}"]`,
            );

            if (editButton) {
                openEditModal(editButton);
            }
        }
    }
});
