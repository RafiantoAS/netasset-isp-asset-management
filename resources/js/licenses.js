/* =========================================================
   NETASSET — LICENSES PAGE
   SYNCHRONIZED WITH index.blade.php
   ========================================================= */

document.addEventListener("DOMContentLoaded", () => {
    /* =====================================================
       ELEMENTS
    ===================================================== */

    const searchInput = document.getElementById("licenseSearch");
    const typeFilter = document.getElementById("licenseTypeFilter");
    const statusFilter = document.getElementById("licenseStatusFilter");

    const tableBody = document.getElementById("licenseTableBody");
    const resultCount = document.getElementById("licenseResultCount");

    const statCards = document.querySelectorAll(".license-stats .stat-card");

    const addModal = document.getElementById("addLicenseModal");
    const viewModal = document.getElementById("viewLicenseModal");
    const editModal = document.getElementById("editLicenseModal");
    const deleteLicenseModal = document.getElementById("deleteLicenseModal");

    const addButton = document.getElementById("openAddLicenseModal");
    const editForm = document.getElementById("editLicenseForm");

    const deleteLicenseName = document.getElementById("deleteLicenseName");

    const deleteLicenseCode = document.getElementById("deleteLicenseCode");

    const deleteLicenseConfirmForm = document.getElementById(
        "deleteLicenseConfirmForm",
    );

    /* =====================================================
       MODAL HELPERS
    ===================================================== */

    function openModal(modal) {
        if (!modal) {
            return;
        }

        if (typeof modal.showModal === "function") {
            if (!modal.open) {
                modal.showModal();
            }
        } else {
            modal.setAttribute("open", "");
        }

        document.body.classList.add("modal-open");
    }

    function closeModal(modal) {
        if (!modal) {
            return;
        }

        if (typeof modal.close === "function") {
            if (modal.open) {
                modal.close();
            }
        } else {
            modal.removeAttribute("open");
        }

        document.body.classList.remove("modal-open");
    }

    /* =====================================================
       ADD MODAL
    ===================================================== */

    if (addButton) {
        addButton.addEventListener("click", () => {
            openModal(addModal);
        });
    }

    /* =====================================================
       CLOSE BUTTONS
    ===================================================== */

    document.querySelectorAll("[data-close-modal]").forEach((button) => {
        button.addEventListener("click", () => {
            const modalId = button.dataset.closeModal;

            const modal = document.getElementById(modalId);

            closeModal(modal);
        });
    });

    /* =====================================================
   BACKDROP CLICK
===================================================== */

    document
        .querySelectorAll("dialog.license-modal, dialog.delete-license-modal")
        .forEach((modal) => {
            modal.addEventListener("click", (event) => {
                if (event.target === modal) {
                    closeModal(modal);
                }
            });
        });

    /* =====================================================
   ESCAPE KEY
===================================================== */

    document.addEventListener("keydown", (event) => {
        if (event.key !== "Escape") {
            return;
        }

        document
            .querySelectorAll(
                "dialog.license-modal[open], dialog.delete-license-modal[open]",
            )
            .forEach((modal) => {
                closeModal(modal);
            });
    });

    /* =====================================================
       MODAL CLOSE EVENT
    ===================================================== */

    document.querySelectorAll("dialog.license-modal").forEach((modal) => {
        modal.addEventListener("close", () => {
            document.body.classList.remove("modal-open");
        });
    });

    /* =====================================================
       GET TABLE ROWS
    ===================================================== */

    function getLicenseRows() {
        if (!tableBody) {
            return [];
        }

        return Array.from(tableBody.querySelectorAll("tr[data-search]"));
    }

    /* =====================================================
       FILTER LICENSES
    ===================================================== */

    function filterLicenses() {
        const searchTerm = (searchInput?.value || "").trim().toLowerCase();

        const selectedType = (typeFilter?.value || "").trim().toLowerCase();

        const selectedStatus = (statusFilter?.value || "").trim().toLowerCase();

        const rows = getLicenseRows();

        let visibleCount = 0;

        rows.forEach((row) => {
            const searchData = (row.dataset.search || "").toLowerCase();

            const rowType = (row.dataset.type || "").toLowerCase();

            const rowStatus = (row.dataset.status || "").toLowerCase();

            const matchesSearch =
                !searchTerm || searchData.includes(searchTerm);

            const matchesType = !selectedType || rowType === selectedType;

            const matchesStatus =
                !selectedStatus || rowStatus === selectedStatus;

            const visible = matchesSearch && matchesType && matchesStatus;

            row.style.display = visible ? "" : "none";

            if (visible) {
                visibleCount++;
            }
        });

        /* =================================================
           EMPTY FILTER STATE
        ================================================= */

        let emptyRow = document.getElementById("emptyLicenseFilterRow");

        if (visibleCount === 0 && rows.length > 0) {
            if (!emptyRow) {
                emptyRow = document.createElement("tr");

                emptyRow.id = "emptyLicenseFilterRow";

                emptyRow.innerHTML = `
                    <td
                        colspan="9"
                        class="empty-state"
                    >
                        No licenses found.
                    </td>
                `;

                tableBody.appendChild(emptyRow);
            }

            emptyRow.style.display = "";
        } else {
            if (emptyRow) {
                emptyRow.style.display = "none";
            }
        }

        /* =================================================
           RESULT COUNT
        ================================================= */

        if (resultCount) {
            resultCount.textContent = `Showing ${visibleCount} License(s)`;
        }
    }

    /* =====================================================
       SEARCH
    ===================================================== */

    if (searchInput) {
        searchInput.addEventListener("input", filterLicenses);
    }

    /* =====================================================
       TYPE FILTER
    ===================================================== */

    if (typeFilter) {
        typeFilter.addEventListener("change", filterLicenses);
    }

    /* =====================================================
       STATUS FILTER
    ===================================================== */

    if (statusFilter) {
        statusFilter.addEventListener("change", filterLicenses);
    }

    /* =====================================================
       STAT CARD FILTER
    ===================================================== */

    function activateStatCard(card) {
        statCards.forEach((item) => {
            item.classList.remove("active");
        });

        if (card) {
            card.classList.add("active");
        }
    }

    statCards.forEach((card) => {
        card.addEventListener("click", () => {
            const status = card.dataset.status || "";

            activateStatCard(card);

            if (statusFilter) {
                statusFilter.value = status;
            }

            filterLicenses();
        });

        card.addEventListener("keydown", (event) => {
            if (event.key === "Enter" || event.key === " ") {
                event.preventDefault();

                card.click();
            }
        });
    });

    /* =====================================================
       SET TEXT
    ===================================================== */

    function setText(id, value) {
        const element = document.getElementById(id);

        if (!element) {
            return;
        }

        if (value === undefined || value === null || value === "") {
            element.textContent = "-";
        } else {
            element.textContent = value;
        }
    }

    /* =====================================================
       SET INPUT
    ===================================================== */

    function setInput(id, value) {
        const element = document.getElementById(id);

        if (!element) {
            return;
        }

        element.value = value !== undefined && value !== null ? value : "";
    }

    /* =====================================================
       FORMAT STATUS
    ===================================================== */

    function formatStatus(value) {
        if (value === undefined || value === null || value === "") {
            return "-";
        }

        return String(value).replace(/_/g, " ").toUpperCase();
    }

    /* =====================================================
       VIEW STATUS
    ===================================================== */

    function setViewStatus(id, value, prefix) {
        const element = document.getElementById(id);

        if (!element) {
            return;
        }

        const cleanValue =
            value !== undefined && value !== null && value !== "" ? value : "";

        element.textContent = formatStatus(cleanValue);

        element.className = "detail-value";

        if (cleanValue) {
            const safeClass = String(cleanValue)
                .toLowerCase()
                .replace(/[^a-z0-9_-]/g, "");

            if (safeClass) {
                element.classList.add(`${prefix}-${safeClass}`);
            }
        }
    }

    /* =====================================================
       VIEW LICENSE
    ===================================================== */

    document.addEventListener("click", (event) => {
        const button = event.target.closest('[data-action="view"]');

        if (!button) {
            return;
        }

        /* ================================================
           LICENSE INFORMATION
        ================================================ */

        setText("view_license_code", button.dataset.licenseCode);

        setText("view_license_name", button.dataset.name);

        setText("view_license_type", button.dataset.type);

        setText("view_license_vendor", button.dataset.vendor);

        setText("view_license_product", button.dataset.product);

        setText("view_license_id", button.dataset.licenseId);

        /* ================================================
           CAPACITY
        ================================================ */

        setText("view_license_seats", button.dataset.seats);

        setText("view_license_used_seats", button.dataset.usedSeats);

        /* ================================================
           VALIDITY
        ================================================ */

        setText(
            "view_license_start_date",
            formatDate(button.dataset.startDate),
        );

        setText(
            "view_license_expiry_date",
            formatDate(button.dataset.expiryDate),
        );

        /* ================================================
           STATUS
        ================================================ */

        setViewStatus(
            "view_license_lifecycle_status",
            button.dataset.lifecycleStatus,
            "lifecycle",
        );

        setViewStatus(
            "view_license_operational_status",
            button.dataset.operationalStatus,
            "status",
        );

        /* ================================================
           ASSIGNMENT
        ================================================ */

        setText("view_license_customer", button.dataset.customer);

        setText("view_license_provider", button.dataset.provider);

        setText("view_license_location", button.dataset.location);

        setText("view_license_related_asset", button.dataset.relatedAsset);

        /* ================================================
           DESCRIPTION
        ================================================ */

        setText("view_license_description", button.dataset.description);

        /* ================================================
           RECORD INFORMATION
        ================================================ */

        setText("view_license_created_at", button.dataset.createdAt);

        setText("view_license_updated_at", button.dataset.updatedAt);

        openModal(viewModal);
    });

    /* =====================================================
       EDIT LICENSE
    ===================================================== */

    document.addEventListener("click", (event) => {
        const button = event.target.closest('[data-action="edit"]');

        if (!button) {
            return;
        }

        /* ================================================
           FORM ACTION
        ================================================ */

        if (editForm && button.dataset.updateUrl) {
            editForm.action = button.dataset.updateUrl;
        }

        /* ================================================
           LICENSE INFORMATION
        ================================================ */

        setInput("edit_license_code", button.dataset.licenseCode);

        setInput("edit_name", button.dataset.name);

        setInput("edit_type", button.dataset.type);

        setInput("edit_vendor", button.dataset.vendor);

        setInput("edit_product", button.dataset.product);

        setInput("edit_license_id", button.dataset.licenseId);

        /* ================================================
           CAPACITY
        ================================================ */

        setInput("edit_seats", button.dataset.seats);

        setInput("edit_used_seats", button.dataset.usedSeats);

        /* ================================================
           VALIDITY
        ================================================ */

        setInput("edit_start_date", formatInputDate(button.dataset.startDate));

        setInput(
            "edit_expiry_date",
            formatInputDate(button.dataset.expiryDate),
        );

        /* ================================================
           STATUS
        ================================================ */

        setInput("edit_lifecycle_status", button.dataset.lifecycleStatus);

        setInput("edit_operational_status", button.dataset.operationalStatus);

        /* ================================================
           ASSIGNMENT
        ================================================ */

        setInput("edit_customer", button.dataset.customer);

        setInput("edit_provider", button.dataset.provider);

        setInput("edit_location", button.dataset.location);

        setInput("edit_related_asset", button.dataset.relatedAsset);

        /* ================================================
           DESCRIPTION
        ================================================ */

        setInput("edit_description", button.dataset.description);

        openModal(editModal);
    });

    /* =====================================================
       DATE FORMAT — VIEW
    ===================================================== */

    function formatDate(value) {
        if (value === undefined || value === null || value === "") {
            return "-";
        }

        const date = new Date(value);

        if (Number.isNaN(date.getTime())) {
            return value;
        }

        return date.toLocaleDateString("en-GB", {
            day: "2-digit",
            month: "short",
            year: "numeric",
        });
    }

    /* =====================================================
       DATE FORMAT — INPUT
       Ensures YYYY-MM-DD
    ===================================================== */

    function formatInputDate(value) {
        if (value === undefined || value === null || value === "") {
            return "";
        }

        /*
         * Laravel normally gives:
         * 2026-09-18
         * or
         * 2026-09-18T00:00:00.000000Z
         */

        if (/^\d{4}-\d{2}-\d{2}$/.test(value)) {
            return value;
        }

        const date = new Date(value);

        if (Number.isNaN(date.getTime())) {
            return "";
        }

        const year = date.getFullYear();

        const month = String(date.getMonth() + 1).padStart(2, "0");

        const day = String(date.getDate()).padStart(2, "0");

        return `${year}-${month}-${day}`;
    }

    /* =====================================================
   DELETE LICENSE MODAL
===================================================== */

    document.addEventListener("submit", (event) => {
        const form = event.target.closest(".delete-license-form");

        if (!form) {
            return;
        }

        /*
    |--------------------------------------------------------------------------
    | STOP ORIGINAL DELETE
    |--------------------------------------------------------------------------
    */

        event.preventDefault();

        /*
    |--------------------------------------------------------------------------
    | DELETE BUTTON
    |--------------------------------------------------------------------------
    */

        const deleteButton = form.querySelector(".action-delete");

        /*
    |--------------------------------------------------------------------------
    | GET LICENSE DATA
    |--------------------------------------------------------------------------
    */

        const licenseCode = deleteButton?.dataset.licenseCode || "-";

        const licenseName = deleteButton?.dataset.name || "this license";

        /*
    |--------------------------------------------------------------------------
    | DISPLAY LICENSE
    |--------------------------------------------------------------------------
    */

        if (deleteLicenseCode) {
            deleteLicenseCode.textContent = licenseCode;
        }

        if (deleteLicenseName) {
            deleteLicenseName.textContent = licenseName;
        }

        /*
    |--------------------------------------------------------------------------
    | SET REAL DELETE URL
    |--------------------------------------------------------------------------
    */

        if (deleteLicenseConfirmForm) {
            deleteLicenseConfirmForm.action = form.action;
        }

        /*
    |--------------------------------------------------------------------------
    | OPEN MODAL
    |--------------------------------------------------------------------------
    */

        openModal(deleteLicenseModal);
    });

    /* =====================================================
       INITIAL STAT CARD
    ===================================================== */

    if (statCards.length > 0) {
        const totalCard = Array.from(statCards).find(
            (card) => (card.dataset.status || "") === "",
        );

        activateStatCard(totalCard || statCards[0]);
    }

    /* =====================================================
       INITIAL FILTER
    ===================================================== */

    filterLicenses();

    /* =====================================================
       DEBUG
    ===================================================== */

    console.log("NETASSET Licenses JS synchronized with index.blade.php");
});
