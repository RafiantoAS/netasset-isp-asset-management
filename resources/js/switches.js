document.addEventListener("DOMContentLoaded", () => {
    /*
     * =========================================================
     * SWITCHES PAGE
     * =========================================================
     */

    const summaryChips = document.querySelectorAll(".switch-summary-chip");

    let currentSummaryFilter = "all";

    /* =========================================================
       ELEMENTS
    ========================================================== */

    const openButton = document.getElementById("openAddSwitchModal");

    const modal = document.getElementById("addSwitchModal");

    const form = document.getElementById("switchForm");

    const methodInput = document.getElementById("switchFormMethod");

    const modalTitle = modal?.querySelector(".netasset-form-modal__title");

    const modalDescription = modal?.querySelector(
        ".netasset-form-modal__description",
    );

    const submitButton = modal?.querySelector(".netasset-modal__primary-btn");

    const searchInput = document.getElementById("switchSearch");

    const roleFilter = document.getElementById("switchRoleFilter");

    const lifecycleFilter = document.getElementById("switchLifecycleFilter");

    const switchRows = Array.from(document.querySelectorAll(".switch-row"));

    const visibleSwitchesCount = document.getElementById(
        "visibleSwitchesCount",
    );

    /* =========================================================
       MODAL HELPERS
    ========================================================== */

    function openDialog(dialog) {
        if (!dialog) {
            return;
        }

        if (typeof dialog.showModal === "function") {
            if (!dialog.open) {
                dialog.showModal();
            }
        } else {
            dialog.setAttribute("open", "");
        }
    }

    function closeDialog(dialog) {
        if (!dialog) {
            return;
        }

        if (typeof dialog.close === "function" && dialog.open) {
            dialog.close();
        } else {
            dialog.removeAttribute("open");
        }
    }

    /* =========================================================
       FORM MODE
    ========================================================== */

    function resetAddMode() {
        if (!form) {
            return;
        }

        form.reset();

        form.action = "/switches";

        if (methodInput) {
            methodInput.value = "";
        }

        if (modalTitle) {
            modalTitle.textContent = "Add Switch";
        }

        if (modalDescription) {
            modalDescription.textContent =
                "Create a new switch record in NETASSET.";
        }

        if (submitButton) {
            submitButton.textContent = "Create Switch";
        }

        form.querySelectorAll(".netasset-form-modal__field").forEach(
            (field) => {
                field.classList.remove("is-invalid");
            },
        );
    }

    /* =========================================================
       ADD SWITCH
    ========================================================== */

    openButton?.addEventListener("click", () => {
        resetAddMode();
        openDialog(modal);
    });

    /* =========================================================
       ACTION BUTTONS
    ========================================================== */

    document.querySelectorAll(".switch-action-button").forEach((button) => {
        button.addEventListener("click", async () => {
            const action = button.dataset.action;

            const id = button.dataset.id;

            if (!id) {
                return;
            }

            if (action === "view") {
                await viewSwitch(id);
                return;
            }

            if (action === "edit") {
                await editSwitch(id);
                return;
            }

            if (action === "delete") {
                openDeleteSwitchModal(button);
            }
        });
    });

    /* =========================================================
       VIEW SWITCH
    ========================================================== */

    async function viewSwitch(id) {
        try {
            const response = await fetch(`/switches/${id}`, {
                headers: {
                    Accept: "application/json",
                },
            });

            if (!response.ok) {
                throw new Error("Failed to load switch details.");
            }

            const switchData = await response.json();

            const asset = switchData.asset || {};

            /* ---------------------------------------------
               ASSET INFORMATION
            --------------------------------------------- */

            setDetail("detailAssetCode", asset.asset_code);

            setDetail("detailAssetName", asset.name);

            setDetail("detailSerialNumber", asset.serial_number);

            setDetail("detailLifecycleStatus", asset.status);

            /* ---------------------------------------------
               SWITCH INFORMATION
            --------------------------------------------- */

            setDetail("detailHostname", switchData.hostname);

            setDetail("detailVendor", switchData.vendor);

            setDetail("detailModel", switchData.model);

            setDetail("detailPartNumber", switchData.part_number);

            setDetail("detailSwitchRole", switchData.switch_role);

            setDetail("detailOperationalStatus", switchData.operational_status);

            /* ---------------------------------------------
               NETWORK
            --------------------------------------------- */

            setDetail("detailManagementIp", switchData.management_ip);

            setDetail("detailMacAddress", switchData.mac_address);

            setDetail("detailOs", switchData.os);

            setDetail("detailOsVersion", switchData.os_version);

            /* ---------------------------------------------
               LOCATION / PROVIDER
            --------------------------------------------- */

            setDetail("detailLocation", asset.location?.name);

            setDetail("detailProvider", asset.provider?.name);

            setDetail("detailRack", switchData.rack);

            setDetail("detailRackU", switchData.rack_u);

            /* ---------------------------------------------
               OPEN MASTER VIEW MODAL
            --------------------------------------------- */

            const detailModal = document.getElementById("switchDetailModal");

            openDialog(detailModal);

            /*
             * Always start detail modal
             * from the top.
             */

            const detailBody = detailModal?.querySelector(
                ".netasset-view-modal__body",
            );

            if (detailBody) {
                detailBody.scrollTop = 0;
            }
        } catch (error) {
            console.error(error);

            alert("Failed to load switch details.");
        }
    }

    function setDetail(id, value) {
        const element = document.getElementById(id);

        if (!element) {
            return;
        }

        element.textContent =
            value === null || value === undefined || value === "" ? "—" : value;
    }

    /* =========================================================
       EDIT SWITCH
    ========================================================== */

    async function editSwitch(id) {
        if (!form) {
            return;
        }

        try {
            const response = await fetch(`/switches/${id}/edit`, {
                headers: {
                    Accept: "application/json",
                },
            });

            if (!response.ok) {
                throw new Error("Failed to load switch for editing.");
            }

            const switchData = await response.json();

            const asset = switchData.asset || {};

            /* ---------------------------------------------
               FORM ACTION
            --------------------------------------------- */

            form.action = `/switches/${id}`;

            if (methodInput) {
                methodInput.value = "PUT";
            }

            /* ---------------------------------------------
               MASTER FORM HEADER
            --------------------------------------------- */

            if (modalTitle) {
                modalTitle.textContent = "Edit Switch";
            }

            if (modalDescription) {
                modalDescription.textContent =
                    "Update switch information in NETASSET.";
            }

            if (submitButton) {
                submitButton.textContent = "Save Changes";
            }

            /* ---------------------------------------------
               ASSET INFORMATION
            --------------------------------------------- */

            setField("asset_code", asset.asset_code);

            setField("asset_name", asset.name);

            setField("serial_number", asset.serial_number);

            setField("status", asset.status);

            setField("location_id", asset.location_id);

            setField("provider_id", asset.provider_id);

            /* ---------------------------------------------
               SWITCH INFORMATION
            --------------------------------------------- */

            setField("hostname", switchData.hostname);

            setField("vendor", switchData.vendor);

            setField("model", switchData.model);

            setField("part_number", switchData.part_number);

            setField("management_ip", switchData.management_ip);

            setField("mac_address", switchData.mac_address);

            setField("rack", switchData.rack);

            setField("rack_u", switchData.rack_u);

            setField("switch_role", switchData.switch_role);

            setField("operational_status", switchData.operational_status);

            setField("os", switchData.os);

            setField("os_version", switchData.os_version);

            /* ---------------------------------------------
               ADDITIONAL INFORMATION
            --------------------------------------------- */

            setField("description", asset.description);

            setField("notes", switchData.notes);

            /* ---------------------------------------------
               CLEAR VALIDATION STATES
            --------------------------------------------- */

            form.querySelectorAll(".netasset-form-modal__field").forEach(
                (field) => {
                    field.classList.remove("is-invalid");
                },
            );

            /* ---------------------------------------------
               OPEN MASTER FORM MODAL
            --------------------------------------------- */

            openDialog(modal);
        } catch (error) {
            console.error(error);

            alert("Failed to load switch for editing.");
        }
    }

    function setField(name, value) {
        if (!form) {
            return;
        }

        const field = form.querySelector(`[name="${name}"]`);

        if (!field) {
            return;
        }

        field.value = value === null || value === undefined ? "" : value;
    }

    /* =========================================================
       FORM VALIDATION
    ========================================================== */

    if (form) {
        form.addEventListener("submit", (event) => {
            let hasInvalidField = false;

            form.querySelectorAll(
                ".netasset-form-modal__input[required], " +
                    ".netasset-form-modal__select[required], " +
                    ".netasset-form-modal__textarea[required]",
            ).forEach((field) => {
                const wrapper = field.closest(".netasset-form-modal__field");

                if (!field.value.trim()) {
                    hasInvalidField = true;

                    wrapper?.classList.add("is-invalid");
                } else {
                    wrapper?.classList.remove("is-invalid");
                }
            });

            if (hasInvalidField) {
                event.preventDefault();
            }
        });

        form.querySelectorAll("input, select, textarea").forEach((field) => {
            const clearInvalid = () => {
                const wrapper = field.closest(".netasset-form-modal__field");

                if (wrapper && field.value.trim()) {
                    wrapper.classList.remove("is-invalid");
                }
            };

            field.addEventListener("input", clearInvalid);

            field.addEventListener("change", clearInvalid);
        });
    }

    /* =========================================================
       DELETE SWITCH
    ========================================================== */

    function openDeleteSwitchModal(button) {
        const deleteModal = document.getElementById("deleteSwitchModal");

        const deleteForm = document.getElementById("deleteSwitchForm");

        if (!deleteModal || !deleteForm) {
            console.error("Delete Switch modal elements not found.");

            return;
        }

        const switchId = button.dataset.id || "";

        const assetCode = button.dataset.assetCode || "Switch";

        /* ---------------------------------------------
           FORM ACTION
        --------------------------------------------- */

        deleteForm.action = `/switches/${switchId}`;

        /* ---------------------------------------------
           TARGET
        --------------------------------------------- */

        const target = deleteModal.querySelector(
            ".netasset-delete-modal__target",
        );

        if (target) {
            target.textContent = assetCode;
        }

        /* ---------------------------------------------
           OPEN MASTER DELETE MODAL
        --------------------------------------------- */

        openDialog(deleteModal);
    }

    /* =========================================================
       SEARCH & FILTER
    ========================================================== */

    function filterSwitches() {
        const searchValue = (searchInput?.value || "").trim().toLowerCase();

        const selectedRole = (roleFilter?.value || "all").toLowerCase();

        const selectedLifecycle = (
            lifecycleFilter?.value || "all"
        ).toLowerCase();

        let visibleCount = 0;

        switchRows.forEach((row) => {
            const searchText = (row.dataset.search || "").toLowerCase();

            const role = (row.dataset.role || "").toLowerCase();

            const lifecycle = (row.dataset.status || "").toLowerCase();

            const matchesSearch =
                searchValue === "" || searchText.includes(searchValue);

            const matchesRole = selectedRole === "all" || role === selectedRole;

            const matchesLifecycle =
                selectedLifecycle === "all" || lifecycle === selectedLifecycle;

            const matchesSummary =
                currentSummaryFilter === "all" ||
                lifecycle === currentSummaryFilter;

            const shouldShow =
                matchesSearch &&
                matchesRole &&
                matchesLifecycle &&
                matchesSummary;

            row.style.display = shouldShow ? "" : "none";

            if (shouldShow) {
                visibleCount++;
            }
        });

        if (visibleSwitchesCount) {
            visibleSwitchesCount.textContent = visibleCount;
        }
    }

    /* =========================================================
       SEARCH
    ========================================================== */

    searchInput?.addEventListener("input", filterSwitches);

    /* =========================================================
       ROLE FILTER
    ========================================================== */

    roleFilter?.addEventListener("change", filterSwitches);

    /* =========================================================
       LIFECYCLE FILTER
    ========================================================== */

    lifecycleFilter?.addEventListener("change", () => {
        currentSummaryFilter = lifecycleFilter?.value || "all";

        summaryChips.forEach((chip) => {
            chip.classList.toggle(
                "active",
                chip.dataset.filterType === currentSummaryFilter,
            );
        });

        filterSwitches();
    });

    /* =========================================================
       SUMMARY CHIPS
    ========================================================== */

    summaryChips.forEach((chip) => {
        chip.addEventListener("click", () => {
            currentSummaryFilter = chip.dataset.filterType || "all";

            summaryChips.forEach((item) => {
                item.classList.remove("active");
            });

            chip.classList.add("active");

            if (lifecycleFilter) {
                lifecycleFilter.value = currentSummaryFilter;
            }

            filterSwitches();
        });
    });

    /* =========================================================
       INITIAL FILTER
    ========================================================== */

    filterSwitches();
});
