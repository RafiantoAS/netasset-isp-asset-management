document.addEventListener("DOMContentLoaded", () => {
    /* =========================================================
       ELEMENTS
    ========================================================= */

    const searchInput = document.getElementById("routerSearch");
    const roleFilter = document.getElementById("routerRoleFilter");
    const lifecycleFilter = document.getElementById("routerLifecycleFilter");

    const summaryChips = document.querySelectorAll(".router-summary-chip");

    const routerRows = document.querySelectorAll(".router-row");

    const visibleRoutersCount = document.getElementById("visibleRoutersCount");

    /* =========================================================
       FILTER ROUTERS
    ========================================================= */

    function filterRouters() {
        const searchValue = (searchInput?.value || "").trim().toLowerCase();

        const roleValue = roleFilter?.value || "all";

        const lifecycleValue = lifecycleFilter?.value || "all";

        let visibleCount = 0;

        routerRows.forEach((row) => {
            const rowSearch = row.dataset.search || "";

            const rowRole = row.dataset.role || "";

            const rowStatus = row.dataset.status || "";

            const matchesSearch =
                searchValue === "" || rowSearch.includes(searchValue);

            const matchesRole = roleValue === "all" || rowRole === roleValue;

            const matchesLifecycle =
                lifecycleValue === "all" || rowStatus === lifecycleValue;

            const shouldShow = matchesSearch && matchesRole && matchesLifecycle;

            row.style.display = shouldShow ? "" : "none";

            if (shouldShow) {
                visibleCount++;
            }
        });

        if (visibleRoutersCount) {
            visibleRoutersCount.textContent = visibleCount;
        }
    }

    /* =========================================================
       SEARCH
    ========================================================= */

    if (searchInput) {
        searchInput.addEventListener("input", filterRouters);
    }

    /* =========================================================
       ROLE FILTER
    ========================================================= */

    if (roleFilter) {
        roleFilter.addEventListener("change", filterRouters);
    }

    /* =========================================================
       LIFECYCLE FILTER
    ========================================================= */

    if (lifecycleFilter) {
        lifecycleFilter.addEventListener("change", () => {
            summaryChips.forEach((chip) => {
                chip.classList.remove("active");
            });

            const selectedChip = document.querySelector(
                `.router-summary-chip[data-filter-type="${lifecycleFilter.value}"]`,
            );

            if (selectedChip) {
                selectedChip.classList.add("active");
            }

            filterRouters();
        });
    }

    /* =========================================================
       SUMMARY CHIPS
    ========================================================= */

    summaryChips.forEach((chip) => {
        chip.addEventListener("click", () => {
            const filterType = chip.dataset.filterType || "all";

            summaryChips.forEach((item) => {
                item.classList.remove("active");
            });

            chip.classList.add("active");

            if (lifecycleFilter) {
                lifecycleFilter.value = filterType;
            }

            filterRouters();
        });
    });

    /* =========================================================
       ADD ROUTER MODAL
    ========================================================= */

    const addRouterButton = document.getElementById("addRouterButton");

    const routerModal = document.getElementById("routerModal");

    const routerModalOverlay = document.getElementById("routerModalOverlay");

    const closeRouterModal = document.getElementById("closeRouterModal");

    const cancelRouterModal = document.getElementById("cancelRouterModal");

    function openRouterModal() {
        if (!routerModal) {
            return;
        }

        routerModal.classList.add("is-open");

        routerModal.setAttribute("aria-hidden", "false");

        document.body.style.overflow = "hidden";

        const assetCodeInput = document.getElementById("asset_code");

        if (assetCodeInput) {
            assetCodeInput.focus();
        }
    }

    function closeRouterModalFunction() {
        if (!routerModal) {
            return;
        }

        routerModal.classList.remove("is-open");

        routerModal.setAttribute("aria-hidden", "true");

        document.body.style.overflow = "";
    }

    addRouterButton?.addEventListener("click", openRouterModal);

    closeRouterModal?.addEventListener("click", closeRouterModalFunction);

    cancelRouterModal?.addEventListener("click", closeRouterModalFunction);

    routerModalOverlay?.addEventListener("click", closeRouterModalFunction);

    /* =========================================================
       VIEW ROUTER MODAL
    ========================================================= */

    const viewRouterModal = document.getElementById("viewRouterModal");

    const viewRouterModalOverlay = document.getElementById(
        "viewRouterModalOverlay",
    );

    const closeViewRouterModal = document.getElementById(
        "closeViewRouterModal",
    );

    const closeViewRouterButton = document.getElementById(
        "closeViewRouterButton",
    );

    function setText(id, value) {
        const element = document.getElementById(id);

        if (element) {
            element.textContent = value || "—";
        }
    }

    /* =========================================================
   SET DYNAMIC STATUS COLORS
========================================================= */

    function setStatus(id, value) {
        const element = document.getElementById(id);

        if (!element) {
            return;
        }

        const status = (value || "").trim();
        const statusKey = status.toLowerCase().replace(/[\s_-]+/g, "");

        element.textContent = status || "—";
        element.dataset.status = statusKey || "unknown";
    }

    function openViewRouter(button) {
        if (!viewRouterModal) {
            return;
        }

        setText("viewRouterName", button.dataset.routerName);

        setText("viewRouterHostname", button.dataset.routerHostname);

        setText("viewRouterAssetCode", button.dataset.routerAssetCode);

        setText("viewRouterSerialNumber", button.dataset.routerSerialNumber);

        setText("viewRouterVendor", button.dataset.routerVendor);

        setText("viewRouterModel", button.dataset.routerModel);

        setText("viewRouterPartNumber", button.dataset.routerPartNumber);

        setText("viewRouterRole", button.dataset.routerRole);

        setText("viewRouterManagementIp", button.dataset.routerManagementIp);

        setText("viewRouterMacAddress", button.dataset.routerMacAddress);

        setText("viewRouterOs", button.dataset.routerOs);

        setText("viewRouterOsVersion", button.dataset.routerOsVersion);

        setText("viewRouterLocation", button.dataset.routerLocation);

        setText("viewRouterRack", button.dataset.routerRack);

        setText("viewRouterRackU", button.dataset.routerRackU);

        setText("viewRouterProvider", button.dataset.routerProvider);

        // LIFECYCLE STATUS
        setStatus("viewRouterStatus", button.dataset.routerStatus);

        // OPERATIONAL STATUS
        setStatus(
            "viewRouterOperationalStatus",
            button.dataset.routerOperationalStatus,
        );

        setText("viewRouterDescription", button.dataset.routerDescription);

        setText("viewRouterNotes", button.dataset.routerNotes);

        viewRouterModal.classList.add("is-open");

        viewRouterModal.setAttribute("aria-hidden", "false");

        document.body.style.overflow = "hidden";
    }

    function closeViewRouter() {
        if (!viewRouterModal) {
            return;
        }

        viewRouterModal.classList.remove("is-open");

        viewRouterModal.setAttribute("aria-hidden", "true");

        document.body.style.overflow = "";
    }

    document.querySelectorAll("[data-router-view]").forEach((button) => {
        button.addEventListener("click", () => {
            openViewRouter(button);
        });
    });

    closeViewRouterModal?.addEventListener("click", closeViewRouter);

    closeViewRouterButton?.addEventListener("click", closeViewRouter);

    viewRouterModalOverlay?.addEventListener("click", closeViewRouter);

    /* =========================================================
       EDIT ROUTER MODAL
    ========================================================= */

    const editRouterModal = document.getElementById("editRouterModal");

    const editRouterModalOverlay = document.getElementById(
        "editRouterModalOverlay",
    );

    const closeEditRouterModal = document.getElementById(
        "closeEditRouterModal",
    );

    const cancelEditRouter = document.getElementById("cancelEditRouter");

    function setInputValue(id, value) {
        const element = document.getElementById(id);

        if (element) {
            element.value = value || "";
        }
    }

    function openEditRouter(button) {
        if (!editRouterModal) {
            return;
        }

        const routerId = button.dataset.routerId || "";

        const form = document.getElementById("editRouterForm");

        if (form && routerId) {
            form.action = `/routers/${routerId}`;
        }

        /* =====================================
           BASIC INFORMATION
        ===================================== */

        setInputValue("edit_asset_code", button.dataset.routerAssetCode);

        setInputValue("edit_name", button.dataset.routerName);

        setInputValue("edit_hostname", button.dataset.routerHostname);

        setInputValue("edit_serial_number", button.dataset.routerSerialNumber);

        setInputValue("edit_vendor", button.dataset.routerVendor);

        setInputValue("edit_model", button.dataset.routerModel);

        setInputValue("edit_part_number", button.dataset.routerPartNumber);

        /* =====================================
           NETWORK
        ===================================== */

        setInputValue("edit_management_ip", button.dataset.routerManagementIp);

        setInputValue("edit_mac_address", button.dataset.routerMacAddress);

        setInputValue("edit_router_role", button.dataset.routerRole);

        setInputValue("edit_os", button.dataset.routerOs);

        setInputValue("edit_os_version", button.dataset.routerOsVersion);

        /* =====================================
           LOCATION
        ===================================== */

        setInputValue("edit_location_id", button.dataset.routerLocationId);

        setInputValue("edit_rack", button.dataset.routerRack);

        setInputValue("edit_rack_u", button.dataset.routerRackU);

        /* =====================================
           PROVIDER
        ===================================== */

        setInputValue("edit_provider_id", button.dataset.routerProviderId);

        /* =====================================
           STATUS
        ===================================== */

        setInputValue("edit_status", button.dataset.routerStatus);

        setInputValue(
            "edit_operational_status",
            button.dataset.routerOperationalStatus,
        );

        /* =====================================
           ADDITIONAL
        ===================================== */

        setInputValue("edit_description", button.dataset.routerDescription);

        setInputValue("edit_notes", button.dataset.routerNotes);

        editRouterModal.classList.add("is-open");

        editRouterModal.setAttribute("aria-hidden", "false");

        document.body.style.overflow = "hidden";
    }

    function closeEditRouter() {
        if (!editRouterModal) {
            return;
        }

        editRouterModal.classList.remove("is-open");

        editRouterModal.setAttribute("aria-hidden", "true");

        document.body.style.overflow = "";
    }

    document.querySelectorAll("[data-router-edit]").forEach((button) => {
        button.addEventListener("click", () => {
            openEditRouter(button);
        });
    });

    closeEditRouterModal?.addEventListener("click", closeEditRouter);

    cancelEditRouter?.addEventListener("click", closeEditRouter);

    editRouterModalOverlay?.addEventListener("click", closeEditRouter);

    /* =========================================================
       ESCAPE KEY
    ========================================================= */

    document.addEventListener("keydown", (event) => {
        if (event.key !== "Escape") {
            return;
        }

        closeRouterModalFunction();
        closeViewRouter();
        closeEditRouter();
    });

    /* =========================================================
       INITIAL FILTER
    ========================================================= */

    filterRouters();
});
