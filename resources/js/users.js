/* =========================================================
   NETASSET — USERS
   Users Index Page
   Synced with:
   resources/views/users/index.blade.php
========================================================= */

document.addEventListener("DOMContentLoaded", () => {
    "use strict";

    /* =====================================================
       DOM — TABLE / FILTER
    ===================================================== */

    const userSearch = document.getElementById("userSearch");
    const userStatusFilter = document.getElementById("userStatusFilter");

    const usersTableBody = document.getElementById("usersTableBody");
    const userResultCount = document.getElementById("userResultCount");

    const statCards = document.querySelectorAll(".user-stat-card");

    /* =====================================================
       DOM — ADD / EDIT MODAL
    ===================================================== */

    /* =====================================================
   DOM — ADD / EDIT MODAL
===================================================== */

    const userFormModal = document.getElementById("userFormModal");

    const userForm = document.getElementById("userForm");

    const userMethod = document.getElementById("userMethod");

    const addUserButton = document.getElementById("addUserButton");

    const closeUserModal = document.getElementById("closeUserModal");

    const cancelUserModal = document.getElementById("cancelUserModal");

    const userFormTitle = userFormModal
        ? userFormModal.querySelector(".netasset-form-modal__title")
        : null;

    const userFormDescription = userFormModal
        ? userFormModal.querySelector(".netasset-form-modal__description")
        : null;

    const userSubmitButton = userFormModal
        ? userFormModal.querySelector('button[type="submit"][form="userForm"]')
        : null;

    /* =====================================================
       FORM FIELDS
    ===================================================== */

    const formEmployeeId = document.getElementById("form_employee_id");

    const formName = document.getElementById("form_name");

    const formEmail = document.getElementById("form_email");

    const formPassword = document.getElementById("form_password");

    const formDepartment = document.getElementById("form_department");

    const formRole = document.getElementById("form_role");

    const formStatus = document.getElementById("form_status");

    const userPasswordField = document.getElementById("userPasswordField");

    /* =====================================================
       DOM — VIEW MODAL
    ===================================================== */

    const userViewModal = document.getElementById("userViewModal");

    const closeUserViewModal = document.getElementById("closeUserViewModal");

    const closeUserViewButton = document.getElementById("closeUserViewButton");

    const viewUserAvatar = document.getElementById("viewUserAvatar");

    const viewUserName = document.getElementById("viewUserName");

    const viewUserEmail = document.getElementById("viewUserEmail");

    const viewUserEmployeeId = document.getElementById("viewUserEmployeeId");

    const viewUserDepartment = document.getElementById("viewUserDepartment");

    const viewUserRole = document.getElementById("viewUserRole");

    const viewUserStatus = document.getElementById("viewUserStatus");

    /* =====================================================
   DOM — DELETE USER MODAL
===================================================== */

    const userDeleteModal = document.getElementById("userDeleteModal");

    const closeUserDeleteModal = document.getElementById(
        "closeUserDeleteModal",
    );

    const cancelUserDelete = document.getElementById("cancelUserDelete");

    const userDeleteForm = document.getElementById("userDeleteForm");

    const deleteUserAvatar = document.getElementById("deleteUserAvatar");

    const deleteUserName = userDeleteModal
        ? userDeleteModal.querySelector(".netasset-delete-modal__target")
        : null;

    const deleteUserEmail = document.getElementById("deleteUserEmail");

    /* =====================================================
       SAFETY CHECK
    ===================================================== */

    if (!usersTableBody) {
        console.warn("NETASSET Users: #usersTableBody tidak ditemukan.");

        return;
    }

    /* =====================================================
       HELPER — INITIALS
    ===================================================== */

    function getInitials(name) {
        if (!name) {
            return "--";
        }

        const parts = name.trim().split(/\s+/).filter(Boolean);

        if (parts.length === 1) {
            return parts[0].substring(0, 2).toUpperCase();
        }

        return (parts[0].charAt(0) + parts[1].charAt(0)).toUpperCase();
    }

    /* =====================================================
       HELPER — NORMALIZE
    ===================================================== */

    function normalize(value) {
        return String(value || "")
            .trim()
            .toLowerCase();
    }

    /* =====================================================
       FILTER USERS
    ===================================================== */

    function applyUserFilters() {
        const searchValue = normalize(userSearch ? userSearch.value : "");

        const statusValue = normalize(
            userStatusFilter ? userStatusFilter.value : "",
        );

        const rows = Array.from(usersTableBody.querySelectorAll("tr.user-row"));

        let visibleCount = 0;

        rows.forEach((row) => {
            const searchData = normalize(row.dataset.search || "");

            const rowStatus = normalize(row.dataset.status || "");

            const matchesSearch =
                !searchValue || searchData.includes(searchValue);

            const matchesStatus =
                !statusValue ||
                statusValue === "all" ||
                rowStatus === statusValue;

            const visible = matchesSearch && matchesStatus;

            row.hidden = !visible;

            if (visible) {
                visibleCount++;
            }
        });

        /* =============================================
           EMPTY STATE
        ============================================= */

        updateEmptyState(rows.length, visibleCount);

        /* =============================================
           RESULT COUNT
        ============================================= */

        if (userResultCount) {
            userResultCount.textContent = visibleCount;
        }

        /* =============================================
           STAT CARD ACTIVE STATE
        ============================================= */

        updateStatCardState(statusValue || "all");
    }

    /* =====================================================
       EMPTY STATE
    ===================================================== */

    function updateEmptyState(totalRows, visibleRows) {
        let emptyRow = usersTableBody.querySelector(".js-user-filter-empty");

        if (visibleRows === 0) {
            if (!emptyRow) {
                emptyRow = document.createElement("tr");

                emptyRow.className = "js-user-filter-empty";

                emptyRow.innerHTML = `
                    <td
                        colspan="6"
                        class="empty-state"
                    >
                        No users match the current search or filter.
                    </td>
                `;

                usersTableBody.appendChild(emptyRow);
            }

            emptyRow.hidden = false;
        } else if (emptyRow) {
            emptyRow.hidden = true;
        }
    }

    /* =====================================================
       STAT CARD STATE
    ===================================================== */

    function updateStatCardState(selectedStatus) {
        statCards.forEach((card) => {
            const cardStatus = normalize(card.dataset.status || "");

            const isActive =
                selectedStatus === "all"
                    ? cardStatus === ""
                    : cardStatus === selectedStatus;

            card.classList.toggle("active-stat", isActive);
        });
    }

    /* =====================================================
       SEARCH
    ===================================================== */

    if (userSearch) {
        userSearch.addEventListener("input", applyUserFilters);
    }

    /* =====================================================
       STATUS FILTER
    ===================================================== */

    if (userStatusFilter) {
        userStatusFilter.addEventListener("change", applyUserFilters);
    }

    /* =====================================================
       STATISTIC CARDS
    ===================================================== */

    statCards.forEach((card) => {
        card.addEventListener("click", () => {
            const status = card.dataset.status || "";

            if (userStatusFilter) {
                userStatusFilter.value = status;
            }

            applyUserFilters();
        });

        /* Keyboard accessibility */
        card.addEventListener("keydown", (event) => {
            if (event.key === "Enter" || event.key === " ") {
                event.preventDefault();
                card.click();
            }
        });
    });

    /* =====================================================
       MODAL — OPEN
    ===================================================== */

    function openDialog(dialog) {
        if (!dialog) {
            return;
        }

        if (typeof dialog.showModal === "function") {
            if (!dialog.open) {
                dialog.showModal();
            }
        } else {
            dialog.setAttribute("open", "");
        }
    }

    /* =====================================================
       MODAL — CLOSE
    ===================================================== */

    function closeDialog(dialog) {
        if (!dialog) {
            return;
        }

        if (typeof dialog.close === "function" && dialog.open) {
            dialog.close();
        } else {
            dialog.removeAttribute("open");
        }
    }

    /* =====================================================
       RESET FORM
    ===================================================== */

    function resetUserForm() {
        if (!userForm) {
            return;
        }

        userForm.reset();

        /*
         * Restore original POST action.
         */

        userForm.action = "/users";

        /*
         * Remove PUT/PATCH hidden method.
         */

        if (userMethod) {
            userMethod.innerHTML = "";
        }

        /*
         * Default status.
         */

        if (formStatus) {
            formStatus.value = "active";
        }

        /*
         * Password visible for Add.
         */

        if (userPasswordField) {
            userPasswordField.style.display = "";
        }

        if (formPassword) {
            formPassword.required = false;

            formPassword.value = "";
        }
    }

    /* =====================================================
       OPEN ADD USER
    ===================================================== */

    function openAddUser() {
        resetUserForm();

        if (userFormTitle) {
            userFormTitle.textContent = "Add User";
        }

        if (userFormDescription) {
            userFormDescription.textContent =
                "Create a new NETASSET system user.";
        }

        if (userSubmitButton) {
            userSubmitButton.textContent = "Add User";
        }

        openDialog(userFormModal);
    }

    /* =====================================================
       ADD USER BUTTON
    ===================================================== */

    if (addUserButton) {
        addUserButton.addEventListener("click", openAddUser);
    }

    /* =====================================================
       OPEN EDIT USER
    ===================================================== */

    function openEditUser(button) {
        if (!button || !userForm) {
            return;
        }

        const id = button.dataset.userId || "";

        const name = button.dataset.userName || "";

        const email = button.dataset.userEmail || "";

        const employeeId = button.dataset.userEmployeeId || "";

        const department = button.dataset.userDepartment || "";

        const role = button.dataset.userRole || "";

        const status = button.dataset.userStatus || "active";

        /* =============================================
           FILL FORM
        ============================================= */

        if (formEmployeeId) {
            formEmployeeId.value = employeeId;
        }

        if (formName) {
            formName.value = name;
        }

        if (formEmail) {
            formEmail.value = email;
        }

        if (formDepartment) {
            formDepartment.value = department;
        }

        if (formRole) {
            formRole.value = role;
        }

        if (formStatus) {
            formStatus.value = status;
        }

        if (formPassword) {
            formPassword.value = "";

            formPassword.required = false;
        }

        /* =============================================
           EDIT ACTION
        ============================================= */

        if (id) {
            userForm.action = `/users/${encodeURIComponent(id)}`;
        }

        /* =============================================
           PUT METHOD
        ============================================= */

        if (userMethod) {
            userMethod.innerHTML = `
                <input
                    type="hidden"
                    name="_method"
                    value="PUT"
                >
            `;
        }

        /* =============================================
           PASSWORD
        ============================================= */

        if (userPasswordField) {
            userPasswordField.style.display = "";
        }

        /* =============================================
           MODAL TEXT
        ============================================= */

        if (userFormTitle) {
            userFormTitle.textContent = "Edit User";
        }

        if (userFormDescription) {
            userFormDescription.textContent =
                "Update NETASSET system user information.";
        }

        if (userSubmitButton) {
            userSubmitButton.textContent = "Save Changes";
        }

        openDialog(userFormModal);
    }

    /* =====================================================
       OPEN VIEW USER
    ===================================================== */

    function openViewUser(button) {
        if (!button) {
            return;
        }

        const name =
            button.dataset.userName ||
            button.getAttribute("data-user-name") ||
            "-";

        const email = button.dataset.userEmail || "-";

        const employeeId = button.dataset.userEmployeeId || "-";

        const department = button.dataset.userDepartment || "-";

        const role = button.dataset.userRole || "-";

        const status = button.dataset.userStatus || "-";

        /* =============================================
           IDENTITY
        ============================================= */

        if (viewUserAvatar) {
            viewUserAvatar.textContent = getInitials(name);
        }

        if (viewUserName) {
            viewUserName.textContent = name;
        }

        if (viewUserEmail) {
            viewUserEmail.textContent = email;
        }

        /* =============================================
           DETAILS
        ============================================= */

        if (viewUserEmployeeId) {
            viewUserEmployeeId.textContent = employeeId;
        }

        if (viewUserDepartment) {
            viewUserDepartment.textContent = department;
        }

        if (viewUserRole) {
            viewUserRole.textContent = role;
        }

        if (viewUserStatus) {
            const normalizedStatus = String(status || "")
                .trim()
                .toLowerCase();

            viewUserStatus.textContent = normalizedStatus.toUpperCase();

            viewUserStatus.classList.toggle(
                "is-inactive",
                normalizedStatus === "inactive",
            );
        }

        openDialog(userViewModal);
    }

    /* =====================================================
   OPEN DELETE USER
===================================================== */

    function openDeleteUser(button) {
        if (!button || !userDeleteModal) {
            return;
        }

        const id = button.dataset.userId || "";

        const name = button.dataset.userName || "-";

        const email = button.dataset.userEmail || "-";

        /* =============================================
       USER IDENTITY
    ============================================= */

        if (deleteUserAvatar) {
            deleteUserAvatar.textContent = getInitials(name);
        }

        if (deleteUserName) {
            deleteUserName.textContent = name;
        }

        if (deleteUserEmail) {
            deleteUserEmail.textContent = email;
        }

        /* =============================================
       DELETE FORM ACTION
    ============================================= */

        if (userDeleteForm && id) {
            userDeleteForm.action = `/users/${encodeURIComponent(id)}`;
        }

        /* =============================================
       OPEN MODAL
    ============================================= */

        openDialog(userDeleteModal);
    }

    /* =====================================================
       TABLE ACTIONS
       IMPORTANT:
       Blade uses data-user-action
    ===================================================== */

    usersTableBody.addEventListener("click", (event) => {
        const button = event.target.closest("[data-user-action]");

        if (!button) {
            return;
        }

        const action = button.dataset.userAction;

        if (action === "view") {
            openViewUser(button);
        }

        if (action === "edit") {
            openEditUser(button);
        }

        if (action === "delete") {
            openDeleteUser(button);
        }
    });

    /* =====================================================
       CLOSE ADD / EDIT MODAL
    ===================================================== */

    if (closeUserModal) {
        closeUserModal.addEventListener("click", () => {
            closeDialog(userFormModal);
        });
    }

    if (cancelUserModal) {
        cancelUserModal.addEventListener("click", () => {
            closeDialog(userFormModal);
        });
    }

    /* =====================================================
       CLOSE VIEW MODAL
    ===================================================== */

    if (closeUserViewModal) {
        closeUserViewModal.addEventListener("click", () => {
            closeDialog(userViewModal);
        });
    }

    if (closeUserViewButton) {
        closeUserViewButton.addEventListener("click", () => {
            closeDialog(userViewModal);
        });
    }

    /* =====================================================
       CLOSE WHEN CLICKING DIALOG BACKDROP
    ===================================================== */

    [userFormModal, userViewModal, userDeleteModal]
        .filter(Boolean)
        .forEach((dialog) => {
            dialog.addEventListener("click", (event) => {
                if (event.target === dialog) {
                    closeDialog(dialog);
                }
            });
        });

    /* =====================================================
   CLOSE DELETE USER MODAL
===================================================== */

    if (closeUserDeleteModal) {
        closeUserDeleteModal.addEventListener("click", (event) => {
            event.preventDefault();
            event.stopPropagation();

            closeDialog(userDeleteModal);
        });
    }

    if (cancelUserDelete) {
        cancelUserDelete.addEventListener("click", (event) => {
            event.preventDefault();
            event.stopPropagation();

            closeDialog(userDeleteModal);
        });
    }

    /* =====================================================
   ESCAPE KEY
===================================================== */

    document.addEventListener("keydown", (event) => {
        if (event.key !== "Escape") {
            return;
        }

        if (userFormModal && userFormModal.open) {
            closeDialog(userFormModal);
        }

        if (userViewModal && userViewModal.open) {
            closeDialog(userViewModal);
        }

        if (userDeleteModal && userDeleteModal.open) {
            closeDialog(userDeleteModal);
        }
    });
    /* =====================================================
       INITIAL FILTER STATE
    ===================================================== */

    applyUserFilters();

    /* =====================================================
       DEBUG
    ===================================================== */

    console.log("NETASSET Users JS initialized successfully.");
});
