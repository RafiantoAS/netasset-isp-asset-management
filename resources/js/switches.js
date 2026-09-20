document.addEventListener("DOMContentLoaded", () => {
    const summaryChips = document.querySelectorAll(".switch-summary-chip");

    let currentSummaryFilter = "all";
    /*
    |--------------------------------------------------------------------------
    | ELEMENTS
    |--------------------------------------------------------------------------
    */

    const openButton = document.getElementById("openAddSwitchModal");
    const modal = document.getElementById("addSwitchModal");
    const closeButton = document.getElementById("closeAddSwitchModal");
    const cancelButton = document.getElementById("cancelAddSwitch");

    const form = document.getElementById("switchForm");
    const modalTitle = document.getElementById("switchModalTitle");
    const methodInput = document.getElementById("switchFormMethod");
    const submitButton = document.getElementById("switchSubmitButton");
    const switchPage = document.querySelector(".switches-page");

    const searchInput = document.getElementById("switchSearch");
    const roleFilter = document.getElementById("switchRoleFilter");
    const lifecycleFilter = document.getElementById("switchLifecycleFilter");

    const switchRows = Array.from(document.querySelectorAll(".switch-row"));

    const visibleSwitchesCount = document.getElementById(
        "visibleSwitchesCount",
    );
    if (!modal || !form) {
        return;
    }

    /*
    |--------------------------------------------------------------------------
    | OPEN MODAL
    |--------------------------------------------------------------------------
    */

    const openModal = () => {
        if (typeof modal.showModal === "function") {
            modal.showModal();
        } else {
            modal.setAttribute("open", "");
        }
    };

    /*
    |--------------------------------------------------------------------------
    | CLOSE MODAL
    |--------------------------------------------------------------------------
    */

    const closeModal = () => {
        if (typeof modal.close === "function") {
            modal.close();
        } else {
            modal.removeAttribute("open");
        }
    };

    /*
    |--------------------------------------------------------------------------
    | RESET FORM TO ADD MODE
    |--------------------------------------------------------------------------
    */

    const resetAddMode = () => {
        form.reset();

        form.action = "/switches";

        if (methodInput) {
            methodInput.value = "";
        }

        if (modalTitle) {
            modalTitle.textContent = "Add Switch";
        }

        if (submitButton) {
            submitButton.textContent = "Create Switch";
        }
    };

    /*
    |--------------------------------------------------------------------------
    | ADD SWITCH
    |--------------------------------------------------------------------------
    */

    openButton?.addEventListener("click", () => {
        resetAddMode();
        openModal();
    });

    /*
    |--------------------------------------------------------------------------
    | CLOSE BUTTONS
    |--------------------------------------------------------------------------
    */

    closeButton?.addEventListener("click", closeModal);
    cancelButton?.addEventListener("click", closeModal);

    /*
    |--------------------------------------------------------------------------
    | CLOSE BACKDROP
    |--------------------------------------------------------------------------
    */

    modal.addEventListener("click", (event) => {
        if (event.target === modal) {
            closeModal();
        }
    });

    /*
    |--------------------------------------------------------------------------
    | ACTION BUTTONS
    |--------------------------------------------------------------------------
    */

    document.querySelectorAll(".switch-action-button").forEach((button) => {
        button.addEventListener("click", async () => {
            const action = button.dataset.action;
            const id = button.dataset.id;

            if (!id) {
                return;
            }

            /*
            |--------------------------------------------------------------------------
            | VIEW
            |--------------------------------------------------------------------------
            */

            if (action === "view") {
                await viewSwitch(id);
                return;
            }

            /*
            |--------------------------------------------------------------------------
            | EDIT
            |--------------------------------------------------------------------------
            */

            if (action === "edit") {
                await editSwitch(id);
                return;
            }

            /*
            |--------------------------------------------------------------------------
            | DELETE
            |--------------------------------------------------------------------------
            */

            if (action === "delete") {
                await deleteSwitch(id);
            }
        });
    });

    /*
    |--------------------------------------------------------------------------
    | VIEW SWITCH
    |--------------------------------------------------------------------------
    */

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

            setDetail("switchDetailHostname", switchData.hostname);
            setDetail("switchDetailAssetCode", asset.asset_code);

            setDetail("detailAssetCode", asset.asset_code);
            setDetail("detailAssetName", asset.name);
            setDetail("detailSerialNumber", asset.serial_number);
            setDetail("detailLifecycleStatus", asset.status);

            setDetail("detailHostname", switchData.hostname);
            setDetail("detailVendor", switchData.vendor);
            setDetail("detailModel", switchData.model);
            setDetail("detailPartNumber", switchData.part_number);
            setDetail("detailSwitchRole", switchData.switch_role);
            setDetail("detailOperationalStatus", switchData.operational_status);

            setDetail("detailManagementIp", switchData.management_ip);
            setDetail("detailMacAddress", switchData.mac_address);
            setDetail("detailOs", switchData.os);
            setDetail("detailOsVersion", switchData.os_version);

            setDetail("detailLocation", asset.location?.name);

            setDetail("detailProvider", asset.provider?.name);

            setDetail("detailRack", switchData.rack);
            setDetail("detailRackU", switchData.rack_u);

            const detailModal = document.getElementById("switchDetailModal");

            if (detailModal?.showModal) {
                detailModal.showModal();
            }
        } catch (error) {
            console.error(error);
            alert("Failed to load switch details.");
        }
    }

    function setDetail(id, value) {
        const element = document.getElementById(id);

        if (element) {
            element.textContent = value ?? "—";
        }
    }

    const detailModal = document.getElementById("switchDetailModal");

    const closeDetailButton = document.getElementById("closeSwitchDetailModal");

    const closeDetailFooterButton = document.getElementById(
        "closeSwitchDetailButton",
    );

    function closeDetailModal() {
        if (detailModal?.close) {
            detailModal.close();
        }
    }

    closeDetailButton?.addEventListener("click", closeDetailModal);

    closeDetailFooterButton?.addEventListener("click", closeDetailModal);

    detailModal?.addEventListener("click", (event) => {
        if (event.target === detailModal) {
            closeDetailModal();
        }
    });

    /*
    |--------------------------------------------------------------------------
    | EDIT SWITCH
    |--------------------------------------------------------------------------
    */

    async function editSwitch(id) {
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

            /*
            |--------------------------------------------------------------------------
            | FORM MODE
            |--------------------------------------------------------------------------
            */

            form.action = `/switches/${id}`;

            if (methodInput) {
                methodInput.value = "PUT";
            }

            if (modalTitle) {
                modalTitle.textContent = "Edit Switch";
            }

            if (submitButton) {
                submitButton.textContent = "Save Changes";
            }

            /*
            |--------------------------------------------------------------------------
            | ASSET INFORMATION
            |--------------------------------------------------------------------------
            */

            setField("asset_code", asset.asset_code);
            setField("asset_name", asset.name);
            setField("serial_number", asset.serial_number);
            setField("status", asset.status);
            setField("location_id", asset.location_id);
            setField("provider_id", asset.provider_id);

            /*
            |--------------------------------------------------------------------------
            | SWITCH INFORMATION
            |--------------------------------------------------------------------------
            */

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
            setField("description", asset.description);
            setField("notes", switchData.notes);

            openModal();
        } catch (error) {
            console.error(error);
            alert("Failed to load switch for editing.");
        }
    }

    /*
    |--------------------------------------------------------------------------
    | SET FORM FIELD
    |--------------------------------------------------------------------------
    */

    function setField(name, value) {
        const field = form.querySelector(`[name="${name}"]`);

        if (!field) {
            return;
        }

        field.value = value ?? "";
    }
    /*
|--------------------------------------------------------------------------
| SEARCH & FILTER
|--------------------------------------------------------------------------
*/

    /*
|--------------------------------------------------------------------------
| SEARCH & FILTER
|--------------------------------------------------------------------------
*/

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

    /*
|--------------------------------------------------------------------------
| SEARCH
|--------------------------------------------------------------------------
*/

    searchInput?.addEventListener("input", filterSwitches);

    /*
|--------------------------------------------------------------------------
| ROLE FILTER
|--------------------------------------------------------------------------
*/

    roleFilter?.addEventListener("change", filterSwitches);

    /*
|--------------------------------------------------------------------------
| LIFECYCLE FILTER
|--------------------------------------------------------------------------
*/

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

    /*
|--------------------------------------------------------------------------
| SUMMARY CHIPS
|--------------------------------------------------------------------------
*/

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

    /*
|--------------------------------------------------------------------------
| INITIAL FILTER
|--------------------------------------------------------------------------
*/

    filterSwitches();
    /*
    |--------------------------------------------------------------------------
    | DELETE SWITCH
    |--------------------------------------------------------------------------
    */

    async function deleteSwitch(id) {
        const confirmed = confirm(
            "Are you sure you want to delete this switch?",
        );

        if (!confirmed) {
            return;
        }

        try {
            const token = form.querySelector('input[name="_token"]')?.value;

            const response = await fetch(`/switches/${id}`, {
                method: "POST",
                headers: {
                    "Content-Type": "application/x-www-form-urlencoded",
                    Accept: "application/json",
                },
                body: new URLSearchParams({
                    _token: token || "",
                    _method: "DELETE",
                }),
            });

            if (!response.ok) {
                throw new Error("Failed to delete switch.");
            }

            window.location.href = "/switches";
        } catch (error) {
            console.error(error);
            alert("Failed to delete switch.");
        }
    }
});
