document.addEventListener("DOMContentLoaded", () => {
    "use strict";

    console.log("========================================");
    console.log("NETASSET CERTIFICATES JS START");
    console.log("========================================");

    /* ============================================================
       ELEMENTS
    ============================================================ */

    const formModal = document.getElementById("certificateFormModal");
    const viewModal = document.getElementById("certificateViewModal");
    const deleteModal = document.getElementById("certificateDeleteModal");

    const deleteCertificateTarget = deleteModal?.querySelector(
        "[data-delete-target]",
    );

    const closeDeleteModalButton = document.getElementById(
        "closeCertificateDeleteModal",
    );

    const cancelDeleteButton = document.getElementById(
        "cancelCertificateDelete",
    );

    const confirmDeleteButton = document.getElementById(
        "confirmCertificateDelete",
    );

    let selectedDeleteForm = null;

    const form = document.getElementById("certificateForm");

    const addButton = document.getElementById("openAddCertificateModal");

    const formTitle = document.getElementById("certificateFormTitle");

    const formDescription = document.getElementById(
        "certificateFormDescription",
    );

    const submitButton = document.getElementById("certificateSubmitButton");

    const methodContainer = document.getElementById("certificateMethod");

    const viewEditButton = document.getElementById("viewEditCertificateButton");

    const searchInput = document.getElementById("certificateSearch");

    const typeFilter = document.getElementById("certificateTypeFilter");

    const statusFilter = document.getElementById("certificateStatusFilter");

    const expiryFilter = document.getElementById("certificateExpiryFilter");

    const tableBody = document.getElementById("certificateTableBody");

    /* ============================================================
       CERTIFICATE DATA
    ============================================================ */

    let certificateData = {};

    const certificateDataElement = document.getElementById("certificateData");

    if (certificateDataElement) {
        try {
            certificateData = JSON.parse(certificateDataElement.textContent);

            console.log("Certificate data loaded:", certificateData);
        } catch (error) {
            console.error("Failed to parse certificate data:", error);
        }
    } else {
        console.error("Certificate data element not found.");
    }

    /* ============================================================
       TABLE ROWS
    ============================================================ */

    const rows = tableBody
        ? Array.from(tableBody.querySelectorAll("tr.certificate-row"))
        : [];

    /* ============================================================
   STAT CARDS
============================================================ */

    const statCards = Array.from(
        document.querySelectorAll(".certificate-stat-card"),
    );

    /*
|--------------------------------------------------------------------------
| Current statistic-card filter
|--------------------------------------------------------------------------
| status = active / inactive
| expiry = expiring_soon / expired
| all    = no statistic filter
*/
    let statFilterType = "status";
    let statFilterValue = "";

    /* ============================================================
   STAT CARD FILTER
============================================================ */

    function applyStatCardFilter(card) {
        if (!card) {
            return;
        }

        const filterValue = normalize(card.dataset.filter);
        const filterType = normalize(card.dataset.filterType);

        /*
    |--------------------------------------------------------------------------
    | TOTAL
    |--------------------------------------------------------------------------
    */

        if (!filterValue || filterValue === "all") {
            statFilterType = "status";
            statFilterValue = "";

            if (statusFilter) {
                statusFilter.value = "";
            }
        } else if (filterType === "status") {
            /*
    |--------------------------------------------------------------------------
    | STATUS
    |--------------------------------------------------------------------------
    */
            statFilterType = "status";
            statFilterValue = filterValue;

            /*
        | Sync with Status dropdown
        */

            if (statusFilter) {
                statusFilter.value = filterValue;
            }
        } else if (filterType === "expiry") {
            /*
    |--------------------------------------------------------------------------
    | EXPIRY
    |--------------------------------------------------------------------------
    */
            statFilterType = "expiry";
            statFilterValue = filterValue;

            /*
        | Expiry card is independent from operational status.
        | Therefore reset status dropdown.
        */

            if (statusFilter) {
                statusFilter.value = "";
            }
        }

        /*
    |--------------------------------------------------------------------------
    | Active visual state
    |--------------------------------------------------------------------------
    */

        statCards.forEach((statCard) => {
            statCard.classList.remove("active-stat");
        });

        card.classList.add("active-stat");

        /*
    |--------------------------------------------------------------------------
    | Apply filters
    |--------------------------------------------------------------------------
    */

        filterCertificates();
    }

    /*
|--------------------------------------------------------------------------
| Card click
|--------------------------------------------------------------------------
*/

    statCards.forEach((card) => {
        card.addEventListener("click", () => {
            applyStatCardFilter(card);
        });
    });

    /* ============================================================
       FORM FIELDS
    ============================================================ */

    const fields = {
        certificate_code: document.getElementById("form_certificate_code"),

        name: document.getElementById("form_name"),

        type: document.getElementById("form_type"),

        issuer: document.getElementById("form_issuer"),

        serial_number: document.getElementById("form_serial_number"),

        domain: document.getElementById("form_domain"),

        san: document.getElementById("form_san"),

        valid_from: document.getElementById("form_valid_from"),

        valid_until: document.getElementById("form_valid_until"),

        lifecycle_status: document.getElementById("form_lifecycle_status"),

        operational_status: document.getElementById("form_operational_status"),

        customer: document.getElementById("form_customer"),

        provider: document.getElementById("form_provider"),

        location: document.getElementById("form_location"),

        related_asset: document.getElementById("form_related_asset"),

        description: document.getElementById("form_description"),
    };

    /* ============================================================
       VIEW FIELDS
    ============================================================ */

    const viewFields = {
        certificate_code: document.getElementById("view_certificate_code"),

        name: document.getElementById("view_name"),

        type: document.getElementById("view_type"),

        issuer: document.getElementById("view_issuer"),

        serial_number: document.getElementById("view_serial_number"),

        domain: document.getElementById("view_domain"),

        san: document.getElementById("view_san"),

        valid_from: document.getElementById("view_valid_from"),

        valid_until: document.getElementById("view_valid_until"),

        lifecycle_status: document.getElementById("view_lifecycle_status"),

        operational_status: document.getElementById("view_operational_status"),

        customer: document.getElementById("view_customer"),

        provider: document.getElementById("view_provider"),

        location: document.getElementById("view_location"),

        related_asset: document.getElementById("view_related_asset"),

        description: document.getElementById("view_description"),
    };

    /* ============================================================
       STATE
    ============================================================ */

    let selectedCertificate = null;

    /* ============================================================
       HELPERS
    ============================================================ */

    function normalize(value) {
        return String(value ?? "")
            .trim()
            .toLowerCase();
    }

    function setValue(element, value) {
        if (!element) {
            return;
        }

        element.value = value === null || value === undefined ? "" : value;
    }

    function setText(element, value) {
        if (!element) {
            return;
        }

        element.textContent =
            value === null || value === undefined || value === "" ? "-" : value;
    }

    function formatDate(value) {
        if (!value) {
            return "-";
        }

        const stringValue = String(value);

        if (/^\d{4}-\d{2}-\d{2}$/.test(stringValue)) {
            return stringValue;
        }

        const date = new Date(stringValue);

        if (Number.isNaN(date.getTime())) {
            return stringValue;
        }

        return date.toISOString().split("T")[0];
    }

    function formatDisplayDate(value) {
        const formatted = formatDate(value);

        if (formatted === "-") {
            return "-";
        }

        const parts = formatted.split("-");

        if (parts.length !== 3) {
            return formatted;
        }

        const date = new Date(
            Number(parts[0]),
            Number(parts[1]) - 1,
            Number(parts[2]),
        );

        return date.toLocaleDateString("en-GB", {
            day: "2-digit",
            month: "short",
            year: "numeric",
        });
    }

    /* ============================================================
       MODAL HELPERS
    ============================================================ */

    function openDialog(dialog) {
        if (!dialog) {
            console.error("Dialog element not found.");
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
            console.error("Failed to open dialog:", error);
        }
    }

    function closeDialog(dialog) {
        if (!dialog) {
            return;
        }

        try {
            if (typeof dialog.close === "function") {
                if (dialog.open) {
                    dialog.close();
                }
            } else {
                dialog.removeAttribute("open");
            }
        } catch (error) {
            console.error("Failed to close dialog:", error);
        }
    }

    /* ============================================================
       BADGES
    ============================================================ */

    function createStatusBadge(status) {
        if (!status) {
            return "-";
        }

        const value = normalize(status);

        return `
            <span class="status-badge status-${value}">
                ${String(status).toUpperCase()}
            </span>
        `;
    }

    function createLifecycleBadge(status) {
        if (!status) {
            return "-";
        }

        const value = normalize(status).replace(/\s+/g, "-");

        return `
            <span class="lifecycle-badge lifecycle-${value}">
                ${String(status).toUpperCase()}
            </span>
        `;
    }

    /* ============================================================
       RESET FORM
    ============================================================ */

    function resetForm() {
        if (form) {
            form.reset();
        }

        if (methodContainer) {
            methodContainer.innerHTML = "";
        }

        selectedCertificate = null;
    }

    /* ============================================================
       ADD CERTIFICATE
    ============================================================ */

    function openAddCertificate() {
        if (!formModal || !form) {
            console.error("Certificate form modal or form not found.");
            return;
        }

        resetForm();

        // Set the correct store URL from the modal method container.
        const storeAction = methodContainer?.dataset.storeAction;

        if (storeAction) {
            form.action = storeAction;
        } else {
            console.error("Certificate store action not found.");
            return;
        }

        if (formTitle) {
            formTitle.textContent = "Add Certificate";
        }

        if (formDescription) {
            formDescription.textContent =
                "Create a new SSL/TLS certificate record.";
        }

        if (submitButton) {
            submitButton.textContent = "Add Certificate";
            submitButton.disabled = false;
        }

        openDialog(formModal);
    }

    /* ============================================================
       EDIT CERTIFICATE
    ============================================================ */

    function openEditCertificate(certificate) {
        if (!certificate) {
            console.error("No certificate supplied for edit.");
            return;
        }

        if (!formModal || !form) {
            console.error("Certificate edit form not found.");
            return;
        }

        selectedCertificate = certificate;

        resetForm();

        selectedCertificate = certificate;

        /* --------------------------------------------------------
           UPDATE ACTION
        -------------------------------------------------------- */

        if (certificate.id !== undefined && certificate.id !== null) {
            form.action = `${window.location.origin}/certificates/${certificate.id}`;
        }

        /* --------------------------------------------------------
           PUT METHOD
        -------------------------------------------------------- */

        if (methodContainer) {
            methodContainer.innerHTML = `
                <input
                    type="hidden"
                    name="_method"
                    value="PUT"
                >
            `;
        }

        /* --------------------------------------------------------
           FILL FORM
        -------------------------------------------------------- */

        Object.keys(fields).forEach((key) => {
            const element = fields[key];

            if (!element) {
                return;
            }

            if (Object.prototype.hasOwnProperty.call(certificate, key)) {
                setValue(element, certificate[key]);
            }
        });

        /* --------------------------------------------------------
           DATES
        -------------------------------------------------------- */

        setValue(
            fields.valid_from,
            formatDate(certificate.valid_from) === "-"
                ? ""
                : formatDate(certificate.valid_from),
        );

        setValue(
            fields.valid_until,
            formatDate(certificate.valid_until) === "-"
                ? ""
                : formatDate(certificate.valid_until),
        );

        /* --------------------------------------------------------
           HEADER
        -------------------------------------------------------- */

        if (formTitle) {
            formTitle.textContent = "Edit Certificate";
        }

        if (formDescription) {
            formDescription.textContent =
                "Update SSL/TLS certificate configuration and lifecycle information.";
        }

        if (submitButton) {
            submitButton.textContent = "Save Changes";

            submitButton.disabled = false;
        }

        openDialog(formModal);
    }

    /* ============================================================
       VIEW CERTIFICATE
    ============================================================ */

    function openViewCertificate(certificate) {
        if (!certificate) {
            console.error("No certificate supplied for view.");
            return;
        }

        if (!viewModal) {
            console.error("Certificate view modal not found.");
            return;
        }

        selectedCertificate = certificate;

        /* --------------------------------------------------------
           CORE
        -------------------------------------------------------- */

        setText(viewFields.certificate_code, certificate.certificate_code);

        setText(viewFields.name, certificate.name);

        setText(viewFields.type, certificate.type);

        setText(viewFields.issuer, certificate.issuer);

        setText(viewFields.serial_number, certificate.serial_number);

        /* --------------------------------------------------------
           DOMAIN
        -------------------------------------------------------- */

        setText(viewFields.domain, certificate.domain);

        setText(viewFields.san, certificate.san);

        /* --------------------------------------------------------
           VALIDITY
        -------------------------------------------------------- */

        setText(
            viewFields.valid_from,
            formatDisplayDate(certificate.valid_from),
        );

        setText(
            viewFields.valid_until,
            formatDisplayDate(certificate.valid_until),
        );

        /* --------------------------------------------------------
           STATUS
        -------------------------------------------------------- */

        if (viewFields.operational_status) {
            viewFields.operational_status.innerHTML = createStatusBadge(
                certificate.operational_status,
            );
        }

        if (viewFields.lifecycle_status) {
            viewFields.lifecycle_status.innerHTML = createLifecycleBadge(
                certificate.lifecycle_status,
            );
        }

        /* --------------------------------------------------------
           RELATIONSHIPS
        -------------------------------------------------------- */

        setText(viewFields.customer, certificate.customer);

        setText(viewFields.provider, certificate.provider);

        setText(viewFields.location, certificate.location);

        setText(viewFields.related_asset, certificate.related_asset);

        /* --------------------------------------------------------
           DESCRIPTION
        -------------------------------------------------------- */

        setText(viewFields.description, certificate.description);

        /* --------------------------------------------------------
           OPEN
        -------------------------------------------------------- */

        openDialog(viewModal);
    }

    /* ============================================================
       GET CERTIFICATE BY ID
    ============================================================ */

    function getCertificateById(id) {
        if (id === undefined || id === null) {
            return null;
        }

        const stringId = String(id);

        return certificateData[stringId] || certificateData[id] || null;
    }

    /* ============================================================
       VIEW BUTTONS
       NO INLINE JAVASCRIPT
    ============================================================ */

    document.addEventListener("click", (event) => {
        const viewButton = event.target.closest(".view-btn");

        if (!viewButton) {
            return;
        }

        event.preventDefault();

        const id = viewButton.dataset.certificateId;

        console.log("VIEW CLICK:", id);

        const certificate = getCertificateById(id);

        if (!certificate) {
            console.error("Certificate not found:", id);
            return;
        }

        openViewCertificate(certificate);
    });

    /* ============================================================
       EDIT BUTTONS
       NO INLINE JAVASCRIPT
    ============================================================ */

    document.addEventListener("click", (event) => {
        const editButton = event.target.closest(".edit-btn");

        if (!editButton) {
            return;
        }

        event.preventDefault();

        const id = editButton.dataset.certificateId;

        console.log("EDIT CLICK:", id);

        const certificate = getCertificateById(id);

        if (!certificate) {
            console.error("Certificate not found:", id);
            return;
        }

        openEditCertificate(certificate);
    });

    /* ============================================================
   DELETE CERTIFICATE
   CUSTOM DELETE MODAL
   ============================================================ */

    function openDeleteCertificate(deleteForm) {
        if (!deleteModal || !deleteForm) {
            console.error("Delete modal or delete form not found.");
            return;
        }

        selectedDeleteForm = deleteForm;

        const code = deleteForm.dataset.certificateCode || "";
        const name = deleteForm.dataset.certificateName || "";

        if (deleteCertificateTarget) {
            deleteCertificateTarget.textContent =
                [code, name].filter(Boolean).join(" — ") || "Certificate";
        }

        openDialog(deleteModal);
    }

    /* ============================================================
   DELETE BUTTON
   ============================================================ */

    document.addEventListener("submit", (event) => {
        const deleteForm = event.target.closest(".delete-certificate-form");

        if (!deleteForm) {
            return;
        }

        event.preventDefault();

        console.log("DELETE CLICK:", deleteForm.dataset.certificateCode);

        openDeleteCertificate(deleteForm);
    });

    /* ============================================================
   CLOSE DELETE MODAL
   ============================================================ */

    function closeDeleteCertificateModal() {
        closeDialog(deleteModal);

        selectedDeleteForm = null;
    }

    window.closeCertificateDeleteModal = closeDeleteCertificateModal;

    /* ============================================================
   CLOSE BUTTON
   ============================================================ */

    if (closeDeleteModalButton) {
        closeDeleteModalButton.addEventListener("click", () => {
            closeDeleteCertificateModal();
        });
    }

    /* ============================================================
   CANCEL
   ============================================================ */

    if (cancelDeleteButton) {
        cancelDeleteButton.addEventListener("click", () => {
            closeDeleteCertificateModal();
        });
    }

    /* ============================================================
   CONFIRM DELETE
   ============================================================ */

    if (confirmDeleteButton) {
        confirmDeleteButton.addEventListener("click", () => {
            if (!selectedDeleteForm) {
                console.error("No delete form selected.");
                return;
            }

            const formToSubmit = selectedDeleteForm;

            confirmDeleteButton.disabled = true;

            confirmDeleteButton.textContent = "Deleting...";

            /*
             * Native form.submit() bypasses the submit event listener
             * above, so the confirmation modal will not reopen.
             */
            formToSubmit.submit();
        });
    }

    /* ============================================================
   DELETE MODAL BACKDROP
   ============================================================ */

    if (deleteModal) {
        deleteModal.addEventListener("click", (event) => {
            if (event.target === deleteModal) {
                closeDeleteCertificateModal();
            }
        });
    }

    /* ============================================================
       ADD BUTTON
    ============================================================ */

    if (addButton) {
        addButton.addEventListener("click", (event) => {
            event.preventDefault();

            console.log("ADD CERTIFICATE CLICK");

            openAddCertificate();
        });
    }

    /* ============================================================
       VIEW → EDIT
    ============================================================ */

    if (viewEditButton) {
        viewEditButton.addEventListener("click", (event) => {
            event.preventDefault();

            if (!selectedCertificate) {
                console.error("No selected certificate.");
                return;
            }

            closeDialog(viewModal);

            openEditCertificate(selectedCertificate);
        });
    }

    /* ============================================================
       CLOSE FORM MODAL
    ============================================================ */

    document.addEventListener("click", (event) => {
        const button = event.target.closest("[data-close-certificate-form]");

        if (!button) {
            return;
        }

        event.preventDefault();

        closeDialog(formModal);
    });

    /* ============================================================
       CLOSE VIEW MODAL
    ============================================================ */

    document.addEventListener("click", (event) => {
        const button = event.target.closest("[data-close-certificate-view]");

        if (!button) {
            return;
        }

        event.preventDefault();

        closeDialog(viewModal);
    });

    /* ============================================================
       EXISTING INLINE CLOSE FUNCTIONS
       BACKWARD COMPATIBILITY
    ============================================================ */

    window.closeCertificateModal = function () {
        closeDialog(formModal);
    };

    window.closeCertificateView = function () {
        closeDialog(viewModal);
    };

    window.openCertificateModal = function (mode, certificate = null) {
        const normalized = normalize(mode);

        if (normalized === "add") {
            openAddCertificate();
            return;
        }

        if (normalized === "view") {
            openViewCertificate(certificate);
            return;
        }

        if (normalized === "edit") {
            openEditCertificate(certificate);
            return;
        }

        console.warn("Unknown certificate modal mode:", mode);
    };

    window.openCertificateView = function (certificate) {
        openViewCertificate(certificate);
    };

    /* ============================================================
       SEARCH / FILTER
    ============================================================ */

    function filterCertificates() {
        const search = normalize(searchInput?.value);

        const type = normalize(typeFilter?.value);

        const status = normalize(statusFilter?.value);

        const expiry = normalize(expiryFilter?.value);

        let visibleCount = 0;

        rows.forEach((row) => {
            const rowSearch = normalize(row.dataset.search);

            const rowType = normalize(row.dataset.type);

            const rowStatus = normalize(row.dataset.status);

            const rowExpiry = normalize(row.dataset.expiry);

            /*
        |--------------------------------------------------------------------------
        | SEARCH
        |--------------------------------------------------------------------------
        */

            const matchesSearch = !search || rowSearch.includes(search);

            /*
        |--------------------------------------------------------------------------
        | TYPE
        |--------------------------------------------------------------------------
        */

            const matchesType = !type || rowType === type;

            /*
        |--------------------------------------------------------------------------
        | STATUS DROPDOWN
        |--------------------------------------------------------------------------
        */

            const matchesStatus = !status || rowStatus === status;

            /*
        |--------------------------------------------------------------------------
        | EXPIRY DROPDOWN
        |--------------------------------------------------------------------------
        */

            const matchesExpiry = !expiry || rowExpiry === expiry;

            /*
        |--------------------------------------------------------------------------
        | STAT CARD FILTER
        |--------------------------------------------------------------------------
        */

            let matchesStatCard = true;

            if (statFilterValue) {
                if (statFilterType === "status") {
                    matchesStatCard = rowStatus === statFilterValue;
                } else if (statFilterType === "expiry") {
                    matchesStatCard = rowExpiry === statFilterValue;
                }
            }

            /*
        |--------------------------------------------------------------------------
        | FINAL VISIBILITY
        |--------------------------------------------------------------------------
        */

            const visible =
                matchesSearch &&
                matchesType &&
                matchesStatus &&
                matchesExpiry &&
                matchesStatCard;

            row.hidden = !visible;

            if (visible) {
                visibleCount++;
            }
        });

        updateEmptyState(visibleCount);
    }

    /* ============================================================
       EMPTY STATE
    ============================================================ */

    function updateEmptyState(count) {
        const existing = document.getElementById("emptyCertificateFilterRow");

        if (count === 0 && rows.length > 0) {
            if (existing) {
                return;
            }

            const emptyRow = document.createElement("tr");

            emptyRow.id = "emptyCertificateFilterRow";

            emptyRow.innerHTML = `
                <td
                    colspan="7"
                    class="empty-state"
                >
                    No certificates match the current filters.
                </td>
            `;

            if (tableBody) {
                tableBody.appendChild(emptyRow);
            }

            return;
        }

        if (existing) {
            existing.remove();
        }
    }

    /* ============================================================
       SEARCH
    ============================================================ */

    if (searchInput) {
        searchInput.addEventListener("input", filterCertificates);
    }

    /* ============================================================
       TYPE FILTER
    ============================================================ */

    if (typeFilter) {
        typeFilter.addEventListener("change", filterCertificates);
    }

    /* ============================================================
       STATUS FILTER
    ============================================================ */

    if (statusFilter) {
        statusFilter.addEventListener("change", () => {
            /*
        | User changed the dropdown manually.
        | Disable statistic-card filter.
        */

            statFilterType = "status";
            statFilterValue = "";

            statCards.forEach((card) => {
                card.classList.remove("active-stat");
            });

            /*
        | Find matching card.
        */

            const selectedStatus = normalize(statusFilter.value);

            const matchingCard = statCards.find((card) => {
                return (
                    normalize(card.dataset.filter) === selectedStatus &&
                    normalize(card.dataset.filterType) === "status"
                );
            });

            if (matchingCard) {
                matchingCard.classList.add("active-stat");

                statFilterValue = selectedStatus;
            } else if (!selectedStatus) {
                /*
        | If All Status selected,
        | activate TOTAL card.
        */
                const totalCard = statCards.find((card) => {
                    return normalize(card.dataset.filter) === "all";
                });

                if (totalCard) {
                    totalCard.classList.add("active-stat");
                }
            }

            filterCertificates();
        });
    }

    /* ============================================================
       EXPIRY FILTER
    ============================================================ */

    if (expiryFilter) {
        expiryFilter.addEventListener("change", filterCertificates);
    }

    /* ============================================================
       MODAL BACKDROP
    ============================================================ */

    if (formModal) {
        formModal.addEventListener("click", (event) => {
            if (event.target === formModal) {
                closeDialog(formModal);
            }
        });
    }

    if (viewModal) {
        viewModal.addEventListener("click", (event) => {
            if (event.target === viewModal) {
                closeDialog(viewModal);
            }
        });
    }

    /* ============================================================
       ESCAPE
    ============================================================ */

    document.addEventListener("keydown", (event) => {
        if (event.key !== "Escape") {
            return;
        }

        closeDialog(formModal);

        closeDialog(viewModal);

        closeDeleteCertificateModal();
    });

    /* ============================================================
       FORM SUBMIT
    ============================================================ */

    if (form) {
        form.addEventListener("submit", () => {
            if (submitButton) {
                submitButton.disabled = true;
            }
        });
    }

    /* ============================================================
       INITIALIZE
    ============================================================ */

    filterCertificates();

    console.log("Certificate rows:", rows.length);

    console.log("Form modal:", !!formModal);

    console.log("View modal:", !!viewModal);

    console.log("Add button:", !!addButton);

    console.log(
        "View/Edit buttons:",
        document.querySelectorAll(".view-btn, .edit-btn").length,
    );

    console.log("========================================");

    console.log("NETASSET CERTIFICATES JS READY");

    console.log("========================================");
});
