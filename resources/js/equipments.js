document.addEventListener("DOMContentLoaded", () => {
    const page = document.querySelector(".equipments-page");

    if (!page) {
        return;
    }

    /*
    |--------------------------------------------------------------------------
    | ELEMENTS
    |--------------------------------------------------------------------------
    */

    const addModal = document.getElementById("addEquipmentModal");
    const viewModal = document.getElementById("viewEquipmentModal");
    const editModal = document.getElementById("editEquipmentModal");
    const deleteModal = document.getElementById("deleteEquipmentModal");

    const addButton = document.getElementById("openAddEquipmentModal");
    const closeAddButton = document.getElementById("closeAddEquipmentModal");
    const cancelAddButton = document.getElementById("cancelAddEquipment");

    const closeViewButton = document.getElementById("closeViewEquipmentModal");
    const closeViewBottomButton = document.getElementById(
        "closeViewEquipmentModalBottom",
    );

    const closeEditButton = document.getElementById("closeEditEquipmentModal");
    const cancelEditButton = document.getElementById("cancelEditEquipment");

    const closeDeleteButton = document.getElementById(
        "closeDeleteEquipmentModal",
    );

    const cancelDeleteButton = document.getElementById("cancelDeleteEquipment");

    const confirmDeleteButton = document.getElementById(
        "confirmDeleteEquipment",
    );

    const deleteEquipmentTitle = document.getElementById(
        "deleteEquipmentTitle",
    );

    const editForm = document.getElementById("editEquipmentForm");

    const searchInput = document.getElementById("equipmentSearch");

    const statusFilter = document.getElementById("equipmentStatusFilter");

    const resultCount = document.getElementById("equipmentResultCount");

    const footerCount = document.getElementById("equipmentFooterCount");

    const rows = Array.from(page.querySelectorAll(".equipment-row"));

    /*
    |--------------------------------------------------------------------------
    | HELPERS
    |--------------------------------------------------------------------------
    */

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
    }

    function closeModal(modal) {
        if (!modal) {
            return;
        }

        if (typeof modal.close === "function" && modal.open) {
            modal.close();
        } else {
            modal.removeAttribute("open");
        }
    }

    function setValue(id, value) {
        const element = document.getElementById(id);

        if (!element) {
            return;
        }

        element.value = value === null || value === undefined ? "" : value;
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
        return equipment && equipment.asset ? equipment.asset : {};
    }

    /*
    |--------------------------------------------------------------------------
    | ADD EQUIPMENT
    |--------------------------------------------------------------------------
    */

    if (addButton && addModal) {
        addButton.addEventListener("click", () => {
            openModal(addModal);
        });
    }

    if (closeAddButton && addModal) {
        closeAddButton.addEventListener("click", () => {
            closeModal(addModal);
        });
    }

    if (cancelAddButton && addModal) {
        cancelAddButton.addEventListener("click", () => {
            closeModal(addModal);
        });
    }

    /*
    |--------------------------------------------------------------------------
    | VIEW EQUIPMENT
    |--------------------------------------------------------------------------
    */

    const viewTitle = document.getElementById("viewEquipmentTitle");

    const viewSubtitle = document.getElementById("viewEquipmentSubtitle");

    const viewContent = document.getElementById("viewEquipmentContent");

    async function viewEquipment(equipmentId) {
        if (!viewModal || !viewContent) {
            return;
        }

        openModal(viewModal);

        if (viewTitle) {
            viewTitle.textContent = "Equipment Details";
        }

        if (viewSubtitle) {
            viewSubtitle.textContent = "Loading equipment information...";
        }

        viewContent.innerHTML = `
            <div class="equipment-view-loading">
                Loading equipment...
            </div>
        `;

        try {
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

            const asset = getAsset(equipment);

            if (viewTitle) {
                viewTitle.textContent = asset.name || "Equipment Details";
            }

            if (viewSubtitle) {
                viewSubtitle.textContent = asset.asset_code
                    ? `Asset ${asset.asset_code}`
                    : "Equipment asset information.";
            }

            viewContent.innerHTML = `
                <div class="equipment-view-grid">

                    <div class="equipment-view-section">

                        <div class="equipment-view-section-title">
                            CORE ASSET
                        </div>

                        <div class="equipment-view-item">
                            <span>Asset Code</span>
                            <strong>
                                ${escapeHtml(asset.asset_code)}
                            </strong>
                        </div>

                        <div class="equipment-view-item">
                            <span>Asset Name</span>
                            <strong>
                                ${escapeHtml(asset.name)}
                            </strong>
                        </div>

                        <div class="equipment-view-item">
                            <span>Serial Number</span>
                            <strong>
                                ${escapeHtml(asset.serial_number)}
                            </strong>
                        </div>

                        <div class="equipment-view-item">
                            <span>Lifecycle Status</span>
                            <strong>
                                ${escapeHtml(asset.status)}
                            </strong>
                        </div>

                        <div class="equipment-view-item">
                            <span>Location</span>
                            <strong>
                                ${escapeHtml(
                                    asset.location ? asset.location.name : "-",
                                )}
                            </strong>
                        </div>

                        <div class="equipment-view-item">
                            <span>Provider</span>
                            <strong>
                                ${escapeHtml(
                                    asset.provider ? asset.provider.name : "-",
                                )}
                            </strong>
                        </div>

                    </div>


                    <div class="equipment-view-section">

                        <div class="equipment-view-section-title">
                            EQUIPMENT INFORMATION
                        </div>

                        <div class="equipment-view-item">
                            <span>Hostname</span>
                            <strong>
                                ${escapeHtml(equipment.hostname)}
                            </strong>
                        </div>

                        <div class="equipment-view-item">
                            <span>Vendor</span>
                            <strong>
                                ${escapeHtml(equipment.vendor)}
                            </strong>
                        </div>

                        <div class="equipment-view-item">
                            <span>Model</span>
                            <strong>
                                ${escapeHtml(equipment.model)}
                            </strong>
                        </div>

                        <div class="equipment-view-item">
                            <span>Part Number</span>
                            <strong>
                                ${escapeHtml(equipment.part_number)}
                            </strong>
                        </div>

                        <div class="equipment-view-item">
                            <span>Equipment Type</span>
                            <strong>
                                ${escapeHtml(equipment.equipment_type)}
                            </strong>
                        </div>

                    </div>


                    <div class="equipment-view-section">

                        <div class="equipment-view-section-title">
                            NETWORK
                        </div>

                        <div class="equipment-view-item">
                            <span>Management IP</span>
                            <strong class="technical-value">
                                ${escapeHtml(equipment.management_ip)}
                            </strong>
                        </div>

                        <div class="equipment-view-item">
                            <span>MAC Address</span>
                            <strong class="technical-value">
                                ${escapeHtml(equipment.mac_address)}
                            </strong>
                        </div>

                        <div class="equipment-view-item">
                            <span>Operational Status</span>
                            <strong>
                                ${escapeHtml(equipment.operational_status)}
                            </strong>
                        </div>

                    </div>


                    <div class="equipment-view-section">

                        <div class="equipment-view-section-title">
                            PHYSICAL LOCATION
                        </div>

                        <div class="equipment-view-item">
                            <span>Rack</span>
                            <strong>
                                ${escapeHtml(equipment.rack)}
                            </strong>
                        </div>

                        <div class="equipment-view-item">
                            <span>Rack U</span>
                            <strong>
                                ${escapeHtml(equipment.rack_u)}
                            </strong>
                        </div>

                    </div>


                    <div class="equipment-view-section equipment-view-full">

                        <div class="equipment-view-section-title">
                            DESCRIPTION
                        </div>

                        <div class="equipment-view-description">
                            ${escapeHtml(asset.description) || "-"}
                        </div>

                    </div>


                    <div class="equipment-view-section equipment-view-full">

                        <div class="equipment-view-section-title">
                            NOTES
                        </div>

                        <div class="equipment-view-description">
                            ${escapeHtml(equipment.notes) || "-"}
                        </div>

                    </div>

                </div>
            `;
        } catch (error) {
            console.error("View Equipment Error:", error);

            viewContent.innerHTML = `
                <div class="equipment-view-error">
                    Unable to load equipment information.
                </div>
            `;

            if (viewSubtitle) {
                viewSubtitle.textContent =
                    "Unable to load equipment information.";
            }
        }
    }

    page.querySelectorAll(".action-view").forEach((button) => {
        button.addEventListener("click", () => {
            const equipmentId = button.dataset.equipmentId;

            if (!equipmentId) {
                console.error("Equipment ID missing.");

                return;
            }

            viewEquipment(equipmentId);
        });
    });

    if (closeViewButton && viewModal) {
        closeViewButton.addEventListener("click", () => {
            closeModal(viewModal);
        });
    }

    if (closeViewBottomButton && viewModal) {
        closeViewBottomButton.addEventListener("click", () => {
            closeModal(viewModal);
        });
    }

    /*
    |--------------------------------------------------------------------------
    | EDIT EQUIPMENT
    |--------------------------------------------------------------------------
    */

    const editTitle = document.getElementById("editEquipmentTitle");

    const editSubtitle = document.getElementById("editEquipmentSubtitle");

    async function editEquipment(equipmentId) {
        if (!editModal || !editForm) {
            return;
        }

        /*
        |--------------------------------------------------------------------------
        | IMPORTANT
        |--------------------------------------------------------------------------
        | Set the update URL FIRST.
        |
        | PUT /equipments/{id}
        |--------------------------------------------------------------------------
        */

        editForm.action = `/equipments/${equipmentId}`;

        console.log("Equipment ID:", equipmentId);

        console.log("Edit Form Action:", editForm.action);

        openModal(editModal);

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

            /*
            |--------------------------------------------------------------------------
            | CORE ASSET
            |--------------------------------------------------------------------------
            */

            setValue("edit_asset_code", asset.asset_code);

            setValue("edit_asset_name", asset.name);

            setValue("edit_serial_number", asset.serial_number);

            setValue("edit_status", asset.status);

            setValue("edit_location_id", asset.location_id);

            setValue("edit_provider_id", asset.provider_id);

            setValue("edit_description", asset.description);

            /*
            |--------------------------------------------------------------------------
            | EQUIPMENT INFORMATION
            |--------------------------------------------------------------------------
            */

            setValue("edit_hostname", equipment.hostname);

            setValue("edit_vendor", equipment.vendor);

            setValue("edit_model", equipment.model);

            setValue("edit_part_number", equipment.part_number);

            setValue("edit_management_ip", equipment.management_ip);

            setValue("edit_mac_address", equipment.mac_address);

            setValue("edit_equipment_type", equipment.equipment_type);

            /*
            |--------------------------------------------------------------------------
            | PHYSICAL LOCATION
            |--------------------------------------------------------------------------
            */

            setValue("edit_rack", equipment.rack);

            setValue("edit_rack_u", equipment.rack_u);

            setValue("edit_operational_status", equipment.operational_status);

            /*
            |--------------------------------------------------------------------------
            | NOTES
            |--------------------------------------------------------------------------
            */

            setValue("edit_notes", equipment.notes);

            if (editTitle) {
                editTitle.textContent = asset.asset_code
                    ? `Edit ${asset.asset_code}`
                    : "Edit Equipment";
            }

            if (editSubtitle) {
                editSubtitle.textContent = "Update equipment information.";
            }

            /*
            |--------------------------------------------------------------------------
            | SET ACTION AGAIN
            |--------------------------------------------------------------------------
            |
            | Safety check after loading.
            |--------------------------------------------------------------------------
            */

            editForm.action = `/equipments/${equipmentId}`;
        } catch (error) {
            console.error("Edit Equipment Error:", error);

            closeModal(editModal);

            alert("Unable to load equipment information.");
        }
    }

    page.querySelectorAll(".action-edit").forEach((button) => {
        button.addEventListener("click", () => {
            const equipmentId = button.dataset.equipmentId;

            if (!equipmentId) {
                console.error("Equipment ID missing.");

                return;
            }

            editEquipment(equipmentId);
        });
    });

    if (closeEditButton && editModal) {
        closeEditButton.addEventListener("click", () => {
            closeModal(editModal);
        });
    }

    if (cancelEditButton && editModal) {
        cancelEditButton.addEventListener("click", () => {
            closeModal(editModal);
        });
    }

    /*
    |--------------------------------------------------------------------------
    | SEARCH + STATUS FILTER
    |--------------------------------------------------------------------------
    */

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
            const selectedStatus = statusFilter.value;

            statusCards.forEach((card) => {
                card.classList.remove("active-card");
            });

            const selectedCard = page.querySelector(
                `.equipment-stat-card[data-status-filter="${selectedStatus}"]`,
            );

            if (selectedCard) {
                selectedCard.classList.add("active-card");
            }

            filterEquipments();
        });
    }

    /*
    |--------------------------------------------------------------------------
    | STATUS CARDS
    |--------------------------------------------------------------------------
    */

    const statusCards = page.querySelectorAll(".equipment-stat-card");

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

            // Pindahkan garis active ke card yang diklik
            statusCards.forEach((item) => {
                item.classList.remove("active-card");
            });

            card.classList.add("active-card");

            filterEquipments();
        });
    });
    /*
    |--------------------------------------------------------------------------
    | DELETE CONFIRMATION
    |--------------------------------------------------------------------------
    */
    /*
|--------------------------------------------------------------------------
| DELETE CONFIRMATION MODAL
|--------------------------------------------------------------------------
*/

    let deleteForm = null;

    page.querySelectorAll(".delete-equipment-form").forEach((form) => {
        form.addEventListener("submit", (event) => {
            event.preventDefault();

            deleteForm = form;

            const equipmentName =
                form.dataset.equipmentName || "this equipment";

            if (deleteEquipmentTitle) {
                deleteEquipmentTitle.textContent = equipmentName;
            }

            openModal(deleteModal);
        });
    });

    if (closeDeleteButton && deleteModal) {
        closeDeleteButton.addEventListener("click", () => {
            deleteForm = null;

            closeModal(deleteModal);
        });
    }

    if (cancelDeleteButton && deleteModal) {
        cancelDeleteButton.addEventListener("click", () => {
            deleteForm = null;

            closeModal(deleteModal);
        });
    }

    if (confirmDeleteButton && deleteModal) {
        confirmDeleteButton.addEventListener("click", () => {
            if (!deleteForm) {
                return;
            }

            const formToSubmit = deleteForm;

            deleteForm = null;

            closeModal(deleteModal);

            formToSubmit.submit();
        });
    }
    /*
    |--------------------------------------------------------------------------
    | BACKDROP CLOSE
    |--------------------------------------------------------------------------
    */

    [addModal, viewModal, editModal, deleteModal].forEach((modal) => {
        if (!modal) {
            return;
        }

        modal.addEventListener("click", (event) => {
            if (event.target !== modal) {
                return;
            }

            closeModal(modal);
        });
    });

    /*
    |--------------------------------------------------------------------------
    | ESC KEY
    |--------------------------------------------------------------------------
    */

    document.addEventListener("keydown", (event) => {
        if (event.key !== "Escape") {
            return;
        }

        closeModal(addModal);
        closeModal(viewModal);
        closeModal(editModal);
        closeModal(deleteModal);
    });

    /*
    |--------------------------------------------------------------------------
    | INITIALIZE
    |--------------------------------------------------------------------------
    */

    filterEquipments();
});
