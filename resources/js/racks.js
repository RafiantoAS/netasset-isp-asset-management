document.addEventListener("DOMContentLoaded", function () {
    "use strict";

    /* =========================================================
       ELEMENTS
    ========================================================== */

    const addButton = document.getElementById("openAddRackModal");

    const formModal = document.getElementById("rackModal");
    const viewModal = document.getElementById("rackViewModal");
    const deleteModal = document.getElementById("rackDeleteModal");

    const rackForm = document.getElementById("rackForm");
    const deleteForm = document.getElementById("rackDeleteForm");

    const formTitle = formModal?.querySelector(".netasset-form-modal__title");

    const formDescription = formModal?.querySelector(
        ".netasset-form-modal__description",
    );

    const formSubmitButton = formModal?.querySelector(
        ".netasset-modal__primary-btn",
    );

    const rackNameInput = document.getElementById("rack_name");
    const locationInput = document.getElementById("location_id");
    const rackTypeInput = document.getElementById("rack_type");
    const rackRowInput = document.getElementById("row");

    /* =========================================================
       MODAL HELPERS
    ========================================================== */

    function openModal(modal) {
        if (!modal) return;

        if (typeof modal.showModal === "function") {
            if (!modal.open) {
                modal.showModal();
            }
        } else {
            modal.setAttribute("open", "");
        }
    }

    function closeModal(modal) {
        if (!modal) return;

        if (typeof modal.close === "function" && modal.open) {
            modal.close();
        } else {
            modal.removeAttribute("open");
        }
    }

    /* =========================================================
       METHOD SPOOFING
    ========================================================== */

    function setFormMethod(method) {
        if (!rackForm) return;

        const oldMethod = rackForm.querySelector('input[name="_method"]');

        if (oldMethod) {
            oldMethod.remove();
        }

        if (method.toUpperCase() !== "POST") {
            const methodInput = document.createElement("input");

            methodInput.type = "hidden";
            methodInput.name = "_method";
            methodInput.value = method.toUpperCase();

            rackForm.appendChild(methodInput);
        }
    }

    /* =========================================================
       CLEAR VALIDATION
    ========================================================== */

    function clearValidation() {
        if (!rackForm) return;

        rackForm
            .querySelectorAll(".netasset-form-modal__field")
            .forEach(function (field) {
                field.classList.remove("is-invalid");
            });
    }

    /* =========================================================
       ADD RACK
    ========================================================== */

    if (addButton) {
        addButton.addEventListener("click", function (event) {
            event.preventDefault();

            if (!rackForm || !formModal) {
                return;
            }

            rackForm.reset();

            rackForm.action = "/racks";

            setFormMethod("POST");

            clearValidation();

            if (formTitle) {
                formTitle.textContent = "Add Rack";
            }

            if (formDescription) {
                formDescription.textContent =
                    "Create a new rack record in NETASSET.";
            }

            if (formSubmitButton) {
                formSubmitButton.textContent = "Add Rack";
            }

            openModal(formModal);
        });
    }

    /* =========================================================
       EDIT RACK
    ========================================================== */

    document.addEventListener("click", function (event) {
        const editButton = event.target.closest(".rack-action-edit");

        if (!editButton) {
            return;
        }

        event.preventDefault();

        if (!rackForm || !formModal) {
            return;
        }

        const rackId = editButton.dataset.rackId || "";
        const rackName = editButton.dataset.rackName || "";
        const locationId = editButton.dataset.locationId || "";
        const rackType = editButton.dataset.rackType || "";
        const row = editButton.dataset.row || "";

        if (!rackId) {
            console.error("Rack ID is missing.");
            return;
        }

        if (rackNameInput) {
            rackNameInput.value = rackName;
        }

        if (locationInput) {
            locationInput.value = locationId;
        }

        if (rackTypeInput) {
            rackTypeInput.value = rackType;
        }

        if (rackRowInput) {
            rackRowInput.value = row;
        }

        rackForm.action = `/racks/${encodeURIComponent(rackId)}`;

        setFormMethod("PUT");

        clearValidation();

        if (formTitle) {
            formTitle.textContent = "Edit Rack";
        }

        if (formDescription) {
            formDescription.textContent =
                "Update rack information in NETASSET.";
        }

        if (formSubmitButton) {
            formSubmitButton.textContent = "Save Changes";
        }

        openModal(formModal);
    });

    /* =========================================================
       FORM VALIDATION
    ========================================================== */

    if (rackForm) {
        rackForm.addEventListener("submit", function (event) {
            // Determine the correct HTTP method
            const currentAction = rackForm.getAttribute("action") || "";
            const isUpdate = /\/racks\/\d+\/?$/.test(currentAction);

            setFormMethod(isUpdate ? "PUT" : "POST");

            let hasError = false;

            const requiredFields = rackForm.querySelectorAll(
                ".netasset-form-modal__input[required], " +
                    ".netasset-form-modal__select[required], " +
                    ".netasset-form-modal__textarea[required]",
            );

            requiredFields.forEach(function (field) {
                const wrapper = field.closest(".netasset-form-modal__field");

                const value = String(field.value || "").trim();

                if (!value) {
                    hasError = true;

                    if (wrapper) {
                        wrapper.classList.add("is-invalid");
                    }
                } else {
                    if (wrapper) {
                        wrapper.classList.remove("is-invalid");
                    }
                }
            });

            if (hasError) {
                event.preventDefault();

                const firstInvalid = rackForm.querySelector(
                    ".netasset-form-modal__field.is-invalid input, " +
                        ".netasset-form-modal__field.is-invalid select, " +
                        ".netasset-form-modal__field.is-invalid textarea",
                );

                if (firstInvalid) {
                    firstInvalid.focus();
                }
            }
        });

        rackForm
            .querySelectorAll("input, select, textarea")
            .forEach(function (field) {
                function clearFieldError() {
                    const wrapper = field.closest(
                        ".netasset-form-modal__field",
                    );

                    if (wrapper && String(field.value || "").trim()) {
                        wrapper.classList.remove("is-invalid");
                    }
                }

                field.addEventListener("input", clearFieldError);

                field.addEventListener("change", clearFieldError);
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

    document.addEventListener("click", function (event) {
        const viewButton = event.target.closest(".rack-action-view");

        if (!viewButton) {
            return;
        }

        event.preventDefault();

        if (!viewModal) {
            return;
        }

        const rackId = viewButton.dataset.rackId || "—";

        const rackName = viewButton.dataset.rackName || "—";

        const location = viewButton.dataset.location || "—";

        const rackType = viewButton.dataset.rackType || "—";

        const row = viewButton.dataset.row || "—";

        const created = viewButton.dataset.created || "—";

        if (viewRackName) {
            viewRackName.textContent = rackName;
        }

        if (viewRackLocation) {
            viewRackLocation.textContent = location;
        }

        if (viewRackType) {
            viewRackType.textContent = rackType;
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

        openModal(viewModal);
    });

    /* =========================================================
       DELETE RACK
    ========================================================== */

    const deleteTarget = deleteModal?.querySelector(
        ".netasset-delete-modal__target",
    );

    document.addEventListener("click", function (event) {
        const deleteButton = event.target.closest(".rack-action-delete");

        if (!deleteButton) {
            return;
        }

        event.preventDefault();

        if (!deleteModal) {
            return;
        }

        const rackId = deleteButton.dataset.rackId || "";

        const rackName = deleteButton.dataset.rackName || "Rack";

        if (!rackId) {
            console.error("Rack ID is missing.");
            return;
        }

        if (deleteTarget) {
            deleteTarget.textContent = rackName;
        }

        if (deleteForm) {
            deleteForm.action = `/racks/${encodeURIComponent(rackId)}`;
        }

        openModal(deleteModal);
    });

    /* =========================================================
       MASTER MODAL CLOSE
    ========================================================== */

    document.addEventListener("click", function (event) {
        const closeButton = event.target.closest("[data-modal-close]");

        if (!closeButton) {
            return;
        }

        const modalId = closeButton.dataset.modalClose;

        if (!modalId) {
            return;
        }

        const modal = document.getElementById(modalId);

        if (modal) {
            event.preventDefault();
            closeModal(modal);
        }
    });

    /* =========================================================
       CLICK OUTSIDE MODAL
    ========================================================== */

    [formModal, viewModal, deleteModal].forEach(function (modal) {
        if (!modal) {
            return;
        }

        modal.addEventListener("click", function (event) {
            if (event.target === modal) {
                closeModal(modal);
            }
        });
    });

    /* =========================================================
       SEARCH / FILTER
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
       UPDATE STATISTICS
    ========================================================== */

    function updateStatCards() {
        const visibleRows = rows.filter(function (row) {
            return row.style.display !== "none";
        });

        if (statTotalValue) {
            statTotalValue.textContent = visibleRows.length;
        }

        const locations = new Set();

        visibleRows.forEach(function (row) {
            const location = row.dataset.location || "";

            if (location) {
                locations.add(location);
            }
        });

        if (statLocationsValue) {
            statLocationsValue.textContent = locations.size;
        }

        const count42U = visibleRows.filter(function (row) {
            return (row.dataset.rackType || "").toLowerCase() === "42u";
        }).length;

        if (stat42UValue) {
            stat42UValue.textContent = count42U;
        }

        const count24U = visibleRows.filter(function (row) {
            return (row.dataset.rackType || "").toLowerCase() === "24u";
        }).length;

        if (stat24UValue) {
            stat24UValue.textContent = count24U;
        }
    }

    /* =========================================================
       ACTIVE STAT CARD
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

        if (resultCount) {
            resultCount.textContent = `Showing ${visible} rack(s)`;
        }

        updateStatCards();
    }

    /* =========================================================
       SEARCH
    ========================================================== */

    if (searchInput) {
        searchInput.addEventListener("input", function () {
            setActiveCard(null);
            filterRacks();
        });
    }

    /* =========================================================
       TYPE FILTER
    ========================================================== */

    if (typeFilter) {
        typeFilter.addEventListener("change", function () {
            setActiveCard(null);
            filterRacks();
        });
    }

    /* =========================================================
       LOCATION FILTER
    ========================================================== */

    if (locationFilter) {
        locationFilter.addEventListener("change", function () {
            setActiveCard(null);
            filterRacks();
        });
    }

    /* =========================================================
       TOTAL CARD
    ========================================================== */

    if (statTotal) {
        statTotal.addEventListener("click", function () {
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
    }

    /* =========================================================
       42U CARD
    ========================================================== */

    if (stat42U) {
        stat42U.addEventListener("click", function () {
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
    }

    /* =========================================================
       24U CARD
    ========================================================== */

    if (stat24U) {
        stat24U.addEventListener("click", function () {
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
    }

    /* =========================================================
       LOCATIONS CARD
    ========================================================== */

    if (statLocations) {
        statLocations.addEventListener("click", function () {
            setActiveCard(statLocations);
        });
    }

    /* =========================================================
       INITIAL STATE
    ========================================================== */

    setActiveCard(statTotal);
    filterRacks();
});
