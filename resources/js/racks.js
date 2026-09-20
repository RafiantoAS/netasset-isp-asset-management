document.addEventListener("DOMContentLoaded", function () {
    /* =========================================================
       ELEMENTS
    ========================================================== */

    const addButton = document.getElementById("openAddRackModal");

    const modal = document.getElementById("rackModal");
    const viewModal = document.getElementById("rackViewModal");
    const deleteModal = document.getElementById("rackDeleteModal");

    const closeButton = document.getElementById("closeRackModal");
    const cancelButton = document.getElementById("cancelRackModal");

    const closeViewButton = document.getElementById("closeRackViewModal");
    const closeViewFooterButton = document.getElementById(
        "closeRackViewButton",
    );

    const closeDeleteButton = document.getElementById("closeRackDeleteModal");
    const cancelDeleteButton = document.getElementById("cancelRackDelete");

    const form = document.getElementById("rackForm");
    const deleteForm = document.getElementById("rackDeleteForm");

    const modalTitle = document.getElementById("rackModalTitle");
    const modalDescription = document.getElementById("rackModalDescription");
    const submitButton = document.getElementById("rackSubmitButton");

    const methodContainer = document.getElementById("rackMethodContainer");

    const rackName = document.getElementById("rack_name");
    const locationId = document.getElementById("location_id");
    const rackType = document.getElementById("rack_type");
    const rackRow = document.getElementById("row");

    /* =========================================================
       ADD RACK
    ========================================================== */

    if (addButton) {
        addButton.addEventListener("click", function () {
            openAddRackModal();
        });
    }

    window.openAddRackModal = function () {
        if (!modal || !form) {
            return;
        }

        form.reset();

        form.action = "/racks";

        methodContainer.innerHTML = "";

        modalTitle.textContent = "Add Rack";

        modalDescription.textContent = "Create a new rack record in NETASSET.";

        submitButton.textContent = "Add Rack";

        modal.showModal();
    };

    /* =========================================================
       EDIT RACK
    ========================================================== */

    function openEditRackModal(button) {
        if (!modal || !form) {
            return;
        }

        const rackId = button.dataset.rackId || "";
        const name = button.dataset.rackName || "";
        const location = button.dataset.locationId || "";
        const type = button.dataset.rackType || "";
        const row = button.dataset.row || "";

        rackName.value = name;
        locationId.value = location;
        rackType.value = type;
        rackRow.value = row;

        form.action = `/racks/${rackId}`;

        methodContainer.innerHTML = `
            <input type="hidden" name="_method" value="PUT">
        `;

        modalTitle.textContent = "Edit Rack";

        modalDescription.textContent = "Update rack information in NETASSET.";

        submitButton.textContent = "Save Changes";

        modal.showModal();
    }

    document.querySelectorAll(".rack-action-edit").forEach(function (button) {
        button.addEventListener("click", function () {
            openEditRackModal(this);
        });
    });

    /* =========================================================
   FORM VALIDATION VISUAL
========================================================= */

    if (form) {
        form.addEventListener("submit", function (event) {
            let hasInvalidField = false;

            const requiredFields = form.querySelectorAll(
                "input[required], select[required]",
            );

            requiredFields.forEach(function (field) {
                const wrapper = field.closest(".rack-form-field");

                if (!field.value.trim()) {
                    hasInvalidField = true;

                    if (wrapper) {
                        wrapper.classList.add("is-invalid");
                    }
                } else {
                    if (wrapper) {
                        wrapper.classList.remove("is-invalid");
                    }
                }
            });

            if (hasInvalidField) {
                event.preventDefault();
            }
        });

        form.querySelectorAll("input, select").forEach(function (field) {
            field.addEventListener("input", function () {
                const wrapper = field.closest(".rack-form-field");

                if (wrapper && field.value.trim()) {
                    wrapper.classList.remove("is-invalid");
                }
            });

            field.addEventListener("change", function () {
                const wrapper = field.closest(".rack-form-field");

                if (wrapper && field.value.trim()) {
                    wrapper.classList.remove("is-invalid");
                }
            });
        });
    }

    /* =========================================================
       CLOSE ADD / EDIT MODAL
    ========================================================== */

    function closeRackModal() {
        if (modal) {
            modal.close();
        }
    }

    if (closeButton) {
        closeButton.addEventListener("click", closeRackModal);
    }

    if (cancelButton) {
        cancelButton.addEventListener("click", closeRackModal);
    }

    if (modal) {
        modal.addEventListener("click", function (event) {
            if (event.target === modal) {
                closeRackModal();
            }
        });
    }

    /* =========================================================
       VIEW RACK
    ========================================================== */

    const viewRackName = document.getElementById("viewRackName");
    const viewRackLocation = document.getElementById("viewRackLocation");
    const viewRackType = document.getElementById("viewRackType");
    const viewRackRow = document.getElementById("viewRackRow");
    const viewRackId = document.getElementById("viewRackId");
    const viewRackCreated = document.getElementById("viewRackCreated");

    function openViewRackModal(button) {
        if (!viewModal) {
            return;
        }

        const rackId = button.dataset.rackId || "—";
        const name = button.dataset.rackName || "—";
        const location = button.dataset.location || "—";
        const type = button.dataset.rackType || "—";
        const row = button.dataset.row || "—";
        const created = button.dataset.created || "—";

        if (viewRackName) {
            viewRackName.textContent = name;
        }

        if (viewRackLocation) {
            viewRackLocation.textContent = location;
        }

        if (viewRackType) {
            viewRackType.textContent = type;
        }

        if (viewRackRow) {
            viewRackRow.textContent = row;
        }

        if (viewRackId) {
            viewRackId.textContent = `#${rackId}`;
        }

        if (viewRackCreated) {
            viewRackCreated.textContent = created;
        }

        viewModal.showModal();
    }

    document.querySelectorAll(".rack-action-view").forEach(function (button) {
        button.addEventListener("click", function () {
            openViewRackModal(this);
        });
    });

    /* =========================================================
       CLOSE VIEW MODAL
    ========================================================== */

    function closeViewRackModal() {
        if (viewModal) {
            viewModal.close();
        }
    }

    if (closeViewButton) {
        closeViewButton.addEventListener("click", closeViewRackModal);
    }

    if (closeViewFooterButton) {
        closeViewFooterButton.addEventListener("click", closeViewRackModal);
    }

    if (viewModal) {
        viewModal.addEventListener("click", function (event) {
            if (event.target === viewModal) {
                closeViewRackModal();
            }
        });
    }

    /* =========================================================
       DELETE RACK
    ========================================================== */

    const deleteRackName = document.getElementById("deleteRackName");

    function openDeleteRackModal(button) {
        if (!deleteModal || !deleteForm) {
            return;
        }

        const rackId = button.dataset.rackId || "";
        const name = button.dataset.rackName || "Rack";

        if (deleteRackName) {
            deleteRackName.textContent = name;
        }

        deleteForm.action = `/racks/${rackId}`;

        deleteModal.showModal();
    }

    document.querySelectorAll(".rack-action-delete").forEach(function (button) {
        button.addEventListener("click", function () {
            openDeleteRackModal(this);
        });
    });

    /* =========================================================
       CLOSE DELETE MODAL
    ========================================================== */

    function closeDeleteRackModal() {
        if (deleteModal) {
            deleteModal.close();
        }
    }

    if (closeDeleteButton) {
        closeDeleteButton.addEventListener("click", closeDeleteRackModal);
    }

    if (cancelDeleteButton) {
        cancelDeleteButton.addEventListener("click", closeDeleteRackModal);
    }

    if (deleteModal) {
        deleteModal.addEventListener("click", function (event) {
            if (event.target === deleteModal) {
                closeDeleteRackModal();
            }
        });
    }

    /* =========================================================
       SEARCH / FILTER ELEMENTS
    ========================================================== */

    const searchInput = document.getElementById("rackSearch");

    const typeFilter = document.getElementById("rackTypeFilter");

    const locationFilter = document.getElementById("rackLocationFilter");

    const rows = Array.from(document.querySelectorAll(".rack-row"));

    const resultCount = document.getElementById("rackResultCount");

    /* =========================================================
       STAT CARDS
    ========================================================== */

    const statTotal = document.getElementById("rackStatTotal");

    const statLocations = document.getElementById("rackStatLocations");

    const stat42U = document.getElementById("rackStat42U");

    const stat24U = document.getElementById("rackStat24U");

    const statTotalValue = document.getElementById("rackStatTotalValue");

    const statLocationsValue = document.getElementById(
        "rackStatLocationsValue",
    );

    const stat42UValue = document.getElementById("rackStat42UValue");

    const stat24UValue = document.getElementById("rackStat24UValue");

    /* =========================================================
       UPDATE STAT CARDS
    ========================================================== */

    function updateStatCards() {
        const visibleRows = rows.filter(function (row) {
            return row.style.display !== "none";
        });

        /* TOTAL */

        if (statTotalValue) {
            statTotalValue.textContent = visibleRows.length;
        }

        /* LOCATIONS */

        const visibleLocations = new Set();

        visibleRows.forEach(function (row) {
            const location = row.dataset.location || "";

            if (location) {
                visibleLocations.add(location);
            }
        });

        if (statLocationsValue) {
            statLocationsValue.textContent = visibleLocations.size;
        }

        /* 42U */

        const count42U = visibleRows.filter(function (row) {
            return (row.dataset.rackType || "").toLowerCase() === "42u";
        }).length;

        if (stat42UValue) {
            stat42UValue.textContent = count42U;
        }

        /* 24U */

        const count24U = visibleRows.filter(function (row) {
            return (row.dataset.rackType || "").toLowerCase() === "24u";
        }).length;

        if (stat24UValue) {
            stat24UValue.textContent = count24U;
        }
    }

    /* =========================================================
       SET ACTIVE CARD
    ========================================================== */

    function setActiveCard(card) {
        [statTotal, statLocations, stat42U, stat24U].forEach(function (item) {
            if (item) {
                item.classList.remove("active");
            }
        });

        if (card) {
            card.classList.add("active");
        }
    }

    /* =========================================================
       FILTER RACKS
    ========================================================== */

    function filterRacks() {
        const search = (searchInput?.value || "").toLowerCase().trim();

        const type = (typeFilter?.value || "").toLowerCase().trim();

        const location = (locationFilter?.value || "").toLowerCase().trim();

        let visible = 0;

        rows.forEach(function (row) {
            const rowText = row.textContent.toLowerCase();

            const rowType = (row.dataset.rackType || "").toLowerCase();

            const rowLocation = (row.dataset.location || "").toLowerCase();

            const matchesSearch = !search || rowText.includes(search);

            const matchesType = !type || rowType === type;

            const matchesLocation = !location || rowLocation === location;

            const show = matchesSearch && matchesType && matchesLocation;

            row.style.display = show ? "" : "none";

            if (show) {
                visible++;
            }
        });

        /* RESULT COUNT */

        if (resultCount) {
            resultCount.textContent = `Showing ${visible} rack(s)`;
        }

        /* UPDATE CARDS */

        updateStatCards();
    }

    /* =========================================================
       SEARCH
    ========================================================== */

    searchInput?.addEventListener("input", function () {
        setActiveCard(null);

        filterRacks();
    });

    /* =========================================================
       TYPE FILTER
    ========================================================== */

    typeFilter?.addEventListener("change", function () {
        setActiveCard(null);

        filterRacks();
    });

    /* =========================================================
       LOCATION FILTER
    ========================================================== */

    locationFilter?.addEventListener("change", function () {
        setActiveCard(null);

        filterRacks();
    });

    /* =========================================================
       TOTAL CARD
    ========================================================== */

    statTotal?.addEventListener("click", function () {
        if (searchInput) {
            searchInput.value = "";
        }

        if (typeFilter) {
            typeFilter.value = "";
        }

        if (locationFilter) {
            locationFilter.value = "";
        }

        setActiveCard(statTotal);

        filterRacks();
    });

    /* =========================================================
       42U CARD
    ========================================================== */

    stat42U?.addEventListener("click", function () {
        if (searchInput) {
            searchInput.value = "";
        }

        if (typeFilter) {
            typeFilter.value = "42U";
        }

        if (locationFilter) {
            locationFilter.value = "";
        }

        setActiveCard(stat42U);

        filterRacks();
    });

    /* =========================================================
       24U CARD
    ========================================================== */

    stat24U?.addEventListener("click", function () {
        if (searchInput) {
            searchInput.value = "";
        }

        if (typeFilter) {
            typeFilter.value = "24U";
        }

        if (locationFilter) {
            locationFilter.value = "";
        }

        setActiveCard(stat24U);

        filterRacks();
    });

    /* =========================================================
       LOCATIONS CARD
       ---------------------------------------------------------
       Informational card.
    ========================================================== */

    statLocations?.addEventListener("click", function () {
        setActiveCard(statLocations);
    });

    /* =========================================================
       INITIAL STATE
    ========================================================== */

    setActiveCard(statTotal);

    filterRacks();
});
