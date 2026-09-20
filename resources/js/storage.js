/* =========================================================
   NETASSET — STORAGE PAGE
   Storage-specific JavaScript
   ========================================================= */

document.addEventListener("DOMContentLoaded", () => {
    "use strict";

    /* =====================================================
       ELEMENTS
       Matches storage/index.blade.php
    ===================================================== */

    const searchInput = document.getElementById("storageSearch");

    const typeFilter = document.getElementById("storageTypeFilter");

    const table = document.getElementById("storageTable");

    const noResultsRow = document.getElementById("storageNoResultsRow");

    const statCards = document.querySelectorAll(
        ".storage-stat-card[data-storage-type]",
    );

    /* =====================================================
       STORAGE DATA
       Blade provides:

       const storageData = @json($storages);

       before loading this JS.
    ===================================================== */

    const storages =
        typeof storageData !== "undefined" && Array.isArray(storageData)
            ? storageData
            : [];

    /* =====================================================
       HELPERS
    ===================================================== */

    function normalize(value) {
        return String(value ?? "")
            .toLowerCase()
            .trim();
    }

    function getStorageRows() {
        if (!table) {
            return [];
        }

        return Array.from(
            table.querySelectorAll("tbody tr[data-storage-type]"),
        );
    }

    function getSelectedType() {
        return normalize(typeFilter ? typeFilter.value : "");
    }

    /* =====================================================
       ACTIVE STAT CARD
       ===================================================== */

    function setActiveStatCard(selectedType) {
        statCards.forEach((card) => {
            const cardType = normalize(card.dataset.storageType);

            const isActive = cardType === selectedType;

            card.classList.toggle("is-active", isActive);
        });
    }

    /* =====================================================
       FILTER TABLE
       Search + Storage Type
    ===================================================== */

    function updateVisibleState() {
        if (!table) {
            return;
        }

        const query = normalize(searchInput ? searchInput.value : "");

        const selectedType = getSelectedType();

        const rows = getStorageRows();

        let visibleRows = 0;

        rows.forEach((row) => {
            const rowType = normalize(row.dataset.storageType);

            const rowSearch = normalize(
                row.dataset.storageSearch || row.textContent,
            );

            const matchesSearch = !query || rowSearch.includes(query);

            const matchesType = !selectedType || rowType === selectedType;

            const visible = matchesSearch && matchesType;

            /*
             * hidden lebih aman daripada
             * style.display karena tidak
             * merusak table layout.
             */

            row.hidden = !visible;

            if (visible) {
                visibleRows++;
            }
        });

        /* =================================================
           NO RESULTS
        ================================================= */

        if (noResultsRow) {
            noResultsRow.hidden = visibleRows !== 0;
        }

        /* =================================================
           ACTIVE CARD
        ================================================= */

        setActiveStatCard(selectedType);
    }

    /* =====================================================
       SET TYPE FILTER
       ===================================================== */

    function applyType(type) {
        const normalizedType = normalize(type);

        if (!typeFilter) {
            return;
        }

        /*
         * Find the real option so
         * "NVMe", "Other", etc.
         * keep Blade's original casing.
         */

        const option = Array.from(typeFilter.options).find(
            (item) => normalize(item.value) === normalizedType,
        );

        if (option) {
            typeFilter.value = option.value;
        } else {
            typeFilter.value = "";
        }

        updateVisibleState();
    }

    /* =====================================================
       SEARCH
       ===================================================== */

    if (searchInput) {
        searchInput.addEventListener("input", () => {
            updateVisibleState();
        });

        /*
         * Support browser search-clear
         * button.
         */

        searchInput.addEventListener("search", () => {
            updateVisibleState();
        });
    }

    /* =====================================================
       TYPE DROPDOWN
       ===================================================== */

    if (typeFilter) {
        typeFilter.addEventListener("change", () => {
            updateVisibleState();
        });
    }

    /* =====================================================
       STAT CARD FILTER
       
       TOTAL
       HDD
       SSD
       NVMe
       SAS
       SATA
       SAN
       NAS
       Other
       ===================================================== */

    statCards.forEach((card) => {
        /*
         * Make cards keyboard accessible.
         */

        card.setAttribute("role", "button");

        card.setAttribute("tabindex", "0");

        /* =============================================
           CLICK CARD
        ============================================= */

        card.addEventListener("click", () => {
            const selectedType = card.dataset.storageType || "";

            applyType(selectedType);
        });

        /* =============================================
           KEYBOARD
        ============================================= */

        card.addEventListener("keydown", (event) => {
            if (event.key === "Enter" || event.key === " ") {
                event.preventDefault();

                card.click();
            }
        });
    });

    /* =====================================================
       ALERT AUTO DISMISS
       ===================================================== */

    const alerts = document.querySelectorAll(".page-content .alert");

    alerts.forEach((alert) => {
        setTimeout(() => {
            alert.style.transition = "opacity 0.3s ease, transform 0.3s ease";

            alert.style.opacity = "0";

            alert.style.transform = "translateY(-6px)";

            setTimeout(() => {
                alert.remove();
            }, 300);
        }, 3500);
    });

    /* =====================================================
       MODAL HELPERS
       ===================================================== */

    function closeModal(modal) {
        if (!modal) {
            return;
        }

        if (typeof modal.close === "function") {
            if (modal.open) {
                modal.close();
            }
        } else {
            modal.removeAttribute("open");
        }
    }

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

    /* =====================================================
       ADD STORAGE MODAL
       Blade:

       onclick="openStorageModal()"
       ===================================================== */

    window.openStorageModal = function () {
        const modal = document.getElementById("storageAddModal");

        openModal(modal);
    };

    window.closeStorageModal = function () {
        const modal = document.getElementById("storageAddModal");

        closeModal(modal);
    };

    /* =====================================================
       EDIT STORAGE MODAL
       Blade:

       onclick="editStorage(id)"
       ===================================================== */

    window.editStorage = function (id) {
        const modal = document.getElementById("storageEditModal" + id);

        openModal(modal);
    };

    window.closeEditStorage = function (id) {
        const modal = document.getElementById("storageEditModal" + id);

        closeModal(modal);
    };

    /* =====================================================
       DELETE STORAGE MODAL
       ===================================================== */

    window.deleteStorage = function (id) {
        const modal = document.getElementById("storageDeleteModal");

        const form = document.getElementById("storageDeleteForm");

        if (!modal || !form) {
            return;
        }

        /* =============================================
               FIND STORAGE
            ============================================= */

        const storage = storages.find(
            (item) => Number(item.storage_id) === Number(id),
        );

        /* =============================================
               DELETE RESOURCE INFO
            ============================================= */

        if (storage) {
            const code = document.getElementById("deleteStorageCode");

            const name = document.getElementById("deleteStorageName");

            if (code) {
                code.textContent = storage.asset
                    ? storage.asset.asset_code
                    : "#" + storage.storage_id;
            }

            if (name) {
                name.textContent = storage.asset
                    ? storage.asset.name
                    : "Storage Resource #" + storage.storage_id;
            }
        }

        /* =============================================
               DELETE FORM ACTION
            ============================================= */

        form.action = "/storage/" + encodeURIComponent(id);

        openModal(modal);
    };

    window.closeDeleteStorage = function () {
        const modal = document.getElementById("storageDeleteModal");

        closeModal(modal);
    };

    /* =====================================================
       VIEW STORAGE
       ===================================================== */

    window.viewStorage = function (id) {
        const storage = storages.find(
            (item) => Number(item.storage_id) === Number(id),
        );

        if (!storage) {
            return;
        }

        const content = document.getElementById("storageViewContent");

        const modal = document.getElementById("storageViewModal");

        if (!content || !modal) {
            return;
        }

        /* =============================================
               CAPACITY
            ============================================= */

        const capacity = Number(storage.capacity_gb || 0);

        /* =============================================
               USED
            ============================================= */

        const used = Number(storage.used_gb || 0);

        /* =============================================
               USAGE
            ============================================= */

        const usage = capacity > 0 ? Math.min(100, (used / capacity) * 100) : 0;

        /* =============================================
               ASSET
            ============================================= */

        const assetCode = storage.asset ? storage.asset.asset_code : "—";

        const assetName = storage.asset ? storage.asset.name : "—";

        const description = storage.description || "—";

        /* =============================================
               VIEW CONTENT
            ============================================= */

        content.innerHTML = `

                <div class="detail-section">

                    <div class="detail-section-title">
                        CORE INFORMATION
                    </div>


                    <div class="detail-grid-inner">

                        <div class="detail-item">

                            <span class="detail-label">
                                STORAGE ID
                            </span>

                            <span class="detail-value mono-cell">
                                #${storage.storage_id}
                            </span>

                        </div>


                        <div class="detail-item">

                            <span class="detail-label">
                                ASSET CODE
                            </span>

                            <span class="detail-value mono-cell">
                                ${escapeHtml(assetCode)}
                            </span>

                        </div>


                        <div class="detail-item">

                            <span class="detail-label">
                                ASSET NAME
                            </span>

                            <span class="detail-value">
                                ${escapeHtml(assetName)}
                            </span>

                        </div>


                        <div class="detail-item">

                            <span class="detail-label">
                                STORAGE TYPE
                            </span>

                            <span class="detail-value">
                                ${escapeHtml(storage.storage_type || "—")}
                            </span>

                        </div>


                        <div class="detail-item">

                            <span class="detail-label">
                                CAPACITY
                            </span>

                            <span class="detail-value mono-cell">
                                ${capacity.toFixed(2)} GB
                            </span>

                        </div>


                        <div class="detail-item">

                            <span class="detail-label">
                                USED
                            </span>

                            <span class="detail-value mono-cell">
                                ${used.toFixed(2)} GB
                            </span>

                        </div>


                        <div class="detail-item">

                            <span class="detail-label">
                                USAGE
                            </span>

                            <span class="detail-value mono-cell">
                                ${usage.toFixed(1)}%
                            </span>

                        </div>


                        <div class="detail-item">

                            <span class="detail-label">
                                RAID TYPE
                            </span>

                            <span class="detail-value">
                                ${escapeHtml(storage.raid_type || "—")}
                            </span>

                        </div>

                    </div>

                </div>


                <div class="detail-section">

                    <div class="detail-section-title">
                        ADDITIONAL INFORMATION
                    </div>


                    <div class="detail-item detail-item-full">

                        <span class="detail-label">
                            DESCRIPTION
                        </span>


                        <span class="detail-value">
                            ${escapeHtml(description)}
                        </span>

                    </div>

                </div>

            `;

        openModal(modal);
    };

    /* =====================================================
       CLOSE VIEW STORAGE
       ===================================================== */

    window.closeViewStorage = function () {
        const modal = document.getElementById("storageViewModal");

        closeModal(modal);
    };

    /* =====================================================
       HTML ESCAPE
       Prevents database values from
       being interpreted as HTML.
       ===================================================== */

    function escapeHtml(value) {
        return String(value ?? "")
            .replace(/&/g, "&amp;")
            .replace(/</g, "&lt;")
            .replace(/>/g, "&gt;")
            .replace(/"/g, "&quot;")
            .replace(/'/g, "&#039;");
    }

    /* =====================================================
       MODAL CLOSE BUTTONS
       ===================================================== */

    document.querySelectorAll("dialog.modal .modal-close").forEach((button) => {
        button.addEventListener("click", () => {
            const modal = button.closest("dialog.modal");

            closeModal(modal);
        });
    });

    /* =====================================================
       CANCEL BUTTONS
       ===================================================== */

    document
        .querySelectorAll("dialog.modal [data-modal-cancel]")
        .forEach((button) => {
            button.addEventListener("click", () => {
                const modal = button.closest("dialog.modal");

                closeModal(modal);
            });
        });

    /* =====================================================
       CLICK OUTSIDE MODAL
       ===================================================== */

    document.querySelectorAll("dialog.modal").forEach((modal) => {
        modal.addEventListener("click", (event) => {
            /*
             * Only handle clicks
             * directly on <dialog>.
             */

            if (event.target !== modal) {
                return;
            }

            const rect = modal.getBoundingClientRect();

            const clickedInside =
                event.clientX >= rect.left &&
                event.clientX <= rect.right &&
                event.clientY >= rect.top &&
                event.clientY <= rect.bottom;

            if (!clickedInside) {
                closeModal(modal);
            }
        });
    });

    /* =====================================================
       INITIAL STATE
       
       All Types = selected initially.
       No search = all rows visible.
       ===================================================== */

    updateVisibleState();
});
