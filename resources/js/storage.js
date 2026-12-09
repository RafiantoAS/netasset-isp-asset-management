/* ============================================================
   NETASSET — STORAGE PAGE
   Storage-specific JavaScript
   ============================================================ */

document.addEventListener("DOMContentLoaded", () => {
    "use strict";

    /* =========================================================
       ELEMENTS
       ========================================================= */

    const searchInput = document.getElementById("storageSearch");
    const typeFilter = document.getElementById("storageTypeFilter");
    const table = document.getElementById("storageTable");
    const noResultsRow = document.getElementById("storageNoResultsRow");

    const statCards = Array.from(
        document.querySelectorAll(".storage-stat-card[data-storage-type]"),
    );

    // Card filter is independent from the dropdown options.
    let cardSelectedType = null;

    /* =========================================================
       STORAGE DATA AND ROUTES
       Supplied by the inline Blade script.
       ========================================================= */

    const storages =
        typeof storageData !== "undefined" && Array.isArray(storageData)
            ? storageData
            : [];

    const routes =
        typeof storageRoutes !== "undefined" && storageRoutes
            ? storageRoutes
            : {};

    const storeUrl = routes.store || "/storage";

    const updateBase = (routes.updateBase || "/storage").replace(/\/+$/, "");

    const deleteBase = (routes.deleteBase || "/storage").replace(/\/+$/, "");

    /* =========================================================
       HELPERS
       ========================================================= */

    function normalize(value) {
        return String(value ?? "")
            .trim()
            .toLowerCase();
    }

    function escapeHtml(value) {
        return String(value ?? "")
            .replace(/&/g, "&amp;")
            .replace(/</g, "&lt;")
            .replace(/>/g, "&gt;")
            .replace(/"/g, "&quot;")
            .replace(/'/g, "&#039;");
    }

    function getStorageById(id) {
        return storages.find((item) => Number(item.storage_id) === Number(id));
    }

    function getStorageRows() {
        if (!table) {
            return [];
        }

        return Array.from(
            table.querySelectorAll("tbody tr[data-storage-type]"),
        ).filter((row) => row !== noResultsRow);
    }

    function getSelectedType() {
        if (cardSelectedType !== null) {
            return cardSelectedType;
        }

        return normalize(typeFilter ? typeFilter.value : "");
    }

    function getCsrfToken() {
        const metaToken = document.querySelector('meta[name="csrf-token"]');

        if (metaToken && metaToken.content) {
            return metaToken.content;
        }

        const inputToken = document.querySelector('input[name="_token"]');

        return inputToken ? inputToken.value : "";
    }

    /* =========================================================
       MODAL HELPERS
       ========================================================= */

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

        if (typeof modal.close === "function") {
            if (modal.open) {
                modal.close();
            }
        } else {
            modal.removeAttribute("open");
        }
    }

    /* =========================================================
       STAT CARDS
       TOTAL, HDD, SSD, NVMe, SAS, SATA, SAN, NAS, OTHER
       ========================================================= */

    function isTotalCardType(type) {
        return ["", "all", "total", "all types"].includes(normalize(type));
    }

    function setActiveStatCard(selectedType) {
        const selected = normalize(selectedType);

        statCards.forEach((card) => {
            const cardType = normalize(card.dataset.storageType);

            const isTotalCard = isTotalCardType(cardType);
            const isSelectedTotal = isTotalCardType(selected);

            const isActive = isTotalCard
                ? isSelectedTotal
                : cardType === selected;

            card.classList.toggle("is-active", isActive);

            card.setAttribute("aria-pressed", isActive ? "true" : "false");
        });
    }

    function applyType(type) {
        const requestedType = normalize(type);

        // Total card resets all type filtering.
        if (isTotalCardType(requestedType)) {
            cardSelectedType = null;

            if (typeFilter) {
                typeFilter.value = "";
            }

            updateVisibleState();
            return;
        }

        // Match dropdown option by value or visible text.
        const matchingOption = typeFilter
            ? Array.from(typeFilter.options).find((option) => {
                  return (
                      normalize(option.value) === requestedType ||
                      normalize(option.textContent) === requestedType
                  );
              })
            : null;

        // Keep filtering functional even if no dropdown option matches.
        cardSelectedType = requestedType;

        if (typeFilter && matchingOption) {
            typeFilter.value = matchingOption.value;
        }

        updateVisibleState();
    }

    /* =========================================================
       SEARCH AND FILTER
       ========================================================= */

    function updateVisibleState() {
        const selectedType = getSelectedType();

        if (!table) {
            setActiveStatCard(selectedType);
            return;
        }

        const query = normalize(searchInput ? searchInput.value : "");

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

            row.hidden = !visible;

            if (visible) {
                visibleRows++;
            }
        });

        // Show the empty state only when no data rows match.
        if (noResultsRow) {
            noResultsRow.hidden = visibleRows !== 0;
        }

        setActiveStatCard(selectedType);
    }

    /* =========================================================
       SEARCH EVENTS
       ========================================================= */

    if (searchInput) {
        searchInput.addEventListener("input", updateVisibleState);

        searchInput.addEventListener("search", updateVisibleState);
    }

    /* =========================================================
       DROPDOWN FILTER EVENT
       Reset the card-specific filter when dropdown changes.
       ========================================================= */

    if (typeFilter) {
        typeFilter.addEventListener("change", () => {
            cardSelectedType = null;
            updateVisibleState();
        });
    }

    /* =========================================================
       STAT CARD EVENTS
       ========================================================= */

    statCards.forEach((card) => {
        card.setAttribute("role", "button");
        card.setAttribute("tabindex", "0");
        card.setAttribute("aria-pressed", "false");

        card.style.cursor = "pointer";

        card.addEventListener("click", (event) => {
            event.preventDefault();

            applyType(card.dataset.storageType || "");
        });

        card.addEventListener("keydown", (event) => {
            if (event.key === "Enter" || event.key === " ") {
                event.preventDefault();

                applyType(card.dataset.storageType || "");
            }
        });
    });

    /* =========================================================
       PAGE ALERTS
       ========================================================= */

    document.querySelectorAll(".page-content .alert").forEach((alert) => {
        window.setTimeout(() => {
            alert.style.transition = "opacity 0.3s ease, transform 0.3s ease";

            alert.style.opacity = "0";
            alert.style.transform = "translateY(-6px)";

            window.setTimeout(() => {
                alert.remove();
            }, 300);
        }, 3500);
    });

    /* =========================================================
       ADD STORAGE
       ========================================================= */

    window.openStorageModal = function () {
        const modal = document.getElementById("storageAddModal");
        const form = document.getElementById("storageAddForm");

        if (form) {
            form.action = storeUrl;
        }

        openModal(modal);
    };

    window.closeStorageModal = function () {
        closeModal(document.getElementById("storageAddModal"));
    };

    /* =========================================================
       EDIT STORAGE
       ========================================================= */

    window.editStorage = function (id) {
        const modal = document.getElementById("storageEditModal" + id);

        const form = document.getElementById("storageEditForm" + id);

        if (!modal || !form) {
            console.error("Storage edit modal/form not found for ID:", id);
            return;
        }

        form.action = updateBase + "/" + encodeURIComponent(id);

        openModal(modal);
    };

    window.closeEditStorage = function (id) {
        closeModal(document.getElementById("storageEditModal" + id));
    };

    /* =========================================================
       DELETE STORAGE
       ========================================================= */

    window.deleteStorage = function (id) {
        const modal = document.getElementById("storageDeleteModal");
        const form = document.getElementById("storageDeleteForm");

        if (!modal || !form || !id) {
            console.error("Storage delete modal/form or ID is missing.");
            return;
        }

        const storage = getStorageById(id);

        if (!storage) {
            console.error("Storage record was not found:", id);
            return;
        }

        const assetCode = storage.asset?.asset_code || "#" + storage.storage_id;
        const assetName =
            storage.asset?.name || "Storage Resource #" + storage.storage_id;

        const targetElement = modal.querySelector(
            ".netasset-delete-modal__target",
        );

        if (targetElement) {
            targetElement.textContent = assetCode + " — " + assetName;
        }

        // Set the existing form's actual record-specific URL.
        form.action =
            deleteBase.replace(/\/+$/, "") +
            "/" +
            encodeURIComponent(storage.storage_id);

        openModal(modal);
    };

    window.closeDeleteStorage = function () {
        closeModal(document.getElementById("storageDeleteModal"));
    };

    /* =========================================================
       DELETE CONFIRMATION
       ========================================================= */

    const deleteModal = document.getElementById("storageDeleteModal");

    const deleteConfirmButton = deleteModal
        ? deleteModal.querySelector(".netasset-delete-modal__confirm")
        : null;

    if (deleteConfirmButton) {
        deleteConfirmButton.addEventListener("click", () => {
            const id = deleteConfirmButton.dataset.storageId;

            if (!id) {
                console.error("No Storage ID selected for deletion.");
                return;
            }

            const csrfToken = getCsrfToken();

            if (!csrfToken) {
                console.error(
                    "CSRF token was not found. Check the page meta tag or form.",
                );
                return;
            }

            const form = document.createElement("form");

            form.method = "POST";

            form.action = deleteBase + "/" + encodeURIComponent(id);

            form.style.display = "none";

            const tokenInput = document.createElement("input");

            tokenInput.type = "hidden";
            tokenInput.name = "_token";
            tokenInput.value = csrfToken;

            const methodInput = document.createElement("input");

            methodInput.type = "hidden";
            methodInput.name = "_method";
            methodInput.value = "DELETE";

            form.appendChild(tokenInput);
            form.appendChild(methodInput);

            document.body.appendChild(form);

            form.submit();
        });
    }

    /* =========================================================
       VIEW STORAGE
       ========================================================= */

    window.viewStorage = function (id) {
        const storage = getStorageById(id);

        if (!storage) {
            console.error("Storage record was not found:", id);
            return;
        }

        const modal = document.getElementById("storageViewModal");

        if (!modal) {
            console.error("Storage view modal was not found.");
            return;
        }

        const capacity = Number(storage.capacity_gb ?? 0);

        const used = Number(storage.used_gb ?? 0);

        const available = Math.max(0, capacity - used);

        const usage =
            capacity > 0
                ? Math.min(100, Math.max(0, (used / capacity) * 100))
                : 0;

        const assetCode = storage.asset?.asset_code || "—";

        const assetName = storage.asset?.name || "—";

        function setText(elementId, value) {
            const element = document.getElementById(elementId);

            if (!element) {
                return;
            }

            element.textContent =
                value === null || value === undefined || value === ""
                    ? "—"
                    : String(value);
        }

        setText("view_storage_id", "#" + storage.storage_id);

        setText("view_asset_code", assetCode);
        setText("view_asset_name", assetName);

        setText("view_storage_type", storage.storage_type || "—");

        setText("view_raid_type", storage.raid_type || "—");

        setText("view_capacity", capacity.toFixed(2) + " GB");

        setText("view_used", used.toFixed(2) + " GB");

        setText("view_available", available.toFixed(2) + " GB");

        setText("view_usage", usage.toFixed(1) + "%");

        setText("view_usage_label", usage.toFixed(1) + "%");

        setText("view_description", storage.description || "—");

        const usageBar = document.getElementById("view_usage_bar");

        if (usageBar) {
            usageBar.style.width = usage + "%";
        }

        openModal(modal);
    };

    window.closeViewStorage = function () {
        closeModal(document.getElementById("storageViewModal"));
    };

    /* =========================================================
       SHARED MODAL CLOSE BUTTONS
       ========================================================= */

    document
        .querySelectorAll(
            "dialog.netasset-form-modal [data-modal-close], " +
                "dialog.netasset-view-modal [data-modal-close], " +
                "dialog.netasset-delete-modal [data-modal-close], " +
                "dialog.modal .modal-close, " +
                "dialog.modal [data-modal-cancel]",
        )
        .forEach((button) => {
            button.addEventListener("click", () => {
                const modalId = button.getAttribute("data-modal-close");

                const modal = modalId
                    ? document.getElementById(modalId)
                    : button.closest("dialog");

                closeModal(modal);
            });
        });

    /* =========================================================
       CLOSE MODAL WHEN CLICKING BACKDROP
       ========================================================= */

    document
        .querySelectorAll(
            "dialog.netasset-form-modal, " +
                "dialog.netasset-view-modal, " +
                "dialog.netasset-delete-modal, " +
                "dialog.modal",
        )
        .forEach((modal) => {
            modal.addEventListener("click", (event) => {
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

    /* =========================================================
       INITIAL PAGE STATE
       ========================================================= */

    updateVisibleState();
});
