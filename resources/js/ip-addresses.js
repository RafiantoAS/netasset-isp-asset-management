document.addEventListener("DOMContentLoaded", () => {
    const page = document.querySelector(".ip-addresses-page");

    if (!page) {
        return;
    }

    /* ============================================================
       HELPERS
    ============================================================ */

    function openModal(modal) {
        if (!modal) {
            return;
        }

        if (typeof modal.showModal === "function" && !modal.open) {
            modal.showModal();
        }
    }

    function closeModal(modal) {
        if (modal?.open) {
            modal.close();
        }
    }

    function escapeHtml(value) {
        return String(value ?? "")
            .replace(/&/g, "&amp;")
            .replace(/</g, "&lt;")
            .replace(/>/g, "&gt;")
            .replace(/"/g, "&quot;")
            .replace(/'/g, "&#039;");
    }

    /* ============================================================
       ADD / EDIT IP ADDRESS — MASTER MODAL
    ============================================================ */

    const ipAddressModal = document.getElementById("ipAddressModal");
    const ipAddressForm = document.getElementById("ipAddressForm");
    const openAddButton = document.getElementById("openAddIpAddressModal");

    /*
     * The modal is shared by:
     * ADD  -> Create IP Address
     * EDIT -> Update IP Address
     */

    const modalTitle = ipAddressModal?.querySelector(
        ".netasset-form-modal__title",
    );

    const modalDescription = ipAddressModal?.querySelector(
        ".netasset-form-modal__description",
    );

    const modalSubmitButton = ipAddressModal?.querySelector(
        'button[type="submit"]',
    );

    const ipPoolInput = document.getElementById("ip_pool_id");
    const addressInput = document.getElementById("address");
    const statusInput = document.getElementById("status");
    const hostnameInput = document.getElementById("hostname");
    const assignedAssetInput = document.getElementById("assigned_asset_id");
    const descriptionInput = document.getElementById("description");
    const notesInput = document.getElementById("notes");

    /*
     * Remember original CREATE configuration.
     */

    const createFormAction = ipAddressForm?.getAttribute("action") || "";
    const createFormMethod = ipAddressForm?.getAttribute("method") || "POST";

    const createTitle = modalTitle?.textContent?.trim() || "Add IP Address";

    const createDescription =
        modalDescription?.textContent?.trim() ||
        "Create a new IP address resource.";

    const createSubmitText =
        modalSubmitButton?.textContent?.trim() || "Create IP Address";

    function resetIpAddressFormForCreate() {
        if (!ipAddressForm) {
            return;
        }

        ipAddressForm.reset();

        /*
         * Restore Laravel create endpoint.
         */

        if (createFormAction) {
            ipAddressForm.setAttribute("action", createFormAction);
        }

        ipAddressForm.setAttribute("method", createFormMethod);

        /*
         * Remove PUT/PATCH method override if one was added.
         */

        const methodOverride = ipAddressForm.querySelector(
            'input[name="_method"]',
        );

        if (methodOverride) {
            methodOverride.remove();
        }

        if (modalTitle) {
            modalTitle.textContent = createTitle;
        }

        if (modalDescription) {
            modalDescription.textContent = createDescription;
        }

        if (modalSubmitButton) {
            modalSubmitButton.textContent = createSubmitText;
        }
    }

    function prepareIpAddressFormForEdit(ip, updateUrl) {
        if (!ipAddressForm) {
            return;
        }

        /*
         * Laravel update endpoint.
         */

        ipAddressForm.setAttribute("action", updateUrl);
        ipAddressForm.setAttribute("method", "POST");

        /*
         * Add Laravel PUT method override.
         */

        let methodOverride = ipAddressForm.querySelector(
            'input[name="_method"]',
        );

        if (!methodOverride) {
            methodOverride = document.createElement("input");
            methodOverride.type = "hidden";
            methodOverride.name = "_method";

            ipAddressForm.appendChild(methodOverride);
        }

        methodOverride.value = "PUT";

        /*
         * Change modal header.
         */

        if (modalTitle) {
            modalTitle.textContent = "Edit IP Address";
        }

        if (modalDescription) {
            modalDescription.textContent = "Update IP address information.";
        }

        if (modalSubmitButton) {
            modalSubmitButton.textContent = "Update IP Address";
        }

        /*
         * Populate fields.
         */

        if (ipPoolInput) {
            ipPoolInput.value = ip.ip_pool_id ?? "";
        }

        if (addressInput) {
            addressInput.value = ip.address ?? "";
        }

        if (statusInput) {
            statusInput.value = ip.status ?? "available";
        }

        if (hostnameInput) {
            hostnameInput.value = ip.hostname ?? "";
        }

        if (assignedAssetInput) {
            assignedAssetInput.value = ip.assigned_asset_id ?? "";
        }

        if (descriptionInput) {
            descriptionInput.value = ip.description ?? "";
        }

        if (notesInput) {
            notesInput.value = ip.notes ?? "";
        }
    }

    /*
     * OPEN ADD
     */

    openAddButton?.addEventListener("click", () => {
        resetIpAddressFormForCreate();
        openModal(ipAddressModal);
    });

    /*
     * CLOSE / CANCEL buttons inside master form modal.
     *
     * We deliberately use the reusable component's modal-close
     * attributes/classes instead of inventing another modal.
     */

    ipAddressModal
        ?.querySelectorAll("[data-modal-close], .netasset-modal__close")
        .forEach((button) => {
            button.addEventListener("click", () => {
                closeModal(ipAddressModal);
            });
        });

    /*
     * Backdrop click.
     */

    ipAddressModal?.addEventListener("click", (event) => {
        if (event.target === ipAddressModal) {
            closeModal(ipAddressModal);
        }
    });

    /*
     * ESC.
     */

    ipAddressModal?.addEventListener("cancel", () => {
        closeModal(ipAddressModal);
    });

    /* ============================================================
       SEARCH
    ============================================================ */

    const searchInput = document.getElementById("ipAddressSearch");
    const statusFilter = document.getElementById("ipAddressStatusFilter");
    const poolFilter = document.getElementById("ipAddressPoolFilter");

    const rows = Array.from(page.querySelectorAll(".ip-address-row"));

    const resultCount = document.getElementById("ipAddressResultCount");

    const footerCount = document.getElementById("ipAddressFooterCount");

    const statCards = Array.from(
        page.querySelectorAll(".ip-address-stat-card"),
    );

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

    searchInput?.addEventListener("input", filterIpAddresses);

    statusFilter?.addEventListener("change", () => {
        const selectedStatus = (statusFilter.value || "all").toLowerCase();

        statCards.forEach((card) => {
            const cardStatus = (
                card.dataset.statusFilter || "all"
            ).toLowerCase();

            card.classList.toggle("active-card", cardStatus === selectedStatus);
        });

        filterIpAddresses();
    });

    poolFilter?.addEventListener("change", filterIpAddresses);

    /* ============================================================
       STAT CARD FILTER
    ============================================================ */

    statCards.forEach((card) => {
        card.addEventListener("click", () => {
            const status = (card.dataset.statusFilter || "all").toLowerCase();

            if (statusFilter) {
                statusFilter.value = status;
            }

            statCards.forEach((item) => {
                item.classList.remove("active-card");
            });

            card.classList.add("active-card");

            filterIpAddresses();
        });

        card.addEventListener("keydown", (event) => {
            if (event.key === "Enter" || event.key === " ") {
                event.preventDefault();
                card.click();
            }
        });
    });

    /* ============================================================
       VIEW IP ADDRESS — MASTER VIEW MODAL
    ============================================================ */

    const viewModal = document.getElementById("viewIpAddressModal");

    const viewButtons = page.querySelectorAll(".action-view");

    const viewIpAddress = document.getElementById("viewIpAddress");

    const viewIpPool = document.getElementById("viewIpPool");

    const viewIpStatus = document.getElementById("viewIpStatus");

    const viewIpHostname = document.getElementById("viewIpHostname");

    const viewIpAssignedAsset = document.getElementById("viewIpAssignedAsset");

    const viewIpDescription = document.getElementById("viewIpDescription");

    const viewIpNotes = document.getElementById("viewIpNotes");

    function setViewValue(element, value) {
        if (element) {
            element.textContent =
                value === null || value === undefined || value === ""
                    ? "—"
                    : value;
        }
    }

    viewButtons.forEach((button) => {
        button.addEventListener("click", async () => {
            const id = button.dataset.ipAddressId;

            if (!id || !viewModal) {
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

                const data = await response.json();

                /*
                 * Laravel may return either:
                 * { address: ... }
                 * OR
                 * { ipAddress: {...} }
                 */

                const ip = data.ipAddress || data;

                const poolName = ip.ip_pool?.name || ip.ipPool?.name || "—";

                const status = ip.status
                    ? ip.status.charAt(0).toUpperCase() + ip.status.slice(1)
                    : "—";

                setViewValue(viewIpAddress, ip.address);

                setViewValue(viewIpPool, poolName);

                setViewValue(viewIpStatus, status);

                setViewValue(viewIpHostname, ip.hostname);

                setViewValue(viewIpAssignedAsset, ip.assigned_asset_id);

                setViewValue(viewIpDescription, ip.description);

                setViewValue(viewIpNotes, ip.notes);

                openModal(viewModal);
            } catch (error) {
                console.error(error);

                alert("Unable to load IP address details.");
            }
        });
    });

    /*
     * View modal close buttons.
     */

    viewModal
        ?.querySelectorAll("[data-modal-close], .netasset-modal__close")
        .forEach((button) => {
            button.addEventListener("click", () => {
                closeModal(viewModal);
            });
        });

    viewModal?.addEventListener("click", (event) => {
        if (event.target === viewModal) {
            closeModal(viewModal);
        }
    });

    viewModal?.addEventListener("cancel", () => {
        closeModal(viewModal);
    });

    /* ============================================================
       EDIT IP ADDRESS — USE MASTER FORM
    ============================================================ */

    const editButtons = page.querySelectorAll(".action-edit");

    editButtons.forEach((button) => {
        button.addEventListener("click", async () => {
            const id = button.dataset.ipAddressId;

            if (!id || !ipAddressModal) {
                return;
            }

            const editUrl = `/ip-addresses/${id}/edit`;
            const updateUrl = `/ip-addresses/${id}`;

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

                const ip = data.ipAddress || data;

                prepareIpAddressFormForEdit(ip, updateUrl);

                openModal(ipAddressModal);
            } catch (error) {
                console.error(error);

                alert("Unable to load IP address edit form.");
            }
        });
    });

    /* ============================================================
       DELETE IP ADDRESS — MASTER DELETE MODAL
    ============================================================ */

    const deleteIpAddressModal = document.getElementById(
        "ipAddressDeleteModal",
    );

    /*
     * We support both the new reusable component
     * and the old IDs in case the rendered component
     * still contains them.
     */

    const deleteValue = deleteIpAddressModal?.querySelector(
        ".netasset-delete-modal__target",
    );

    const closeDeleteButton = deleteIpAddressModal?.querySelector(
        ".netasset-delete-modal__close",
    );

    const cancelDeleteButton = document.getElementById("cancelDeleteIpAddress");

    const confirmDeleteButton = deleteIpAddressModal?.querySelector(
        ".netasset-delete-modal__confirm",
    );

    let pendingDeleteForm = null;

    /*
     * Open delete confirmation.
     */

    document.querySelectorAll(".delete-ip-address-form").forEach((form) => {
        form.addEventListener("submit", (event) => {
            event.preventDefault();

            pendingDeleteForm = form;

            const row = form.closest(".ip-address-row");

            const ipAddress =
                row?.querySelector(".technical-text")?.textContent?.trim() ||
                "Unknown IP address";

            if (deleteValue) {
                deleteValue.textContent = ipAddress;
            }

            if (deleteIpAddressModal) {
                openModal(deleteIpAddressModal);
            }
        });
    });

    /*
     * Confirm delete.
     */

    confirmDeleteButton?.addEventListener("click", (event) => {
        event.preventDefault();

        if (!pendingDeleteForm) {
            return;
        }

        const formToSubmit = pendingDeleteForm;

        pendingDeleteForm = null;

        formToSubmit.submit();
    });
    /*
     * Close delete.
     */

    function closeDeleteModal() {
        if (!deleteIpAddressModal) {
            return;
        }

        closeModal(deleteIpAddressModal);

        pendingDeleteForm = null;
    }

    closeDeleteButton?.addEventListener("click", closeDeleteModal);

    cancelDeleteButton?.addEventListener("click", closeDeleteModal);

    /*
     * Reusable delete component close buttons.
     */

    deleteIpAddressModal
        ?.querySelectorAll("[data-modal-close], .netasset-modal__close")
        .forEach((button) => {
            button.addEventListener("click", closeDeleteModal);
        });

    /*
     * Backdrop.
     */

    deleteIpAddressModal?.addEventListener("click", (event) => {
        if (event.target === deleteIpAddressModal) {
            closeDeleteModal();
        }
    });

    /*
     * ESC.
     */

    deleteIpAddressModal?.addEventListener("cancel", closeDeleteModal);

    /* ============================================================
       GLOBAL ESCAPE
    ============================================================ */

    document.addEventListener("keydown", (event) => {
        if (event.key !== "Escape") {
            return;
        }

        if (ipAddressModal?.open) {
            closeModal(ipAddressModal);
        }

        if (viewModal?.open) {
            closeModal(viewModal);
        }

        if (deleteIpAddressModal?.open) {
            closeDeleteModal();
        }
    });

    /* ============================================================
       INITIALIZE
    ============================================================ */

    filterIpAddresses();
});
