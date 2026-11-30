document.addEventListener("DOMContentLoaded", () => {
    /*
    |--------------------------------------------------------------------------
    | PAGE
    |--------------------------------------------------------------------------
    */

    const page = document.querySelector(".asns-page");

    if (!page) {
        return;
    }

    /*
    |--------------------------------------------------------------------------
    | TABLE / SEARCH / FILTER
    |--------------------------------------------------------------------------
    */

    const searchInput = document.getElementById("asnSearch");
    const statusFilter = document.getElementById("asnStatusFilter");
    const tableBody = document.getElementById("asnTableBody");
    const resultCount = document.getElementById("asnResultCount");

    const statCards = document.querySelectorAll(".asn-stats .stat-card");

    /*
    |--------------------------------------------------------------------------
    | MODALS
    |--------------------------------------------------------------------------
    */

    const addModal = document.getElementById("addAsnModal");
    const viewModal = document.getElementById("viewAsnModal");
    const editModal = document.getElementById("editAsnModal");
    const deleteModal = document.getElementById("deleteAsnModal");

    /*
    |--------------------------------------------------------------------------
    | BUTTONS
    |--------------------------------------------------------------------------
    */

    const addButton = document.getElementById("openAddAsnModal");
    const viewEditButton = document.getElementById("viewAsnEditBtn");

    /*
    |--------------------------------------------------------------------------
    | FORMS
    |--------------------------------------------------------------------------
    */

    const addForm = addModal?.querySelector("form");
    const editForm = document.getElementById("editAsnForm");
    const deleteForm = document.getElementById("deleteAsnForm");

    /*
    |--------------------------------------------------------------------------
    | DELETE RESOURCE NAME
    |--------------------------------------------------------------------------
    */

    const deleteResourceName = document.getElementById("deleteAsnResourceName");

    /*
    |--------------------------------------------------------------------------
    | SUCCESS MESSAGE
    |--------------------------------------------------------------------------
    */

    const successMessage = document.querySelector(".success-message");

    /*
    |--------------------------------------------------------------------------
    | SELECTED ASN
    |--------------------------------------------------------------------------
    */

    let selectedAsnButton = null;

    /*
    |--------------------------------------------------------------------------
    | BASIC CHECK
    |--------------------------------------------------------------------------
    */

    if (!tableBody) {
        console.warn("ASN table body tidak ditemukan.");
        return;
    }

    /*
    |--------------------------------------------------------------------------
    | SUCCESS MESSAGE
    |--------------------------------------------------------------------------
    */

    if (successMessage) {
        setTimeout(() => {
            successMessage.remove();
        }, 4000);
    }

    /*
    |--------------------------------------------------------------------------
    | MODAL HELPERS
    |--------------------------------------------------------------------------
    */

    function openDialog(dialog) {
        if (!dialog) {
            return;
        }

        try {
            if (typeof dialog.showModal === "function") {
                if (!dialog.open) {
                    dialog.showModal();
                }
            } else {
                dialog.setAttribute("open", "");
            }
        } catch (error) {
            console.error("Gagal membuka ASN modal:", error);

            dialog.setAttribute("open", "");
        }
    }

    function closeDialog(dialog) {
        if (!dialog) {
            return;
        }

        try {
            if (typeof dialog.close === "function" && dialog.open) {
                dialog.close();
            } else {
                dialog.removeAttribute("open");
            }
        } catch (error) {
            console.error("Gagal menutup ASN modal:", error);

            dialog.removeAttribute("open");
        }
    }

    function closeAllModals() {
        closeDialog(addModal);
        closeDialog(viewModal);
        closeDialog(editModal);
        closeDialog(deleteModal);
    }

    /*
    |--------------------------------------------------------------------------
    | MASTER CLOSE BUTTONS
    |--------------------------------------------------------------------------
    */

    document.querySelectorAll("[data-close-modal]").forEach((button) => {
        button.addEventListener("click", () => {
            const modalId = button.dataset.closeModal;

            if (!modalId) {
                return;
            }

            const modal = document.getElementById(modalId);

            closeDialog(modal);
        });
    });

    /*
    |--------------------------------------------------------------------------
    | CLOSE MODAL WHEN CLICKING OUTSIDE
    |--------------------------------------------------------------------------
    */

    [addModal, viewModal, editModal, deleteModal].forEach((modal) => {
        modal?.addEventListener("click", (event) => {
            if (event.target === modal) {
                closeDialog(modal);
            }
        });
    });

    /*
    |--------------------------------------------------------------------------
    | ADD ASN
    |--------------------------------------------------------------------------
    */

    function openAddModal() {
        if (!addModal) {
            console.error("Add ASN modal tidak ditemukan.");
            return;
        }

        closeAllModals();

        /*
        |--------------------------------------------------------------------------
        | Reset form hanya ketika membuka Add secara normal.
        |--------------------------------------------------------------------------
        */

        if (addForm) {
            addForm.reset();
        }

        openDialog(addModal);

        // Reset posisi scroll modal ke paling atas
        requestAnimationFrame(() => {
            const modalBody = addModal.querySelector(".modal-body");

            if (modalBody) {
                modalBody.scrollTop = 0;
            }
        });
    }

    if (addButton) {
        addButton.addEventListener("click", (event) => {
            event.preventDefault();

            openAddModal();
        });
    }

    /*
    |--------------------------------------------------------------------------
    | VIEW ASN
    |--------------------------------------------------------------------------
    */

    document.querySelectorAll(".view-asn-btn").forEach((button) => {
        button.addEventListener("click", () => {
            selectedAsnButton = button;

            const asn = button.dataset.asn || "-";

            const name = button.dataset.name || "-";

            const organization = button.dataset.organization || "-";

            const description = button.dataset.description || "-";

            const notes = button.dataset.notes || "-";

            const status = button.dataset.status || "-";

            const id = button.dataset.id || "";

            /*
                |--------------------------------------------------------------------------
                | ASN
                |--------------------------------------------------------------------------
                */

            const viewAsnNumber = document.getElementById("viewAsnNumber");

            if (viewAsnNumber) {
                viewAsnNumber.textContent = asn;
            }

            /*
                |--------------------------------------------------------------------------
                | NAME
                |--------------------------------------------------------------------------
                */

            const viewAsnName = document.getElementById("viewAsnName");

            if (viewAsnName) {
                viewAsnName.textContent = name;
            }

            /*
                |--------------------------------------------------------------------------
                | ORGANIZATION
                |--------------------------------------------------------------------------
                */

            const viewAsnOrganization = document.getElementById(
                "viewAsnOrganization",
            );

            if (viewAsnOrganization) {
                viewAsnOrganization.textContent = organization;
            }

            /*
                |--------------------------------------------------------------------------
                | STATUS
                |--------------------------------------------------------------------------
                */

            const viewAsnStatus = document.getElementById("viewAsnStatus");

            if (viewAsnStatus) {
                viewAsnStatus.textContent = status.toUpperCase();
            }

            /*
                |--------------------------------------------------------------------------
                | DESCRIPTION
                |--------------------------------------------------------------------------
                */

            const viewAsnDescription =
                document.getElementById("viewAsnDescription");

            if (viewAsnDescription) {
                viewAsnDescription.textContent = description;
            }

            /*
                |--------------------------------------------------------------------------
                | NOTES
                |--------------------------------------------------------------------------
                */

            const viewAsnNotes = document.getElementById("viewAsnNotes");

            if (viewAsnNotes) {
                viewAsnNotes.textContent = notes;
            }

            /*
                |--------------------------------------------------------------------------
                | STORE ID FOR VIEW → EDIT
                |--------------------------------------------------------------------------
                */

            if (viewEditButton) {
                viewEditButton.dataset.id = id;
            }

            closeAllModals();

            openDialog(viewModal);
        });
    });

    /*
    |--------------------------------------------------------------------------
    | EDIT ASN
    |--------------------------------------------------------------------------
    */

    function openEditModal(button) {
        if (!button) {
            console.error("Edit ASN button tidak ditemukan.");
            return;
        }

        if (!editModal) {
            console.error("Edit ASN modal tidak ditemukan.");
            return;
        }

        if (!editForm) {
            console.error("Edit ASN form tidak ditemukan.");
            return;
        }

        closeAllModals();

        /*
        |--------------------------------------------------------------------------
        | UPDATE URL
        |--------------------------------------------------------------------------
        */

        const updateUrl = button.dataset.updateUrl || "";

        if (updateUrl) {
            editForm.action = updateUrl;
        }

        /*
        |--------------------------------------------------------------------------
        | EDIT FIELDS
        |--------------------------------------------------------------------------
        */

        const editAsn = document.getElementById("edit_asn");

        const editName = document.getElementById("edit_name");

        const editOrganization = document.getElementById("edit_organization");

        const editStatus = document.getElementById("edit_status");

        const editDescription = document.getElementById("edit_description");

        const editNotes = document.getElementById("edit_notes");

        const editAsnId = document.getElementById("edit_asn_id");

        /*
        |--------------------------------------------------------------------------
        | ASN
        |--------------------------------------------------------------------------
        */

        if (editAsn) {
            editAsn.value = button.dataset.asn || "";
        }

        /*
        |--------------------------------------------------------------------------
        | NAME
        |--------------------------------------------------------------------------
        */

        if (editName) {
            editName.value = button.dataset.name || "";
        }

        /*
        |--------------------------------------------------------------------------
        | ORGANIZATION
        |--------------------------------------------------------------------------
        */

        if (editOrganization) {
            editOrganization.value = button.dataset.organization || "";
        }

        /*
        |--------------------------------------------------------------------------
        | STATUS
        |--------------------------------------------------------------------------
        */

        if (editStatus) {
            editStatus.value = button.dataset.status || "active";
        }

        /*
        |--------------------------------------------------------------------------
        | DESCRIPTION
        |--------------------------------------------------------------------------
        */

        if (editDescription) {
            editDescription.value = button.dataset.description || "";
        }

        /*
        |--------------------------------------------------------------------------
        | NOTES
        |--------------------------------------------------------------------------
        */

        if (editNotes) {
            editNotes.value = button.dataset.notes || "";
        }

        /*
        |--------------------------------------------------------------------------
        | ID
        |--------------------------------------------------------------------------
        */

        if (editAsnId) {
            editAsnId.value = button.dataset.id || "";
        }

        /*
        |--------------------------------------------------------------------------
        | OPEN
        |--------------------------------------------------------------------------
        */

        openDialog(editModal);
    }

    document.querySelectorAll(".edit-asn-btn").forEach((button) => {
        button.addEventListener("click", (event) => {
            event.preventDefault();

            openEditModal(button);
        });
    });

    /*
    |--------------------------------------------------------------------------
    | VIEW → EDIT
    |--------------------------------------------------------------------------
    */

    viewEditButton?.addEventListener("click", () => {
        if (!selectedAsnButton) {
            console.warn("Tidak ada ASN yang sedang dipilih.");

            return;
        }

        closeDialog(viewModal);

        openEditModal(selectedAsnButton);
    });

    /*
    |--------------------------------------------------------------------------
    | DELETE ASN — MASTER DELETE MODAL
    |--------------------------------------------------------------------------
    */

    document.querySelectorAll("[data-delete-asn]").forEach((button) => {
        button.addEventListener("click", (event) => {
            event.preventDefault();

            if (!deleteModal) {
                console.error("Delete ASN modal tidak ditemukan.");
                return;
            }

            if (!deleteForm) {
                console.error("Delete ASN confirmation form tidak ditemukan.");
                return;
            }

            const sourceForm = button.closest(".delete-asn-form");

            if (!sourceForm) {
                console.error("Delete ASN source form tidak ditemukan.");
                return;
            }

            const name = sourceForm.dataset.asnName || "this ASN";

            const number = sourceForm.dataset.asnNumber || "";

            const resourceText = number ? `${name} (ASN ${number})` : name;

            /*
             * Isi nama ASN ke Master Delete Modal
             */
            const deleteTarget = deleteModal.querySelector(
                ".netasset-delete-modal__target",
            );

            if (deleteTarget) {
                deleteTarget.textContent = resourceText;
            }

            /*
             * Set action DELETE
             */
            deleteForm.action = sourceForm.action;

            /*
             * Buka modal
             */
            closeAllModals();
            openDialog(deleteModal);
        });
    });

    /*
    |--------------------------------------------------------------------------
    | SEARCH
    |--------------------------------------------------------------------------
    */

    function filterAsns() {
        const searchValue = (searchInput?.value || "").toLowerCase().trim();

        const statusValue = statusFilter?.value || "";

        const rows = tableBody.querySelectorAll("tr[data-status]");

        let visibleCount = 0;

        rows.forEach((row) => {
            const rowStatus = row.dataset.status || "";

            const rowSearch = row.dataset.search || "";

            const matchesSearch =
                searchValue === "" ||
                rowSearch.toLowerCase().includes(searchValue);

            const matchesStatus =
                statusValue === "" || rowStatus === statusValue;

            if (matchesSearch && matchesStatus) {
                row.style.display = "";
                visibleCount++;
            } else {
                row.style.display = "none";
            }
        });

        /*
        |--------------------------------------------------------------------------
        | EMPTY STATE
        |--------------------------------------------------------------------------
        */

        const emptyRow = document.getElementById("emptyAsnRow");

        if (emptyRow) {
            emptyRow.style.display = visibleCount === 0 ? "" : "none";
        }

        /*
        |--------------------------------------------------------------------------
        | RESULT COUNT
        |--------------------------------------------------------------------------
        */

        if (resultCount) {
            resultCount.textContent = `Showing ${visibleCount} ASN(s)`;
        }
    }

    searchInput?.addEventListener("input", filterAsns);

    /*
    |--------------------------------------------------------------------------
    | STATUS FILTER
    |--------------------------------------------------------------------------
    */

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

    /*
    |--------------------------------------------------------------------------
    | STAT CARDS
    |--------------------------------------------------------------------------
    */

    function setActiveCard(index) {
        statCards.forEach((card, cardIndex) => {
            card.classList.toggle("active-filter", cardIndex === index);
        });
    }

    statCards[0]?.addEventListener("click", () => {
        if (statusFilter) {
            statusFilter.value = "";
        }

        setActiveCard(0);
        filterAsns();
    });

    statCards[1]?.addEventListener("click", () => {
        if (statusFilter) {
            statusFilter.value = "active";
        }

        setActiveCard(1);
        filterAsns();
    });

    statCards[2]?.addEventListener("click", () => {
        if (statusFilter) {
            statusFilter.value = "inactive";
        }

        setActiveCard(2);
        filterAsns();
    });

    /*
    |--------------------------------------------------------------------------
    | REOPEN MODAL AFTER VALIDATION ERROR
    |--------------------------------------------------------------------------
    */

    const openModal = page.dataset.openModal || "";

    const editAsnId = page.dataset.editAsnId || "";

    /*
    |--------------------------------------------------------------------------
    | ADD VALIDATION ERROR
    |--------------------------------------------------------------------------
    */

    if (openModal === "add") {
        openDialog(addModal);
    }

    /*
    |--------------------------------------------------------------------------
    | EDIT VALIDATION ERROR
    |--------------------------------------------------------------------------
    */

    if (openModal === "edit" && editAsnId) {
        openDialog(editModal);
    }

    /*
    |--------------------------------------------------------------------------
    | INITIAL STATE
    |--------------------------------------------------------------------------
    */

    setActiveCard(0);

    filterAsns();
});
