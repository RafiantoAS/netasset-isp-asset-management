document.addEventListener("DOMContentLoaded", () => {
    /*
    |--------------------------------------------------------------------------
    | MODALS
    |--------------------------------------------------------------------------
    */

    const addModal = document.getElementById("addInterfaceModal");
    const editModal = document.getElementById("editInterfaceModal");
    const viewModal = document.getElementById("viewInterfaceModal");

    const openAddButton = document.getElementById("openAddInterfaceModal");

    /*
    |--------------------------------------------------------------------------
    | OPEN ADD MODAL
    |--------------------------------------------------------------------------
    */

    if (openAddButton && addModal) {
        openAddButton.addEventListener("click", () => {
            addModal.showModal();
        });
    }

    /*
    |--------------------------------------------------------------------------
    | CLOSE MODALS
    |--------------------------------------------------------------------------
    */

    document.querySelectorAll("[data-close-modal]").forEach((button) => {
        button.addEventListener("click", () => {
            const modalId = button.dataset.closeModal;
            const modal = document.getElementById(modalId);

            if (modal) {
                modal.close();
            }
        });
    });

    /*
    |--------------------------------------------------------------------------
    | VIEW INTERFACE
    |--------------------------------------------------------------------------
    */

    document.querySelectorAll('[data-action="view"]').forEach((button) => {
        button.addEventListener("click", () => {
            const data = button.dataset;

            const viewName = document.getElementById("view_name");
            const viewType = document.getElementById("view_type");
            const viewStatus = document.getElementById("view_status");
            const viewMtu = document.getElementById("view_mtu");
            const viewMac = document.getElementById("view_mac");
            const viewAsset = document.getElementById("view_asset");
            const viewDescription = document.getElementById("view_description");
            const viewNotes = document.getElementById("view_notes");

            if (viewName) {
                viewName.textContent = data.name || "-";
            }

            if (viewType) {
                viewType.textContent = data.type || "-";
            }

            if (viewStatus) {
                viewStatus.textContent = data.status
                    ? data.status.toUpperCase()
                    : "-";
            }

            if (viewMtu) {
                viewMtu.textContent = data.mtu || "-";
            }

            if (viewMac) {
                viewMac.textContent = data.mac || "-";
            }

            if (viewAsset) {
                viewAsset.textContent = data.asset || "-";
            }

            if (viewDescription) {
                viewDescription.textContent = data.description || "-";
            }

            if (viewNotes) {
                viewNotes.textContent = data.notes || "-";
            }

            if (viewModal) {
                viewModal.showModal();
            }
        });
    });

    /*
    |--------------------------------------------------------------------------
    | EDIT INTERFACE
    |--------------------------------------------------------------------------
    */

    document.querySelectorAll('[data-action="edit"]').forEach((button) => {
        button.addEventListener("click", () => {
            const data = button.dataset;

            const editName = document.getElementById("edit_name");
            const editType = document.getElementById("edit_type");
            const editMac = document.getElementById("edit_mac_address");
            const editMtu = document.getElementById("edit_mtu");
            const editStatus = document.getElementById("edit_status");
            const editDescription = document.getElementById("edit_description");
            const editNotes = document.getElementById("edit_notes");

            if (editName) {
                editName.value = data.name || "";
            }

            if (editType) {
                editType.value = data.type || "";
            }

            if (editMac) {
                editMac.value = data.mac || "";
            }

            if (editMtu) {
                editMtu.value = data.mtu || "";
            }

            if (editStatus) {
                editStatus.value = data.status || "up";
            }

            if (editDescription) {
                editDescription.value = data.description || "";
            }

            if (editNotes) {
                editNotes.value = data.notes || "";
            }

            const editForm = document.getElementById("editInterfaceForm");

            if (editForm && data.id) {
                editForm.action = `/interfaces/${data.id}`;
            }

            if (editModal) {
                editModal.showModal();
            }
        });
    });

    /*
    |--------------------------------------------------------------------------
    | SEARCH & FILTER ELEMENTS
    |--------------------------------------------------------------------------
    */

    const searchInput = document.getElementById("interfaceSearch");

    const statusFilter = document.getElementById("interfaceStatusFilter");

    const resultCount = document.getElementById("interfaceResultCount");

    /*
    |--------------------------------------------------------------------------
    | TABLE ROWS
    |--------------------------------------------------------------------------
    */

    const rows = Array.from(
        document.querySelectorAll("#interfaceTableBody tr[data-status]"),
    );

    /*
    |--------------------------------------------------------------------------
    | STAT CARDS
    |--------------------------------------------------------------------------
    |
    | Urutan card:
    |
    | 0 = Total
    | 1 = Up
    | 2 = Down
    | 3 = Disabled
    |
    */

    const statCards = Array.from(
        document.querySelectorAll(".interface-stat-card, .stat-card"),
    );

    /*
    |--------------------------------------------------------------------------
    | CARD -> STATUS
    |--------------------------------------------------------------------------
    */

    const cardStatuses = ["", "up", "down", "disabled"];

    /*
    |--------------------------------------------------------------------------
    | SET ACTIVE CARD
    |--------------------------------------------------------------------------
    |
    | CSS menggunakan .is-active
    |
    */

    function setActiveCard(index) {
        statCards.forEach((card, cardIndex) => {
            card.classList.toggle("is-active", cardIndex === index);
        });
    }

    /*
    |--------------------------------------------------------------------------
    | SYNC ACTIVE CARD WITH DROPDOWN
    |--------------------------------------------------------------------------
    */

    function syncActiveCard() {
        if (!statusFilter) {
            setActiveCard(0);
            return;
        }

        const currentStatus = (statusFilter.value || "").toLowerCase();

        let activeIndex = cardStatuses.indexOf(currentStatus);

        if (activeIndex === -1) {
            activeIndex = 0;
        }

        setActiveCard(activeIndex);
    }

    /*
    |--------------------------------------------------------------------------
    | FILTER TABLE
    |--------------------------------------------------------------------------
    */

    function filterInterfaces() {
        const search = (searchInput?.value || "").toLowerCase().trim();

        const selectedStatus = (statusFilter?.value || "").toLowerCase().trim();

        let visibleCount = 0;

        rows.forEach((row) => {
            const rowSearch = (row.dataset.search || "").toLowerCase();

            const rowStatus = (row.dataset.status || "").toLowerCase().trim();

            const matchesSearch = !search || rowSearch.includes(search);

            const matchesStatus =
                !selectedStatus || rowStatus === selectedStatus;

            const shouldShow = matchesSearch && matchesStatus;

            row.style.display = shouldShow ? "" : "none";

            if (shouldShow) {
                visibleCount++;
            }
        });

        /*
        |--------------------------------------------------------------------------
        | RESULT COUNT
        |--------------------------------------------------------------------------
        */

        if (resultCount) {
            resultCount.textContent = `Showing ${visibleCount} Interface(s)`;
        }

        /*
        |--------------------------------------------------------------------------
        | UPDATE ACTIVE CARD
        |--------------------------------------------------------------------------
        */

        syncActiveCard();
    }

    /*
    |--------------------------------------------------------------------------
    | SEARCH EVENT
    |--------------------------------------------------------------------------
    */

    if (searchInput) {
        searchInput.addEventListener("input", filterInterfaces);
    }

    /*
    |--------------------------------------------------------------------------
    | DROPDOWN EVENT
    |--------------------------------------------------------------------------
    */

    if (statusFilter) {
        statusFilter.addEventListener("change", () => {
            filterInterfaces();
        });
    }

    /*
    |--------------------------------------------------------------------------
    | CARD CLICK
    |--------------------------------------------------------------------------
    */

    statCards.forEach((card, index) => {
        card.addEventListener("click", () => {
            const status = cardStatuses[index] ?? "";

            /*
            |--------------------------------------------------------------------------
            | UPDATE DROPDOWN
            |--------------------------------------------------------------------------
            */

            if (statusFilter) {
                statusFilter.value = status;
            }

            /*
            |--------------------------------------------------------------------------
            | UPDATE ACTIVE CARD
            |--------------------------------------------------------------------------
            */

            setActiveCard(index);

            /*
            |--------------------------------------------------------------------------
            | UPDATE TABLE
            |--------------------------------------------------------------------------
            */

            filterInterfaces();
        });
    });

    /*
    |--------------------------------------------------------------------------
    | DELETE CONFIRMATION
    |--------------------------------------------------------------------------
    */

    /*
|--------------------------------------------------------------------------
| DELETE INTERFACE MODAL
|--------------------------------------------------------------------------
*/

    const deleteInterfaceModal = document.getElementById(
        "deleteInterfaceModal",
    );

    const deleteInterfaceName = document.getElementById("deleteInterfaceName");

    const deleteInterfaceConfirmForm = document.getElementById(
        "deleteInterfaceConfirmForm",
    );

    document.querySelectorAll(".delete-interface-form").forEach((form) => {
        form.addEventListener("submit", (event) => {
            event.preventDefault();

            const deleteButton = form.querySelector(".action-delete");

            const interfaceName =
                deleteButton?.dataset.name || "this interface";

            if (deleteInterfaceName) {
                deleteInterfaceName.textContent = interfaceName;
            }

            if (deleteInterfaceConfirmForm) {
                deleteInterfaceConfirmForm.action = form.action;
            }

            if (deleteInterfaceModal) {
                deleteInterfaceModal.showModal();
            }
        });
    });

    /*
    |--------------------------------------------------------------------------
    | INITIAL STATE
    |--------------------------------------------------------------------------
    */

    syncActiveCard();
    filterInterfaces();
});
