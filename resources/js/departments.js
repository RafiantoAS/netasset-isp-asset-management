/* =========================================================
   NETASSET — DEPARTMENTS
   Page-specific JavaScript
========================================================= */

document.addEventListener("DOMContentLoaded", () => {
    /* =====================================================
       ELEMENTS
    ===================================================== */

    const addButton = document.getElementById("addDepartmentButton");

    /* =====================================================
       ADD MODAL
    ===================================================== */

    const departmentModal = document.getElementById("departmentModal");

    const departmentModalOverlay = document.getElementById(
        "departmentModalOverlay",
    );

    const closeDepartmentModalButton = document.getElementById(
        "closeDepartmentModal",
    );

    const cancelDepartmentModalButton = document.getElementById(
        "cancelDepartmentModal",
    );

    /* =====================================================
       VIEW MODAL
    ===================================================== */

    const viewDepartmentModal = document.getElementById("viewDepartmentModal");

    const viewDepartmentModalOverlay = document.getElementById(
        "viewDepartmentModalOverlay",
    );

    const closeViewDepartmentModalButton = document.getElementById(
        "closeViewDepartmentModal",
    );

    const closeViewDepartmentButton = document.getElementById(
        "closeViewDepartmentButton",
    );

    /* =====================================================
       EDIT MODAL
    ===================================================== */

    const editDepartmentModal = document.getElementById("editDepartmentModal");

    const editDepartmentModalOverlay = document.getElementById(
        "editDepartmentModalOverlay",
    );

    const closeEditDepartmentModalButton = document.getElementById(
        "closeEditDepartmentModal",
    );

    const cancelEditDepartmentButton = document.getElementById(
        "cancelEditDepartment",
    );

    const editDepartmentForm = document.getElementById("editDepartmentForm");

    /* =====================================================
       DELETE MODAL
    ===================================================== */

    const deleteDepartmentModal = document.getElementById(
        "deleteDepartmentModal",
    );

    const deleteDepartmentModalOverlay = document.getElementById(
        "deleteDepartmentModalOverlay",
    );

    const closeDeleteDepartmentModalButton = document.getElementById(
        "closeDeleteDepartmentModal",
    );

    const cancelDeleteDepartmentButton = document.getElementById(
        "cancelDeleteDepartment",
    );

    const deleteDepartmentForm = document.getElementById(
        "deleteDepartmentForm",
    );

    const deleteDepartmentAvatar = document.getElementById(
        "deleteDepartmentAvatar",
    );

    const deleteDepartmentName = document.getElementById(
        "deleteDepartmentName",
    );

    const deleteDepartmentCode = document.getElementById(
        "deleteDepartmentCode",
    );

    /* =====================================================
       SEARCH / FILTER
    ===================================================== */

    const searchInput = document.getElementById("departmentSearch");

    const statusFilter = document.getElementById("departmentStatusFilter");

    /* =====================================================
       TABLE ROWS
    ===================================================== */

    const departmentRows = Array.from(
        document.querySelectorAll(".department-row"),
    );

    /* =====================================================
       SUMMARY / STAT CARD FILTERS
       Blade menggunakan:
       .department-stat-card[data-filter]
    ===================================================== */

    const summaryButtons = Array.from(
        document.querySelectorAll(".department-stat-card[data-filter]"),
    );

    const visibleDepartmentsCount = document.getElementById(
        "visibleDepartmentsCount",
    );

    /* =====================================================
       VIEW DEPARTMENT ELEMENTS
    ===================================================== */

    const viewDepartmentIcon = document.getElementById("viewDepartmentIcon");

    const viewDepartmentName = document.getElementById("viewDepartmentName");

    const viewDepartmentCode = document.getElementById("viewDepartmentCode");

    const viewDepartmentCodeDetail = document.getElementById(
        "viewDepartmentCodeDetail",
    );

    const viewDepartmentStatus = document.getElementById(
        "viewDepartmentStatus",
    );

    const viewDepartmentDescription = document.getElementById(
        "viewDepartmentDescription",
    );

    /* =====================================================
       EDIT DEPARTMENT ELEMENTS
    ===================================================== */

    const editDepartmentCode = document.getElementById("edit_department_code");

    const editDepartmentName = document.getElementById("edit_department_name");

    const editDepartmentDescription = document.getElementById(
        "edit_department_description",
    );

    const editDepartmentStatus = document.getElementById(
        "edit_department_status",
    );

    /* =====================================================
       MODAL HELPERS
    ===================================================== */

    function openModal(modal) {
        if (!modal) {
            return;
        }

        modal.classList.add("is-open");

        modal.setAttribute("aria-hidden", "false");

        document.body.classList.add("department-modal-open");
    }

    function closeModal(modal) {
        if (!modal) {
            return;
        }

        modal.classList.remove("is-open");

        modal.setAttribute("aria-hidden", "true");

        const anyModalOpen = document.querySelector(
            ".department-modal.is-open",
        );

        if (!anyModalOpen) {
            document.body.classList.remove("department-modal-open");
        }
    }

    /* =====================================================
       ADD DEPARTMENT MODAL
    ===================================================== */

    function openAddDepartmentModal() {
        openModal(departmentModal);
    }

    function closeAddDepartmentModal() {
        closeModal(departmentModal);
    }

    addButton?.addEventListener("click", openAddDepartmentModal);

    closeDepartmentModalButton?.addEventListener(
        "click",
        closeAddDepartmentModal,
    );

    cancelDepartmentModalButton?.addEventListener(
        "click",
        closeAddDepartmentModal,
    );

    departmentModalOverlay?.addEventListener("click", closeAddDepartmentModal);

    /* =====================================================
       VIEW DEPARTMENT
    ===================================================== */

    function openViewDepartment(button) {
        if (!button) {
            return;
        }

        const code = button.dataset.departmentCode || "—";

        const name = button.dataset.departmentName || "—";

        const description = button.dataset.departmentDescription || "—";

        const status = button.dataset.departmentStatus || "—";

        /* IDENTITY */

        if (viewDepartmentIcon) {
            viewDepartmentIcon.textContent =
                name.trim().charAt(0).toUpperCase() || "D";
        }

        if (viewDepartmentName) {
            viewDepartmentName.textContent = name;
        }

        if (viewDepartmentCode) {
            viewDepartmentCode.textContent = code;
        }

        /* DETAILS */

        if (viewDepartmentCodeDetail) {
            viewDepartmentCodeDetail.textContent = code;
        }

        if (viewDepartmentStatus) {
            viewDepartmentStatus.textContent =
                status === "active" ? "Active" : "Inactive";
        }

        if (viewDepartmentDescription) {
            viewDepartmentDescription.textContent = description || "—";
        }

        openModal(viewDepartmentModal);
    }

    document.querySelectorAll("[data-department-view]").forEach((button) => {
        button.addEventListener("click", () => {
            openViewDepartment(button);
        });
    });

    /* =====================================================
       CLOSE VIEW MODAL
    ===================================================== */

    function closeViewDepartmentModal() {
        closeModal(viewDepartmentModal);
    }

    closeViewDepartmentModalButton?.addEventListener(
        "click",
        closeViewDepartmentModal,
    );

    closeViewDepartmentButton?.addEventListener(
        "click",
        closeViewDepartmentModal,
    );

    viewDepartmentModalOverlay?.addEventListener(
        "click",
        closeViewDepartmentModal,
    );

    /* =====================================================
       EDIT DEPARTMENT
    ===================================================== */

    function openEditDepartment(button) {
        if (!button) {
            return;
        }

        const id = button.dataset.departmentId || "";

        const code = button.dataset.departmentCode || "";

        const name = button.dataset.departmentName || "";

        const description = button.dataset.departmentDescription || "";

        const status = button.dataset.departmentStatus || "active";

        /* FORM VALUES */

        if (editDepartmentCode) {
            editDepartmentCode.value = code;
        }

        if (editDepartmentName) {
            editDepartmentName.value = name;
        }

        if (editDepartmentDescription) {
            editDepartmentDescription.value = description;
        }

        if (editDepartmentStatus) {
            editDepartmentStatus.value = status;
        }

        /* LARAVEL UPDATE ACTION */

        if (editDepartmentForm && id) {
            editDepartmentForm.action = `/departments/${encodeURIComponent(id)}`;
        }

        /* OPEN */

        openModal(editDepartmentModal);

        /* AUTO FOCUS */

        window.setTimeout(() => {
            editDepartmentName?.focus();
        }, 50);
    }

    document.querySelectorAll("[data-department-edit]").forEach((button) => {
        button.addEventListener("click", () => {
            openEditDepartment(button);
        });
    });

    /* =====================================================
       CLOSE EDIT MODAL
    ===================================================== */

    function closeEditDepartmentModal() {
        closeModal(editDepartmentModal);
    }

    closeEditDepartmentModalButton?.addEventListener(
        "click",
        closeEditDepartmentModal,
    );

    cancelEditDepartmentButton?.addEventListener(
        "click",
        closeEditDepartmentModal,
    );

    editDepartmentModalOverlay?.addEventListener(
        "click",
        closeEditDepartmentModal,
    );

    /* =====================================================
       DELETE DEPARTMENT
    ===================================================== */

    function openDeleteDepartment(button) {
        if (!button || !deleteDepartmentModal) {
            return;
        }

        const id = button.dataset.departmentId || "";

        const name = button.dataset.departmentName || "—";

        const code = button.dataset.departmentCode || "—";

        /* =================================================
           IDENTITY
        ================================================= */

        if (deleteDepartmentAvatar) {
            deleteDepartmentAvatar.textContent =
                name.trim().charAt(0).toUpperCase() || "D";
        }

        if (deleteDepartmentName) {
            deleteDepartmentName.textContent = name;
        }

        if (deleteDepartmentCode) {
            deleteDepartmentCode.textContent = code;
        }

        /* =================================================
           DELETE FORM ACTION
        ================================================= */

        if (deleteDepartmentForm && id) {
            deleteDepartmentForm.action = `/departments/${encodeURIComponent(id)}`;
        }

        /* =================================================
           OPEN DELETE MODAL
        ================================================= */

        openModal(deleteDepartmentModal);
    }

    /* =====================================================
       DELETE BUTTONS
    ===================================================== */

    document.querySelectorAll("[data-department-delete]").forEach((button) => {
        button.addEventListener("click", () => {
            openDeleteDepartment(button);
        });
    });

    /* =====================================================
       CLOSE DELETE MODAL
    ===================================================== */

    function closeDeleteDepartmentModal() {
        closeModal(deleteDepartmentModal);
    }

    closeDeleteDepartmentModalButton?.addEventListener(
        "click",
        closeDeleteDepartmentModal,
    );

    cancelDeleteDepartmentButton?.addEventListener(
        "click",
        closeDeleteDepartmentModal,
    );

    deleteDepartmentModalOverlay?.addEventListener(
        "click",
        closeDeleteDepartmentModal,
    );

    /* =====================================================
       SEARCH + FILTER
    ===================================================== */

    let activeSummaryFilter = "all";

    function normalize(value) {
        return String(value || "")
            .trim()
            .toLowerCase();
    }

    function updateRows() {
        const searchQuery = normalize(searchInput?.value);

        const selectedStatus = normalize(statusFilter?.value);

        let visibleCount = 0;

        departmentRows.forEach((row) => {
            const rowSearch = normalize(row.dataset.search);

            const rowStatus = normalize(row.dataset.status);

            const matchesSearch =
                !searchQuery || rowSearch.includes(searchQuery);

            const matchesStatus =
                selectedStatus === "all" || rowStatus === selectedStatus;

            const matchesSummary =
                activeSummaryFilter === "all" ||
                rowStatus === activeSummaryFilter;

            const shouldShow = matchesSearch && matchesStatus && matchesSummary;

            row.style.display = shouldShow ? "" : "none";

            if (shouldShow) {
                visibleCount += 1;
            }
        });

        if (visibleDepartmentsCount) {
            visibleDepartmentsCount.textContent = visibleCount;
        }
    }

    searchInput?.addEventListener("input", updateRows);

    statusFilter?.addEventListener("change", () => {
        activeSummaryFilter = "all";

        summaryButtons.forEach((button) => {
            button.classList.toggle(
                "active-stat",
                button.dataset.filter === "all",
            );
        });

        updateRows();
    });

    /* =====================================================
       SUMMARY / STAT CARD FILTER
    ===================================================== */

    summaryButtons.forEach((button) => {
        button.addEventListener("click", () => {
            const filterType = button.dataset.filter || "all";

            activeSummaryFilter = filterType;

            summaryButtons.forEach((summaryButton) => {
                summaryButton.classList.toggle(
                    "active-stat",
                    summaryButton === button,
                );
            });

            if (statusFilter) {
                statusFilter.value = "all";
            }

            updateRows();
        });
    });

    /* =====================================================
       ESCAPE KEY
    ===================================================== */

    document.addEventListener("keydown", (event) => {
        if (event.key !== "Escape") {
            return;
        }

        closeModal(departmentModal);

        closeModal(viewDepartmentModal);

        closeModal(editDepartmentModal);

        closeModal(deleteDepartmentModal);
    });

    /* =====================================================
       INITIAL RENDER
    ===================================================== */

    updateRows();
});
