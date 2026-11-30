document.addEventListener("DOMContentLoaded", () => {
    const oltPage = document.querySelector(".olts-page");

    if (!oltPage) {
        return;
    }

    /* =========================================================
       HELPERS
       ========================================================= */

    function valueOrDash(value) {
        if (value === null || value === undefined || value === "") {
            return "—";
        }

        return value;
    }

    function escapeHtml(value) {
        if (value === null || value === undefined) {
            return "";
        }

        return String(value)
            .replace(/&/g, "&amp;")
            .replace(/</g, "&lt;")
            .replace(/>/g, "&gt;")
            .replace(/"/g, "&quot;")
            .replace(/'/g, "&#039;");
    }

    function lifecycleBadge(status) {
        const value = valueOrDash(status);

        if (value === "—") {
            return "—";
        }

        const className = String(status).toLowerCase();

        return `
            <span class="status-badge status-${escapeHtml(className)}">
                ${escapeHtml(
                    String(status).charAt(0).toUpperCase() +
                        String(status).slice(1),
                )}
            </span>
        `;
    }

    function operationalValue(status) {
        const value = valueOrDash(status);

        if (value === "—") {
            return `
            <div class="olt-view-operational olt-view-operational--unknown">
                <span class="olt-view-operational__text">—</span>
            </div>
        `;
        }

        const normalizedStatus = String(status).trim().toLowerCase();

        const statusClass =
            normalizedStatus === "up"
                ? "up"
                : normalizedStatus === "down"
                  ? "down"
                  : normalizedStatus === "maintenance"
                    ? "maintenance"
                    : normalizedStatus === "degraded"
                      ? "degraded"
                      : "unknown";

        const displayStatus =
            normalizedStatus.charAt(0).toUpperCase() +
            normalizedStatus.slice(1);

        return `
        <div class="olt-view-operational olt-view-operational--${statusClass}">
            <span class="olt-view-operational__text">
                ${escapeHtml(displayStatus)}
            </span>
        </div>
    `;
    }

    function openModal(modal) {
        if (modal && !modal.open) {
            modal.showModal();
        }
    }

    function closeModal(modal) {
        if (modal?.open) {
            modal.close();
        }
    }

    /* =========================================================
       ADD OLT — MASTER FORM MODAL
       ========================================================= */

    const addOltModal = document.getElementById("addOltModal");
    const openAddOltModal = document.getElementById("openAddOltModal");
    const oltForm = document.getElementById("oltForm");
    const oltFormMethod = document.getElementById("oltFormMethod");

    if (openAddOltModal && addOltModal) {
        openAddOltModal.addEventListener("click", () => {
            if (oltForm) {
                oltForm.reset();
                oltForm.action = "/olts";
            }

            if (oltFormMethod) {
                oltFormMethod.value = "POST";
            }

            openModal(addOltModal);
        });
    }

    /* =========================================================
       VIEW OLT — MASTER VIEW MODAL
       ========================================================= */

    const viewOltModal = document.getElementById("viewOltModal");
    const viewOltContent = viewOltModal?.querySelector(
        ".netasset-view-modal__detail-grid",
    );

    const viewButtons = oltPage.querySelectorAll('[data-action="view"]');

    function renderOltView(olt) {
        const asset = olt.asset || {};
        const location = asset.location?.name || "—";
        const provider = asset.provider?.name || "—";

        if (!viewOltContent) {
            return;
        }

        viewOltContent.innerHTML = `
            <section class="olt-view-section">
                <div class="olt-view-section-title">
                    Asset Information
                </div>

                <div class="olt-view-grid">
                    <div class="olt-view-item">
                        <span>Asset Code</span>
                        <strong class="olt-view-mono">
                            ${escapeHtml(valueOrDash(asset.asset_code))}
                        </strong>
                    </div>

                    <div class="olt-view-item">
                        <span>Asset Name</span>
                        <strong>
                            ${escapeHtml(valueOrDash(asset.name))}
                        </strong>
                    </div>

                    <div class="olt-view-item">
                        <span>Serial Number</span>
                        <strong class="olt-view-mono">
                            ${escapeHtml(valueOrDash(asset.serial_number))}
                        </strong>
                    </div>

                    <div class="olt-view-item">
                        <span>Lifecycle</span>
                        <strong>
                            ${lifecycleBadge(asset.status)}
                        </strong>
                    </div>

                    <div class="olt-view-item">
                        <span>Location</span>
                        <strong>
                            ${escapeHtml(location)}
                        </strong>
                    </div>

                    <div class="olt-view-item">
                        <span>Provider</span>
                        <strong>
                            ${escapeHtml(provider)}
                        </strong>
                    </div>
                </div>
            </section>

            <section class="olt-view-section">
                <div class="olt-view-section-title">
                    OLT Information
                </div>

                <div class="olt-view-grid">
                    <div class="olt-view-item">
                        <span>Hostname</span>
                        <strong class="olt-view-mono">
                            ${escapeHtml(valueOrDash(olt.hostname))}
                        </strong>
                    </div>

                    <div class="olt-view-item">
                        <span>Vendor</span>
                        <strong>
                            ${escapeHtml(valueOrDash(olt.vendor))}
                        </strong>
                    </div>

                    <div class="olt-view-item">
                        <span>Model</span>
                        <strong>
                            ${escapeHtml(valueOrDash(olt.model))}
                        </strong>
                    </div>

                    <div class="olt-view-item">
                        <span>Part Number</span>
                        <strong class="olt-view-mono">
                            ${escapeHtml(valueOrDash(olt.part_number))}
                        </strong>
                    </div>

                    <div class="olt-view-item">
                        <span>OLT Type</span>
                        <strong>
                            ${escapeHtml(valueOrDash(olt.olt_type))}
                        </strong>
                    </div>

                    <div class="olt-view-item">
                        <span>PON Type</span>
                        <strong>
                            ${escapeHtml(valueOrDash(olt.pon_type))}
                        </strong>
                    </div>

                    <div class="olt-view-item">
                        <span>PON Port Count</span>
                        <strong>
                            ${escapeHtml(valueOrDash(olt.pon_port_count))}
                        </strong>
                    </div>

                    <div class="olt-view-item">
                        <span>Uplink Port Count</span>
                        <strong>
                            ${escapeHtml(valueOrDash(olt.uplink_port_count))}
                        </strong>
                    </div>

                    <div class="olt-view-item">
                        <span>Software Version</span>
                        <strong>
                            ${escapeHtml(valueOrDash(olt.software_version))}
                        </strong>
                    </div>

                    <div class="olt-view-item">
                        <span>Firmware Version</span>
                        <strong>
                            ${escapeHtml(valueOrDash(olt.firmware_version))}
                        </strong>
                    </div>
                </div>
            </section>

            <section class="olt-view-section">
                <div class="olt-view-section-title">
                    Network
                </div>

                <div class="olt-view-grid">
                    <div class="olt-view-item">
                        <span>Management IP</span>
                        <strong class="olt-view-mono">
                            ${escapeHtml(valueOrDash(olt.management_ip))}
                        </strong>
                    </div>

                    <div class="olt-view-item">
                        <span>MAC Address</span>
                        <strong class="olt-view-mono">
                            ${escapeHtml(valueOrDash(olt.mac_address))}
                        </strong>
                    </div>
                </div>
            </section>

            <section class="olt-view-section">
                <div class="olt-view-section-title">
                    Physical Location
                </div>

                <div class="olt-view-grid">
                    <div class="olt-view-item">
                        <span>Rack</span>
                        <strong>
                            ${escapeHtml(valueOrDash(olt.rack))}
                        </strong>
                    </div>

                    <div class="olt-view-item">
                        <span>Rack U</span>
                        <strong>
                            ${escapeHtml(valueOrDash(olt.rack_u))}
                        </strong>
                    </div>
                </div>
            </section>

            
<section class="olt-view-section">

    <div class="olt-view-section-title">
        Operational
    </div>

    <div class="olt-view-grid">

        <div class="olt-view-item olt-view-operational-item">

            <span class="olt-view-field-label">
                Operational Status
            </span>

            ${operationalValue(olt.operational_status)}

        </div>

    </div>

</section>


<section class="olt-view-section">

    <div class="olt-view-section-title">
        Additional Information
    </div>

    <div class="olt-view-text">

        <div class="olt-view-text-item">

            <span class="olt-view-label">
                Description
            </span>

            <p>${escapeHtml(valueOrDash(asset.description))}</p>

        </div>

        <div class="olt-view-text-item">

            <span class="olt-view-label">
                Notes
            </span>

            <p>${escapeHtml(valueOrDash(olt.notes))}</p>

        </div>

    </div>

</section>

        `;
    }

    async function openViewOlt(oltId) {
        if (!viewOltModal || !viewOltContent) {
            return;
        }

        try {
            const response = await fetch(`/olts/${oltId}`, {
                headers: {
                    Accept: "application/json",
                },
            });

            if (!response.ok) {
                throw new Error(`HTTP ${response.status}`);
            }

            const olt = await response.json();

            // Render data terlebih dahulu
            renderOltView(olt);

            // Baru buka modal setelah data siap
            openModal(viewOltModal);
        } catch (error) {
            console.error("Failed to load OLT:", error);
        }
    }

    viewButtons.forEach((button) => {
        button.addEventListener("click", () => {
            const oltId = button.dataset.oltId;

            if (!oltId) {
                return;
            }

            openViewOlt(oltId);
        });
    });

    /* =========================================================
       EDIT OLT — MASTER FORM MODAL
       ========================================================= */

    const editOltModal = document.getElementById("editOltModal");
    const editOltForm = document.getElementById("editOltForm");
    const editOltFormMethod = document.getElementById("editOltFormMethod");

    const editButtons = oltPage.querySelectorAll('[data-action="edit"]');

    function setEditValue(id, value) {
        const element = document.getElementById(id);

        if (!element) {
            return;
        }

        element.value = value ?? "";
    }

    async function openEditOlt(oltId) {
        if (!editOltModal || !editOltForm) {
            return;
        }

        try {
            const response = await fetch(`/olts/${oltId}/edit`, {
                headers: {
                    Accept: "application/json",
                },
            });

            if (!response.ok) {
                throw new Error(`HTTP ${response.status}`);
            }

            const olt = await response.json();
            const asset = olt.asset || {};

            setEditValue("edit_asset_code", asset.asset_code);
            setEditValue("edit_asset_name", asset.name);
            setEditValue("edit_serial_number", asset.serial_number);
            setEditValue("edit_status", asset.status);
            setEditValue("edit_location_id", asset.location_id);
            setEditValue("edit_provider_id", asset.provider_id);
            setEditValue("edit_description", asset.description);

            setEditValue("edit_hostname", olt.hostname);
            setEditValue("edit_vendor", olt.vendor);
            setEditValue("edit_model", olt.model);
            setEditValue("edit_part_number", olt.part_number);
            setEditValue("edit_management_ip", olt.management_ip);
            setEditValue("edit_mac_address", olt.mac_address);
            setEditValue("edit_olt_type", olt.olt_type);
            setEditValue("edit_pon_type", olt.pon_type);
            setEditValue("edit_pon_port_count", olt.pon_port_count);
            setEditValue("edit_uplink_port_count", olt.uplink_port_count);
            setEditValue("edit_software_version", olt.software_version);
            setEditValue("edit_firmware_version", olt.firmware_version);

            setEditValue("edit_rack", olt.rack);
            setEditValue("edit_rack_u", olt.rack_u);
            setEditValue("edit_operational_status", olt.operational_status);
            setEditValue("edit_notes", olt.notes);

            editOltForm.action = `/olts/${oltId}`;

            if (editOltFormMethod) {
                editOltFormMethod.value = "PUT";
            }

            openModal(editOltModal);
        } catch (error) {
            console.error("Failed to load OLT for editing:", error);
            alert("Failed to load OLT information.");
        }
    }

    editButtons.forEach((button) => {
        button.addEventListener("click", () => {
            const oltId = button.dataset.oltId;

            if (!oltId) {
                return;
            }

            openEditOlt(oltId);
        });
    });

    /* =========================================================
       SEARCH / FILTER
       ========================================================= */

    const oltSearch = document.getElementById("oltSearch");
    const oltStatusFilter = document.getElementById("oltStatusFilter");
    const oltRows = Array.from(oltPage.querySelectorAll(".olt-row"));
    const oltResultCount = document.getElementById("oltResultCount");
    const oltSummaryCards = oltPage.querySelectorAll(".olts-stat");

    let currentOltFilter = "all";

    function filterOlts() {
        const searchValue = (oltSearch?.value || "").trim().toLowerCase();
        const selectedStatus = (oltStatusFilter?.value || "all").toLowerCase();

        let visibleCount = 0;

        oltRows.forEach((row) => {
            const searchText = (row.dataset.search || "").toLowerCase();
            const status = (row.dataset.status || "").toLowerCase();

            const matchesSearch =
                searchValue === "" || searchText.includes(searchValue);

            const matchesStatus =
                selectedStatus === "all" || status === selectedStatus;

            const matchesSummary =
                currentOltFilter === "all" || status === currentOltFilter;

            const shouldShow = matchesSearch && matchesStatus && matchesSummary;

            row.style.display = shouldShow ? "" : "none";

            if (shouldShow) {
                visibleCount++;
            }
        });

        if (oltResultCount) {
            oltResultCount.textContent = `Showing ${visibleCount} OLT(s)`;
        }
    }

    if (oltSearch) {
        oltSearch.addEventListener("input", filterOlts);
    }

    if (oltStatusFilter) {
        oltStatusFilter.addEventListener("change", () => {
            currentOltFilter = oltStatusFilter.value || "all";

            oltSummaryCards.forEach((card) => {
                card.classList.toggle(
                    "active",
                    card.dataset.filterType === currentOltFilter,
                );
            });

            filterOlts();
        });
    }

    oltSummaryCards.forEach((card) => {
        card.addEventListener("click", () => {
            currentOltFilter = card.dataset.filterType || "all";

            oltSummaryCards.forEach((item) => {
                item.classList.remove("active");
            });

            card.classList.add("active");

            if (oltStatusFilter) {
                oltStatusFilter.value = currentOltFilter;
            }

            filterOlts();
        });
    });

    filterOlts();

    /* =========================================================
       DELETE OLT — MASTER DELETE MODAL
       ========================================================= */

    const deleteOltModal = document.getElementById("deleteOltModal");
    const deleteOltForm = document.getElementById("deleteOltForm");
    const deleteOltTarget = deleteOltModal?.querySelector(
        ".netasset-delete-modal__target",
    );

    const deleteOltButtons = oltPage.querySelectorAll('[data-action="delete"]');

    function openDeleteOlt(button) {
        if (!deleteOltModal || !deleteOltForm) {
            return;
        }

        const deleteUrl = button.dataset.deleteUrl;

        if (!deleteUrl) {
            return;
        }

        const row = button.closest(".olt-row");

        const assetCode =
            button.dataset.oltCode ||
            row?.querySelector(".asset-cell strong")?.textContent.trim() ||
            "this OLT";

        const assetName =
            button.dataset.oltName ||
            row?.querySelector(".asset-cell span")?.textContent.trim() ||
            "";

        deleteOltForm.action = deleteUrl;

        if (deleteOltTarget) {
            deleteOltTarget.textContent = assetName
                ? `${assetCode} — ${assetName}`
                : assetCode;
        }

        openModal(deleteOltModal);
    }

    deleteOltButtons.forEach((button) => {
        button.addEventListener("click", () => {
            openDeleteOlt(button);
        });
    });
});
