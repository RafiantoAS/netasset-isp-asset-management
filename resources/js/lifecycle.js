document.addEventListener("DOMContentLoaded", () => {
    /* =========================================================
       ELEMENTS
    ========================================================= */

    const addModal = document.getElementById("addStatusModal");
    const editModal = document.getElementById("editStatusModal");
    const deleteModal = document.getElementById("deleteStatusModal");

    const openAddButton = document.getElementById("openAddStatus");
    const refreshButton = document.getElementById("refreshStatuses");

    const addForm = document.getElementById("addStatusForm");
    const editForm = document.getElementById("editStatusForm");
    const deleteForm = document.getElementById("deleteStatusForm");

    const addName = document.getElementById("addStatusName");
    const addGroup = document.getElementById("addStatusGroup");
    const addSortOrder = document.getElementById("addStatusSortOrder");
    const addColor = document.getElementById("addStatusColor");
    const addActive = document.getElementById("addStatusActive");

    const editId = document.getElementById("editStatusId");
    const editCode = document.getElementById("editStatusCode");
    const editName = document.getElementById("editStatusName");
    const editGroup = document.getElementById("editStatusGroup");
    const editSortOrder = document.getElementById("editStatusSortOrder");
    const editColor = document.getElementById("editStatusColor");
    const editActive = document.getElementById("editStatusActive");

    const deleteStatusName = deleteModal?.querySelector(
        ".netasset-delete-modal__target",
    );

    const searchInput = document.getElementById("statusSearch");
    const groupFilter = document.getElementById("groupFilter");
    const activeFilter = document.getElementById("activeFilter");

    /* =========================================================
       HELPERS
    ========================================================= */

    function openModal(modal) {
        if (modal && !modal.open) {
            modal.showModal();
        }
    }

    function closeModal(modal) {
        if (modal?.open) {
            modal.close();
        }
    }

    function setFormMethod(form, method) {
        if (!form) return;

        // Laravel method spoofing: actual HTML method remains POST.
        form.method = "POST";

        let methodInput = form.querySelector('input[name="_method"]');

        if (method === "POST") {
            methodInput?.remove();
            return;
        }

        if (!methodInput) {
            methodInput = document.createElement("input");
            methodInput.type = "hidden";
            methodInput.name = "_method";
            form.appendChild(methodInput);
        }

        methodInput.value = method;
    }

    function getStoreUrl() {
        return (
            openAddButton?.dataset.storeUrl ||
            addForm?.dataset.storeUrl ||
            "/lifecycle"
        );
    }

    function getStatusUrl(id, button = null) {
        return (
            button?.dataset.statusUrl || `/lifecycle/${encodeURIComponent(id)}`
        );
    }

    function normalizeActive(value) {
        return (
            value === true || value === 1 || value === "1" || value === "true"
        );
    }

    /* =========================================================
       ADD STATUS
    ========================================================= */

    if (openAddButton && addModal) {
        openAddButton.addEventListener("click", () => {
            if (addForm) {
                addForm.reset();
                addForm.action = getStoreUrl();
                setFormMethod(addForm, "POST");
            }

            if (addSortOrder) {
                addSortOrder.value = "1";
            }

            if (addColor) {
                addColor.value = "#14B8A6";
            }

            if (addActive) {
                addActive.checked = true;
            }

            openModal(addModal);
        });
    }

    /* =========================================================
       EDIT STATUS
    ========================================================= */

    window.openEditStatus = function (
        id,
        name,
        group,
        color,
        sortOrder,
        isActive,
        button = null,
    ) {
        if (!editModal || !editForm) {
            console.error("Edit modal atau form tidak ditemukan.");
            return;
        }

        if (editId) {
            editId.value = id;
        }

        if (editCode) {
            editCode.value = id;
        }

        if (editName) {
            editName.value = name ?? "";
        }

        if (editGroup) {
            editGroup.value = String(group ?? "").toLowerCase();
        }

        if (editSortOrder) {
            editSortOrder.value = sortOrder ?? 1;
        }

        if (editColor) {
            editColor.value = color || "#14B8A6";
        }

        if (editActive) {
            editActive.checked = normalizeActive(isActive);
        }

        editForm.action = getStatusUrl(id, button);
        setFormMethod(editForm, "PUT");

        openModal(editModal);

        if (editName) {
            requestAnimationFrame(() => {
                editName.focus();

                const length = editName.value.length;

                try {
                    editName.setSelectionRange(length, length);
                } catch {
                    // Abaikan jika input tidak mendukung selection range.
                }
            });
        }
    };

    // Support tombol Edit yang memakai data attributes.
    document
        .querySelectorAll('[data-status-action="edit"]')
        .forEach((button) => {
            button.addEventListener("click", () => {
                window.openEditStatus(
                    button.dataset.statusId,
                    button.dataset.statusName,
                    button.dataset.statusGroup,
                    button.dataset.statusColor,
                    button.dataset.statusSortOrder,
                    button.dataset.statusActive,
                    button,
                );
            });
        });

    /* =========================================================
       DELETE STATUS
    ========================================================= */

    function openDeleteStatus(button) {
        if (!deleteModal || !deleteForm) {
            console.error("Delete modal atau form tidak ditemukan.");
            return;
        }

        const id = button.dataset.statusId;
        const statusName = button.dataset.statusName || "this status";
        const statusUrl = getStatusUrl(id, button);

        if (deleteStatusName) {
            deleteStatusName.textContent = statusName;
        }

        deleteForm.action = statusUrl;
        setFormMethod(deleteForm, "DELETE");

        openModal(deleteModal);
    }

    document
        .querySelectorAll('[data-status-action="delete"]')
        .forEach((button) => {
            button.addEventListener("click", () => {
                openDeleteStatus(button);
            });
        });

    /* =========================================================
       SHARED MODAL CLOSE BUTTONS
    ========================================================= */

    document.querySelectorAll("[data-modal-close]").forEach((button) => {
        button.addEventListener("click", () => {
            // Shared template may use a modal ID in data-modal-close.
            const modalId = button.dataset.modalClose;
            const modal = modalId
                ? document.getElementById(modalId)
                : button.closest("dialog");

            closeModal(modal);
        });
    });

    // Compatibility with old close/cancel buttons if any remain.
    const legacyCloseButtons = [
        ["closeAddStatus", addModal],
        ["cancelAddStatus", addModal],
        ["closeEditStatus", editModal],
        ["cancelEditStatus", editModal],
        ["closeDeleteStatus", deleteModal],
        ["cancelDeleteStatus", deleteModal],
    ];

    legacyCloseButtons.forEach(([id, modal]) => {
        const button = document.getElementById(id);

        if (button && modal) {
            button.addEventListener("click", () => closeModal(modal));
        }
    });

    /* =========================================================
       CLOSE WHEN CLICKING THE BACKDROP
    ========================================================= */

    [addModal, editModal, deleteModal].forEach((modal) => {
        if (!modal) return;

        modal.addEventListener("click", (event) => {
            if (event.target === modal) {
                closeModal(modal);
            }
        });
    });

    /* =========================================================
       REFRESH / RESET VIEW
    ========================================================= */

    if (refreshButton) {
        refreshButton.addEventListener("click", () => {
            window.location.href = window.location.pathname;
        });
    }

    /* =========================================================
       FILTERS
       Query parameters: search, group, active
    ========================================================= */

    /* =========================================================
   FILTERS + SUMMARY CARDS — NO PAGE RELOAD
========================================================= */

    const statusRows = Array.from(
        document.querySelectorAll("#statusTableBody tr[data-status-group]"),
    );

    const summaryCards = document.querySelectorAll(
        ".lifecycle-stat-card[data-filter]",
    );

    const resultCount = document.getElementById("statusResultCount");
    const showingCount = document.getElementById("showingStatusCount");

    const emptyRow = document.querySelector(
        "#statusTableBody tr:not([data-status-group])",
    );

    function applyLocalFilters() {
        const search = (searchInput?.value || "").trim().toLowerCase();

        const group = groupFilter?.value || "all";
        const active = activeFilter?.value || "all";

        let visibleCount = 0;

        statusRows.forEach((row) => {
            const rowGroup = row.dataset.statusGroup || "";
            const rowActive = row.dataset.statusActive || "";

            const matchesSearch = row.textContent
                .toLowerCase()
                .includes(search);

            const matchesGroup = group === "all" || rowGroup === group;

            const matchesActive = active === "all" || rowActive === active;

            const visible = matchesSearch && matchesGroup && matchesActive;

            row.hidden = !visible;

            if (visible) {
                visibleCount++;
            }
        });

        if (emptyRow) {
            emptyRow.hidden = statusRows.length > 0 || visibleCount > 0;
        }

        if (resultCount) {
            resultCount.textContent = `${visibleCount} statuses`;
        }

        if (showingCount) {
            showingCount.textContent = visibleCount;
        }

        summaryCards.forEach((card) => {
            const filter = card.dataset.filter;

            const selected =
                (filter === "all" && group === "all" && active === "all") ||
                (filter === "lifecycle" && group === "lifecycle") ||
                (filter === "operational" && group === "operational") ||
                (filter === "active" && active === "active");

            card.classList.toggle("is-selected", selected);
            card.setAttribute("aria-pressed", String(selected));
        });
    }

    /* Search: filter immediately without navigating */
    if (searchInput) {
        searchInput.addEventListener("input", applyLocalFilters);
    }

    /* Dropdowns: update the table immediately */
    if (groupFilter) {
        groupFilter.addEventListener("change", applyLocalFilters);
    }

    if (activeFilter) {
        activeFilter.addEventListener("change", applyLocalFilters);
    }

    /* Summary cards: filter locally without reloading */
    summaryCards.forEach((card) => {
        card.addEventListener("click", (event) => {
            event.preventDefault();

            const filter = card.dataset.filter;

            if (searchInput) {
                searchInput.value = "";
            }

            if (filter === "all") {
                if (groupFilter) groupFilter.value = "all";
                if (activeFilter) activeFilter.value = "all";
            } else if (filter === "lifecycle") {
                if (groupFilter) groupFilter.value = "lifecycle";
                if (activeFilter) activeFilter.value = "all";
            } else if (filter === "operational") {
                if (groupFilter) groupFilter.value = "operational";
                if (activeFilter) activeFilter.value = "all";
            } else if (filter === "active") {
                if (groupFilter) groupFilter.value = "all";
                if (activeFilter) activeFilter.value = "active";
            }

            applyLocalFilters();
        });
    });

    /* Apply filters to the initial server-rendered rows */
    applyLocalFilters();
});
