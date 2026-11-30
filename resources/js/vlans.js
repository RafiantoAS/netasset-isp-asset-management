document.addEventListener("DOMContentLoaded", () => {
    const page = document.querySelector(".vlans-page");

    const searchInput = document.getElementById("vlanSearch");
    const statusFilter = document.getElementById("vlanStatusFilter");
    const tableBody = document.getElementById("vlanTableBody");
    const resultCount = document.getElementById("vlanResultCount");

    const successMessage = document.querySelector(".success-message");

    if (successMessage) {
        setTimeout(() => {
            successMessage.remove();
        }, 4000);
    }

    const addModal = document.getElementById("addVlanModal");
    const viewModal = document.getElementById("viewVlanModal");
    const editModal = document.getElementById("editVlanModal");
    const deleteModal = document.getElementById("deleteVlanModal");

    const addButton = document.getElementById("openAddVlanModal");

    const editForm = document.getElementById("editVlanForm");
    const viewEditButton = document.getElementById("viewVlanEditBtn");

    const totalCard = document.querySelector(
        ".vlan-stats .stat-card:nth-child(1)",
    );

    const activeCard = document.querySelector(
        ".vlan-stats .stat-card:nth-child(2)",
    );

    const inactiveCard = document.querySelector(
        ".vlan-stats .stat-card:nth-child(3)",
    );

    if (!page) {
        return;
    }

    /* =========================================================
       MODAL HELPERS
    ========================================================== */

    function openModal(modal) {
        if (!modal) {
            return;
        }

        if (typeof modal.showModal === "function") {
            modal.showModal();
        } else {
            modal.setAttribute("open", "");
        }
    }

    function closeModal(modal) {
        if (!modal) {
            return;
        }

        if (typeof modal.close === "function") {
            modal.close();
        } else {
            modal.removeAttribute("open");
        }
    }

    function closeAllModals() {
        closeModal(addModal);
        closeModal(viewModal);
        closeModal(editModal);
        closeModal(deleteModal);
    }

    /* =========================================================
       ADD VLAN
    ========================================================== */

    addButton?.addEventListener("click", () => {
        closeAllModals();
        openModal(addModal);
    });

    /* =========================================================
       CLOSE BUTTONS
    ========================================================== */
    document.querySelectorAll("[data-modal-close]").forEach((button) => {
        button.addEventListener("click", function () {
            const modalId = button.dataset.modalClose;

            closeModal(document.getElementById(modalId));
        });
    });

    /* =========================================================
       VIEW VLAN
    ========================================================== */

    let currentVlanData = null;

    function setViewValue(elementId, value) {
        const element = document.getElementById(elementId);

        if (!element) {
            return;
        }

        element.textContent =
            value !== null && value !== undefined && value !== "" ? value : "-";
    }

    function setViewStatus(status) {
        const element = document.getElementById("viewVlanStatus");

        if (!element) {
            return;
        }

        const normalizedStatus =
            (status || "").toLowerCase() === "active" ? "active" : "inactive";

        element.className = `status-badge status-${normalizedStatus}`;
        element.textContent = normalizedStatus.toUpperCase();
    }

    function openViewModal(button) {
        currentVlanData = {
            id: button.dataset.id,
            vlanId: button.dataset.vlanId,
            name: button.dataset.name,
            status: button.dataset.status,
            network: button.dataset.network,
            gateway: button.dataset.gateway,
            description: button.dataset.description,
            notes: button.dataset.notes,
            updateUrl: button.dataset.updateUrl,
        };

        setViewValue("viewVlanId", currentVlanData.vlanId);

        setViewValue("viewVlanName", currentVlanData.name);

        setViewStatus(currentVlanData.status);

        setViewValue("viewVlanNetwork", currentVlanData.network);

        setViewValue("viewVlanGateway", currentVlanData.gateway);

        setViewValue("viewVlanDescription", currentVlanData.description);

        setViewValue("viewVlanNotes", currentVlanData.notes);

        closeAllModals();
        openModal(viewModal);
    }

    document.querySelectorAll(".view-vlan-btn").forEach((button) => {
        button.addEventListener("click", () => openViewModal(button));
    });

    /* =========================================================
       EDIT VLAN
    ========================================================== */

    function setEditValue(elementId, value) {
        const element = document.getElementById(elementId);

        if (!element) {
            return;
        }

        element.value = value !== null && value !== undefined ? value : "";
    }

    function openEditModal(button) {
        const data = {
            id: button.dataset.id,
            vlanId: button.dataset.vlanId,
            name: button.dataset.name,
            status: button.dataset.status,
            network: button.dataset.network,
            gateway: button.dataset.gateway,
            description: button.dataset.description,
            notes: button.dataset.notes,
            updateUrl: button.dataset.updateUrl,
        };

        editForm.action = data.updateUrl;

        setEditValue("edit_vlan_id", data.vlanId);

        setEditValue("edit_name", data.name);

        setEditValue("edit_status", data.status);

        setEditValue("edit_network", data.network);

        setEditValue("edit_gateway", data.gateway);

        setEditValue("edit_description", data.description);

        setEditValue("edit_notes", data.notes);

        closeAllModals();
        openModal(editModal);
    }

    document.querySelectorAll(".edit-vlan-btn").forEach((button) => {
        button.addEventListener("click", () => openEditModal(button));
    });

    /* =========================================================
   DELETE VLAN
========================================================= */
    /* =========================================================
   DELETE VLAN — MASTER DELETE MODAL
========================================================= */

    const deleteVlanModal = document.getElementById("deleteVlanModal");
    const deleteVlanForm = document.getElementById("deleteVlanForm");

    const deleteVlanTarget = deleteVlanModal?.querySelector(
        "[data-delete-target]",
    );

    document.querySelectorAll(".delete-vlan-btn").forEach((button) => {
        button.addEventListener("click", function () {
            if (!deleteVlanModal) {
                console.error("Delete VLAN modal tidak ditemukan.");
                return;
            }

            if (!deleteVlanForm) {
                console.error("Delete VLAN form tidak ditemukan.");
                return;
            }

            const deleteUrl = this.dataset.deleteUrl || "";
            const vlanName = this.dataset.name || "Unnamed VLAN";
            const vlanId = this.dataset.vlanId || "";

            if (!deleteUrl) {
                console.error("Delete VLAN URL tidak ditemukan.");
                return;
            }

            /*
             * Set nama VLAN ke Master Delete Modal
             */
            if (deleteVlanTarget) {
                deleteVlanTarget.textContent = vlanName;
            }

            /*
             * Set Laravel DELETE route
             */
            deleteVlanForm.action = deleteUrl;

            /*
             * Tutup modal lain
             */
            closeAllModals();

            /*
             * Buka Master Delete Modal
             */
            if (!deleteVlanModal.open) {
                deleteVlanModal.showModal();
            }
        });
    });

    /* =========================================================
       VIEW → EDIT
    ========================================================== */

    viewEditButton?.addEventListener("click", () => {
        if (!currentVlanData) {
            return;
        }

        editForm.action =
            currentVlanData.updateUrl || `/vlans/${currentVlanData.id}`;

        setEditValue("edit_vlan_id", currentVlanData.vlanId);

        setEditValue("edit_name", currentVlanData.name);

        setEditValue("edit_status", currentVlanData.status);

        setEditValue("edit_network", currentVlanData.network);

        setEditValue("edit_gateway", currentVlanData.gateway);

        setEditValue("edit_description", currentVlanData.description);

        setEditValue("edit_notes", currentVlanData.notes);

        closeModal(viewModal);
        openModal(editModal);
    });

    /* =========================================================
       SEARCH + FILTER
    ========================================================== */

    if (!tableBody) {
        return;
    }

    function updateActiveCard(status) {
        totalCard?.classList.remove("active-filter");

        activeCard?.classList.remove("active-filter");

        inactiveCard?.classList.remove("active-filter");

        if (status === "") {
            totalCard?.classList.add("active-filter");
        }

        if (status === "active") {
            activeCard?.classList.add("active-filter");
        }

        if (status === "inactive") {
            inactiveCard?.classList.add("active-filter");
        }
    }

    function filterVlans() {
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
            resultCount.textContent = `Showing ${visibleCount} VLAN(s)`;
        }

        updateActiveCard(statusValue);
    }

    function setStatusFilter(status) {
        if (statusFilter) {
            statusFilter.value = status;
        }

        filterVlans();
    }

    searchInput?.addEventListener("input", filterVlans);

    statusFilter?.addEventListener("change", filterVlans);

    totalCard?.addEventListener("click", () => setStatusFilter(""));

    activeCard?.addEventListener("click", () => setStatusFilter("active"));

    inactiveCard?.addEventListener("click", () => setStatusFilter("inactive"));

    /* =========================================================
       ESC / BACKDROP
    ========================================================== */

    [addModal, viewModal, editModal, deleteModal].forEach((modal) => {
        modal?.addEventListener("click", (event) => {
            const rect = modal.getBoundingClientRect();

            const clickedInside =
                event.clientX >= rect.left &&
                event.clientX <= rect.right &&
                event.clientY >= rect.top &&
                event.clientY <= rect.bottom;

            if (!clickedInside) {
                closeModal(modal);
            }
        });
    });

    /* =========================================================
       VALIDATION ERROR → REOPEN CORRECT MODAL
    ========================================================== */

    const requestedModal = page.dataset.openModal || "";

    const requestedEditId = page.dataset.editVlanId || "";

    if (requestedModal === "add") {
        openModal(addModal);
    }

    if (requestedModal === "edit" && requestedEditId) {
        const editButton = document.querySelector(
            `.edit-vlan-btn[data-id="${requestedEditId}"]`,
        );

        if (editButton) {
            openEditModal(editButton);

            /*
             * Restore old submitted values
             * after opening the correct VLAN.
             */

            setEditValue("edit_vlan_id", "{{ old('vlan_id') }}");

            setEditValue("edit_name", "{{ old('name') }}");

            setEditValue("edit_status", "{{ old('status', 'active') }}");

            setEditValue("edit_network", "{{ old('network') }}");

            setEditValue("edit_gateway", "{{ old('gateway') }}");

            setEditValue("edit_description", `{{ old('description') }}`);

            setEditValue("edit_notes", `{{ old('notes') }}`);
        }
    }

    /* =========================================================
       INITIAL FILTER
    ========================================================== */

    filterVlans();
});
