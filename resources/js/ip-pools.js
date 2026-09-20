document.addEventListener("DOMContentLoaded", function () {
    const page = document.querySelector(".ip-pools-page");

    if (!page) {
        return;
    }

    /*
    |--------------------------------------------------------------------------
    | ADD MODAL
    |--------------------------------------------------------------------------
    */

    const addModal = document.getElementById("addIpPoolModal");
    const openAddButton = document.getElementById("openAddIpPoolModal");
    const closeAddButton = document.getElementById("closeAddIpPoolModal");
    const cancelAddButton = document.getElementById("cancelAddIpPool");

    if (openAddButton && addModal) {
        openAddButton.addEventListener("click", function () {
            addModal.showModal();
        });
    }

    if (closeAddButton && addModal) {
        closeAddButton.addEventListener("click", function () {
            addModal.close();
        });
    }

    if (cancelAddButton && addModal) {
        cancelAddButton.addEventListener("click", function () {
            addModal.close();
        });
    }

    /*
    |--------------------------------------------------------------------------
    | VIEW MODAL
    |--------------------------------------------------------------------------
    */

    const viewModal = document.getElementById("viewIpPoolModal");
    const closeViewButton = document.getElementById("closeViewIpPoolModal");
    const closeViewFooter = document.getElementById("closeViewIpPool");

    function closeViewModal() {
        if (viewModal && viewModal.open) {
            viewModal.close();
        }
    }

    if (closeViewButton) {
        closeViewButton.addEventListener("click", closeViewModal);
    }

    if (closeViewFooter) {
        closeViewFooter.addEventListener("click", closeViewModal);
    }

    /*
    |--------------------------------------------------------------------------
    | VIEW BUTTON
    |--------------------------------------------------------------------------
    */

    const viewButtons = page.querySelectorAll(".action-view");

    viewButtons.forEach(function (button) {
        button.addEventListener("click", async function () {
            const id = button.dataset.ipPoolId;

            if (!id) {
                console.error("IP Pool ID tidak ditemukan.");
                return;
            }

            if (!viewModal) {
                console.error("View modal tidak ditemukan.");
                return;
            }

            try {
                const response = await fetch("/ip-pools/" + id, {
                    method: "GET",
                    headers: {
                        Accept: "application/json",
                        "X-Requested-With": "XMLHttpRequest",
                    },
                });

                if (!response.ok) {
                    throw new Error("HTTP " + response.status);
                }

                const data = await response.json();

                const viewName = document.getElementById("viewPoolName");
                const viewCidr = document.getElementById("viewCidr");
                const viewDescription =
                    document.getElementById("viewDescription");
                const viewGateway = document.getElementById("viewGateway");
                const viewVlan = document.getElementById("viewVlan");
                const viewStatus = document.getElementById("viewStatus");
                const viewDns = document.getElementById("viewDnsServers");
                const viewNotes = document.getElementById("viewNotes");

                if (viewName) {
                    viewName.textContent = data.name || "-";
                }

                if (viewCidr) {
                    viewCidr.textContent = data.cidr || "-";
                }

                if (viewDescription) {
                    viewDescription.textContent = data.description || "-";
                }

                if (viewGateway) {
                    viewGateway.textContent = data.gateway || "-";
                }

                if (viewVlan) {
                    viewVlan.textContent = data.vlan_id ?? "-";
                }

                if (viewStatus) {
                    viewStatus.textContent = data.status || "-";
                }

                if (viewDns) {
                    viewDns.textContent = data.dns_servers || "-";
                }

                if (viewNotes) {
                    viewNotes.textContent = data.notes || "-";
                }

                viewModal.showModal();
            } catch (error) {
                console.error("Gagal mengambil data IP Pool:", error);
                alert("Unable to load IP Pool data.");
            }
        });
    });

    /*
    |--------------------------------------------------------------------------
    | EDIT MODAL
    |--------------------------------------------------------------------------
    */

    const editModal = document.getElementById("editIpPoolModal");
    const editForm = document.getElementById("editIpPoolForm");

    const closeEditButton = document.getElementById("closeEditIpPoolModal");

    const cancelEditButton = document.getElementById("cancelEditIpPool");

    function closeEditModal() {
        if (editModal && editModal.open) {
            editModal.close();
        }
    }

    if (closeEditButton) {
        closeEditButton.addEventListener("click", closeEditModal);
    }

    if (cancelEditButton) {
        cancelEditButton.addEventListener("click", closeEditModal);
    }

    /*
    |--------------------------------------------------------------------------
    | EDIT BUTTON
    |--------------------------------------------------------------------------
    */

    const editButtons = page.querySelectorAll(".action-edit");

    editButtons.forEach(function (button) {
        button.addEventListener("click", async function () {
            console.log("EDIT CLICKED");

            const id = button.dataset.ipPoolId;

            console.log("IP Pool ID:", id);

            if (!id) {
                console.error("IP Pool ID tidak ditemukan.");
                return;
            }

            if (!editModal) {
                console.error("Edit modal tidak ditemukan.");
                return;
            }

            if (!editForm) {
                console.error("Edit form tidak ditemukan.");
                return;
            }

            try {
                const response = await fetch("/ip-pools/" + id, {
                    method: "GET",
                    headers: {
                        Accept: "application/json",
                        "X-Requested-With": "XMLHttpRequest",
                    },
                });

                if (!response.ok) {
                    throw new Error("HTTP " + response.status);
                }

                const data = await response.json();

                console.log("IP Pool Data:", data);

                /*
                |------------------------------------------------------------------
                | FORM ACTION
                |------------------------------------------------------------------
                */

                const updateUrl = button.dataset.updateUrl || "/ip-pools/" + id;

                editForm.action = updateUrl;

                /*
                |------------------------------------------------------------------
                | FORM INPUTS
                |------------------------------------------------------------------
                */

                const nameInput = document.getElementById("edit_name");

                const cidrInput = document.getElementById("edit_cidr");

                const descriptionInput =
                    document.getElementById("edit_description");

                const statusInput = document.getElementById("edit_status");

                const gatewayInput = document.getElementById("edit_gateway");

                const vlanInput = document.getElementById("edit_vlan_id");

                const dnsInput = document.getElementById("edit_dns_servers");

                const notesInput = document.getElementById("edit_notes");

                if (nameInput) {
                    nameInput.value = data.name || "";
                }

                if (cidrInput) {
                    cidrInput.value = data.cidr || "";
                }

                if (descriptionInput) {
                    descriptionInput.value = data.description || "";
                }

                if (statusInput) {
                    statusInput.value = data.status || "active";
                }

                if (gatewayInput) {
                    gatewayInput.value = data.gateway || "";
                }

                if (vlanInput) {
                    vlanInput.value = data.vlan_id ?? "";
                }

                if (dnsInput) {
                    dnsInput.value = data.dns_servers || "";
                }

                if (notesInput) {
                    notesInput.value = data.notes || "";
                }

                /*
                |------------------------------------------------------------------
                | OPEN EDIT MODAL
                |------------------------------------------------------------------
                */

                editModal.showModal();
            } catch (error) {
                console.error("Gagal mengambil data IP Pool:", error);

                alert("Unable to load IP Pool data.");
            }
        });
    });

    /*
    |--------------------------------------------------------------------------
    | SEARCH
    |--------------------------------------------------------------------------
    */

    const searchInput = document.getElementById("ipPoolSearch");

    /*
    |--------------------------------------------------------------------------
    | STATUS FILTER
    |--------------------------------------------------------------------------
    */

    const statusFilter = document.getElementById("ipPoolStatusFilter");

    /*
    |--------------------------------------------------------------------------
    | TABLE ROWS
    |--------------------------------------------------------------------------
    */

    const rows = Array.from(page.querySelectorAll(".ip-pool-row"));

    /*
    |--------------------------------------------------------------------------
    | COUNTERS
    |--------------------------------------------------------------------------
    */

    const resultCount = document.getElementById("ipPoolResultCount");

    const footerCount = document.getElementById("ipPoolFooterCount");

    /*
    |--------------------------------------------------------------------------
    | STAT CARDS
    |--------------------------------------------------------------------------
    */

    const statCards = Array.from(page.querySelectorAll(".ip-pool-stat-card"));

    /*
    |--------------------------------------------------------------------------
    | FILTER FUNCTION
    |--------------------------------------------------------------------------
    */

    function filterIpPools() {
        const searchValue = (searchInput ? searchInput.value : "")
            .trim()
            .toLowerCase();

        const selectedStatus = (
            statusFilter ? statusFilter.value : "all"
        ).toLowerCase();

        let visibleCount = 0;

        rows.forEach(function (row) {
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

        const text = "Showing " + visibleCount + " IP pool(s)";

        if (resultCount) {
            resultCount.textContent = text;
        }

        if (footerCount) {
            footerCount.textContent = text;
        }
    }

    /*
    |--------------------------------------------------------------------------
    | SEARCH EVENT
    |--------------------------------------------------------------------------
    */

    if (searchInput) {
        searchInput.addEventListener("input", filterIpPools);
    }

    /*
|--------------------------------------------------------------------------
| STAT CARD + STATUS FILTER SYNC
|--------------------------------------------------------------------------
*/

    function updateActiveStatCard(status) {
        const selectedStatus = (status || "all").toLowerCase();

        statCards.forEach(function (card) {
            const cardStatus = (
                card.dataset.statusFilter || "all"
            ).toLowerCase();

            card.classList.toggle("active-card", cardStatus === selectedStatus);
        });
    }

    /*
|--------------------------------------------------------------------------
| STATUS FILTER EVENT
|--------------------------------------------------------------------------
*/

    if (statusFilter) {
        statusFilter.addEventListener("change", function () {
            const selectedStatus = (statusFilter.value || "all").toLowerCase();

            filterIpPools();

            updateActiveStatCard(selectedStatus);
        });
    }

    /*
|--------------------------------------------------------------------------
| STAT CARD CLICK
|--------------------------------------------------------------------------
*/

    statCards.forEach(function (card) {
        card.addEventListener("click", function () {
            const status = (card.dataset.statusFilter || "all").toLowerCase();

            /*
        | Set dropdown sesuai card
        */

            if (statusFilter) {
                statusFilter.value = status;
            }

            /*
        | Filter table
        */

            filterIpPools();

            /*
        | Update active card
        */

            updateActiveStatCard(status);
        });

        /*
    | Keyboard accessibility
    */

        card.addEventListener("keydown", function (event) {
            if (event.key === "Enter" || event.key === " ") {
                event.preventDefault();

                card.click();
            }
        });
    });

    /*
|--------------------------------------------------------------------------
| INITIAL CARD STATE
|--------------------------------------------------------------------------
*/

    if (statusFilter) {
        updateActiveStatCard(statusFilter.value || "all");
    }
    /*
    |--------------------------------------------------------------------------
    | DELETE CONFIRMATION
    |--------------------------------------------------------------------------
    */

    const deleteForms = page.querySelectorAll(".delete-ip-pool-form");

    deleteForms.forEach(function (form) {
        form.addEventListener("submit", function (event) {
            const name = form.dataset.ipPoolName || "this IP pool";

            const confirmed = window.confirm(
                "Are you sure you want to delete " + name + "?",
            );

            if (!confirmed) {
                event.preventDefault();
            }
        });
    });

    /*
    |--------------------------------------------------------------------------
    | INITIALIZE
    |--------------------------------------------------------------------------
    */

    filterIpPools();
});

/* ============================================================
   DELETE IP POOL MODAL
============================================================ */

const deleteIpPoolModal = document.getElementById("deleteIpPoolModal");
const deleteIpPoolName = document.getElementById("deleteIpPoolName");
const confirmDeleteIpPoolForm = document.getElementById(
    "confirmDeleteIpPoolForm",
);

const closeDeleteIpPoolModal = document.getElementById(
    "closeDeleteIpPoolModal",
);

const cancelDeleteIpPool = document.getElementById("cancelDeleteIpPool");

/* ============================================================
   OPEN DELETE MODAL
============================================================ */

document.querySelectorAll("[data-delete-ip-pool]").forEach((button) => {
    button.addEventListener("click", () => {
        const form = button.closest(".delete-ip-pool-form");

        if (!form) {
            return;
        }

        const poolName = form.dataset.ipPoolName || "this IP pool";

        deleteIpPoolName.textContent = poolName;

        confirmDeleteIpPoolForm.action = form.action;

        deleteIpPoolModal.showModal();
    });
});

/* ============================================================
   CLOSE DELETE MODAL
============================================================ */

function closeDeleteIpPoolDialog() {
    if (deleteIpPoolModal) {
        deleteIpPoolModal.close();
    }
}

if (closeDeleteIpPoolModal) {
    closeDeleteIpPoolModal.addEventListener("click", closeDeleteIpPoolDialog);
}

if (cancelDeleteIpPool) {
    cancelDeleteIpPool.addEventListener("click", closeDeleteIpPoolDialog);
}

/* ============================================================
   CLOSE WHEN CLICKING BACKDROP
============================================================ */

if (deleteIpPoolModal) {
    deleteIpPoolModal.addEventListener("click", (event) => {
        if (event.target === deleteIpPoolModal) {
            deleteIpPoolModal.close();
        }
    });
}
