/*
|--------------------------------------------------------------------------
| NETASSET — LOCATIONS
|--------------------------------------------------------------------------
| Location module JavaScript
|
| Handles:
| - Search
| - Location type filter
| - Operational status filter
| - Statistic cards
| - Top Level filter
| - Child Location filter
| - Add modal
| - View modal
| - Edit modal
| - Delete confirmation
| - Modal close / backdrop / Escape
|--------------------------------------------------------------------------
*/

document.addEventListener("DOMContentLoaded", () => {
    "use strict";

    /* ---------------------------------------------------------------------
       ELEMENTS
    --------------------------------------------------------------------- */

    const searchInput = document.getElementById("locationSearch");

    const typeFilter = document.getElementById("locationTypeFilter");

    const statusFilter = document.getElementById("locationStatusFilter");

    const tableBody = document.getElementById("locationsTableBody");

    const resultCount = document.getElementById("locationsResultCount");

    const addButton = document.getElementById("openAddLocationModal");

    const addButtonEmpty = document.getElementById("openAddLocationModalEmpty");

    const addModal = document.getElementById("addLocationModal");

    const viewModal = document.getElementById("viewLocationModal");

    const editModal = document.getElementById("editLocationModal");

    const deleteModal = document.getElementById("deleteLocationModal");

    const addForm = document.getElementById("addLocationForm");

    const editForm = document.getElementById("editLocationForm");

    const deleteForm = document.getElementById("deleteLocationForm");

    const rows = tableBody
        ? Array.from(
              tableBody.querySelectorAll("tr.location-row[data-location-id]"),
          )
        : [];

    const statCards = Array.from(
        document.querySelectorAll(".locations-stat-item[data-stat-filter]"),
    );

    /* ---------------------------------------------------------------------
       STATE
    --------------------------------------------------------------------- */

    /*
     * Current hierarchy filter:
     *
     * ""          = all locations
     * top-level   = parent_id is null
     * child       = parent_id is not null
     */

    let hierarchyFilter = "";

    /* ---------------------------------------------------------------------
       HELPERS
    --------------------------------------------------------------------- */

    const normalize = (value) =>
        String(value ?? "")
            .trim()
            .toLowerCase();

    function escapeHtml(value) {
        return String(value ?? "")
            .replace(/&/g, "&amp;")
            .replace(/</g, "&lt;")
            .replace(/>/g, "&gt;")
            .replace(/"/g, "&quot;")
            .replace(/'/g, "&#039;");
    }

    function getLocationsData() {
        if (Array.isArray(window.NETASSET_LOCATIONS)) {
            return window.NETASSET_LOCATIONS;
        }

        return [];
    }

    function findLocationById(id) {
        const locations = getLocationsData();

        return locations.find((location) => String(location.id) === String(id));
    }

    /* ---------------------------------------------------------------------
       MODALS
    --------------------------------------------------------------------- */

    function openModal(modal) {
        if (!modal) return;

        // Tutup dialog lokasi lain sebelum membuka dialog yang dipilih.
        [addModal, viewModal, editModal, deleteModal].forEach((item) => {
            if (item && item !== modal && item.open) {
                item.close();
            }
        });

        if (typeof modal.showModal === "function") {
            if (!modal.open) {
                modal.showModal();
            }
        } else {
            modal.setAttribute("open", "");
        }

        document.body.classList.add("modal-open");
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

        const anyModalOpen = [addModal, viewModal, editModal, deleteModal].some(
            (item) => item?.open,
        );

        if (!anyModalOpen) {
            document.body.classList.remove("modal-open");
        }
    }

    function closeAllModals() {
        closeModal(addModal);
        closeModal(viewModal);
        closeModal(editModal);
        closeModal(deleteModal);
    }

    /* ---------------------------------------------------------------------
       GENERIC MODAL CLOSE
    --------------------------------------------------------------------- */

    document.querySelectorAll("[data-close-modal]").forEach((button) => {
        button.addEventListener("click", () => {
            closeModal(button.closest("dialog"));
        });
    });

    [addModal, viewModal, editModal, deleteModal].forEach((modal) => {
        if (!modal) {
            return;
        }

        modal.addEventListener("click", (event) => {
            if (event.target === modal) {
                closeModal(modal);
            }
        });
    });

    document.addEventListener("keydown", (event) => {
        if (event.key === "Escape") {
            closeAllModals();
        }
    });

    /* ---------------------------------------------------------------------
       SEARCH / FILTER
    --------------------------------------------------------------------- */

    function filterLocations() {
        const searchValue = normalize(searchInput?.value);

        const typeValue = normalize(typeFilter?.value);

        const statusValue = normalize(statusFilter?.value);

        let visibleCount = 0;

        rows.forEach((row) => {
            const locationName = normalize(row.dataset.locationName);

            const locationCode = normalize(row.dataset.locationCode);

            const locationType = normalize(row.dataset.locationType);

            const locationStatus = normalize(row.dataset.locationStatus);

            /*
             * Get actual location object.
             *
             * This allows us to determine whether
             * the location is Top Level or Child.
             */

            const location = findLocationById(row.dataset.locationId);

            const parentId = location?.parent_id;

            const searchText = `${locationName} ${locationCode} ${locationType} ${locationStatus}`;

            /*
             * SEARCH
             */

            const matchesSearch =
                !searchValue || searchText.includes(searchValue);

            /*
             * TYPE
             */

            const matchesType = !typeValue || locationType === typeValue;

            /*
             * STATUS
             */

            const matchesStatus =
                !statusValue || locationStatus === statusValue;

            /*
             * HIERARCHY
             */

            let matchesHierarchy = true;

            if (hierarchyFilter === "top-level") {
                matchesHierarchy =
                    parentId === null ||
                    parentId === undefined ||
                    parentId === "";
            }

            if (hierarchyFilter === "child") {
                matchesHierarchy =
                    parentId !== null &&
                    parentId !== undefined &&
                    parentId !== "";
            }

            /*
             * FINAL RESULT
             */

            const visible =
                matchesSearch &&
                matchesType &&
                matchesStatus &&
                matchesHierarchy;

            row.hidden = !visible;

            if (visible) {
                visibleCount++;
            }
        });

        updateResultCount(visibleCount);

        updateEmptyState(visibleCount);

        updateStatisticCards();
    }

    /* ---------------------------------------------------------------------
       RESULT COUNT
    --------------------------------------------------------------------- */

    function updateResultCount(count) {
        if (!resultCount) {
            return;
        }

        resultCount.textContent = `Menampilkan ${count} location`;
    }

    /* ---------------------------------------------------------------------
       EMPTY FILTER RESULT
    --------------------------------------------------------------------- */

    function updateEmptyState(visibleCount) {
        if (!tableBody) {
            return;
        }

        const emptyDataRow = document.getElementById("locationsEmptyRow");

        const noSearchResults = document.getElementById(
            "locationsNoSearchResults",
        );

        /*
         * Database benar-benar kosong.
         */

        if (rows.length === 0) {
            if (emptyDataRow) {
                emptyDataRow.style.display = "";
            }

            if (noSearchResults) {
                noSearchResults.style.display = "none";
            }

            return;
        }

        /*
         * Database memiliki data tetapi
         * filter tidak menemukan hasil.
         */

        if (emptyDataRow) {
            emptyDataRow.style.display = "none";
        }

        if (noSearchResults) {
            noSearchResults.style.display = visibleCount === 0 ? "" : "none";
        }
    }

    /* ---------------------------------------------------------------------
       STATISTIC CARDS
    --------------------------------------------------------------------- */

    function updateStatisticCards() {
        statCards.forEach((card) => {
            const cardFilter = normalize(card.dataset.statFilter);

            card.classList.remove("is-active");

            /*
             * TOTAL
             */

            if (
                cardFilter === "" &&
                hierarchyFilter === "" &&
                normalize(statusFilter?.value) === ""
            ) {
                card.classList.add("is-active");

                return;
            }

            /*
             * ACTIVE
             */

            if (
                cardFilter === "active" &&
                normalize(statusFilter?.value) === "active" &&
                hierarchyFilter === ""
            ) {
                card.classList.add("is-active");

                return;
            }

            /*
             * INACTIVE
             */

            if (
                cardFilter === "inactive" &&
                normalize(statusFilter?.value) === "inactive" &&
                hierarchyFilter === ""
            ) {
                card.classList.add("is-active");

                return;
            }

            /*
             * TOP LEVEL
             */

            if (cardFilter === "top-level" && hierarchyFilter === "top-level") {
                card.classList.add("is-active");

                return;
            }

            /*
             * CHILD
             */

            if (cardFilter === "child" && hierarchyFilter === "child") {
                card.classList.add("is-active");

                return;
            }
        });
    }

    /* ---------------------------------------------------------------------
       CARD FILTER HELPERS
    --------------------------------------------------------------------- */

    function setTotalFilter() {
        hierarchyFilter = "";

        if (statusFilter) {
            statusFilter.value = "";
        }

        filterLocations();
    }

    function setStatusFilter(status) {
        hierarchyFilter = "";

        if (!statusFilter) {
            return;
        }

        const value = normalize(status);

        const exists = Array.from(statusFilter.options).some(
            (option) => normalize(option.value) === value,
        );

        statusFilter.value = exists ? value : "";

        filterLocations();
    }

    function setHierarchyFilter(type) {
        /*
         * Clear lifecycle status when
         * switching to hierarchy filtering.
         */

        if (statusFilter) {
            statusFilter.value = "";
        }

        if (type === "top-level" || type === "child") {
            hierarchyFilter = type;
        } else {
            hierarchyFilter = "";
        }

        filterLocations();
    }

    /* ---------------------------------------------------------------------
       STATISTIC CARD CLICK
    --------------------------------------------------------------------- */

    statCards.forEach((card) => {
        const activateCard = () => {
            const filter = normalize(card.dataset.statFilter);

            /*
             * TOTAL
             */

            if (filter === "") {
                setTotalFilter();

                return;
            }

            /*
             * ACTIVE / INACTIVE
             */

            if (filter === "active" || filter === "inactive") {
                setStatusFilter(filter);

                return;
            }

            /*
             * TOP LEVEL
             */

            if (filter === "top-level") {
                setHierarchyFilter("top-level");

                return;
            }

            /*
             * CHILD
             */

            if (filter === "child") {
                setHierarchyFilter("child");

                return;
            }
        };

        /*
         * Visual interaction
         */

        card.style.cursor = "pointer";

        card.setAttribute("role", "button");

        card.setAttribute("tabindex", "0");

        /*
         * Mouse
         */

        card.addEventListener("click", activateCard);

        /*
         * Keyboard
         */

        card.addEventListener("keydown", (event) => {
            if (event.key === "Enter" || event.key === " ") {
                event.preventDefault();

                activateCard();
            }
        });
    });

    /* ---------------------------------------------------------------------
       SEARCH / FILTER EVENTS
    --------------------------------------------------------------------- */

    searchInput?.addEventListener("input", filterLocations);

    typeFilter?.addEventListener("change", filterLocations);

    statusFilter?.addEventListener("change", () => {
        /*
         * Manual status dropdown selection
         * cancels hierarchy filtering.
         */

        hierarchyFilter = "";

        filterLocations();
    });

    /* ---------------------------------------------------------------------
       FORM HELPERS
    --------------------------------------------------------------------- */

    function setFormValue(id, value) {
        const element = document.getElementById(id);

        if (!element) {
            return;
        }

        element.value = value ?? "";
    }

    function setViewValue(id, value) {
        const element = document.getElementById(id);

        if (!element) {
            return;
        }

        element.textContent =
            value !== null && value !== undefined && value !== "" ? value : "—";
    }

    /* ---------------------------------------------------------------------
       ADD LOCATION
    --------------------------------------------------------------------- */

    function openAddLocationModal() {
        if (!addModal) {
            console.warn(
                "NETASSET Locations: #addLocationModal was not found.",
            );

            return;
        }

        addForm?.reset();

        /*
         * Default status = Active
         */

        const statusField = document.getElementById("add_location_status");

        if (statusField) {
            statusField.value = "active";
        }

        /*
         * Default parent = No Parent
         */

        const parentField = document.getElementById("add_location_parent");

        if (parentField) {
            parentField.value = "";
        }

        openModal(addModal);
    }

    addButton?.addEventListener("click", (event) => {
        event.preventDefault();

        openAddLocationModal();
    });

    addButtonEmpty?.addEventListener("click", (event) => {
        event.preventDefault();

        openAddLocationModal();
    });

    /* ---------------------------------------------------------------------
       VIEW LOCATION
    --------------------------------------------------------------------- */

    window.openLocationView = function (location) {
        if (!location) {
            console.warn("NETASSET Locations: Location data missing.");

            return;
        }

        if (!viewModal) {
            console.warn(
                "NETASSET Locations: #viewLocationModal was not found.",
            );

            return;
        }

        setViewValue("viewLocationCode", location.location_code);

        setViewValue("viewLocationName", location.name);

        setViewValue("viewLocationType", location.type);

        setViewValue("viewLocationParent", location.parent_name || "No Parent");

        setViewValue("viewLocationCoordinates", location.coordinates);

        setViewValue("viewLocationAddress", location.address);

        setViewValue("viewLocationDescription", location.description);

        /*
         * Status
         */

        const statusElement = document.getElementById("viewLocationStatus");

        if (statusElement) {
            statusElement.innerHTML = "";

            const badge = document.createElement("span");

            badge.className =
                location.status === "active"
                    ? "location-status-badge location-status-active"
                    : "location-status-badge location-status-inactive";

            const dot = document.createElement("span");

            dot.className = "location-status-dot";

            const text = document.createTextNode(
                location.status === "active" ? " Active" : " Inactive",
            );

            badge.appendChild(dot);

            badge.appendChild(text);

            statusElement.appendChild(badge);
        }

        /*
         * Header
         */

        setViewValue("viewLocationTitle", location.name);

        const subtitle = document.getElementById("viewLocationSubtitle");

        if (subtitle) {
            subtitle.textContent = `${location.location_code || ""} · ${
                location.type || "Location"
            }`;
        }

        /*
         * Store currently viewed ID
         */

        viewModal.dataset.locationId = location.id;

        openModal(viewModal);
    };

    /* ---------------------------------------------------------------------
       VIEW BUTTONS
    --------------------------------------------------------------------- */

    document.querySelectorAll(".js-view-location").forEach((button) => {
        button.addEventListener("click", (event) => {
            event.preventDefault();

            const id = button.dataset.locationId;

            const location = findLocationById(id);

            if (location) {
                window.openLocationView(location);
            }
        });
    });

    /* ---------------------------------------------------------------------
       EDIT LOCATION
    --------------------------------------------------------------------- */

    window.openLocationEdit = function (location) {
        if (!location) {
            console.warn("NETASSET Locations: Location data missing.");

            return;
        }

        if (!editModal || !editForm) {
            console.warn("NETASSET Locations: Edit modal/form not found.");

            return;
        }

        /*
         * Set form action.
         */

        editForm.action = `${window.location.origin}/locations/${location.id}`;

        /*
         * Basic information
         */

        setFormValue("edit_location_code", location.location_code);

        setFormValue("edit_location_name", location.name);

        setFormValue("edit_location_type", location.type);

        setFormValue("edit_location_status", location.status);

        /*
         * Hierarchy
         */

        setFormValue("edit_location_parent", location.parent_id);

        /*
         * Details
         */

        setFormValue("edit_location_coordinates", location.coordinates);

        setFormValue("edit_location_address", location.address);

        setFormValue("edit_location_description", location.description);

        editModal.dataset.locationId = location.id;

        openModal(editModal);
    };

    /* ---------------------------------------------------------------------
       EDIT BUTTONS
    --------------------------------------------------------------------- */

    document.querySelectorAll(".js-edit-location").forEach((button) => {
        button.addEventListener("click", (event) => {
            event.preventDefault();

            const id = button.dataset.locationId;

            const location = findLocationById(id);

            if (location) {
                window.openLocationEdit(location);
            }
        });
    });

    /* ---------------------------------------------------------------------
       VIEW → EDIT
    --------------------------------------------------------------------- */

    const viewEditButton = document.getElementById("viewLocationEditButton");

    viewEditButton?.addEventListener("click", () => {
        const id = viewModal?.dataset.locationId;

        const location = findLocationById(id);

        if (!location) {
            return;
        }

        closeModal(viewModal);

        setTimeout(() => {
            window.openLocationEdit(location);
        }, 50);
    });

    /* ---------------------------------------------------------------------
       VIEW MODAL CLOSE
    --------------------------------------------------------------------- */

    document
        .getElementById("closeViewLocationModal")
        ?.addEventListener("click", () => {
            closeModal(viewModal);
        });

    document
        .getElementById("closeViewLocationFooter")
        ?.addEventListener("click", () => {
            closeModal(viewModal);
        });

    /* ---------------------------------------------------------------------
       ADD MODAL CLOSE
    --------------------------------------------------------------------- */

    document
        .getElementById("closeAddLocationModal")
        ?.addEventListener("click", () => {
            closeModal(addModal);
        });

    document
        .getElementById("cancelAddLocation")
        ?.addEventListener("click", () => {
            closeModal(addModal);
        });

    /* ---------------------------------------------------------------------
       EDIT MODAL CLOSE
    --------------------------------------------------------------------- */

    document
        .getElementById("closeEditLocationModal")
        ?.addEventListener("click", () => {
            closeModal(editModal);
        });

    document
        .getElementById("cancelEditLocation")
        ?.addEventListener("click", () => {
            closeModal(editModal);
        });

    /* ---------------------------------------------------------------------
       DELETE LOCATION
    --------------------------------------------------------------------- */

    window.openLocationDelete = function (location) {
        if (!location) {
            console.error("Location data missing.");
            return;
        }

        if (!deleteModal || !deleteForm) {
            console.error("Delete modal or form not found.");
            return;
        }

        // Set URL untuk proses DELETE.
        deleteForm.action = `${window.location.origin}/locations/${location.id}`;

        // Ambil nama lokasi yang dipilih.
        const locationName = String(
            location.name ||
                location.location_name ||
                location.location_code ||
                "Unknown Location",
        ).trim();

        // Isi target pada modal Delete.
        const targetElement = deleteModal.querySelector("[data-delete-target]");

        if (targetElement) {
            targetElement.textContent = locationName;
        } else {
            console.error(
                "Delete target element [data-delete-target] not found.",
            );
        }

        // Simpan ID lokasi yang sedang dipilih.
        deleteModal.dataset.locationId = location.id;

        // Tampilkan modal.
        openModal(deleteModal);
    };

    /* ---------------------------------------------------------------------
       DELETE BUTTONS
    --------------------------------------------------------------------- */

    document.querySelectorAll(".js-delete-location").forEach((button) => {
        button.addEventListener("click", (event) => {
            event.preventDefault();

            const id = button.dataset.locationId;
            const location = findLocationById(id);

            if (!location) {
                console.error("Location not found for delete:", id);
                return;
            }

            console.log("Location selected for delete:", location);

            window.openLocationDelete(location);
        });
    });

    /* ---------------------------------------------------------------------
       DELETE MODAL CLOSE
    --------------------------------------------------------------------- */

    document
        .getElementById("closeDeleteLocationModal")
        ?.addEventListener("click", () => {
            closeModal(deleteModal);
        });

    document
        .getElementById("cancelDeleteLocation")
        ?.addEventListener("click", () => {
            closeModal(deleteModal);
        });

    /* ---------------------------------------------------------------------
       INITIALIZE
    --------------------------------------------------------------------- */

    filterLocations();

    console.log("NETASSET Locations JS loaded.");

    console.log("Location rows:", rows.length);

    console.log("Statistic cards:", statCards.length);

    console.log("Add modal:", !!addModal);

    console.log("View modal:", !!viewModal);

    console.log("Edit modal:", !!editModal);

    console.log("Delete modal:", !!deleteModal);
});

// =========================================================
// SUCCESS ALERT AUTO DISMISS
// =========================================================

document.addEventListener("DOMContentLoaded", () => {
    const successAlert = document.querySelector(
        ".locations-alert.locations-alert-success",
    );

    if (!successAlert) return;

    // Tunggu 3 detik
    setTimeout(() => {
        successAlert.style.transition =
            "opacity 0.3s ease, transform 0.3s ease, max-height 0.3s ease, margin 0.3s ease, padding 0.3s ease";

        successAlert.style.opacity = "0";
        successAlert.style.transform = "translateY(-8px)";
        successAlert.style.maxHeight = "0";
        successAlert.style.marginTop = "0";
        successAlert.style.marginBottom = "0";
        successAlert.style.paddingTop = "0";
        successAlert.style.paddingBottom = "0";
        successAlert.style.overflow = "hidden";

        // Hapus setelah animasi selesai
        setTimeout(() => {
            successAlert.remove();
        }, 350);
    }, 3000);
});
