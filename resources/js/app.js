import "../css/app.css";
import "../css/modal-template.css";

import "../css/locations.css";
import "../css/location-detail.css";
import "../css/providers.css";
import "../css/racks.css";
import "../css/switches.css";
import "../css/servers.css";
import "../css/olts.css";
import "../css/equipments.css";

import "./racks";
import "./olts";
import "./switches";

document.addEventListener("DOMContentLoaded", () => {
    /*
    |--------------------------------------------------------------------------
    | ROUTER PAGE
    |--------------------------------------------------------------------------
    */

    const routerPage = document.querySelector(".routers-page");

    if (routerPage) {
        const searchInput = document.getElementById("routerSearch");
        const roleFilter = document.getElementById("routerRoleFilter");
        const lifecycleFilter = document.getElementById(
            "routerLifecycleFilter",
        );

        const routerRows = Array.from(
            routerPage.querySelectorAll(".router-row"),
        );

        const visibleCount = document.getElementById("visibleRoutersCount");

        const summaryChips = routerPage.querySelectorAll(
            ".router-summary-chip",
        );

        let currentSummaryFilter = "all";

        function filterRouters() {
            const searchValue = (searchInput?.value || "").trim().toLowerCase();

            const selectedRole = (roleFilter?.value || "all").toLowerCase();

            const selectedLifecycle = (
                lifecycleFilter?.value || "all"
            ).toLowerCase();

            let visibleRows = 0;

            routerRows.forEach((row) => {
                const searchText = (row.dataset.search || "").toLowerCase();

                const role = (row.dataset.role || "").toLowerCase();

                const lifecycle = (row.dataset.status || "").toLowerCase();

                const matchesSearch =
                    searchValue === "" || searchText.includes(searchValue);

                const matchesRole =
                    selectedRole === "all" || role === selectedRole;

                const matchesLifecycle =
                    selectedLifecycle === "all" ||
                    lifecycle === selectedLifecycle;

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
                    visibleRows++;
                }
            });

            if (visibleCount) {
                visibleCount.textContent = visibleRows;
            }
        }

        if (searchInput) {
            searchInput.addEventListener("input", filterRouters);
        }

        if (roleFilter) {
            roleFilter.addEventListener("change", filterRouters);
        }

        if (lifecycleFilter) {
            lifecycleFilter.addEventListener("change", filterRouters);
        }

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

                filterRouters();
            });
        });

        filterRouters();
    }

    /*
    |--------------------------------------------------------------------------
    | SERVER PAGE
    |--------------------------------------------------------------------------
    */

    const serverPage = document.querySelector(".servers-page");

    if (!serverPage) {
        return;
    }

    /*
    |--------------------------------------------------------------------------
    | ADD SERVER MODAL
    |--------------------------------------------------------------------------
    */

    const addServerModal = document.getElementById("addServerModal");

    const openAddServerModal = document.getElementById("openAddServerModal");

    const closeAddServerModal = document.getElementById("closeAddServerModal");

    const cancelAddServer = document.getElementById("cancelAddServer");

    if (openAddServerModal && addServerModal) {
        openAddServerModal.addEventListener("click", () => {
            const serverForm = document.getElementById("serverForm");
            const serverFormMethod =
                document.getElementById("serverFormMethod");

            const serverModalTitle =
                document.getElementById("serverModalTitle");

            const serverModalSubtitle = document.getElementById(
                "serverModalSubtitle",
            );

            const serverFormSubmit =
                document.getElementById("serverFormSubmit");

            // Reset form
            serverForm.reset();

            // Kembalikan ke mode ADD
            serverForm.action = "/servers";
            serverFormMethod.value = "POST";

            // Kembalikan tampilan modal
            serverModalTitle.textContent = "Add Server";

            serverModalSubtitle.textContent =
                "Register a new physical server asset.";

            serverFormSubmit.textContent = "Create Server";

            addServerModal.showModal();
        });
    }

    if (closeAddServerModal && addServerModal) {
        closeAddServerModal.addEventListener("click", () => {
            addServerModal.close();
        });
    }

    if (cancelAddServer && addServerModal) {
        cancelAddServer.addEventListener("click", () => {
            addServerModal.close();
        });
    }

    /*
    |--------------------------------------------------------------------------
    | ADD SERVER MODAL BACKDROP
    |--------------------------------------------------------------------------
    */

    if (addServerModal) {
        addServerModal.addEventListener("click", (event) => {
            const rect = addServerModal.getBoundingClientRect();

            const clickedInside =
                event.clientX >= rect.left &&
                event.clientX <= rect.right &&
                event.clientY >= rect.top &&
                event.clientY <= rect.bottom;

            if (!clickedInside) {
                addServerModal.close();
            }
        });
    }

    /*
    |--------------------------------------------------------------------------
    | VIEW SERVER MODAL
    |--------------------------------------------------------------------------
    */

    const viewServerModal = document.getElementById("viewServerModal");

    const closeViewServerModal = document.getElementById(
        "closeViewServerModal",
    );

    const closeViewServerModalFooter = document.getElementById(
        "closeViewServerModalFooter",
    );

    function closeViewModal() {
        if (viewServerModal && viewServerModal.open) {
            viewServerModal.close();
        }
    }

    if (closeViewServerModal) {
        closeViewServerModal.addEventListener("click", closeViewModal);
    }

    if (closeViewServerModalFooter) {
        closeViewServerModalFooter.addEventListener("click", closeViewModal);
    }

    /*
    |--------------------------------------------------------------------------
    | VIEW SERVER
    |--------------------------------------------------------------------------
    */

    async function viewServer(serverId) {
        if (!viewServerModal) {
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

            const displayValue = (value) => {
                if (value === null || value === undefined || value === "") {
                    return "—";
                }

                return value;
            };

            document.getElementById("viewServerTitle").textContent =
                displayValue(asset.name);

            document.getElementById("viewServerSubtitle").textContent =
                displayValue(asset.asset_code);

            document.getElementById("viewAssetCode").textContent = displayValue(
                asset.asset_code,
            );

            document.getElementById("viewAssetName").textContent = displayValue(
                asset.name,
            );

            document.getElementById("viewSerialNumber").textContent =
                displayValue(asset.serial_number);

            document.getElementById("viewLifecycle").textContent = displayValue(
                asset.status,
            );

            document.getElementById("viewLocation").textContent = displayValue(
                asset.location?.name,
            );

            document.getElementById("viewProvider").textContent = displayValue(
                asset.provider?.name,
            );

            document.getElementById("viewHostname").textContent = displayValue(
                server.hostname,
            );

            document.getElementById("viewVendor").textContent = displayValue(
                server.vendor,
            );

            document.getElementById("viewModel").textContent = displayValue(
                server.model,
            );

            document.getElementById("viewCpu").textContent = displayValue(
                server.cpu,
            );

            document.getElementById("viewCpuCores").textContent = displayValue(
                server.cpu_cores,
            );

            document.getElementById("viewRam").textContent = displayValue(
                server.ram,
            );

            document.getElementById("viewStorage").textContent = displayValue(
                server.storage,
            );

            document.getElementById("viewRaid").textContent = displayValue(
                server.raid,
            );

            document.getElementById("viewOs").textContent = displayValue(
                server.os,
            );

            document.getElementById("viewOsVersion").textContent = displayValue(
                server.os_version,
            );

            document.getElementById("viewManagementIp").textContent =
                displayValue(server.management_ip);

            document.getElementById("viewRack").textContent = displayValue(
                server.rack,
            );

            document.getElementById("viewRackU").textContent = displayValue(
                server.rack_u,
            );

            document.getElementById("viewOperationalStatus").textContent =
                displayValue(server.operational_status);

            document.getElementById("viewDescription").textContent =
                displayValue(asset.description);

            document.getElementById("viewNotes").textContent = displayValue(
                server.notes,
            );

            viewServerModal.showModal();
        } catch (error) {
            console.error("Failed to load server:", error);
        }
    }

    /*
|--------------------------------------------------------------------------
| SERVER ACTION BUTTONS
|--------------------------------------------------------------------------
*/

    const serverActionButtons = serverPage.querySelectorAll(
        ".server-action, .action-btn",
    );

    serverActionButtons.forEach((button) => {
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
    /*
|--------------------------------------------------------------------------
| DELETE SERVER
|--------------------------------------------------------------------------
*/
    /*
|--------------------------------------------------------------------------
| DELETE SERVER
|--------------------------------------------------------------------------
*/

    async function deleteServer(serverId, deleteUrl) {
        const confirmed = window.confirm(
            "Apakah kamu yakin ingin menghapus server ini?",
        );

        if (!confirmed) {
            return;
        }

        try {
            const csrfToken = document
                .querySelector('meta[name="csrf-token"]')
                ?.getAttribute("content");

            if (!csrfToken) {
                throw new Error("CSRF token tidak ditemukan di halaman.");
            }

            if (!deleteUrl) {
                throw new Error("Delete URL tidak ditemukan.");
            }

            console.log("DELETE SERVER");
            console.log("Server ID:", serverId);
            console.log("Delete URL:", deleteUrl);

            const formData = new FormData();

            formData.append("_method", "DELETE");
            formData.append("_token", csrfToken);

            const response = await fetch(deleteUrl, {
                method: "POST",
                headers: {
                    Accept: "application/json",
                    "X-Requested-With": "XMLHttpRequest",
                },
                body: formData,
            });

            console.log("DELETE response status:", response.status);

            if (!response.ok) {
                const responseText = await response.text();

                console.error("DELETE response:", responseText);

                throw new Error(`HTTP ${response.status}`);
            }

            window.location.reload();
        } catch (error) {
            console.error("Failed to delete server:", error);

            alert(`Gagal menghapus server.\n\n${error.message}`);
        }
    }
    /*
|--------------------------------------------------------------------------
| SERVER FILTER
|--------------------------------------------------------------------------
*/

    const serverSearch = document.getElementById("serverSearch");
    const serverStatusFilter = document.getElementById("serverStatusFilter");

    const serverRows = Array.from(serverPage.querySelectorAll(".server-row"));

    const serverResultCount = document.getElementById("serverResultCount");

    const serverSummaryCards = serverPage.querySelectorAll(".servers-stat");

    let currentServerFilter = "all";

    /*
|--------------------------------------------------------------------------
| FILTER FUNCTION
|--------------------------------------------------------------------------
*/

    function filterServers() {
        const searchValue = (serverSearch?.value || "").trim().toLowerCase();

        const selectedStatus = (
            serverStatusFilter?.value || "all"
        ).toLowerCase();

        let visibleServers = 0;

        serverRows.forEach((row) => {
            const searchText = (row.dataset.search || "").toLowerCase();

            const status = (row.dataset.status || "").toLowerCase();

            /*
        |--------------------------------------------------------------------------
        | SEARCH
        |--------------------------------------------------------------------------
        */

            const matchesSearch =
                searchValue === "" || searchText.includes(searchValue);

            /*
        |--------------------------------------------------------------------------
        | DROPDOWN STATUS
        |--------------------------------------------------------------------------
        */

            const matchesStatus =
                selectedStatus === "all" || status === selectedStatus;

            /*
        |--------------------------------------------------------------------------
        | SUMMARY CARD
        |--------------------------------------------------------------------------
        */

            const matchesSummary =
                currentServerFilter === "all" || status === currentServerFilter;

            /*
        |--------------------------------------------------------------------------
        | FINAL RESULT
        |--------------------------------------------------------------------------
        */

            const shouldShow = matchesSearch && matchesStatus && matchesSummary;

            row.style.display = shouldShow ? "" : "none";

            if (shouldShow) {
                visibleServers++;
            }
        });

        /*
    |--------------------------------------------------------------------------
    | RESULT COUNT
    |--------------------------------------------------------------------------
    */

        if (serverResultCount) {
            serverResultCount.textContent = `Showing ${visibleServers} server(s)`;
        }
    }

    /*
|--------------------------------------------------------------------------
| SEARCH
|--------------------------------------------------------------------------
*/

    if (serverSearch) {
        serverSearch.addEventListener("input", filterServers);
    }

    /*
|--------------------------------------------------------------------------
| STATUS DROPDOWN
|--------------------------------------------------------------------------
*/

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

    /*
|--------------------------------------------------------------------------
| SUMMARY CARDS
|--------------------------------------------------------------------------
*/

    serverSummaryCards.forEach((card) => {
        card.addEventListener("click", () => {
            currentServerFilter = card.dataset.filterType || "all";

            /*
        |--------------------------------------------------------------------------
        | ACTIVE CARD
        |--------------------------------------------------------------------------
        */

            serverSummaryCards.forEach((item) => {
                item.classList.remove("active");
            });

            card.classList.add("active");

            /*
        |--------------------------------------------------------------------------
        | SYNCHRONIZE DROPDOWN
        |--------------------------------------------------------------------------
        */

            if (serverStatusFilter) {
                serverStatusFilter.value = currentServerFilter;
            }

            filterServers();
        });
    });

    /*
|--------------------------------------------------------------------------
| INITIAL FILTER
|--------------------------------------------------------------------------
*/

    filterServers();
    /*
|--------------------------------------------------------------------------
| EDIT SERVER
|--------------------------------------------------------------------------
*/

    async function editServer(serverId) {
        if (!addServerModal) {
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

            /*
        |--------------------------------------------------------------------------
        | FORM ELEMENTS
        |--------------------------------------------------------------------------
        */

            const serverForm = document.getElementById("serverForm");
            const serverFormMethod =
                document.getElementById("serverFormMethod");

            const serverModalTitle =
                document.getElementById("serverModalTitle");

            const serverModalSubtitle = document.getElementById(
                "serverModalSubtitle",
            );

            const serverFormSubmit =
                document.getElementById("serverFormSubmit");

            /*
        |--------------------------------------------------------------------------
        | CHANGE MODAL MODE
        |--------------------------------------------------------------------------
        */

            serverModalTitle.textContent = "Edit Server";

            serverModalSubtitle.textContent =
                "Update physical server asset information.";

            serverFormSubmit.textContent = "Save Changes";

            /*
        |--------------------------------------------------------------------------
        | CHANGE FORM ACTION
        |--------------------------------------------------------------------------
        */

            serverForm.action = `/servers/${serverId}`;

            serverFormMethod.value = "PUT";

            /*
        |--------------------------------------------------------------------------
        | ASSET INFORMATION
        |--------------------------------------------------------------------------
        */

            document.getElementById("asset_code").value =
                asset.asset_code || "";

            document.getElementById("asset_name").value = asset.name || "";

            document.getElementById("serial_number").value =
                asset.serial_number || "";

            document.getElementById("status").value = asset.status || "";

            document.getElementById("location_id").value =
                asset.location_id || "";

            document.getElementById("provider_id").value =
                asset.provider_id || "";

            document.getElementById("description").value =
                asset.description || "";

            /*
        |--------------------------------------------------------------------------
        | SERVER INFORMATION
        |--------------------------------------------------------------------------
        */

            document.getElementById("hostname").value = server.hostname || "";

            document.getElementById("vendor").value = server.vendor || "";

            document.getElementById("model").value = server.model || "";

            /*
        |--------------------------------------------------------------------------
        | COMPUTE
        |--------------------------------------------------------------------------
        */

            document.getElementById("cpu").value = server.cpu || "";

            document.getElementById("cpu_cores").value = server.cpu_cores || "";

            document.getElementById("ram").value = server.ram || "";

            document.getElementById("storage").value = server.storage || "";

            document.getElementById("raid").value = server.raid || "";

            /*
        |--------------------------------------------------------------------------
        | OPERATING SYSTEM
        |--------------------------------------------------------------------------
        */

            document.getElementById("os").value = server.os || "";

            document.getElementById("os_version").value =
                server.os_version || "";

            /*
        |--------------------------------------------------------------------------
        | NETWORK
        |--------------------------------------------------------------------------
        */

            document.getElementById("management_ip").value =
                server.management_ip || "";

            /*
        |--------------------------------------------------------------------------
        | PHYSICAL LOCATION
        |--------------------------------------------------------------------------
        */

            document.getElementById("rack").value = server.rack || "";

            document.getElementById("rack_u").value = server.rack_u || "";

            /*
        |--------------------------------------------------------------------------
        | OPERATIONAL
        |--------------------------------------------------------------------------
        */

            document.getElementById("operational_status").value =
                server.operational_status || "";

            document.getElementById("notes").value = server.notes || "";

            /*
        |--------------------------------------------------------------------------
        | OPEN MODAL
        |--------------------------------------------------------------------------
        */

            addServerModal.showModal();
        } catch (error) {
            console.error("Failed to load server for edit:", error);
        }
    }

    /*
    |--------------------------------------------------------------------------
    | VIEW MODAL BACKDROP
    |--------------------------------------------------------------------------
    */

    if (viewServerModal) {
        viewServerModal.addEventListener("click", (event) => {
            const rect = viewServerModal.getBoundingClientRect();

            const clickedInside =
                event.clientX >= rect.left &&
                event.clientX <= rect.right &&
                event.clientY >= rect.top &&
                event.clientY <= rect.bottom;

            if (!clickedInside) {
                viewServerModal.close();
            }
        });
    }

    /**
     * NETASSET — Dashboard
     * Page-specific JavaScript
     */

    document.addEventListener("DOMContentLoaded", () => {
        initDashboard();
    });

    function initDashboard() {
        initDashboardCards();
    }

    /**
     * Dashboard card interactions
     */
    function initDashboardCards() {
        const cards = document.querySelectorAll(
            ".dashboard-category-card, .dashboard-master-card",
        );

        cards.forEach((card) => {
            card.addEventListener("mouseenter", () => {
                card.classList.add("is-hovered");
            });

            card.addEventListener("mouseleave", () => {
                card.classList.remove("is-hovered");
            });
        });
    }

    /* =========================================================
   NETASSET — GLOBAL MODAL SYSTEM
========================================================= */

    document.querySelectorAll("[data-modal-close]").forEach((button) => {
        button.addEventListener("click", () => {
            const modalId = button.dataset.modalClose;
            const modal = document.getElementById(modalId);

            if (modal?.open) {
                modal.close();
            }
        });
    });

    document.querySelectorAll("dialog").forEach((modal) => {
        modal.addEventListener("click", (event) => {
            const rect = modal.getBoundingClientRect();

            const clickedInside =
                event.clientX >= rect.left &&
                event.clientX <= rect.right &&
                event.clientY >= rect.top &&
                event.clientY <= rect.bottom;

            if (!clickedInside) {
                modal.close();
            }
        });
    });
});

/* =========================================================
   NETASSET — GLOBAL MODAL SYSTEM
========================================================= */

document.addEventListener("DOMContentLoaded", () => {
    document.querySelectorAll("[data-modal-close]").forEach((button) => {
        button.addEventListener("click", () => {
            const modalId = button.dataset.modalClose;
            const modal = document.getElementById(modalId);

            if (modal?.open) {
                modal.close();
            }
        });
    });

    document
        .querySelectorAll(
            ".netasset-view-modal, .netasset-form-modal, .netasset-delete-modal",
        )
        .forEach((modal) => {
            modal.addEventListener("click", (event) => {
                const rect = modal.getBoundingClientRect();

                const clickedInside =
                    event.clientX >= rect.left &&
                    event.clientX <= rect.right &&
                    event.clientY >= rect.top &&
                    event.clientY <= rect.bottom;

                if (!clickedInside && modal.open) {
                    modal.close();
                }
            });
        });
});

import "../css/app.css";

import "../css/modal-template.css";

import "../css/locations.css";

import "../css/location-detail.css";

import "../css/providers.css";

import "../css/switches.css";

import "../css/servers.css";

import "../css/olts.css";

import "../css/equipments.css";

import "./olts";

import "./switches";

document.addEventListener("DOMContentLoaded", () => {
    /*
    |--------------------------------------------------------------------------
    | ROUTER PAGE
    |--------------------------------------------------------------------------
    */

    const routerPage = document.querySelector(".routers-page");

    if (routerPage) {
        const searchInput = document.getElementById("routerSearch");

        const roleFilter = document.getElementById("routerRoleFilter");

        const lifecycleFilter = document.getElementById(
            "routerLifecycleFilter",
        );

        const routerRows = Array.from(
            routerPage.querySelectorAll(".router-row"),
        );

        const visibleCount = document.getElementById("visibleRoutersCount");

        const summaryChips = routerPage.querySelectorAll(
            ".router-summary-chip",
        );

        let currentSummaryFilter = "all";

        function filterRouters() {
            const searchValue = (searchInput?.value || "").trim().toLowerCase();

            const selectedRole = (roleFilter?.value || "all").toLowerCase();

            const selectedLifecycle = (
                lifecycleFilter?.value || "all"
            ).toLowerCase();

            let visibleRows = 0;

            routerRows.forEach((row) => {
                const searchText = (row.dataset.search || "").toLowerCase();

                const role = (row.dataset.role || "").toLowerCase();

                const lifecycle = (row.dataset.status || "").toLowerCase();

                const matchesSearch =
                    searchValue === "" || searchText.includes(searchValue);

                const matchesRole =
                    selectedRole === "all" || role === selectedRole;

                const matchesLifecycle =
                    selectedLifecycle === "all" ||
                    lifecycle === selectedLifecycle;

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
                    visibleRows++;
                }
            });

            if (visibleCount) {
                visibleCount.textContent = visibleRows;
            }
        }

        if (searchInput) {
            searchInput.addEventListener("input", filterRouters);
        }

        if (roleFilter) {
            roleFilter.addEventListener("change", filterRouters);
        }

        if (lifecycleFilter) {
            lifecycleFilter.addEventListener("change", filterRouters);
        }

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

                filterRouters();
            });
        });

        filterRouters();
    }

    /*
    |--------------------------------------------------------------------------
    | DASHBOARD
    |--------------------------------------------------------------------------
    */

    initDashboard();

    function initDashboard() {
        initDashboardCards();
    }

    function initDashboardCards() {
        const cards = document.querySelectorAll(
            ".dashboard-category-card, .dashboard-master-card",
        );

        cards.forEach((card) => {
            card.addEventListener("mouseenter", () => {
                card.classList.add("is-hovered");
            });

            card.addEventListener("mouseleave", () => {
                card.classList.remove("is-hovered");
            });
        });
    }
});

/* =========================================================
   NETASSET — GLOBAL MODAL SYSTEM
========================================================= */

document.addEventListener("DOMContentLoaded", () => {
    /*
     * Close buttons
     */

    document.querySelectorAll("[data-modal-close]").forEach((button) => {
        button.addEventListener("click", () => {
            const modalId = button.dataset.modalClose;

            const modal = document.getElementById(modalId);

            if (modal?.open) {
                modal.close();
            }
        });
    });

    /*
     * Click outside
     *
     * Only NETASSET master modals.
     */

    document
        .querySelectorAll(
            ".netasset-view-modal, .netasset-form-modal, .netasset-delete-modal",
        )
        .forEach((modal) => {
            modal.addEventListener("click", (event) => {
                const rect = modal.getBoundingClientRect();

                const clickedInside =
                    event.clientX >= rect.left &&
                    event.clientX <= rect.right &&
                    event.clientY >= rect.top &&
                    event.clientY <= rect.bottom;

                if (!clickedInside && modal.open) {
                    modal.close();
                }
            });
        });
});
