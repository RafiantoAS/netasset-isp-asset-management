document.addEventListener("DOMContentLoaded", () => {
    const oltPage = document.querySelector(".olts-page");

    if (!oltPage) {
        return;
    }

    /*
    |--------------------------------------------------------------------------
    | ADD OLT MODAL
    |--------------------------------------------------------------------------
    */

    const addOltModal = document.getElementById("addOltModal");
    const openAddOltModal = document.getElementById("openAddOltModal");
    const closeAddOltModal = document.getElementById("closeAddOltModal");
    const cancelAddOlt = document.getElementById("cancelAddOlt");

    /*
    |--------------------------------------------------------------------------
    | OPEN ADD OLT MODAL
    |--------------------------------------------------------------------------
    */

    if (openAddOltModal && addOltModal) {
        openAddOltModal.addEventListener("click", () => {
            addOltModal.showModal();
        });
    }

    /*
    |--------------------------------------------------------------------------
    | CLOSE ADD OLT MODAL
    |--------------------------------------------------------------------------
    */

    if (closeAddOltModal && addOltModal) {
        closeAddOltModal.addEventListener("click", () => {
            addOltModal.close();
        });
    }

    /*
    |--------------------------------------------------------------------------
    | CANCEL ADD OLT
    |--------------------------------------------------------------------------
    */

    if (cancelAddOlt && addOltModal) {
        cancelAddOlt.addEventListener("click", () => {
            addOltModal.close();
        });
    }

    /*
    |--------------------------------------------------------------------------
    | ADD OLT BACKDROP
    |--------------------------------------------------------------------------
    */

    if (addOltModal) {
        addOltModal.addEventListener("click", (event) => {
            const rect = addOltModal.getBoundingClientRect();

            const clickedInside =
                event.clientX >= rect.left &&
                event.clientX <= rect.right &&
                event.clientY >= rect.top &&
                event.clientY <= rect.bottom;

            if (!clickedInside) {
                addOltModal.close();
            }
        });
    }

    /*
    |--------------------------------------------------------------------------
    | VIEW OLT MODAL
    |--------------------------------------------------------------------------
    */

    const viewOltModal = document.getElementById("viewOltModal");
    const closeViewOltModal = document.getElementById("closeViewOltModal");

    const cancelViewOlt = document.getElementById("cancelViewOlt");

    const viewOltContent = document.getElementById("viewOltContent");

    /*
    |--------------------------------------------------------------------------
    | VIEW OLT BUTTONS
    |--------------------------------------------------------------------------
    */

    const viewButtons = oltPage.querySelectorAll('[data-action="view"]');

    /*
    |--------------------------------------------------------------------------
    | FORMAT VALUE
    |--------------------------------------------------------------------------
    */

    function valueOrDash(value) {
        if (value === null || value === undefined || value === "") {
            return "-";
        }

        return value;
    }

    /*
    |--------------------------------------------------------------------------
    | ESCAPE HTML
    |--------------------------------------------------------------------------
    */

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

    /*
    |--------------------------------------------------------------------------
    | STATUS BADGE
    |--------------------------------------------------------------------------
    */

    function statusBadge(status) {
        const value = valueOrDash(status);

        if (value === "-") {
            return "-";
        }

        const className = String(status).toLowerCase();

        return `
            <span class="status-badge status-${escapeHtml(className)}">
                ${escapeHtml(String(status).charAt(0).toUpperCase() + String(status).slice(1))}
            </span>
        `;
    }

    /*
    |--------------------------------------------------------------------------
    | OPERATIONAL BADGE
    |--------------------------------------------------------------------------
    */

    function operationalBadge(status) {
        const value = valueOrDash(status);

        if (value === "-") {
            return "-";
        }

        const className = String(status).toLowerCase();

        return `
            <span class="status-badge operational-${escapeHtml(className)}">
                ${escapeHtml(String(status).charAt(0).toUpperCase() + String(status).slice(1))}
            </span>
        `;
    }

    /*
    |--------------------------------------------------------------------------
    | RENDER VIEW
    |--------------------------------------------------------------------------
    */

    function renderOltView(olt) {
        const asset = olt.asset || {};

        const location = asset.location?.name || "-";

        const provider = asset.provider?.name || "-";

        viewOltContent.innerHTML = `

            <!-- CORE ASSET -->

            <div class="view-section">

                <div class="view-section-title">
                    Core Asset
                </div>

                <div class="view-grid">

                    <div class="view-field">

                        <div class="view-field-label">
                            Asset Code
                        </div>

                        <div class="view-field-value mono">
                            ${escapeHtml(valueOrDash(asset.asset_code))}
                        </div>

                    </div>


                    <div class="view-field">

                        <div class="view-field-label">
                            Asset Name
                        </div>

                        <div class="view-field-value">
                            ${escapeHtml(valueOrDash(asset.name))}
                        </div>

                    </div>


                    <div class="view-field">

                        <div class="view-field-label">
                            Serial Number
                        </div>

                        <div class="view-field-value mono">
                            ${escapeHtml(valueOrDash(asset.serial_number))}
                        </div>

                    </div>


                    <div class="view-field">

                        <div class="view-field-label">
                            Lifecycle Status
                        </div>

                        <div class="view-field-value">
                            ${statusBadge(asset.status)}
                        </div>

                    </div>


                    <div class="view-field">

                        <div class="view-field-label">
                            Location
                        </div>

                        <div class="view-field-value">
                            ${escapeHtml(location)}
                        </div>

                    </div>


                    <div class="view-field">

                        <div class="view-field-label">
                            Provider
                        </div>

                        <div class="view-field-value">
                            ${escapeHtml(provider)}
                        </div>

                    </div>


                    <div class="view-field full-width">

                        <div class="view-field-label">
                            Description
                        </div>

                        <div class="view-field-value">
                            ${escapeHtml(valueOrDash(asset.description))}
                        </div>

                    </div>

                </div>

            </div>


            <!-- OLT INFORMATION -->

            <div class="view-section">

                <div class="view-section-title">
                    OLT Information
                </div>

                <div class="view-grid">

                    <div class="view-field">

                        <div class="view-field-label">
                            Hostname
                        </div>

                        <div class="view-field-value mono">
                            ${escapeHtml(valueOrDash(olt.hostname))}
                        </div>

                    </div>


                    <div class="view-field">

                        <div class="view-field-label">
                            Vendor
                        </div>

                        <div class="view-field-value">
                            ${escapeHtml(valueOrDash(olt.vendor))}
                        </div>

                    </div>


                    <div class="view-field">

                        <div class="view-field-label">
                            Model
                        </div>

                        <div class="view-field-value">
                            ${escapeHtml(valueOrDash(olt.model))}
                        </div>

                    </div>


                    <div class="view-field">

                        <div class="view-field-label">
                            Part Number
                        </div>

                        <div class="view-field-value mono">
                            ${escapeHtml(valueOrDash(olt.part_number))}
                        </div>

                    </div>


                    <div class="view-field">

                        <div class="view-field-label">
                            Management IP
                        </div>

                        <div class="view-field-value mono">
                            ${escapeHtml(valueOrDash(olt.management_ip))}
                        </div>

                    </div>


                    <div class="view-field">

                        <div class="view-field-label">
                            MAC Address
                        </div>

                        <div class="view-field-value mono">
                            ${escapeHtml(valueOrDash(olt.mac_address))}
                        </div>

                    </div>


                    <div class="view-field">

                        <div class="view-field-label">
                            OLT Type
                        </div>

                        <div class="view-field-value">
                            ${escapeHtml(valueOrDash(olt.olt_type))}
                        </div>

                    </div>


                    <div class="view-field">

                        <div class="view-field-label">
                            PON Type
                        </div>

                        <div class="view-field-value">
                            ${escapeHtml(valueOrDash(olt.pon_type))}
                        </div>

                    </div>


                    <div class="view-field">

                        <div class="view-field-label">
                            PON Port Count
                        </div>

                        <div class="view-field-value">
                            ${escapeHtml(valueOrDash(olt.pon_port_count))}
                        </div>

                    </div>


                    <div class="view-field">

                        <div class="view-field-label">
                            Uplink Port Count
                        </div>

                        <div class="view-field-value">
                            ${escapeHtml(valueOrDash(olt.uplink_port_count))}
                        </div>

                    </div>


                    <div class="view-field">

                        <div class="view-field-label">
                            Software Version
                        </div>

                        <div class="view-field-value">
                            ${escapeHtml(valueOrDash(olt.software_version))}
                        </div>

                    </div>


                    <div class="view-field">

                        <div class="view-field-label">
                            Firmware Version
                        </div>

                        <div class="view-field-value">
                            ${escapeHtml(valueOrDash(olt.firmware_version))}
                        </div>

                    </div>

                </div>

            </div>


            <!-- PHYSICAL LOCATION -->

            <div class="view-section">

                <div class="view-section-title">
                    Physical Location
                </div>

                <div class="view-grid">

                    <div class="view-field">

                        <div class="view-field-label">
                            Rack
                        </div>

                        <div class="view-field-value">
                            ${escapeHtml(valueOrDash(olt.rack))}
                        </div>

                    </div>


                    <div class="view-field">

                        <div class="view-field-label">
                            Rack U
                        </div>

                        <div class="view-field-value">
                            ${escapeHtml(valueOrDash(olt.rack_u))}
                        </div>

                    </div>


                    <div class="view-field">

                        <div class="view-field-label">
                            Operational Status
                        </div>

                        <div class="view-field-value">
                            ${operationalBadge(olt.operational_status)}
                        </div>

                    </div>

                </div>

            </div>


            <!-- NOTES -->

            <div class="view-section">

                <div class="view-section-title">
                    Notes
                </div>

                <div class="view-grid">

                    <div class="view-field full-width">

                        <div class="view-field-value">
                            ${escapeHtml(valueOrDash(olt.notes))}
                        </div>

                    </div>

                </div>

            </div>
        `;
    }

    /*
    |--------------------------------------------------------------------------
    | OPEN VIEW OLT
    |--------------------------------------------------------------------------
    */

    async function openViewOlt(oltId) {
        if (!viewOltModal || !viewOltContent) {
            return;
        }

        viewOltContent.innerHTML = `
            <div class="view-loading">
                Loading OLT information...
            </div>
        `;

        viewOltModal.showModal();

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

            renderOltView(olt);
        } catch (error) {
            console.error("Failed to load OLT:", error);

            viewOltContent.innerHTML = `
                <div class="view-loading">
                    Failed to load OLT information.
                </div>
            `;
        }
    }

    /*
    |--------------------------------------------------------------------------
    | VIEW BUTTON CLICK
    |--------------------------------------------------------------------------
    */

    viewButtons.forEach((button) => {
        button.addEventListener("click", () => {
            const oltId = button.dataset.oltId;

            if (!oltId) {
                return;
            }

            openViewOlt(oltId);
        });
    });

    /*
    |--------------------------------------------------------------------------
    | CLOSE VIEW OLT
    |--------------------------------------------------------------------------
    */

    if (closeViewOltModal && viewOltModal) {
        closeViewOltModal.addEventListener("click", () => {
            viewOltModal.close();
        });
    }

    /*
    |--------------------------------------------------------------------------
    | CANCEL / CLOSE VIEW OLT
    |--------------------------------------------------------------------------
    */

    if (cancelViewOlt && viewOltModal) {
        cancelViewOlt.addEventListener("click", () => {
            viewOltModal.close();
        });
    }

    /*
|--------------------------------------------------------------------------
| EDIT OLT MODAL
|--------------------------------------------------------------------------
*/

    const editOltModal = document.getElementById("editOltModal");

    const editOltForm = document.getElementById("editOltForm");

    const closeEditOltModal = document.getElementById("closeEditOltModal");

    const cancelEditOlt = document.getElementById("cancelEditOlt");

    /*
    |--------------------------------------------------------------------------
    | VIEW OLT BACKDROP
    |--------------------------------------------------------------------------
    */

    if (viewOltModal) {
        viewOltModal.addEventListener("click", (event) => {
            const rect = viewOltModal.getBoundingClientRect();

            const clickedInside =
                event.clientX >= rect.left &&
                event.clientX <= rect.right &&
                event.clientY >= rect.top &&
                event.clientY <= rect.bottom;

            if (!clickedInside) {
                viewOltModal.close();
            }
        });
    }

    /*
|--------------------------------------------------------------------------
| EDIT BUTTONS
|--------------------------------------------------------------------------
*/

    const editButtons = oltPage.querySelectorAll('[data-action="edit"]');

    /*
|--------------------------------------------------------------------------
| SET EDIT FIELD
|--------------------------------------------------------------------------
*/

    function setEditValue(id, value) {
        const element = document.getElementById(id);

        if (!element) {
            return;
        }

        element.value = value ?? "";
    }

    /*
|--------------------------------------------------------------------------
| OPEN EDIT OLT
|--------------------------------------------------------------------------
*/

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

            /*
        |--------------------------------------------------------------------------
        | CORE ASSET
        |--------------------------------------------------------------------------
        */

            setEditValue("edit_asset_code", asset.asset_code);

            setEditValue("edit_asset_name", asset.name);

            setEditValue("edit_serial_number", asset.serial_number);

            setEditValue("edit_status", asset.status);

            setEditValue("edit_location_id", asset.location_id);

            setEditValue("edit_provider_id", asset.provider_id);

            setEditValue("edit_description", asset.description);

            /*
        |--------------------------------------------------------------------------
        | OLT INFORMATION
        |--------------------------------------------------------------------------
        */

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

            /*
        |--------------------------------------------------------------------------
        | PHYSICAL LOCATION
        |--------------------------------------------------------------------------
        */

            setEditValue("edit_rack", olt.rack);

            setEditValue("edit_rack_u", olt.rack_u);

            setEditValue("edit_operational_status", olt.operational_status);

            setEditValue("edit_notes", olt.notes);

            /*
        |--------------------------------------------------------------------------
        | FORM ACTION
        |--------------------------------------------------------------------------
        */

            editOltForm.action = `/olts/${oltId}`;

            /*
        |--------------------------------------------------------------------------
        | OPEN MODAL
        |--------------------------------------------------------------------------
        */

            editOltModal.showModal();
        } catch (error) {
            console.error("Failed to load OLT for editing:", error);

            alert("Failed to load OLT information.");
        }
    }

    /*
|--------------------------------------------------------------------------
| EDIT BUTTON CLICK
|--------------------------------------------------------------------------
*/

    editButtons.forEach((button) => {
        button.addEventListener("click", () => {
            const oltId = button.dataset.oltId;

            if (!oltId) {
                return;
            }

            openEditOlt(oltId);
        });
    });

    /*
|--------------------------------------------------------------------------
| CLOSE EDIT MODAL
|--------------------------------------------------------------------------
*/

    if (closeEditOltModal && editOltModal) {
        closeEditOltModal.addEventListener("click", () => {
            editOltModal.close();
        });
    }

    /*
|--------------------------------------------------------------------------
| CANCEL EDIT
|--------------------------------------------------------------------------
*/

    if (cancelEditOlt && editOltModal) {
        cancelEditOlt.addEventListener("click", () => {
            editOltModal.close();
        });
    }

    /*
|--------------------------------------------------------------------------
| EDIT MODAL BACKDROP
|--------------------------------------------------------------------------
*/
    if (editOltModal) {
        editOltModal.addEventListener("click", (event) => {
            const rect = editOltModal.getBoundingClientRect();

            const clickedInside =
                event.clientX >= rect.left &&
                event.clientX <= rect.right &&
                event.clientY >= rect.top &&
                event.clientY <= rect.bottom;

            if (!clickedInside) {
                editOltModal.close();
            }
        });
    }
    /*
|--------------------------------------------------------------------------
| OLT SEARCH & FILTER
|--------------------------------------------------------------------------
*/

    const oltSearch = document.getElementById("oltSearch");
    const oltStatusFilter = document.getElementById("oltStatusFilter");

    const oltRows = Array.from(oltPage.querySelectorAll(".olt-row"));

    const oltResultCount = document.getElementById("oltResultCount");

    const oltSummaryCards = oltPage.querySelectorAll(".olts-stat");

    let currentOltFilter = "all";

    /*
|--------------------------------------------------------------------------
| FILTER OLT
|--------------------------------------------------------------------------
*/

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

    /*
|--------------------------------------------------------------------------
| SEARCH
|--------------------------------------------------------------------------
*/

    if (oltSearch) {
        oltSearch.addEventListener("input", filterOlts);
    }

    /*
|--------------------------------------------------------------------------
| LIFECYCLE FILTER
|--------------------------------------------------------------------------
*/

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

    /*
|--------------------------------------------------------------------------
| SUMMARY CARDS
|--------------------------------------------------------------------------
*/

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

    /*
|--------------------------------------------------------------------------
| INITIAL FILTER
|--------------------------------------------------------------------------
*/

    filterOlts();

    /*
|--------------------------------------------------------------------------
| DELETE OLT MODAL
|--------------------------------------------------------------------------
*/

    const deleteOltModal = document.getElementById("deleteOltModal");

    const closeDeleteOltModal = document.getElementById("closeDeleteOltModal");

    const cancelDeleteOlt = document.getElementById("cancelDeleteOlt");

    const confirmDeleteOlt = document.getElementById("confirmDeleteOlt");

    const deleteOltTitle = document.getElementById("deleteOltTitle");

    let pendingDeleteUrl = null;

    /*
|--------------------------------------------------------------------------
| OPEN DELETE MODAL
|--------------------------------------------------------------------------
*/

    function openDeleteOltModal(button) {
        if (!deleteOltModal) {
            return;
        }

        const deleteUrl = button.dataset.deleteUrl;

        const row = button.closest(".olt-row");

        const assetCode =
            row?.querySelector(".asset-cell strong")?.textContent.trim() ||
            "this OLT";

        pendingDeleteUrl = deleteUrl;

        if (deleteOltTitle) {
            deleteOltTitle.textContent = `Delete ${assetCode}?`;
        }

        deleteOltModal.showModal();
    }

    /*
|--------------------------------------------------------------------------
| CLOSE DELETE MODAL
|--------------------------------------------------------------------------
*/

    function closeDeleteOlt() {
        if (!deleteOltModal) {
            return;
        }

        deleteOltModal.close();

        pendingDeleteUrl = null;
    }

    /*
|--------------------------------------------------------------------------
| DELETE BUTTONS
|--------------------------------------------------------------------------
*/

    const deleteOltButtons = oltPage.querySelectorAll('[data-action="delete"]');

    deleteOltButtons.forEach((button) => {
        button.addEventListener("click", () => {
            openDeleteOltModal(button);
        });
    });

    /*
|--------------------------------------------------------------------------
| CLOSE BUTTON
|--------------------------------------------------------------------------
*/

    if (closeDeleteOltModal) {
        closeDeleteOltModal.addEventListener("click", closeDeleteOlt);
    }

    /*
|--------------------------------------------------------------------------
| CANCEL BUTTON
|--------------------------------------------------------------------------
*/

    if (cancelDeleteOlt) {
        cancelDeleteOlt.addEventListener("click", closeDeleteOlt);
    }

    /*
|--------------------------------------------------------------------------
| DELETE CONFIRMATION
|--------------------------------------------------------------------------
*/

    if (confirmDeleteOlt) {
        confirmDeleteOlt.addEventListener("click", async () => {
            if (!pendingDeleteUrl) {
                return;
            }

            try {
                const token = document.querySelector(
                    'input[name="_token"]',
                )?.value;

                const response = await fetch(pendingDeleteUrl, {
                    method: "POST",

                    headers: {
                        "Content-Type": "application/x-www-form-urlencoded",

                        Accept: "application/json",

                        "X-Requested-With": "XMLHttpRequest",
                    },

                    body: new URLSearchParams({
                        _token: token || "",
                        _method: "DELETE",
                    }),
                });

                if (!response.ok) {
                    throw new Error(`HTTP ${response.status}`);
                }

                deleteOltModal.close();

                pendingDeleteUrl = null;

                window.location.reload();
            } catch (error) {
                console.error("Failed to delete OLT:", error);

                alert("Failed to delete OLT. Please try again.");
            }
        });
    }

    /*
|--------------------------------------------------------------------------
| DELETE MODAL BACKDROP
|--------------------------------------------------------------------------
*/

    if (deleteOltModal) {
        deleteOltModal.addEventListener("click", (event) => {
            const rect = deleteOltModal.getBoundingClientRect();

            const clickedInside =
                event.clientX >= rect.left &&
                event.clientX <= rect.right &&
                event.clientY >= rect.top &&
                event.clientY <= rect.bottom;

            if (!clickedInside) {
                closeDeleteOlt();
            }
        });
    }
});
