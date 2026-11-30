/* =========================================================
   NETASSET — SERVERS PAGE
   CRUD + FILTERS + MASTER MODAL SYSTEM
   ========================================================= */

document.addEventListener("DOMContentLoaded", () => {
    const serverPage = document.querySelector(".servers-page");

    if (!serverPage) {
        return;
    }

    /* =====================================================
       HELPERS
       ===================================================== */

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

        if (typeof dialog.close === "function") {
            if (dialog.open) {
                dialog.close();
            }
        } else {
            dialog.removeAttribute("open");
        }
    }

    function displayValue(value) {
        if (value === null || value === undefined || value === "") {
            return "—";
        }

        return value;
    }

    /* =====================================================
       MODAL REFERENCES
       ===================================================== */

    const formModal = document.getElementById("addServerModal");

    const viewModal = document.getElementById("viewServerModal");

    const deleteModal = document.getElementById("deleteServerModal");

    const form = document.getElementById("serverForm");

    const formMethod = document.getElementById("serverFormMethod");

    const formTitle = formModal?.querySelector(".netasset-form-modal__title");

    const formDescription = formModal?.querySelector(
        ".netasset-form-modal__description",
    );

    const formSubmit = formModal?.querySelector(".netasset-modal__primary-btn");

    const deleteForm = document.getElementById("deleteServerForm");

    const deleteTarget = deleteModal?.querySelector(
        ".netasset-delete-modal__target",
    );

    /* =====================================================
       ADD SERVER
       ===================================================== */

    const addButton = document.getElementById("openAddServerModal");

    if (addButton && formModal && form) {
        addButton.addEventListener("click", () => {
            form.reset();

            form.method = "POST";
            form.action = "/servers";

            if (formMethod) {
                formMethod.value = "POST";
            }

            if (formTitle) {
                formTitle.textContent = "Add Server";
            }

            if (formDescription) {
                formDescription.textContent =
                    "Register a new physical server asset.";
            }

            if (formSubmit) {
                formSubmit.textContent = "Create Server";
            }

            openDialog(formModal);
        });
    }

    /* =====================================================
       EDIT SERVER
       ===================================================== */

    async function editServer(serverId) {
        if (!formModal || !form) {
            return;
        }

        try {
            const response = await fetch(`/servers/${serverId}`, {
                headers: {
                    Accept: "application/json",

                    "X-Requested-With": "XMLHttpRequest",
                },
            });

            if (!response.ok) {
                throw new Error(`HTTP ${response.status}`);
            }

            const server = await response.json();

            const asset = server.asset || {};

            form.method = "POST";

            form.action = `/servers/${serverId}`;

            if (formMethod) {
                formMethod.value = "PUT";
            }

            if (formTitle) {
                formTitle.textContent = "Edit Server";
            }

            if (formDescription) {
                formDescription.textContent =
                    "Update physical server asset information.";
            }

            if (formSubmit) {
                formSubmit.textContent = "Save Changes";
            }

            const values = {
                asset_code: asset.asset_code,

                asset_name: asset.name,

                serial_number: asset.serial_number,

                status: asset.status,

                location_id: asset.location_id,

                provider_id: asset.provider_id,

                description: asset.description,

                hostname: server.hostname,

                vendor: server.vendor,

                model: server.model,

                cpu: server.cpu,

                cpu_cores: server.cpu_cores,

                ram: server.ram,

                storage: server.storage,

                raid: server.raid,

                os: server.os,

                os_version: server.os_version,

                management_ip: server.management_ip,

                rack: server.rack,

                rack_u: server.rack_u,

                operational_status: server.operational_status,

                notes: server.notes,
            };

            Object.entries(values).forEach(([id, value]) => {
                const field = document.getElementById(id);

                if (field) {
                    field.value = value ?? "";
                }
            });

            openDialog(formModal);
        } catch (error) {
            console.error("Failed to load server for edit:", error);

            /*
             * No browser alert.
             * Error is intentionally logged
             * to DevTools Console only.
             */
        }
    }

    /* =====================================================
       VIEW SERVER
       ===================================================== */

    async function viewServer(serverId) {
        if (!viewModal) {
            return;
        }

        try {
            const response = await fetch(`/servers/${serverId}`, {
                headers: {
                    Accept: "application/json",

                    "X-Requested-With": "XMLHttpRequest",
                },
            });

            if (!response.ok) {
                throw new Error(`HTTP ${response.status}`);
            }

            const server = await response.json();

            const asset = server.asset || {};

            function setText(id, value) {
                const element = document.getElementById(id);

                if (element) {
                    element.textContent = displayValue(value);
                }
            }

            /* =================================================
               HEADER
               ================================================= */

            setText("viewServerTitle", asset.name);

            setText("viewServerSubtitle", asset.asset_code);

            /* =================================================
               ASSET INFORMATION
               ================================================= */

            setText("viewAssetCode", asset.asset_code);

            setText("viewAssetName", asset.name);

            setText("viewSerialNumber", asset.serial_number);

            setText("viewLifecycle", asset.status);

            setText("viewLocation", asset.location?.name);

            setText("viewProvider", asset.provider?.name);

            /* =================================================
               SERVER INFORMATION
               ================================================= */

            setText("viewHostname", server.hostname);

            setText("viewVendor", server.vendor);

            setText("viewModel", server.model);

            /* =================================================
               COMPUTE
               ================================================= */

            setText("viewCpu", server.cpu);

            setText("viewCpuCores", server.cpu_cores);

            setText("viewRam", server.ram);

            setText("viewStorage", server.storage);

            setText("viewRaid", server.raid);

            /* =================================================
               OPERATING SYSTEM
               ================================================= */

            setText("viewOs", server.os);

            setText("viewOsVersion", server.os_version);

            /* =================================================
               NETWORK
               ================================================= */

            setText("viewManagementIp", server.management_ip);

            /* =================================================
               PHYSICAL LOCATION
               ================================================= */

            setText("viewRack", server.rack);

            setText("viewRackU", server.rack_u);

            /* =================================================
               OPERATIONAL
               ================================================= */

            setText("viewOperationalStatus", server.operational_status);

            /* =================================================
               ADDITIONAL INFORMATION
               ================================================= */

            setText("viewDescription", asset.description);

            setText("viewNotes", server.notes);

            openDialog(viewModal);
        } catch (error) {
            console.error("Failed to load server:", error);

            /*
             * No browser alert.
             * Error is intentionally logged
             * to DevTools Console only.
             */
        }
    }

    /* =====================================================
       DELETE SERVER
       ===================================================== */

    document
        .querySelectorAll('.server-action[data-action="delete"]')
        .forEach((button) => {
            button.addEventListener("click", () => {
                if (!deleteModal) {
                    return;
                }

                const deleteUrl = button.dataset.deleteUrl || "";

                const serverCode = button.dataset.serverCode || "Server";

                if (deleteTarget) {
                    deleteTarget.textContent = serverCode;
                }

                if (deleteForm) {
                    deleteForm.action = deleteUrl;

                    deleteForm.method = "POST";
                }

                openDialog(deleteModal);
            });
        });

    /* =====================================================
       ACTION BUTTONS
       ===================================================== */

    serverPage.querySelectorAll(".server-action").forEach((button) => {
        button.addEventListener("click", async () => {
            const serverId = button.dataset.serverId;

            const action = button.dataset.action;

            if (!serverId) {
                return;
            }

            if (action === "view") {
                await viewServer(serverId);
            }

            if (action === "edit") {
                await editServer(serverId);
            }
        });
    });

    /* =====================================================
       SEARCH & FILTER
       ===================================================== */

    const serverSearch = document.getElementById("serverSearch");

    const serverStatusFilter = document.getElementById("serverStatusFilter");

    const serverRows = Array.from(serverPage.querySelectorAll(".server-row"));

    const serverResultCount = document.getElementById("serverResultCount");

    const serverSummaryCards = serverPage.querySelectorAll(".servers-stat");

    let currentServerFilter = "all";

    function filterServers() {
        const searchValue = (serverSearch?.value || "").trim().toLowerCase();

        const selectedStatus = (
            serverStatusFilter?.value || "all"
        ).toLowerCase();

        let visibleServers = 0;

        serverRows.forEach((row) => {
            const searchText = (row.dataset.search || "").toLowerCase();

            const status = (row.dataset.status || "").toLowerCase();

            const matchesSearch =
                searchValue === "" || searchText.includes(searchValue);

            const matchesStatus =
                selectedStatus === "all" || status === selectedStatus;

            const matchesSummary =
                currentServerFilter === "all" || status === currentServerFilter;

            const shouldShow = matchesSearch && matchesStatus && matchesSummary;

            row.style.display = shouldShow ? "" : "none";

            if (shouldShow) {
                visibleServers++;
            }
        });

        if (serverResultCount) {
            serverResultCount.textContent = `Showing ${visibleServers} server(s)`;
        }
    }

    /* =====================================================
       SEARCH INPUT
       ===================================================== */

    if (serverSearch) {
        serverSearch.addEventListener("input", filterServers);
    }

    /* =====================================================
       STATUS FILTER
       ===================================================== */

    if (serverStatusFilter) {
        serverStatusFilter.addEventListener("change", () => {
            currentServerFilter = serverStatusFilter.value || "all";

            serverSummaryCards.forEach((card) => {
                card.classList.remove("active");
            });

            const selectedCard = serverPage.querySelector(
                `.servers-stat[data-filter-type="${currentServerFilter}"]`,
            );

            if (selectedCard) {
                selectedCard.classList.add("active");
            }

            filterServers();
        });
    }

    /* =====================================================
       SUMMARY CARDS
       ===================================================== */

    serverSummaryCards.forEach((card) => {
        card.addEventListener("click", () => {
            currentServerFilter = card.dataset.filterType || "all";

            serverSummaryCards.forEach((item) => {
                item.classList.remove("active");
            });

            card.classList.add("active");

            if (serverStatusFilter) {
                serverStatusFilter.value = currentServerFilter;
            }

            filterServers();
        });
    });

    /* =====================================================
       INITIAL FILTER
       ===================================================== */

    filterServers();
});
