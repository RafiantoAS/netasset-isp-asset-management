document.addEventListener("DOMContentLoaded", function () {
    /*
    |--------------------------------------------------------------------------
    | MODALS
    |--------------------------------------------------------------------------
    */

    const addVmModal = document.getElementById("addVmModal");
    const viewVmModal = document.getElementById("viewVmModal");
    const editVmModal = document.getElementById("editVmModal");

    const openAddVmButton = document.getElementById("openAddVmModal");

    /*
    |--------------------------------------------------------------------------
    | OPEN ADD VM MODAL
    |--------------------------------------------------------------------------
    */

    if (openAddVmButton && addVmModal) {
        openAddVmButton.addEventListener("click", function () {
            addVmModal.showModal();
        });
    }

    /*
    |--------------------------------------------------------------------------
    | CLOSE MODALS
    |--------------------------------------------------------------------------
    */

    document.querySelectorAll("[data-close-modal]").forEach(function (button) {
        button.addEventListener("click", function () {
            const modalId = button.dataset.closeModal;
            const modal = document.getElementById(modalId);

            if (modal) {
                modal.close();
            }
        });
    });

    /*
    |--------------------------------------------------------------------------
    | VIEW VM
    |--------------------------------------------------------------------------
    */

    document
        .querySelectorAll('[data-action="view"]')
        .forEach(function (button) {
            button.addEventListener("click", function () {
                const data = button.dataset;

                /*
                | CORE INFORMATION
                */

                const name = document.getElementById("view_vm_name");
                const hostname = document.getElementById("view_vm_hostname");
                const status = document.getElementById("view_vm_status");
                const operatingSystem = document.getElementById(
                    "view_vm_operating_system",
                );

                /*
                | RESOURCE INFORMATION
                */

                const ipAddress = document.getElementById("view_vm_ip_address");

                const vcpus = document.getElementById("view_vm_vcpus");

                const memory = document.getElementById("view_vm_memory");

                const storage = document.getElementById("view_vm_storage");

                /*
                | DESCRIPTION / NOTES
                */

                const description = document.getElementById(
                    "view_vm_description",
                );

                const notes = document.getElementById("view_vm_notes");

                /*
                | SET VALUES
                */

                if (name) {
                    name.textContent = data.name || "-";
                }

                if (hostname) {
                    hostname.textContent = data.hostname || "-";
                }

                if (operatingSystem) {
                    operatingSystem.textContent = data.operatingSystem || "-";
                }

                if (ipAddress) {
                    ipAddress.textContent = data.ipAddress || "-";
                }

                if (vcpus) {
                    vcpus.textContent = data.vcpus || "-";
                }

                if (memory) {
                    memory.textContent = data.memoryMb
                        ? `${data.memoryMb} MB`
                        : "-";
                }

                if (storage) {
                    storage.textContent = data.storageGb
                        ? `${data.storageGb} GB`
                        : "-";
                }

                if (description) {
                    description.textContent = data.description || "-";
                }

                if (notes) {
                    notes.textContent = data.notes || "-";
                }

                /*
                | STATUS BADGE
                */

                if (status) {
                    const statusValue = (data.status || "")
                        .toLowerCase()
                        .trim();

                    status.textContent = statusValue
                        ? statusValue.toUpperCase()
                        : "-";

                    status.classList.remove(
                        "status-badge",
                        "status-running",
                        "status-stopped",
                        "status-suspended",
                        "status-disabled",
                    );

                    if (statusValue) {
                        status.classList.add(
                            "status-badge",
                            `status-${statusValue}`,
                        );
                    }
                }

                /*
                | OPEN VIEW MODAL
                */

                if (viewVmModal) {
                    viewVmModal.showModal();
                }
            });
        });

    /*
    |--------------------------------------------------------------------------
    | EDIT VM
    |--------------------------------------------------------------------------
    */

    document
        .querySelectorAll('[data-action="edit"]')
        .forEach(function (button) {
            button.addEventListener("click", function () {
                const data = button.dataset;

                /*
                | FORM
                */

                const editForm = document.getElementById("editVmForm");

                /*
                | INPUTS
                */

                const name = document.getElementById("edit_name");

                const hostname = document.getElementById("edit_hostname");

                const ipAddress = document.getElementById("edit_ip_address");

                const operatingSystem = document.getElementById(
                    "edit_operating_system",
                );

                const status = document.getElementById("edit_status");

                const vcpus = document.getElementById("edit_vcpus");

                const memory = document.getElementById("edit_memory_mb");

                const storage = document.getElementById("edit_storage_gb");

                const description = document.getElementById("edit_description");

                const notes = document.getElementById("edit_notes");

                /*
                | SET FORM ACTION
                |
                | Laravel:
                | PUT /vms/{id}
                */

                if (editForm) {
                    if (data.updateUrl) {
                        editForm.action = data.updateUrl;
                    } else if (data.id) {
                        editForm.action = `/vms/${data.id}`;
                    }
                }

                /*
                | FILL FORM
                */

                if (name) {
                    name.value = data.name || "";
                }

                if (hostname) {
                    hostname.value = data.hostname || "";
                }

                if (ipAddress) {
                    ipAddress.value = data.ipAddress || "";
                }

                if (operatingSystem) {
                    operatingSystem.value = data.operatingSystem || "";
                }

                if (status) {
                    status.value = data.status || "running";
                }

                if (vcpus) {
                    vcpus.value = data.vcpus || "";
                }

                if (memory) {
                    memory.value = data.memoryMb || "";
                }

                if (storage) {
                    storage.value = data.storageGb || "";
                }

                if (description) {
                    description.value = data.description || "";
                }

                if (notes) {
                    notes.value = data.notes || "";
                }

                /*
                | OPEN EDIT MODAL
                */

                if (editVmModal) {
                    editVmModal.showModal();
                }
            });
        });

    /*
    |--------------------------------------------------------------------------
    | SEARCH
    |--------------------------------------------------------------------------
    */

    const searchInput = document.getElementById("vmSearch");

    const statusFilter = document.getElementById("vmStatusFilter");

    const tableBody = document.getElementById("vmTableBody");

    const resultCount = document.getElementById("vmResultCount");

    /*
    |--------------------------------------------------------------------------
    | STAT CARDS
    |--------------------------------------------------------------------------
    */

    const statCards = document.querySelectorAll(".vm-stats .stat-card");

    /*
    |--------------------------------------------------------------------------
    | UPDATE ACTIVE CARD
    |--------------------------------------------------------------------------
    */

    function updateActiveCard(status) {
        statCards.forEach(function (card) {
            const cardStatus = card.dataset.status || "";

            if (cardStatus === status) {
                card.classList.add("is-active");
            } else {
                card.classList.remove("is-active");
            }
        });
    }

    /*
    |--------------------------------------------------------------------------
    | EMPTY STATE
    |--------------------------------------------------------------------------
    */

    function updateEmptyState(visibleCount) {
        if (!tableBody) {
            return;
        }

        // Empty row rendered by Blade when the database has no VMs.
        const serverEmptyRow = document.getElementById("emptyVmRow");

        // Empty row created by JavaScript when filters return no results.
        let filteredEmptyRow = document.getElementById("filteredVmEmptyRow");

        if (visibleCount === 0) {
            // Reuse the Blade empty row instead of creating a duplicate.
            if (serverEmptyRow) {
                serverEmptyRow.style.display = "";
                return;
            }

            if (!filteredEmptyRow) {
                filteredEmptyRow = document.createElement("tr");
                filteredEmptyRow.id = "filteredVmEmptyRow";

                filteredEmptyRow.innerHTML = `
                <td colspan="8" class="empty-state">
                    No VMs found.
                </td>
            `;

                tableBody.appendChild(filteredEmptyRow);
            }

            filteredEmptyRow.style.display = "";
        } else {
            if (serverEmptyRow) {
                serverEmptyRow.style.display = "none";
            }

            if (filteredEmptyRow) {
                filteredEmptyRow.remove();
            }
        }
    }

    /*
    |--------------------------------------------------------------------------
    | FILTER VMs
    |--------------------------------------------------------------------------
    */

    function applyFilters() {
        if (!tableBody) {
            return;
        }

        const searchValue = (searchInput?.value || "").toLowerCase().trim();

        const statusValue = statusFilter?.value || "";

        const rows = tableBody.querySelectorAll("tr[data-status]");

        let visibleCount = 0;

        rows.forEach(function (row) {
            const rowStatus = row.dataset.status || "";

            const rowSearch = row.dataset.search || "";

            const matchesSearch =
                searchValue === "" || rowSearch.includes(searchValue);

            const matchesStatus =
                statusValue === "" || rowStatus === statusValue;

            const visible = matchesSearch && matchesStatus;

            if (visible) {
                row.style.display = "";
                visibleCount++;
            } else {
                row.style.display = "none";
            }
        });

        /*
        | RESULT COUNT
        */

        if (resultCount) {
            resultCount.textContent = `Showing ${visibleCount} VM(s)`;
        }

        /*
        | EMPTY STATE
        */

        updateEmptyState(visibleCount);

        /*
        | ACTIVE CARD
        */

        updateActiveCard(statusValue);
    }

    /*
    |--------------------------------------------------------------------------
    | SEARCH EVENT
    |--------------------------------------------------------------------------
    */

    if (searchInput) {
        searchInput.addEventListener("input", applyFilters);
    }

    /*
    |--------------------------------------------------------------------------
    | STATUS FILTER EVENT
    |--------------------------------------------------------------------------
    */

    if (statusFilter) {
        statusFilter.addEventListener("change", applyFilters);
    }

    /*
    |--------------------------------------------------------------------------
    | STAT CARD CLICK
    |--------------------------------------------------------------------------
    */

    statCards.forEach(function (card) {
        card.addEventListener("click", function () {
            const status = card.dataset.status || "";

            if (statusFilter) {
                statusFilter.value = status;
            }

            applyFilters();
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
| DELETE VM MODAL
|--------------------------------------------------------------------------
*/

    const deleteVmModal = document.getElementById("deleteVmModal");

    const deleteVmName = document.getElementById("deleteVmName");

    const deleteVmConfirmForm = document.getElementById("deleteVmConfirmForm");

    document.querySelectorAll(".delete-vm-form").forEach(function (form) {
        form.addEventListener("submit", function (event) {
            event.preventDefault();

            const deleteButton = form.querySelector(".action-delete");

            const vmName = deleteButton?.dataset.name || "this virtual machine";

            /*
        |--------------------------------------------------------------------------
        | SET VM NAME
        |--------------------------------------------------------------------------
        */

            if (deleteVmName) {
                deleteVmName.textContent = vmName;
            }

            /*
        |--------------------------------------------------------------------------
        | SET DELETE ACTION
        |--------------------------------------------------------------------------
        */

            if (deleteVmConfirmForm) {
                deleteVmConfirmForm.action = form.action;
            }

            /*
        |--------------------------------------------------------------------------
        | OPEN DELETE MODAL
        |--------------------------------------------------------------------------
        */

            if (deleteVmModal) {
                deleteVmModal.showModal();
            }
        });
    });

    /*
    |--------------------------------------------------------------------------
    | MODAL BACKDROP CLICK
    |--------------------------------------------------------------------------
    |
    | Klik area luar modal -> close
    |
    */

    [addVmModal, viewVmModal, editVmModal, deleteVmModal].forEach(
        function (modal) {
            if (!modal) {
                return;
            }

            modal.addEventListener("click", function (event) {
                if (event.target === modal) {
                    modal.close();
                }
            });
        },
    );

    /*
    |--------------------------------------------------------------------------
    | INITIAL STATE
    |--------------------------------------------------------------------------
    */

    if (statusFilter) {
        statusFilter.value = "";
    }

    updateActiveCard("");

    applyFilters();
});

document.addEventListener("DOMContentLoaded", () => {
    const alerts = document.querySelectorAll(".alert");

    alerts.forEach((alert) => {
        setTimeout(() => {
            alert.style.transition = "opacity 0.4s ease";
            alert.style.opacity = "0";

            setTimeout(() => {
                alert.remove();
            }, 400);
        }, 3000);
    });
});
