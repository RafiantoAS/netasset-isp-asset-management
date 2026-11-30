document.addEventListener("DOMContentLoaded", () => {
    "use strict";

    // =====================================================
    // MODAL ELEMENTS — SHARED NETASSET COMPONENTS
    // =====================================================

    const addButton = document.getElementById("addProviderButton");

    const providerModal = document.getElementById("providerModal");
    const providerDetailsModal = document.getElementById(
        "providerDetailsModal",
    );
    const providerDeleteModal = document.getElementById("providerDeleteModal");

    const providerForm = document.getElementById("providerForm");
    const providerDeleteForm = document.getElementById("providerDeleteForm");

    const providerMethod = document.getElementById("providerMethod");
    const providerFormMode = document.getElementById("providerFormMode");
    const editingProviderId = document.getElementById("editingProviderId");

    // The shared form component does not use the old custom IDs.
    const formModalTitle = providerModal?.querySelector(
        ".netasset-form-modal__title",
    );

    const formModalDescription = providerModal?.querySelector(
        ".netasset-form-modal__description",
    );

    const formSubmitButton = providerModal?.querySelector(
        ".netasset-form-modal__primary-btn",
    );

    // The shared view component owns the title and description.
    const viewModalTitle = providerDetailsModal?.querySelector(
        ".netasset-view-modal__title",
    );

    // =====================================================
    // PROVIDER FORM FIELDS
    // =====================================================

    const providerName = document.getElementById("providerName");
    const providerType = document.getElementById("providerType");
    const providerASN = document.getElementById("providerASN");
    const providerContact = document.getElementById("providerContact");
    const providerEmail = document.getElementById("providerEmail");
    const providerPhone = document.getElementById("providerPhone");
    const providerAddress = document.getElementById("providerAddress");
    const providerStatus = document.getElementById("providerStatus");

    // =====================================================
    // PROVIDER DETAIL FIELDS
    // =====================================================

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

    const editProviderFromDetails = document.getElementById(
        "editProviderFromDetails",
    );

    // =====================================================
    // DELETE MODAL ELEMENTS
    // =====================================================

    const deleteTarget = providerDeleteModal?.querySelector(
        "[data-delete-target]",
    );

    // =====================================================
    // DATA
    // =====================================================

    const providers = Array.isArray(window.providers) ? window.providers : [];

    let currentProviderId = null;

    // =====================================================
    // MODAL HELPERS
    // =====================================================

    function openDialog(dialog) {
        if (!dialog) return;

        if (typeof dialog.showModal === "function") {
            if (!dialog.open) {
                dialog.showModal();
            }
        } else {
            dialog.setAttribute("open", "");
        }
    }

    function closeDialog(dialog) {
        if (!dialog) return;

        if (typeof dialog.close === "function") {
            if (dialog.open) {
                dialog.close();
            }
        } else {
            dialog.removeAttribute("open");
        }
    }

    // Shared modal components use data-modal-close="modalId".
    document.querySelectorAll("[data-modal-close]").forEach((button) => {
        button.addEventListener("click", () => {
            const modalId = button.getAttribute("data-modal-close");
            const modal = document.getElementById(modalId);

            closeDialog(modal);
        });
    });

    // Close a modal when its backdrop is clicked.
    [providerModal, providerDetailsModal, providerDeleteModal].forEach(
        (dialog) => {
            dialog?.addEventListener("click", (event) => {
                if (event.target === dialog) {
                    closeDialog(dialog);
                }
            });
        },
    );

    // =====================================================
    // PROVIDER HELPERS
    // =====================================================

    function getProviderById(id) {
        return providers.find((provider) => String(provider.id) === String(id));
    }

    function setText(element, value, fallback = "—") {
        if (element) {
            element.textContent =
                value !== null && value !== undefined && value !== ""
                    ? String(value)
                    : fallback;
        }
    }

    // =====================================================
    // RESET FORM
    // =====================================================

    function resetProviderForm() {
        if (!providerForm) return;

        providerForm.reset();

        if (providerMethod) {
            providerMethod.value = "POST";
        }

        if (providerFormMode) {
            providerFormMode.value = "add";
        }

        if (editingProviderId) {
            editingProviderId.value = "";
        }

        if (providerStatus) {
            providerStatus.value = "active";
        }

        providerForm.action = "/providers";

        if (formSubmitButton) {
            formSubmitButton.textContent = "Save Provider";
        }
    }

    // =====================================================
    // ADD PROVIDER
    // =====================================================

    function openAddModal() {
        if (!providerModal || !providerForm) return;

        resetProviderForm();

        setText(formModalTitle, "Add Provider");
        setText(formModalDescription, "Create a new provider record.");

        openDialog(providerModal);
    }

    addButton?.addEventListener("click", openAddModal);

    // =====================================================
    // EDIT PROVIDER
    // =====================================================

    function openEditModal(provider) {
        if (!provider || !providerModal || !providerForm) return;

        resetProviderForm();

        setText(formModalTitle, "Edit Provider");
        setText(formModalDescription, "Update provider information.");

        if (formSubmitButton) {
            formSubmitButton.textContent = "Update Provider";
        }

        if (providerMethod) {
            providerMethod.value = "PUT";
        }

        if (providerFormMode) {
            providerFormMode.value = "edit";
        }

        if (editingProviderId) {
            editingProviderId.value = provider.id;
        }

        providerForm.action = `/providers/${encodeURIComponent(provider.id)}`;

        setText(providerName, provider.name, "");
        if (providerName) providerName.value = provider.name ?? "";

        if (providerType) {
            providerType.value = provider.provider_type ?? "";
        }

        if (providerASN) {
            providerASN.value = provider.asn ?? "";
        }

        if (providerContact) {
            providerContact.value = provider.contact ?? "";
        }

        if (providerEmail) {
            providerEmail.value = provider.email ?? "";
        }

        if (providerPhone) {
            providerPhone.value = provider.phone ?? "";
        }

        if (providerAddress) {
            providerAddress.value = provider.address ?? "";
        }

        if (providerStatus) {
            providerStatus.value = provider.status ?? "active";
        }

        openDialog(providerModal);
    }

    document.querySelectorAll("[data-provider-edit]").forEach((button) => {
        button.addEventListener("click", () => {
            const provider = getProviderById(button.dataset.providerId);

            if (!provider) {
                console.error("Provider not found:", button.dataset.providerId);
                return;
            }

            openEditModal(provider);
        });
    });

    // =====================================================
    // VIEW PROVIDER
    // =====================================================

    function openDetailsModal(provider) {
        if (!provider || !providerDetailsModal) return;

        currentProviderId = provider.id;

        // Isi nama provider pada judul modal.

        if (viewModalTitle) {
            viewModalTitle.textContent = provider.name || "Provider Details";
        }

        // Isi semua detail provider, termasuk Provider Name.
        const values = {
            detailsProviderName: provider.name,
            detailsProviderType: provider.provider_type,
            detailsProviderASN: provider.asn,
            detailsProviderStatus: provider.status,
            detailsProviderContact: provider.contact,
            detailsProviderEmail: provider.email,
            detailsProviderPhone: provider.phone,
            detailsProviderAddress: provider.address,
        };

        Object.entries(values).forEach(([id, value]) => {
            const element = document.getElementById(id);

            if (element) {
                element.textContent =
                    value !== null && value !== undefined && value !== ""
                        ? value
                        : "—";
            }
        });

        openDialog(providerDetailsModal);
    }

    document.querySelectorAll("[data-provider-view]").forEach((button) => {
        button.addEventListener("click", () => {
            const provider = getProviderById(button.dataset.providerId);

            if (!provider) {
                console.error("Provider not found:", button.dataset.providerId);
                return;
            }

            openDetailsModal(provider);
        });
    });

    // Edit directly from the View modal.
    editProviderFromDetails?.addEventListener("click", () => {
        const provider = getProviderById(currentProviderId);

        if (!provider) return;

        closeDialog(providerDetailsModal);
        openEditModal(provider);
    });

    // =====================================================
    // DELETE PROVIDER
    // =====================================================

    function openDeleteModal(provider) {
        if (!provider || !providerDeleteModal || !providerDeleteForm) {
            return;
        }

        const name = provider.name ?? "Provider";
        const code = provider.provider_code ?? "—";

        // Update the target text in the shared delete component.
        setText(deleteTarget, `${name} (${code})`, name);

        providerDeleteForm.action = `/providers/${encodeURIComponent(
            provider.id,
        )}`;

        openDialog(providerDeleteModal);
    }

    document.querySelectorAll("[data-provider-delete]").forEach((button) => {
        button.addEventListener("click", () => {
            const provider = getProviderById(button.dataset.providerId);

            if (!provider) {
                console.error("Provider not found:", button.dataset.providerId);
                return;
            }

            openDeleteModal(provider);
        });
    });

    // =====================================================
    // SEARCH AND STATUS FILTER
    // =====================================================
    // =====================================================
    // SEARCH, STATUS FILTER, AND SUMMARY CARDS
    // Keep dropdown, active card, and table synchronized
    // =====================================================

    const searchInput = document.getElementById("providerSearch");
    const statusFilter = document.getElementById("providerStatusFilter");
    const tableBody = document.getElementById("providerTableBody");

    const visibleProvidersCount = document.getElementById(
        "visibleProvidersCount",
    );

    const summaryChips = Array.from(
        document.querySelectorAll(".provider-summary-chip[data-filter-type]"),
    );

    function syncProviderSummary() {
        const selectedStatus = statusFilter?.value || "all";

        summaryChips.forEach((chip) => {
            const isSelected =
                (chip.dataset.filterType || "all") === selectedStatus;

            chip.classList.toggle("active", isSelected);
            chip.setAttribute("aria-pressed", isSelected ? "true" : "false");
        });
    }

    function filterProviders() {
        if (!tableBody) return;

        const search = (searchInput?.value || "").trim().toLowerCase();

        const status = statusFilter?.value || "all";
        const rows = tableBody.querySelectorAll(".provider-row");

        let visibleCount = 0;

        rows.forEach((row) => {
            const searchableText = (
                row.dataset.search ||
                row.textContent ||
                ""
            ).toLowerCase();

            const rowStatus = (row.dataset.status || "").toLowerCase();

            const matchesSearch = searchableText.includes(search);

            const matchesStatus = status === "all" || rowStatus === status;

            const isVisible = matchesSearch && matchesStatus;

            row.style.display = isVisible ? "" : "none";

            if (isVisible) {
                visibleCount++;
            }
        });

        if (visibleProvidersCount) {
            visibleProvidersCount.textContent = String(visibleCount);
        }

        // Always synchronize the underline with the dropdown.
        syncProviderSummary();
    }

    // Search updates the table without resetting the status.
    searchInput?.addEventListener("input", filterProviders);

    // Dropdown updates the active card and visible table rows.
    statusFilter?.addEventListener("change", filterProviders);

    // Clicking a summary card updates the dropdown and table.
    summaryChips.forEach((chip) => {
        chip.addEventListener("click", () => {
            if (statusFilter) {
                statusFilter.value = chip.dataset.filterType || "all";
            }

            filterProviders();
        });
    });

    // Initialize the page using the current dropdown value.
    filterProviders();

    // =====================================================
    // SUMMARY CHIPS
    // =====================================================

    // =====================================================
    // ESCAPE KEY
    // Native <dialog> elements normally close on Escape.
    // This fallback handles browsers without showModal().
    // =====================================================

    document.addEventListener("keydown", (event) => {
        if (event.key !== "Escape") return;

        [providerModal, providerDetailsModal, providerDeleteModal].forEach(
            (dialog) => {
                if (dialog?.hasAttribute("open")) {
                    closeDialog(dialog);
                }
            },
        );
    });

    // Apply initial table filtering/count.
    filterProviders();
});
