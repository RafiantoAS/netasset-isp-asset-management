const page = document.querySelector(".equipments-page");

if (!page) {
    console.warn("NETASSET Equipment: .equipments-page tidak ditemukan.");
} else {
    // =========================================================================
    // ELEMENTS
    // =========================================================================

    const addModal = document.getElementById("addEquipmentModal");
    const viewModal = document.getElementById("viewEquipmentModal");
    const editModal = document.getElementById("editEquipmentModal");
    const deleteModal = document.getElementById("deleteEquipmentModal");

    const addButton = document.getElementById("openAddEquipmentModal");

    const addForm = document.getElementById("addEquipmentForm");
    const addFormMethod = document.getElementById("addEquipmentFormMethod");

    const editForm = document.getElementById("editEquipmentForm");
    const editFormMethod = document.getElementById("editEquipmentFormMethod");

    const deleteForm = document.getElementById("deleteEquipmentForm");
    const deleteTarget = deleteModal?.querySelector(
        ".netasset-delete-modal__target",
    );

    const viewContent = viewModal?.querySelector(
        ".netasset-view-modal__detail-grid",
    );

    const searchInput = document.getElementById("equipmentSearch");
    const statusFilter = document.getElementById("equipmentStatusFilter");

    const resultCount = document.getElementById("equipmentResultCount");
    const footerCount = document.getElementById("equipmentFooterCount");

    const rows = Array.from(page.querySelectorAll(".equipment-row"));

    const statusCards = Array.from(
        page.querySelectorAll(".equipment-stat-card"),
    );

    // =========================================================================
    // MODAL HELPERS
    // =========================================================================

    function openModal(modal) {
        if (!modal) {
            return;
        }

        if (!modal.open) {
            modal.showModal();
        }
    }

    function closeModal(modal) {
        if (!modal) {
            return;
        }

        if (modal.open) {
            modal.close();
        }
    }

    // =========================================================================
    // GENERAL HELPERS
    // =========================================================================

    function setValue(id, value) {
        const element = document.getElementById(id);

        if (!element) {
            return;
        }

        element.value = value === null || value === undefined ? "" : value;
    }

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

    function getAsset(equipment) {
        return equipment?.asset || {};
    }

    function getLocation(asset) {
        return asset?.location || {};
    }

    function getProvider(asset) {
        return asset?.provider || {};
    }

    function capitalize(value) {
        if (!value) {
            return "—";
        }

        const stringValue = String(value);

        return stringValue.charAt(0).toUpperCase() + stringValue.slice(1);
    }

    // ---------------------------------------------------------------------
    // ADD EQUIPMENT
    // ---------------------------------------------------------------------

    if (addButton && addModal) {
        addButton.addEventListener("click", () => {
            if (addForm) {
                addForm.reset();

                addForm.method = "POST";
                addForm.action = "/equipments";
            }

            if (addFormMethod) {
                addFormMethod.value = "POST";
            }

            openModal(addModal);
        });
    }

    // =========================================================================
    // VIEW EQUIPMENT
    // =========================================================================

    function renderViewItem(label, value, technical = false) {
        const technicalClass = technical ? " technical-value" : "";

        return `
            <div class="equipment-view-item">
                <span>${escapeHtml(label)}</span>

                <strong class="${technicalClass}">
                    ${escapeHtml(valueOrDash(value))}
                </strong>
            </div>
        `;
    }

    function renderLifecycleStatus(status) {
        const normalized = String(status ?? "")
            .trim()
            .toLowerCase();

        const labels = {
            active: "Active",
            maintenance: "Maintenance",
            retired: "Retired",
        };

        const className = Object.prototype.hasOwnProperty.call(
            labels,
            normalized,
        )
            ? normalized
            : "unknown";

        const label = labels[normalized] || "—";

        return `
        <div class="equipment-view-item">
            <span>Lifecycle Status</span>

            <strong class="equipment-view-lifecycle equipment-view-lifecycle--${className}">
                ${escapeHtml(label)}
            </strong>
        </div>
    `;
    }

    function renderViewText(label, value) {
        return `
            <div class="equipment-view-text-item">
                <span>${escapeHtml(label)}</span>

                <p>
                    ${escapeHtml(valueOrDash(value))}
                </p>
            </div>
        `;
    }

    function renderOperationalStatus(status) {
        const normalized = String(status ?? "")
            .trim()
            .toLowerCase();

        const allowedStatuses = ["up", "down", "maintenance"];

        const className = allowedStatuses.includes(normalized)
            ? normalized
            : "unknown";

        const label = className === "unknown" ? "—" : normalized.toUpperCase();

        return `
        <strong class="equipment-view-operational equipment-view-operational--${className}">
            ${escapeHtml(label)}
        </strong>
    `;
    }

    function renderViewSection(title, items) {
        return `
            <section class="equipment-view-section">

                <div class="equipment-view-section-title">
                    ${escapeHtml(title)}
                </div>

                <div class="equipment-view-grid">
                    ${items.join("")}
                </div>

            </section>
        `;
    }

    function renderEquipmentView(equipment) {
        const asset = getAsset(equipment);

        const location = getLocation(asset);
        const provider = getProvider(asset);

        return (
            renderViewSection("CORE ASSET", [
                renderViewItem("Asset Code", asset.asset_code, true),

                renderViewItem("Asset Name", asset.name),

                renderViewItem("Serial Number", asset.serial_number, true),

                renderLifecycleStatus(asset.status),

                renderViewItem("Location", location.name),

                renderViewItem("Provider", provider.name),
            ]) +
            renderViewSection("EQUIPMENT INFORMATION", [
                renderViewItem("Hostname", equipment.hostname),

                renderViewItem("Vendor", equipment.vendor),

                renderViewItem("Model", equipment.model),

                renderViewItem("Part Number", equipment.part_number),

                renderViewItem("Equipment Type", equipment.equipment_type),
            ]) +
            renderViewSection("NETWORK", [
                renderViewItem("Management IP", equipment.management_ip, true),

                renderViewItem("MAC Address", equipment.mac_address, true),

                `
                    <div class="equipment-view-item">
                        <span>Operational Status</span>
                        ${renderOperationalStatus(equipment.operational_status)}
                    </div>
                `,
            ]) +
            renderViewSection("PHYSICAL LOCATION", [
                renderViewItem("Rack", equipment.rack),

                renderViewItem("Rack U", equipment.rack_u),
            ]) +
            `
                <section class="equipment-view-section">

                    <div class="equipment-view-section-title">
                        ADDITIONAL INFORMATION
                    </div>

                    <div class="equipment-view-text">
                        ${renderViewText("Description", asset.description)}

                        ${renderViewText("Notes", equipment.notes)}
                    </div>

                </section>
            `
        );
    }

    async function viewEquipment(equipmentId) {
        if (!viewModal || !viewContent) {
            console.error(
                "Equipment View: modal or content element not found.",
            );

            return;
        }

        try {
            /*
             * IMPORTANT:
             * Fetch first.
             * Render first.
             * Open modal after data is ready.
             *
             * This prevents blank white modal.
             */

            const response = await fetch(`/equipments/${equipmentId}`, {
                method: "GET",

                headers: {
                    Accept: "application/json",

                    "X-Requested-With": "XMLHttpRequest",
                },
            });

            if (!response.ok) {
                throw new Error(`HTTP ${response.status}`);
            }

            const equipment = await response.json();

            viewContent.innerHTML = renderEquipmentView(equipment);

            openModal(viewModal);
        } catch (error) {
            console.error("Equipment View Error:", error);

            viewContent.innerHTML = `
                <div class="equipment-view-error">
                    Unable to load equipment information.
                </div>
            `;

            openModal(viewModal);
        }
    }

    page.querySelectorAll(".action-view").forEach((button) => {
        button.addEventListener("click", () => {
            const equipmentId = button.dataset.equipmentId;

            if (!equipmentId) {
                return;
            }

            viewEquipment(equipmentId);
        });
    });

    // =========================================================================
    // EDIT EQUIPMENT
    // =========================================================================

    async function editEquipment(equipmentId) {
        if (!editModal || !editForm) {
            return;
        }

        // IMPORTANT:
        // Laravel update harus dikirim sebagai POST + hidden _method=PUT
        editForm.method = "POST";
        editForm.action = `/equipments/${equipmentId}`;

        if (editFormMethod) {
            editFormMethod.value = "PUT";
        }

        try {
            const response = await fetch(`/equipments/${equipmentId}/edit`, {
                method: "GET",
                headers: {
                    Accept: "application/json",
                    "X-Requested-With": "XMLHttpRequest",
                },
            });

            if (!response.ok) {
                throw new Error(`HTTP ${response.status}`);
            }

            const equipment = await response.json();
            const asset = getAsset(equipment);

            // =====================================================
            // CORE ASSET
            // =====================================================

            setValue("edit_asset_code", asset.asset_code);
            setValue("edit_asset_name", asset.name);
            setValue("edit_serial_number", asset.serial_number);
            setValue("edit_status", asset.status);
            setValue("edit_location_id", asset.location_id);
            setValue("edit_provider_id", asset.provider_id);
            setValue("edit_description", asset.description);

            // =====================================================
            // EQUIPMENT INFORMATION
            // =====================================================

            setValue("edit_hostname", equipment.hostname);
            setValue("edit_vendor", equipment.vendor);
            setValue("edit_model", equipment.model);
            setValue("edit_part_number", equipment.part_number);
            setValue("edit_equipment_type", equipment.equipment_type);

            // =====================================================
            // NETWORK
            // =====================================================

            setValue("edit_management_ip", equipment.management_ip);
            setValue("edit_mac_address", equipment.mac_address);

            // =====================================================
            // PHYSICAL LOCATION
            // =====================================================

            setValue("edit_rack", equipment.rack);
            setValue("edit_rack_u", equipment.rack_u);
            setValue("edit_operational_status", equipment.operational_status);

            // =====================================================
            // NOTES
            // =====================================================

            setValue("edit_notes", equipment.notes);

            // Make absolutely sure the form is still configured
            // correctly before opening the modal.
            editForm.method = "POST";
            editForm.action = `/equipments/${equipmentId}`;

            if (editFormMethod) {
                editFormMethod.value = "PUT";
            }

            openModal(editModal);
        } catch (error) {
            console.error("Equipment Edit Error:", error);
            alert("Unable to load equipment information.");
        }
    }

    page.querySelectorAll(".action-edit").forEach((button) => {
        button.addEventListener("click", () => {
            const equipmentId = button.dataset.equipmentId;

            if (!equipmentId) {
                console.error("Equipment Edit: equipment ID tidak ditemukan.");
                return;
            }

            editEquipment(equipmentId);
        });
    });

    // =========================================================================
    // DELETE EQUIPMENT
    // =========================================================================

    // =========================================================================
    // DELETE EQUIPMENT
    // =========================================================================

    page.querySelectorAll(".action-delete").forEach((button) => {
        button.addEventListener("click", (event) => {
            // =====================================================
            // IMPORTANT:
            // Prevent the original row form from submitting
            // immediately.
            // =====================================================
            event.preventDefault();
            event.stopPropagation();

            if (!deleteModal || !deleteForm) {
                return;
            }

            // =====================================================
            // Get the original delete form from this row
            // =====================================================
            const sourceForm = button.closest(".delete-equipment-form");

            if (!sourceForm) {
                return;
            }

            // =====================================================
            // Get the real DELETE URL from the row form
            // =====================================================
            const deleteUrl = sourceForm.action;

            // =====================================================
            // Get equipment name
            // =====================================================
            const equipmentName =
                sourceForm.dataset.equipmentName || "this equipment";

            // =====================================================
            // Get equipment code from current row
            // =====================================================
            const row = button.closest(".equipment-row");

            const assetElement = row?.querySelector(".asset-main");

            const equipmentCode = assetElement?.textContent?.trim() || "";

            // =====================================================
            // Configure confirmation form
            // =====================================================
            deleteForm.action = deleteUrl;

            deleteForm.method = "POST";

            // =====================================================
            // Configure target text
            // =====================================================
            if (deleteTarget) {
                deleteTarget.textContent = equipmentCode
                    ? `${equipmentCode} — ${equipmentName}`
                    : equipmentName;
            }

            // =====================================================
            // Open confirmation modal ONLY
            // =====================================================
            openModal(deleteModal);
        });
    });

    // =========================================================================
    // SEARCH + STATUS FILTER
    // =========================================================================

    function filterEquipments() {
        const searchValue = (searchInput?.value || "").trim().toLowerCase();

        const selectedStatus = (statusFilter?.value || "all")
            .trim()
            .toLowerCase();

        let visibleCount = 0;

        rows.forEach((row) => {
            const searchText = (row.dataset.search || "").toLowerCase();

            const rowStatus = (row.dataset.status || "").toLowerCase();

            const matchesSearch =
                searchValue === "" || searchText.includes(searchValue);

            const matchesStatus =
                selectedStatus === "all" || rowStatus === selectedStatus;

            const visible = matchesSearch && matchesStatus;

            row.style.display = visible ? "" : "none";

            if (visible) {
                visibleCount++;
            }
        });

        const resultText = `Showing ${visibleCount} equipment(s)`;

        if (resultCount) {
            resultCount.textContent = resultText;
        }

        if (footerCount) {
            footerCount.textContent = resultText;
        }
    }

    if (searchInput) {
        searchInput.addEventListener("input", filterEquipments);
    }

    if (statusFilter) {
        statusFilter.addEventListener("change", () => {
            statusCards.forEach((card) => {
                card.classList.remove("active-card");
            });

            const selectedCard = page.querySelector(
                `.equipment-stat-card[data-status-filter="${statusFilter.value}"]`,
            );

            selectedCard?.classList.add("active-card");

            filterEquipments();
        });
    }

    // =========================================================================
    // STATUS CARDS
    // =========================================================================

    statusCards.forEach((card) => {
        card.addEventListener("click", () => {
            const status = card.dataset.statusFilter;

            if (!status) {
                return;
            }

            if (statusFilter) {
                statusFilter.value = status;
            }

            if (searchInput) {
                searchInput.value = "";
            }

            statusCards.forEach((item) => {
                item.classList.remove("active-card");
            });

            card.classList.add("active-card");

            filterEquipments();
        });

        /*
         * Accessibility:
         * allow Enter / Space on stat cards.
         */

        card.addEventListener("keydown", (event) => {
            if (event.key !== "Enter" && event.key !== " ") {
                return;
            }

            event.preventDefault();

            card.click();
        });
    });

    // =========================================================================
    // INITIAL FILTER
    // =========================================================================

    // Global modal-template.js handles close buttons and backdrop behavior.
    filterEquipments();
}
