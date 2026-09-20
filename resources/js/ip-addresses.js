document.addEventListener("DOMContentLoaded", () => {
    const page = document.querySelector(".ip-addresses-page");

    if (!page) {
        return;
    }

    /* ============================================================
   ADD IP ADDRESS MODAL
============================================================ */

    const addModal = document.getElementById("addIpAddressModal");
    const openAddButton = document.getElementById("openAddIpAddressModal");
    const closeAddButton = document.getElementById("closeAddIpAddressModal");
    const cancelAddButton = document.getElementById("cancelAddIpAddress");

    function openAddModal() {
        if (addModal) {
            addModal.showModal();
        }
    }

    function closeAddModal() {
        if (addModal?.open) {
            addModal.close();
        }
    }

    if (openAddButton) {
        openAddButton.addEventListener("click", openAddModal);
    }

    if (closeAddButton) {
        closeAddButton.addEventListener("click", closeAddModal);
    }

    if (cancelAddButton) {
        cancelAddButton.addEventListener("click", closeAddModal);
    }

    /* ============================================================
   CLOSE ADD MODAL WHEN CLICKING BACKDROP
============================================================ */

    if (addModal) {
        addModal.addEventListener("click", (event) => {
            const rect = addModal.getBoundingClientRect();

            const clickedInside =
                event.clientX >= rect.left &&
                event.clientX <= rect.right &&
                event.clientY >= rect.top &&
                event.clientY <= rect.bottom;

            if (!clickedInside) {
                closeAddModal();
            }
        });
    }

    /* ============================================================
       SEARCH
    ============================================================ */

    const searchInput = document.getElementById("ipAddressSearch");

    /* ============================================================
       STATUS FILTER
    ============================================================ */

    const statusFilter = document.getElementById("ipAddressStatusFilter");

    /* ============================================================
       IP POOL FILTER
    ============================================================ */

    const poolFilter = document.getElementById("ipAddressPoolFilter");

    /* ============================================================
       TABLE ROWS
    ============================================================ */

    const rows = Array.from(page.querySelectorAll(".ip-address-row"));

    /* ============================================================
       RESULT COUNTERS
    ============================================================ */

    const resultCount = document.getElementById("ipAddressResultCount");

    const footerCount = document.getElementById("ipAddressFooterCount");

    /* ============================================================
       STAT CARDS
    ============================================================ */

    const statCards = Array.from(
        page.querySelectorAll(".ip-address-stat-card"),
    );

    /* ============================================================
       FILTER FUNCTION
    ============================================================ */

    function filterIpAddresses() {
        const searchValue = (searchInput?.value || "").trim().toLowerCase();

        const selectedStatus = (statusFilter?.value || "all").toLowerCase();

        const selectedPool = poolFilter?.value || "all";

        let visibleCount = 0;

        rows.forEach((row) => {
            const searchText = (row.dataset.search || "").toLowerCase();

            const rowStatus = (row.dataset.status || "").toLowerCase();

            const rowPool = row.dataset.pool || "";

            const matchesSearch =
                searchValue === "" || searchText.includes(searchValue);

            const matchesStatus =
                selectedStatus === "all" || rowStatus === selectedStatus;

            const matchesPool =
                selectedPool === "all" || rowPool === selectedPool;

            const visible = matchesSearch && matchesStatus && matchesPool;

            row.style.display = visible ? "" : "none";

            if (visible) {
                visibleCount++;
            }
        });

        const text = `Showing ${visibleCount} IP address(s)`;

        if (resultCount) {
            resultCount.textContent = text;
        }

        if (footerCount) {
            footerCount.textContent = text;
        }
    }

    /* ============================================================
       SEARCH EVENT
    ============================================================ */

    if (searchInput) {
        searchInput.addEventListener("input", filterIpAddresses);
    }

    /* ============================================================
       STATUS FILTER EVENT
    ============================================================ */

    /* ============================================================
   STATUS FILTER EVENT
============================================================ */

    if (statusFilter) {
        statusFilter.addEventListener("change", () => {
            const selectedStatus = (statusFilter.value || "all").toLowerCase();

            statCards.forEach((card) => {
                const cardStatus = (
                    card.dataset.statusFilter || "all"
                ).toLowerCase();

                card.classList.toggle(
                    "active-card",
                    cardStatus === selectedStatus,
                );
            });

            filterIpAddresses();
        });
    }

    /* ============================================================
       IP POOL FILTER EVENT
    ============================================================ */

    if (poolFilter) {
        poolFilter.addEventListener("change", filterIpAddresses);
    }

    /* ============================================================
       STAT CARD FILTER
    ============================================================ */

    statCards.forEach((card) => {
        card.addEventListener("click", () => {
            const status = (card.dataset.statusFilter || "all").toLowerCase();

            if (statusFilter) {
                statusFilter.value = status;
            }

            filterIpAddresses();

            statCards.forEach((item) => {
                item.classList.remove("active-card");
            });

            card.classList.add("active-card");
        });

        card.addEventListener("keydown", (event) => {
            if (event.key === "Enter" || event.key === " ") {
                event.preventDefault();
                card.click();
            }
        });
    });

    /* ============================================================
       MODAL HELPER
    ============================================================ */

    function createModal(id, className = "ip-address-modal") {
        const existing = document.getElementById(id);

        if (existing) {
            existing.remove();
        }

        const modal = document.createElement("dialog");

        modal.id = id;
        modal.className = className;

        document.body.appendChild(modal);

        return modal;
    }

    function closeModal(modal) {
        if (modal?.open) {
            modal.close();
        }
    }

    /* ============================================================
       VIEW IP ADDRESS
    ============================================================ */

    const viewButtons = page.querySelectorAll(".action-view");

    viewButtons.forEach((button) => {
        button.addEventListener("click", async () => {
            const id = button.dataset.ipAddressId;

            if (!id) {
                return;
            }

            try {
                const response = await fetch(`/ip-addresses/${id}`, {
                    headers: {
                        Accept: "application/json",
                    },
                });

                if (!response.ok) {
                    throw new Error("Failed to load IP address.");
                }

                const ip = await response.json();

                const modal = createModal("viewIpAddressModal");

                const poolName = ip.ip_pool?.name || "—";

                const status = ip.status
                    ? ip.status.charAt(0).toUpperCase() + ip.status.slice(1)
                    : "—";

                modal.innerHTML = `
                    <div class="ip-address-modal-content">

                        <div class="ip-address-modal-header">

                            <div>
                                <h2>IP Address</h2>

                                <p>
                                    IP address resource details.
                                </p>
                            </div>

                            <button
                                type="button"
                                class="modal-close-btn view-modal-close"
                            >
                                ×
                            </button>

                        </div>

                        <div class="form-section">

                            <div class="form-section-title">
                                CORE INFORMATION
                            </div>

                            <div class="form-grid">

                                <div class="form-group">
                                    <label>IP Address</label>
                                    <div class="modal-value technical-text">
                                        ${escapeHtml(ip.address || "—")}
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label>IP Pool</label>
                                    <div class="modal-value">
                                        ${escapeHtml(poolName)}
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label>Status</label>
                                    <div class="modal-value">
                                        <span class="status-badge status-${escapeHtml(
                                            ip.status || "",
                                        )}">
                                            ${escapeHtml(status)}
                                        </span>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label>Hostname</label>
                                    <div class="modal-value">
                                        ${escapeHtml(ip.hostname || "—")}
                                    </div>
                                </div>

                                <div class="form-group form-group-full">
                                    <label>Assigned Asset ID</label>
                                    <div class="modal-value">
                                        ${escapeHtml(
                                            ip.assigned_asset_id ?? "—",
                                        )}
                                    </div>
                                </div>

                            </div>

                        </div>

                        <div class="form-section">

                            <div class="form-section-title">
                                DESCRIPTION
                            </div>

                            <div class="modal-text">
                                ${escapeHtml(ip.description || "—")}
                            </div>

                        </div>

                        <div class="form-section">

                            <div class="form-section-title">
                                NOTES
                            </div>

                            <div class="modal-text">
                                ${escapeHtml(ip.notes || "—")}
                            </div>

                        </div>

                        <div class="ip-address-modal-footer">

                            <button
                                type="button"
                                class="secondary-btn view-modal-close"
                            >
                                Close
                            </button>

                        </div>

                    </div>
                `;

                modal
                    .querySelectorAll(".view-modal-close")
                    .forEach((closeButton) => {
                        closeButton.addEventListener("click", () =>
                            closeModal(modal),
                        );
                    });

                modal.showModal();
            } catch (error) {
                console.error(error);

                alert("Unable to load IP address details.");
            }
        });
    });

    /* ============================================================
       EDIT IP ADDRESS
    ============================================================ */

    const editButtons = page.querySelectorAll(".action-edit");

    editButtons.forEach((button) => {
        button.addEventListener("click", async () => {
            const id = button.dataset.ipAddressId;

            if (!id) {
                return;
            }

            const updateUrl = `/ip-addresses/${id}`;
            const editUrl = `${updateUrl}/edit`;

            try {
                const response = await fetch(editUrl, {
                    headers: {
                        Accept: "application/json",
                    },
                });

                if (!response.ok) {
                    throw new Error("Failed to load edit form.");
                }

                const data = await response.json();

                const ip = data.ipAddress;

                const ipPools = data.ipPools || [];

                const modal = createModal("editIpAddressModal");

                modal.innerHTML = `
                    <div class="ip-address-modal-content">

                        <div class="ip-address-modal-header">

                            <div>
                                <h2>Edit IP Address</h2>

                                <p>
                                    Update IP address information.
                                </p>
                            </div>

                            <button
                                type="button"
                                class="modal-close-btn edit-modal-close"
                            >
                                ×
                            </button>

                        </div>

                        <form
                            method="POST"
                            action="${escapeHtml(updateUrl)}"
                            class="ip-address-form"
                        >

                            <input
                                type="hidden"
                                name="_token"
                                value="${escapeHtml(
                                    document.querySelector(
                                        'meta[name="csrf-token"]',
                                    )?.content || "",
                                )}"
                            >

                            <input
                                type="hidden"
                                name="_method"
                                value="PUT"
                            >

                            <div class="form-section">

                                <div class="form-section-title">
                                    CORE INFORMATION
                                </div>

                                <div class="form-grid">

                                    <div class="form-group">

                                        <label>
                                            IP Pool
                                        </label>

                                        <select
                                            name="ip_pool_id"
                                        >

                                            <option value="">
                                                No IP Pool
                                            </option>

                                            ${ipPools
                                                .map(
                                                    (pool) => `
                                                        <option
                                                            value="${pool.id}"
                                                            ${
                                                                String(
                                                                    pool.id,
                                                                ) ===
                                                                String(
                                                                    ip.ip_pool_id,
                                                                )
                                                                    ? "selected"
                                                                    : ""
                                                            }
                                                        >
                                                            ${escapeHtml(
                                                                pool.name,
                                                            )}
                                                        </option>
                                                    `,
                                                )
                                                .join("")}

                                        </select>

                                    </div>

                                    <div class="form-group">

                                        <label>
                                            IP Address
                                        </label>

                                        <input
                                            type="text"
                                            name="address"
                                            value="${escapeHtml(
                                                ip.address || "",
                                            )}"
                                            required
                                        >

                                    </div>

                                    <div class="form-group">

                                        <label>
                                            Status
                                        </label>

                                        <select
                                            name="status"
                                            required
                                        >

                                            <option
                                                value="available"
                                                ${
                                                    ip.status === "available"
                                                        ? "selected"
                                                        : ""
                                                }
                                            >
                                                Available
                                            </option>

                                            <option
                                                value="assigned"
                                                ${
                                                    ip.status === "assigned"
                                                        ? "selected"
                                                        : ""
                                                }
                                            >
                                                Assigned
                                            </option>

                                            <option
                                                value="reserved"
                                                ${
                                                    ip.status === "reserved"
                                                        ? "selected"
                                                        : ""
                                                }
                                            >
                                                Reserved
                                            </option>

                                            <option
                                                value="disabled"
                                                ${
                                                    ip.status === "disabled"
                                                        ? "selected"
                                                        : ""
                                                }
                                            >
                                                Disabled
                                            </option>

                                        </select>

                                    </div>

                                    <div class="form-group">

                                        <label>
                                            Hostname
                                        </label>

                                        <input
                                            type="text"
                                            name="hostname"
                                            value="${escapeHtml(
                                                ip.hostname || "",
                                            )}"
                                        >

                                    </div>

                                    <div class="form-group form-group-full">

                                        <label>
                                            Assigned Asset ID
                                        </label>

                                        <input
                                            type="number"
                                            name="assigned_asset_id"
                                            value="${escapeHtml(
                                                ip.assigned_asset_id ?? "",
                                            )}"
                                        >

                                    </div>

                                </div>

                            </div>

                            <div class="form-section">

                                <div class="form-section-title">
                                    DESCRIPTION
                                </div>

                                <div class="form-grid">

                                    <div class="form-group form-group-full">

                                        <label>
                                            Description
                                        </label>

                                        <textarea
                                            name="description"
                                        >${escapeHtml(
                                            ip.description || "",
                                        )}</textarea>

                                    </div>

                                </div>

                            </div>

                            <div class="form-section">

                                <div class="form-section-title">
                                    NOTES
                                </div>

                                <div class="form-grid">

                                    <div class="form-group form-group-full">

                                        <label>
                                            Notes
                                        </label>

                                        <textarea
                                            name="notes"
                                        >${escapeHtml(
                                            ip.notes || "",
                                        )}</textarea>

                                    </div>

                                </div>

                            </div>

                            <div class="ip-address-modal-footer">

                                <button
                                    type="button"
                                    class="secondary-btn edit-modal-close"
                                >
                                    Cancel
                                </button>

                                <button
                                    type="submit"
                                    class="primary-btn"
                                >
                                    Update IP Address
                                </button>

                            </div>

                        </form>

                    </div>
                `;

                modal
                    .querySelectorAll(".edit-modal-close")
                    .forEach((closeButton) => {
                        closeButton.addEventListener("click", () =>
                            closeModal(modal),
                        );
                    });

                modal.showModal();
            } catch (error) {
                console.error(error);

                alert("Unable to load IP address edit form.");
            }
        });
    });

    /* ============================================================
       DELETE CONFIRMATION
    ============================================================ */

    /* =========================================================
   DELETE IP ADDRESS MODAL
========================================================= */

    const deleteIpAddressModal = document.getElementById(
        "deleteIpAddressModal",
    );

    const deleteIpAddressValue = document.getElementById(
        "deleteIpAddressValue",
    );

    const closeDeleteIpAddressModal = document.getElementById(
        "closeDeleteIpAddressModal",
    );

    const cancelDeleteIpAddress = document.getElementById(
        "cancelDeleteIpAddress",
    );

    const confirmDeleteIpAddress = document.getElementById(
        "confirmDeleteIpAddress",
    );

    let pendingDeleteForm = null;

    /* OPEN DELETE MODAL */

    document.querySelectorAll(".delete-ip-address-form").forEach((form) => {
        form.addEventListener("submit", (event) => {
            event.preventDefault();

            pendingDeleteForm = form;

            const row = form.closest(".ip-address-row");

            const ipAddress =
                row?.querySelector(".technical-text")?.textContent?.trim() ||
                "this IP address";

            if (deleteIpAddressValue) {
                deleteIpAddressValue.textContent = ipAddress;
            }

            if (deleteIpAddressModal) {
                deleteIpAddressModal.showModal();

                document.body.style.overflow = "hidden";
            }
        });
    });

    /* CONFIRM DELETE */

    confirmDeleteIpAddress?.addEventListener("click", () => {
        if (!pendingDeleteForm) {
            return;
        }

        pendingDeleteForm.submit();
    });

    /* CLOSE */

    function closeDeleteIpAddress() {
        if (!deleteIpAddressModal) {
            return;
        }

        deleteIpAddressModal.close();

        document.body.style.overflow = "";

        pendingDeleteForm = null;
    }

    closeDeleteIpAddressModal?.addEventListener("click", closeDeleteIpAddress);

    cancelDeleteIpAddress?.addEventListener("click", closeDeleteIpAddress);

    /* CLICK OUTSIDE */

    deleteIpAddressModal?.addEventListener("click", (event) => {
        if (event.target === deleteIpAddressModal) {
            closeDeleteIpAddress();
        }
    });

    /* ESC */

    document.addEventListener("keydown", (event) => {
        if (event.key === "Escape" && deleteIpAddressModal?.open) {
            closeDeleteIpAddress();
        }
    });

    /* ============================================================
       ESCAPE HTML
    ============================================================ */

    function escapeHtml(value) {
        return String(value ?? "")
            .replace(/&/g, "&amp;")
            .replace(/</g, "&lt;")
            .replace(/>/g, "&gt;")
            .replace(/"/g, "&quot;")
            .replace(/'/g, "&#039;");
    }

    /* ============================================================
       INITIALIZE
    ============================================================ */

    filterIpAddresses();
});
