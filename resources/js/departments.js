/* =========================================================
   NETASSET — DEPARTMENTS
   Modal, CRUD interactions, search, and filters
========================================================= */

/* =========================================================
   NETASSET — DEPARTMENTS
   CRUD interactions, shared modals, search, and filters
   ========================================================= */

document.addEventListener("DOMContentLoaded", () => {
    "use strict";

    const $ = (selector, root = document) => root.querySelector(selector);
    const $$ = (selector, root = document) =>
        Array.from(root.querySelectorAll(selector));
    const byId = (id) => document.getElementById(id);

    // =====================================================
    // PAGE ELEMENTS
    // =====================================================

    const addButton = byId("addDepartmentButton");
    const searchInput = byId("departmentSearch");
    const statusFilter = byId("departmentStatusFilter");
    const visibleCount = byId("visibleDepartmentsCount");

    const addModal = byId("departmentModal");
    const viewModal = byId("viewDepartmentModal");
    const editModal = byId("editDepartmentModal");
    const deleteModal = byId("deleteDepartmentModal");

    const createForm = byId("departmentForm");
    const editForm = byId("editDepartmentForm");
    const deleteForm = byId("deleteDepartmentForm");

    const collectionUrl = "/departments";

    const modals = [addModal, viewModal, editModal, deleteModal].filter(
        Boolean,
    );

    // =====================================================
    // MODAL HELPERS
    // Shared templates render native <dialog> elements.
    // =====================================================

    function openModal(modal) {
        if (!modal) {
            console.error(
                "Department modal not found. Check the modal ID in Blade.",
            );
            return;
        }

        modals.forEach((item) => {
            if (item !== modal && item.open) {
                item.close();
            }
        });

        if (modal instanceof HTMLDialogElement) {
            if (!modal.open) {
                modal.showModal();
            }
        } else {
            // Fallback if the modal is not a native <dialog>.
            modal.classList.add("is-open");
            modal.setAttribute("aria-hidden", "false");
        }
    }

    function closeModal(modal) {
        if (!modal) return;

        if (modal instanceof HTMLDialogElement) {
            if (modal.open) {
                modal.close();
            }
        } else {
            modal.classList.remove("is-open");
            modal.setAttribute("aria-hidden", "true");
        }
    }

    function closeAllModals() {
        modals.forEach(closeModal);
    }

    function setText(id, value) {
        const element = byId(id);

        if (element) {
            element.textContent = value ?? "—";
        }
    }

    // =====================================================
    // FORM INITIALIZATION
    // =====================================================

    if (createForm) {
        createForm.action = collectionUrl;
        createForm.method = "POST";
    }

    if (editForm) {
        editForm.method = "POST";
    }

    if (deleteForm) {
        deleteForm.method = "POST";
    }

    // =====================================================
    // ADD DEPARTMENT
    // =====================================================

    addButton?.addEventListener("click", () => {
        if (!createForm) {
            console.error("Form #departmentForm was not found.");
            return;
        }

        createForm.reset();
        createForm.action = collectionUrl;

        openModal(addModal);
    });

    // =====================================================
    // VIEW DEPARTMENT
    // =====================================================

    function openViewDepartment(button) {
        const data = button.dataset;

        const name = data.departmentName || "—";
        const code = data.departmentCode || "—";
        const description = data.departmentDescription || "—";
        const status = String(
            data.departmentStatus || "inactive",
        ).toLowerCase();

        setText(
            "viewDepartmentIcon",
            name.trim().charAt(0).toUpperCase() || "D",
        );

        setText("viewDepartmentName", name);
        setText("viewDepartmentCode", code);
        setText("viewDepartmentCodeDetail", code);
        setText("viewDepartmentDescription", description || "—");

        const statusElement = byId("viewDepartmentStatus");

        if (statusElement) {
            statusElement.textContent =
                status === "active" ? "Active" : "Inactive";

            statusElement.classList.toggle("is-active", status === "active");

            statusElement.classList.toggle("is-inactive", status !== "active");
        }

        openModal(viewModal);
    }

    // =====================================================
    // EDIT DEPARTMENT
    // =====================================================

    function openEditDepartment(button) {
        const data = button.dataset;
        const id = data.departmentId;

        if (!editForm || !id) {
            console.error("Edit form or department ID is missing.");
            return;
        }

        const codeField = byId("edit_department_code");
        const nameField = byId("edit_department_name");
        const descriptionField = byId("edit_department_description");
        const statusField = byId("edit_department_status");

        if (codeField) {
            codeField.value = data.departmentCode || "";
        }

        if (nameField) {
            nameField.value = data.departmentName || "";
        }

        if (descriptionField) {
            descriptionField.value = data.departmentDescription || "";
        }

        if (statusField) {
            statusField.value = String(
                data.departmentStatus || "active",
            ).toLowerCase();
        }

        editForm.action = `${collectionUrl}/${encodeURIComponent(id)}`;

        openModal(editModal);
    }

    // =====================================================
    // DELETE DEPARTMENT
    // =====================================================

    function openDeleteDepartment(button) {
        const data = button.dataset;
        const id = data.departmentId;

        if (!deleteModal || !deleteForm || !id) {
            console.error(
                "Delete modal, delete form, or department ID is missing.",
            );
            return;
        }

        const name = data.departmentName || "—";
        const code = data.departmentCode || "—";

        // The shared delete component uses data-delete-target.
        const target = $("[data-delete-target]", deleteModal);

        if (target) {
            target.textContent = `${name} (${code})`;
        }

        deleteForm.action = `${collectionUrl}/${encodeURIComponent(id)}`;

        openModal(deleteModal);
    }

    // =====================================================
    // ACTION BUTTONS + SHARED MODAL CLOSE BUTTONS
    // =====================================================

    document.addEventListener("click", (event) => {
        const target = event.target;

        if (!(target instanceof Element)) return;

        const closeButton = target.closest("[data-modal-close]");

        if (closeButton) {
            event.preventDefault();

            const modalId = closeButton.getAttribute("data-modal-close");

            const modal = modalId
                ? byId(modalId)
                : closeButton.closest("dialog");

            closeModal(modal);
            return;
        }

        const viewButton = target.closest("[data-department-view]");
        const editButton = target.closest("[data-department-edit]");
        const deleteButton = target.closest("[data-department-delete]");

        if (viewButton) {
            event.preventDefault();
            openViewDepartment(viewButton);
            return;
        }

        if (editButton) {
            event.preventDefault();
            openEditDepartment(editButton);
            return;
        }

        if (deleteButton) {
            event.preventDefault();
            openDeleteDepartment(deleteButton);
        }
    });

    // Clicking the backdrop closes the native dialog.
    modals.forEach((modal) => {
        if (!(modal instanceof HTMLDialogElement)) return;

        modal.addEventListener("click", (event) => {
            if (event.target === modal) {
                closeModal(modal);
            }
        });
    });

    document.addEventListener("keydown", (event) => {
        if (event.key === "Escape") {
            closeAllModals();
        }
    });

    // =====================================================
    // SEARCH, STATUS FILTER, AND SUMMARY CARDS
    // =====================================================

    // =====================================================
    // SEARCH, STATUS FILTER, AND SUMMARY CARDS
    // One shared status filter for dropdown and cards
    // =====================================================

    const summaryCards = $$(".department-stat-card[data-filter]");

    function normalize(value) {
        return String(value ?? "")
            .trim()
            .toLowerCase();
    }

    function getSelectedStatus() {
        return normalize(statusFilter?.value || "all");
    }

    function syncSummaryCards() {
        const selectedStatus = getSelectedStatus();

        summaryCards.forEach((card) => {
            const cardFilter = normalize(card.dataset.filter || "all");

            card.classList.toggle("active-stat", cardFilter === selectedStatus);

            card.setAttribute(
                "aria-pressed",
                cardFilter === selectedStatus ? "true" : "false",
            );
        });
    }

    function updateRows() {
        const query = normalize(searchInput?.value);
        const selectedStatus = getSelectedStatus();
        const rows = $$(".department-row");

        let count = 0;

        rows.forEach((row) => {
            const rowSearch = normalize(row.dataset.search);
            const rowStatus = normalize(row.dataset.status);

            const matchesSearch = !query || rowSearch.includes(query);

            const matchesStatus =
                selectedStatus === "all" || rowStatus === selectedStatus;

            const visible = matchesSearch && matchesStatus;

            row.style.display = visible ? "" : "none";

            if (visible) {
                count++;
            }
        });

        if (visibleCount) {
            visibleCount.textContent = String(count);
        }
    }

    function applyDepartmentFilter(status) {
        const normalizedStatus = normalize(status || "all");
        const validStatuses = ["all", "active", "inactive"];

        const selectedStatus = validStatuses.includes(normalizedStatus)
            ? normalizedStatus
            : "all";

        // Keep the dropdown and selected card synchronized.
        if (statusFilter) {
            statusFilter.value = selectedStatus;
        }

        syncSummaryCards();
        updateRows();
    }

    // Search works together with the selected status.
    searchInput?.addEventListener("input", updateRows);

    // Changing the dropdown updates the active card and table.
    statusFilter?.addEventListener("change", () => {
        applyDepartmentFilter(statusFilter.value);
    });

    // Clicking a card updates the dropdown and table.
    summaryCards.forEach((card) => {
        const activateCard = () => {
            applyDepartmentFilter(card.dataset.filter || "all");
        };

        card.addEventListener("click", activateCard);

        card.addEventListener("keydown", (event) => {
            if (event.key === "Enter" || event.key === " ") {
                event.preventDefault();
                activateCard();
            }
        });
    });

    // =====================================================
    // INITIAL FILTER STATE
    // =====================================================

    applyDepartmentFilter(statusFilter?.value || "all");

    // =====================================================
    // INITIAL PAGE STATE
    // =====================================================
    // =====================================================
    // INITIAL PAGE STATE — KEEP ALL MODALS CLOSED
    // =====================================================

    modals.forEach((modal) => {
        if (modal instanceof HTMLDialogElement) {
            if (modal.open) {
                modal.close();
            }

            // Prevent a modal from opening by default.
            modal.removeAttribute("open");
        } else {
            modal.classList.remove("is-open");
            modal.setAttribute("aria-hidden", "true");
        }
    });

    document.body.classList.remove("department-modal-open");

    updateRows();
});
