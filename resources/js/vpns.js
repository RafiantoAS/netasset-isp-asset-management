document.addEventListener("DOMContentLoaded", () => {
    /* =========================================================
       ELEMENTS
    ========================================================== */

    const searchInput = document.getElementById("vpnSearch");
    const statusFilter = document.getElementById("vpnStatusFilter");
    const tableBody = document.getElementById("vpnTableBody");
    const resultCount = document.getElementById("vpnResultCount");

    const addModal = document.getElementById("addVpnModal");
    const viewModal = document.getElementById("viewVpnModal");
    const editModal = document.getElementById("editVpnModal");

    const addButton = document.getElementById("openAddVpnModal");

    const editForm = document.getElementById("editVpnForm");

    /* =========================================================
       OPEN ADD VPN MODAL
    ========================================================== */

    if (addButton && addModal) {
        addButton.addEventListener("click", () => {
            addModal.showModal();
        });
    }

    /* =========================================================
       CLOSE MODALS
    ========================================================== */

    document.addEventListener("click", (event) => {
        const closeButton = event.target.closest("[data-close-modal]");

        if (!closeButton) {
            return;
        }

        const modalId = closeButton.dataset.closeModal;
        const modal = document.getElementById(modalId);

        if (modal) {
            modal.close();
        }
    });

    /* =========================================================
       CLICK OUTSIDE MODAL
    ========================================================== */

    document.querySelectorAll(".vpn-modal").forEach((modal) => {
        modal.addEventListener("click", (event) => {
            if (event.target === modal) {
                modal.close();
            }
        });
    });

    /* =========================================================
       VIEW / EDIT BUTTONS
    ========================================================== */

    document.addEventListener("click", (event) => {
        const button = event.target.closest(
            '[data-action="view"], [data-action="edit"]',
        );

        if (!button) {
            return;
        }

        /* -----------------------------------------------------
           VIEW VPN
        ------------------------------------------------------ */

        if (button.dataset.action === "view") {
            openViewModal(button);
        }

        /* -----------------------------------------------------
           EDIT VPN
        ------------------------------------------------------ */

        if (button.dataset.action === "edit") {
            openEditModal(button);
        }
    });

    /* =========================================================
       OPEN VIEW MODAL
    ========================================================== */

    function openViewModal(button) {
        if (!viewModal) {
            console.error("View VPN modal not found.");
            return;
        }

        setText("view_vpn_name", button.dataset.name);

        setText("view_vpn_type", button.dataset.vpnType || "-");

        setText("view_vpn_endpoint", button.dataset.endpoint || "-");

        setText("view_vpn_peer", button.dataset.peer || "-");

        setText("view_vpn_asset", button.dataset.assetId || "-");

        setText("view_vpn_description", button.dataset.description || "-");

        setText("view_vpn_notes", button.dataset.notes || "-");

        /* -----------------------------------------------------
           STATUS
        ------------------------------------------------------ */

        const statusElement = document.getElementById("view_vpn_status");

        if (statusElement) {
            const status = button.dataset.status || "";

            statusElement.innerHTML = "";

            const badge = document.createElement("span");

            badge.className = `status-badge status-${status}`;

            badge.textContent = status ? status.toUpperCase() : "-";

            statusElement.appendChild(badge);
        }

        viewModal.showModal();
    }

    /* =========================================================
       OPEN EDIT MODAL
    ========================================================== */

    function openEditModal(button) {
        if (!editModal) {
            console.error("Edit VPN modal not found.");
            return;
        }

        /* -----------------------------------------------------
           FORM ACTION
        ------------------------------------------------------ */

        if (editForm) {
            const updateUrl = button.dataset.updateUrl;

            if (updateUrl) {
                editForm.action = updateUrl;
            }
        }

        /* -----------------------------------------------------
           INPUT VALUES
        ------------------------------------------------------ */

        setInputValue("edit_name", button.dataset.name || "");

        setInputValue("edit_asset_id", button.dataset.assetId || "");

        setInputValue("edit_vpn_type", button.dataset.vpnType || "");

        setInputValue("edit_endpoint", button.dataset.endpoint || "");

        setInputValue("edit_peer", button.dataset.peer || "");

        setInputValue("edit_description", button.dataset.description || "");

        setInputValue("edit_notes", button.dataset.notes || "");

        /* -----------------------------------------------------
           STATUS
        ------------------------------------------------------ */

        const statusInput = document.getElementById("edit_status");

        if (statusInput) {
            statusInput.value = button.dataset.status || "";
        }

        /* -----------------------------------------------------
           OPEN MODAL
        ------------------------------------------------------ */

        editModal.showModal();
    }

    /* =========================================================
       HELPER - SET INPUT VALUE
    ========================================================== */

    function setInputValue(id, value) {
        const element = document.getElementById(id);

        if (element) {
            element.value = value;
        }
    }

    /* =========================================================
       HELPER - SET TEXT
    ========================================================== */

    function setText(id, value) {
        const element = document.getElementById(id);

        if (element) {
            element.textContent = value || "-";
        }
    }

    /* =========================================================
       SEARCH + STATUS FILTER
    ========================================================== */

    function filterVpns() {
        if (!tableBody) {
            return;
        }

        const searchTerm = (searchInput?.value || "").toLowerCase().trim();

        const selectedStatus = statusFilter?.value || "";

        const rows = tableBody.querySelectorAll("tr[data-status]");

        let visibleCount = 0;

        rows.forEach((row) => {
            const rowSearch = (row.dataset.search || "").toLowerCase();

            const rowStatus = row.dataset.status || "";

            const matchesSearch = !searchTerm || rowSearch.includes(searchTerm);

            const matchesStatus =
                !selectedStatus || rowStatus === selectedStatus;

            const visible = matchesSearch && matchesStatus;

            row.style.display = visible ? "" : "none";

            if (visible) {
                visibleCount++;
            }
        });

        updateResultCount(visibleCount);

        updateEmptyState(visibleCount, rows.length);
    }

    /* =========================================================
       RESULT COUNT
    ========================================================== */

    function updateResultCount(count) {
        if (!resultCount) {
            return;
        }

        resultCount.textContent = `Showing ${count} VPN(s)`;
    }

    /* =========================================================
       EMPTY STATE
    ========================================================== */

    function updateEmptyState(visibleCount, totalRows) {
        const existingEmpty = document.getElementById("emptyVpnRow");

        if (visibleCount === 0 && totalRows > 0) {
            if (!existingEmpty) {
                const row = document.createElement("tr");

                row.id = "emptyVpnRow";

                row.innerHTML = `
                    <td
                        colspan="6"
                        class="empty-state"
                    >
                        No VPNs found.
                    </td>
                `;

                tableBody.appendChild(row);
            }
        } else {
            if (existingEmpty) {
                existingEmpty.remove();
            }
        }
    }

    /* =========================================================
       SEARCH EVENT
    ========================================================== */

    if (searchInput) {
        searchInput.addEventListener("input", filterVpns);
    }

    /* =========================================================
       STATUS FILTER EVENT
    ========================================================== */

    if (statusFilter) {
        statusFilter.addEventListener("change", filterVpns);
    }

    /* =========================================================
       STAT CARD FILTER
    ========================================================== */

    document.querySelectorAll(".vpn-stats .stat-card").forEach((card) => {
        card.addEventListener("click", () => {
            const status = card.dataset.status || "";

            if (statusFilter) {
                statusFilter.value = status;
            }

            filterVpns();
        });

        card.addEventListener("keydown", (event) => {
            if (event.key === "Enter" || event.key === " ") {
                event.preventDefault();

                card.click();
            }
        });
    });

    /* =========================================================
   DELETE VPN MODAL
========================================================= */

    const deleteVpnModal = document.getElementById("deleteVpnModal");

    const deleteVpnName = document.getElementById("deleteVpnName");

    const deleteVpnConfirmForm = document.getElementById(
        "deleteVpnConfirmForm",
    );

    document.addEventListener("submit", (event) => {
        const form = event.target.closest(".delete-vpn-form");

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
    | GET VPN NAME
    |--------------------------------------------------------------------------
    */

        const deleteButton = form.querySelector(".action-delete");

        const vpnName = deleteButton?.dataset.name || "this VPN";

        /*
    |--------------------------------------------------------------------------
    | SHOW VPN NAME
    |--------------------------------------------------------------------------
    */

        if (deleteVpnName) {
            deleteVpnName.textContent = vpnName;
        }

        /*
    |--------------------------------------------------------------------------
    | SET REAL DELETE URL
    |--------------------------------------------------------------------------
    */

        if (deleteVpnConfirmForm) {
            deleteVpnConfirmForm.action = form.action;
        }

        /*
    |--------------------------------------------------------------------------
    | OPEN MODAL
    |--------------------------------------------------------------------------
    */

        if (deleteVpnModal) {
            deleteVpnModal.showModal();
        }
    });

    /* =========================================================
       ESCAPE KEY
    ========================================================== */

    document.addEventListener("keydown", (event) => {
        if (event.key !== "Escape") {
            return;
        }

        document
            .querySelectorAll(".vpn-modal[open], .delete-vpn-modal[open]")
            .forEach((modal) => {
                modal.close();
            });
    });

    /* =========================================================
       INITIAL FILTER
    ========================================================== */

    filterVpns();
});

document.addEventListener("DOMContentLoaded", () => {
    /* =========================================================
       ELEMENTS
    ========================================================== */

    const searchInput = document.getElementById("vpnSearch");
    const statusFilter = document.getElementById("vpnStatusFilter");
    const tableBody = document.getElementById("vpnTableBody");
    const resultCount = document.getElementById("vpnResultCount");

    const statCards = document.querySelectorAll(".vpn-stats .stat-card");

    /* =========================================================
       FILTER VPN TABLE
    ========================================================== */

    function filterVpns() {
        const searchValue = (searchInput?.value || "").toLowerCase().trim();

        const selectedStatus = (statusFilter?.value || "").toLowerCase();

        const rows = tableBody
            ? Array.from(tableBody.querySelectorAll("tr[data-status]"))
            : [];

        let visibleCount = 0;

        rows.forEach((row) => {
            const rowStatus = (row.dataset.status || "").toLowerCase();

            const searchData = (row.dataset.search || "").toLowerCase();

            const matchesSearch =
                !searchValue || searchData.includes(searchValue);

            const matchesStatus =
                !selectedStatus || rowStatus === selectedStatus;

            const shouldShow = matchesSearch && matchesStatus;

            row.style.display = shouldShow ? "" : "none";

            if (shouldShow) {
                visibleCount++;
            }
        });

        if (resultCount) {
            resultCount.textContent = `Showing ${visibleCount} VPN(s)`;
        }
    }

    /* =========================================================
       STAT CARD SELECTION
    ========================================================== */

    statCards.forEach((card) => {
        card.addEventListener("click", () => {
            /* Remove active from all cards */

            statCards.forEach((item) => {
                item.classList.remove("active");
            });

            /* Activate selected card */

            card.classList.add("active");

            /* Get status */

            const status = card.dataset.status || "";

            /*
             * Sync dropdown with selected stat card
             */

            if (statusFilter) {
                statusFilter.value = status;
            }

            /*
             * Apply table filtering
             */

            filterVpns();
        });

        /* Keyboard support */

        card.addEventListener("keydown", (event) => {
            if (event.key === "Enter" || event.key === " ") {
                event.preventDefault();

                card.click();
            }
        });
    });

    /* =========================================================
       SEARCH
    ========================================================== */

    if (searchInput) {
        searchInput.addEventListener("input", filterVpns);
    }

    /* =========================================================
       STATUS DROPDOWN
    ========================================================== */

    if (statusFilter) {
        statusFilter.addEventListener("change", () => {
            const selectedStatus = statusFilter.value;

            /*
             * Update active stat card
             */

            statCards.forEach((card) => {
                const cardStatus = card.dataset.status || "";

                card.classList.toggle("active", cardStatus === selectedStatus);
            });

            filterVpns();
        });
    }

    /* =========================================================
       INITIAL STATE
    ========================================================== */

    filterVpns();

    /* =========================================================
   INITIAL STATE
========================================================= */

    /*
     * TOTAL VPN is selected automatically when page loads.
     */

    statCards.forEach((card) => {
        const cardStatus = card.dataset.status || "";

        card.classList.toggle("active", cardStatus === "");
    });

    /*
     * Show all VPNs initially.
     */

    if (statusFilter) {
        statusFilter.value = "";
    }

    filterVpns();
});
