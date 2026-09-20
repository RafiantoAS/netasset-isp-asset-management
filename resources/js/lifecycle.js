document.addEventListener("DOMContentLoaded", () => {
    /*
    |--------------------------------------------------------------------------
    | ELEMENTS
    |--------------------------------------------------------------------------
    */

    const addModal = document.getElementById("addStatusModal");
    const editModal = document.getElementById("editStatusModal");
    const deleteModal = document.getElementById("deleteStatusModal");

    const openAddButton = document.getElementById("openAddStatus");
    const closeAddButton = document.getElementById("closeAddStatus");
    const cancelAddButton = document.getElementById("cancelAddStatus");

    const closeEditButton = document.getElementById("closeEditStatus");
    const cancelEditButton = document.getElementById("cancelEditStatus");

    const closeDeleteButton = document.getElementById("closeDeleteStatus");
    const cancelDeleteButton = document.getElementById("cancelDeleteStatus");

    const refreshButton = document.getElementById("refreshStatuses");

    const editForm = document.getElementById("editStatusForm");
    const deleteForm = document.getElementById("deleteStatusForm");

    const editId = document.getElementById("editStatusId");
    const editCode = document.getElementById("editStatusCode");
    const editName = document.getElementById("editStatusName");
    const editGroup = document.getElementById("editStatusGroup");
    const editSortOrder = document.getElementById("editStatusSortOrder");
    const editColor = document.getElementById("editStatusColor");
    const editActive = document.getElementById("editStatusActive");

    const deleteStatusName = document.getElementById("deleteStatusName");

    const searchInput = document.getElementById("statusSearch");
    const groupFilter = document.getElementById("groupFilter");
    const activeFilter = document.getElementById("activeFilter");

    /*
    |--------------------------------------------------------------------------
    | ADD STATUS
    |--------------------------------------------------------------------------
    */

    if (openAddButton && addModal) {
        openAddButton.addEventListener("click", () => {
            addModal.showModal();
        });
    }

    if (closeAddButton && addModal) {
        closeAddButton.addEventListener("click", () => {
            addModal.close();
        });
    }

    if (cancelAddButton && addModal) {
        cancelAddButton.addEventListener("click", () => {
            addModal.close();
        });
    }

    /*
    |--------------------------------------------------------------------------
    | EDIT STATUS
    |--------------------------------------------------------------------------
    */

    window.openEditStatus = function (
        id,
        name,
        group,
        color,
        sortOrder,
        isActive,
    ) {
        if (!editModal) {
            console.error("Edit modal tidak ditemukan.");
            return;
        }

        if (editId) {
            editId.value = id;
        }

        if (editCode) {
            editCode.value = id;
        }

        if (editName) {
            editName.value = name;
        }

        if (editGroup) {
            editGroup.value = group;
        }

        if (editSortOrder) {
            editSortOrder.value = sortOrder;
        }

        if (editColor) {
            editColor.value = color;
        }

        if (editActive) {
            editActive.checked =
                isActive === true || isActive === 1 || isActive === "1";
        }

        if (editForm) {
            editForm.action = `/lifecycle/${id}`;
        }

        editModal.showModal();

        /*
        |--------------------------------------------------------------------------
        | FOCUS STATUS NAME
        |--------------------------------------------------------------------------
        */

        if (editName) {
            editName.focus();

            const length = editName.value.length;

            try {
                editName.setSelectionRange(length, length);
            } catch (error) {
                // Abaikan jika browser tidak mendukung
            }
        }
    };

    /*
    |--------------------------------------------------------------------------
    | CLOSE EDIT MODAL
    |--------------------------------------------------------------------------
    */

    if (closeEditButton && editModal) {
        closeEditButton.addEventListener("click", () => {
            editModal.close();
        });
    }

    if (cancelEditButton && editModal) {
        cancelEditButton.addEventListener("click", () => {
            editModal.close();
        });
    }

    /*
    |--------------------------------------------------------------------------
    | DELETE STATUS
    |--------------------------------------------------------------------------
    */

    function openDeleteStatus(button) {
        if (!deleteModal || !deleteForm) {
            console.error("Delete modal atau delete form tidak ditemukan.");
            return;
        }

        const statusName = button.dataset.statusName || "this status";
        const statusUrl = button.dataset.statusUrl || "";

        /*
        |--------------------------------------------------------------------------
        | SET STATUS NAME
        |--------------------------------------------------------------------------
        */

        if (deleteStatusName) {
            deleteStatusName.textContent = statusName;
        }

        /*
        |--------------------------------------------------------------------------
        | SET DELETE FORM ACTION
        |--------------------------------------------------------------------------
        */

        if (statusUrl) {
            deleteForm.action = statusUrl;
        }

        /*
        |--------------------------------------------------------------------------
        | OPEN MODAL
        |--------------------------------------------------------------------------
        */

        deleteModal.showModal();
    }

    /*
    |--------------------------------------------------------------------------
    | DELETE BUTTON EVENT
    |--------------------------------------------------------------------------
    */

    const deleteButtons = document.querySelectorAll(
        '[data-status-action="delete"]',
    );

    deleteButtons.forEach((button) => {
        button.addEventListener("click", () => {
            openDeleteStatus(button);
        });
    });

    /*
    |--------------------------------------------------------------------------
    | CLOSE DELETE MODAL
    |--------------------------------------------------------------------------
    */

    if (closeDeleteButton && deleteModal) {
        closeDeleteButton.addEventListener("click", () => {
            deleteModal.close();
        });
    }

    if (cancelDeleteButton && deleteModal) {
        cancelDeleteButton.addEventListener("click", () => {
            deleteModal.close();
        });
    }

    /*
    |--------------------------------------------------------------------------
    | CLOSE MODALS BY BACKDROP
    |--------------------------------------------------------------------------
    */

    if (addModal) {
        addModal.addEventListener("click", (event) => {
            if (event.target === addModal) {
                addModal.close();
            }
        });
    }

    if (editModal) {
        editModal.addEventListener("click", (event) => {
            if (event.target === editModal) {
                editModal.close();
            }
        });
    }

    if (deleteModal) {
        deleteModal.addEventListener("click", (event) => {
            if (event.target === deleteModal) {
                deleteModal.close();
            }
        });
    }

    /*
    |--------------------------------------------------------------------------
    | REFRESH
    |--------------------------------------------------------------------------
    */

    if (refreshButton) {
        refreshButton.addEventListener("click", () => {
            window.location.reload();
        });
    }

    /*
    |--------------------------------------------------------------------------
    | FILTER
    |--------------------------------------------------------------------------
    |
    | Laravel Controller:
    |
    | search
    | group
    | active
    |
    */

    function applyFilters() {
        const url = new URL(window.location.href);

        const search = searchInput?.value.trim() || "";

        const group = groupFilter?.value || "all";

        const active = activeFilter?.value || "all";

        /*
        |--------------------------------------------------------------------------
        | SEARCH
        |--------------------------------------------------------------------------
        */

        if (search) {
            url.searchParams.set("search", search);
        } else {
            url.searchParams.delete("search");
        }

        /*
        |--------------------------------------------------------------------------
        | GROUP
        |--------------------------------------------------------------------------
        */

        if (group && group !== "all") {
            url.searchParams.set("group", group);
        } else {
            url.searchParams.delete("group");
        }

        /*
        |--------------------------------------------------------------------------
        | ACTIVE
        |--------------------------------------------------------------------------
        */

        if (active && active !== "all") {
            url.searchParams.set("active", active);
        } else {
            url.searchParams.delete("active");
        }

        /*
        |--------------------------------------------------------------------------
        | REDIRECT
        |--------------------------------------------------------------------------
        */

        window.location.href = url.toString();
    }

    /*
    |--------------------------------------------------------------------------
    | GROUP FILTER
    |--------------------------------------------------------------------------
    */

    if (groupFilter) {
        groupFilter.addEventListener("change", () => {
            applyFilters();
        });
    }

    /*
    |--------------------------------------------------------------------------
    | ACTIVE FILTER
    |--------------------------------------------------------------------------
    */

    if (activeFilter) {
        activeFilter.addEventListener("change", () => {
            applyFilters();
        });
    }

    /*
    |--------------------------------------------------------------------------
    | SEARCH
    |--------------------------------------------------------------------------
    */

    let searchTimer = null;

    if (searchInput) {
        searchInput.addEventListener("input", () => {
            clearTimeout(searchTimer);

            searchTimer = setTimeout(() => {
                applyFilters();
            }, 400);
        });
    }

    /*
    |--------------------------------------------------------------------------
    | RESTORE FILTER VALUES FROM URL
    |--------------------------------------------------------------------------
    */

    const params = new URLSearchParams(window.location.search);

    if (searchInput) {
        searchInput.value = params.get("search") || "";
    }

    if (groupFilter) {
        groupFilter.value = params.get("group") || "all";
    }

    if (activeFilter) {
        activeFilter.value = params.get("active") || "all";
    }

    /*
    |--------------------------------------------------------------------------
    | CARD FILTER
    |--------------------------------------------------------------------------
    */

    const filterCards = document.querySelectorAll("[data-filter]");

    filterCards.forEach((card) => {
        card.addEventListener("click", () => {
            const filter = card.dataset.filter;

            const url = new URL(window.location.href);

            /*
            |--------------------------------------------------------------------------
            | RESET FILTER
            |--------------------------------------------------------------------------
            */

            url.searchParams.delete("search");
            url.searchParams.delete("group");
            url.searchParams.delete("active");

            /*
            |--------------------------------------------------------------------------
            | TOTAL
            |--------------------------------------------------------------------------
            */

            if (filter === "all") {
                // Tidak perlu parameter
            } else if (filter === "lifecycle") {
                /*
            |--------------------------------------------------------------------------
            | LIFECYCLE
            |--------------------------------------------------------------------------
            */
                url.searchParams.set("group", "lifecycle");
            } else if (filter === "operational") {
                /*
            |--------------------------------------------------------------------------
            | OPERATIONAL
            |--------------------------------------------------------------------------
            */
                url.searchParams.set("group", "operational");
            } else if (filter === "active") {
                /*
            |--------------------------------------------------------------------------
            | ACTIVE
            |--------------------------------------------------------------------------
            */
                url.searchParams.set("active", "active");
            }

            window.location.href = url.toString();
        });
    });
});
