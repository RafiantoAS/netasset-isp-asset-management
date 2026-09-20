document.addEventListener("DOMContentLoaded", () => {
    const addButton = document.getElementById("addProviderButton");

    const providerModal = document.getElementById("providerModal");
    const providerDetailsModal = document.getElementById(
        "providerDetailsModal",
    );

    const providerForm = document.getElementById("providerForm");

    const closeProviderModal = document.getElementById("closeProviderModal");

    const cancelProviderForm = document.getElementById("cancelProviderForm");

    const closeProviderDetails = document.getElementById(
        "closeProviderDetails",
    );

    const closeProviderDetailsButton = document.getElementById(
        "closeProviderDetailsButton",
    );

    const editProviderFromDetails = document.getElementById(
        "editProviderFromDetails",
    );

    const modalTitle = document.getElementById("providerModalTitle");

    const modalDescription = document.getElementById(
        "providerModalDescription",
    );

    const providerMethod = document.getElementById("providerMethod");

    const editingProviderId = document.getElementById("editingProviderId");

    const providerName = document.getElementById("providerName");

    const providerType = document.getElementById("providerType");

    const providerASN = document.getElementById("providerASN");

    const providerContact = document.getElementById("providerContact");

    const providerEmail = document.getElementById("providerEmail");

    const providerPhone = document.getElementById("providerPhone");

    const providerAddress = document.getElementById("providerAddress");

    const providerStatus = document.getElementById("providerStatus");

    /* =====================================================
   DELETE PROVIDER MODAL
===================================================== */

    const providerDeleteModal = document.getElementById("providerDeleteModal");

    const closeProviderDelete = document.getElementById("closeProviderDelete");

    const cancelProviderDelete = document.getElementById(
        "cancelProviderDelete",
    );

    const providerDeleteForm = document.getElementById("providerDeleteForm");

    const deleteProviderAvatar = document.getElementById(
        "deleteProviderAvatar",
    );

    const deleteProviderName = document.getElementById("deleteProviderName");

    const deleteProviderCode = document.getElementById("deleteProviderCode");

    const detailsProviderName = document.getElementById("detailsProviderName");

    const detailsProviderType = document.getElementById("detailsProviderType");

    const detailsProviderASN = document.getElementById("detailsProviderASN");

    const detailsProviderContact = document.getElementById(
        "detailsProviderContact",
    );

    const detailsProviderEmail = document.getElementById(
        "detailsProviderEmail",
    );

    const detailsProviderPhone = document.getElementById(
        "detailsProviderPhone",
    );

    const detailsProviderAddress = document.getElementById(
        "detailsProviderAddress",
    );

    const detailsProviderStatus = document.getElementById(
        "detailsProviderStatus",
    );

    let currentProviderId = null;

    const providers = window.providers ?? [];

    function openDialog(dialog) {
        if (!dialog) return;

        if (typeof dialog.showModal === "function") {
            dialog.showModal();
        } else {
            dialog.setAttribute("open", "");
        }
    }

    function closeDialog(dialog) {
        if (!dialog) return;

        if (typeof dialog.close === "function") {
            dialog.close();
        } else {
            dialog.removeAttribute("open");
        }
    }

    function resetForm() {
        providerForm.reset();

        providerMethod.value = "POST";
        editingProviderId.value = "";

        providerStatus.value = "active";

        providerForm.action = "/providers";
    }

    function openAddModal() {
        resetForm();

        modalTitle.textContent = "Add Provider";

        modalDescription.textContent = "Create a new provider record.";

        openDialog(providerModal);
    }

    function openEditModal(provider) {
        if (!provider) return;

        resetForm();

        modalTitle.textContent = "Edit Provider";

        modalDescription.textContent = "Update provider information.";

        providerMethod.value = "PUT";

        editingProviderId.value = provider.id;

        providerForm.action = `/providers/${provider.id}`;

        providerName.value = provider.name ?? "";

        providerType.value = provider.provider_type ?? "";

        providerASN.value = provider.asn ?? "";

        providerContact.value = provider.contact ?? "";

        providerEmail.value = provider.email ?? "";

        providerPhone.value = provider.phone ?? "";

        providerAddress.value = provider.address ?? "";

        providerStatus.value = provider.status ?? "active";

        openDialog(providerModal);
    }

    function openDetailsModal(provider) {
        if (!provider) return;

        currentProviderId = provider.id;

        detailsProviderName.textContent = provider.name ?? "—";

        detailsProviderType.textContent = provider.provider_type ?? "—";

        detailsProviderASN.textContent = provider.asn ?? "—";

        detailsProviderContact.textContent = provider.contact ?? "—";

        detailsProviderEmail.textContent = provider.email ?? "—";

        detailsProviderPhone.textContent = provider.phone ?? "—";

        detailsProviderAddress.textContent = provider.address ?? "—";

        detailsProviderStatus.textContent = provider.status ?? "—";

        openDialog(providerDetailsModal);
    }

    function getProviderById(id) {
        return providers.find((provider) => String(provider.id) === String(id));
    }

    /* =====================================================
   DELETE PROVIDER
===================================================== */

    function openDeleteModal(provider) {
        if (!provider || !providerDeleteModal) {
            return;
        }

        const name = provider.name ?? "Provider";
        const code = provider.provider_code ?? "—";

        /* PROVIDER AVATAR */

        if (deleteProviderAvatar) {
            deleteProviderAvatar.textContent =
                name.trim().charAt(0).toUpperCase() || "P";
        }

        /* PROVIDER NAME */

        if (deleteProviderName) {
            deleteProviderName.textContent = name;
        }

        /* PROVIDER CODE */

        if (deleteProviderCode) {
            deleteProviderCode.textContent = code;
        }

        /* DELETE FORM ACTION */

        if (providerDeleteForm) {
            providerDeleteForm.action = `/providers/${encodeURIComponent(
                provider.id,
            )}`;
        }

        /* OPEN */

        openDialog(providerDeleteModal);
    }

    /* =====================================================
   DELETE BUTTON
===================================================== */

    document.querySelectorAll("[data-provider-delete]").forEach((button) => {
        button.addEventListener("click", () => {
            const id = button.dataset.providerId;

            const provider = getProviderById(id);

            openDeleteModal(provider);
        });
    });

    /* =====================================================
   CLOSE DELETE MODAL
===================================================== */

    closeProviderDelete?.addEventListener("click", () => {
        closeDialog(providerDeleteModal);
    });

    cancelProviderDelete?.addEventListener("click", () => {
        closeDialog(providerDeleteModal);
    });

    /* =====================================================
   DELETE MODAL BACKDROP
===================================================== */

    providerDeleteModal?.addEventListener("click", (event) => {
        if (event.target === providerDeleteModal) {
            closeDialog(providerDeleteModal);
        }
    });

    /* =====================================================
       ADD
    ====================================================== */

    addButton?.addEventListener("click", openAddModal);

    /* =====================================================
       CLOSE ADD / EDIT
    ====================================================== */

    closeProviderModal?.addEventListener("click", () =>
        closeDialog(providerModal),
    );

    cancelProviderForm?.addEventListener("click", () =>
        closeDialog(providerModal),
    );

    /* =====================================================
       CLOSE DETAILS
    ====================================================== */

    closeProviderDetails?.addEventListener("click", () =>
        closeDialog(providerDetailsModal),
    );

    closeProviderDetailsButton?.addEventListener("click", () =>
        closeDialog(providerDetailsModal),
    );

    /* =====================================================
       VIEW
    ====================================================== */

    document.querySelectorAll("[data-provider-view]").forEach((button) => {
        button.addEventListener("click", () => {
            const id = button.dataset.providerId;

            const provider = getProviderById(id);

            openDetailsModal(provider);
        });
    });

    /* =====================================================
       EDIT
    ====================================================== */

    document.querySelectorAll("[data-provider-edit]").forEach((button) => {
        button.addEventListener("click", () => {
            const id = button.dataset.providerId;

            const provider = getProviderById(id);

            openEditModal(provider);
        });
    });

    /* =====================================================
       EDIT FROM DETAILS
    ====================================================== */

    editProviderFromDetails?.addEventListener("click", () => {
        const provider = getProviderById(currentProviderId);

        closeDialog(providerDetailsModal);

        openEditModal(provider);
    });

    /* =====================================================
       SEARCH
    ====================================================== */

    const searchInput = document.getElementById("providerSearch");

    const statusFilter = document.getElementById("providerStatusFilter");

    const rows = document.querySelectorAll("#providerTableBody tr");

    function filterProviders() {
        const search = searchInput?.value.trim().toLowerCase() ?? "";

        const status = statusFilter?.value ?? "all";

        rows.forEach((row) => {
            const text = row.textContent.toLowerCase();

            const rowStatus = row.querySelector(".provider-status-badge");

            const isActive = rowStatus?.classList.contains(
                "provider-status-active",
            );

            const providerStatusValue = isActive ? "active" : "inactive";

            const matchesSearch = text.includes(search);

            const matchesStatus =
                status === "all" || providerStatusValue === status;

            row.style.display = matchesSearch && matchesStatus ? "" : "none";
        });
    }

    searchInput?.addEventListener("input", filterProviders);

    statusFilter?.addEventListener("change", filterProviders);

    /* =====================================================
       SUMMARY FILTER
    ====================================================== */

    document.querySelectorAll("[data-filter-type]").forEach((chip) => {
        chip.addEventListener("click", () => {
            const filter = chip.dataset.filterType;

            if (statusFilter) {
                statusFilter.value = filter;
            }

            document
                .querySelectorAll(".provider-summary-chip")
                .forEach((item) => item.classList.remove("active"));

            chip.classList.add("active");

            filterProviders();
        });
    });

    /* =====================================================
       CLOSE WHEN CLICKING BACKDROP
    ====================================================== */

    providerModal?.addEventListener("click", (event) => {
        if (event.target === providerModal) {
            closeDialog(providerModal);
        }
    });

    providerDetailsModal?.addEventListener("click", (event) => {
        if (event.target === providerDetailsModal) {
            closeDialog(providerDetailsModal);
        }
    });

    /* =====================================================
   ESCAPE KEY
===================================================== */

    document.addEventListener("keydown", (event) => {
        if (event.key !== "Escape") {
            return;
        }

        if (providerDeleteModal && providerDeleteModal.open) {
            closeDialog(providerDeleteModal);
        }
    });
});
