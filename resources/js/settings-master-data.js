/* =========================================================
   NETASSET — SETTINGS / MASTER DATA
   settings-master-data.js
========================================================= */

document.addEventListener("DOMContentLoaded", () => {
    "use strict";

    /* =====================================================
       STORAGE
    ====================================================== */

    const STORAGE_KEY = "netasset_settings_master_data";
    const settingsRoot = document.querySelector(".page-content");
    const canEditGeneral = settingsRoot?.dataset.canEditGeneral === "1";
    const canEditMasterData = settingsRoot?.dataset.canEditMasterData === "1";
    const canEditIntegrations =
        settingsRoot?.dataset.canEditIntegrations === "1";
    const canViewAuditRetention =
        settingsRoot?.dataset.canViewAuditRetention === "1";
    const canViewSystemHealth =
        settingsRoot?.dataset.canViewSystemHealth === "1";
    const canResetAll = Boolean(
        document.querySelector('[data-settings-action="reset-all"]'),
    );

    /* =====================================================
       DEFAULT MASTER DATA
    ====================================================== */

    const defaultMasterData = {
        "asset-types": [
            {
                id: 1,
                code: "ROUTER",
                name: "Router",
                category: "Physical",
                status: "Active",
            },
            {
                id: 2,
                code: "SWITCH",
                name: "Switch",
                category: "Physical",
                status: "Active",
            },
            {
                id: 3,
                code: "SERVER",
                name: "Server",
                category: "Physical",
                status: "Active",
            },
            {
                id: 4,
                code: "OLT",
                name: "OLT",
                category: "Physical",
                status: "Active",
            },
            {
                id: 5,
                code: "EQUIPMENT",
                name: "Equipment",
                category: "Physical",
                status: "Active",
            },
        ],

        "asset-type-fields": [
            {
                id: 1,
                assetType: "Router",
                field: "Vendor",
                type: "Text",
                required: true,
            },
            {
                id: 2,
                assetType: "Router",
                field: "Model",
                type: "Text",
                required: true,
            },
            {
                id: 3,
                assetType: "Router",
                field: "Firmware Version",
                type: "Text",
                required: false,
            },
            {
                id: 4,
                assetType: "Router",
                field: "Management IP",
                type: "IP Address",
                required: false,
            },
            {
                id: 5,
                assetType: "Switch",
                field: "Vendor",
                type: "Text",
                required: true,
            },
            {
                id: 6,
                assetType: "Switch",
                field: "Port Count",
                type: "Number",
                required: false,
            },
            {
                id: 7,
                assetType: "Switch",
                field: "Management IP",
                type: "IP Address",
                required: false,
            },
            {
                id: 8,
                assetType: "Server",
                field: "Vendor",
                type: "Text",
                required: true,
            },
            {
                id: 9,
                assetType: "Server",
                field: "CPU",
                type: "Text",
                required: false,
            },
            {
                id: 10,
                assetType: "Server",
                field: "RAM",
                type: "Number",
                required: false,
            },
            {
                id: 11,
                assetType: "OLT",
                field: "Vendor",
                type: "Text",
                required: true,
            },
            {
                id: 12,
                assetType: "OLT",
                field: "Model",
                type: "Text",
                required: true,
            },
            {
                id: 13,
                assetType: "OLT",
                field: "PON Port Count",
                type: "Number",
                required: false,
            },
            {
                id: 14,
                assetType: "Equipment",
                field: "Vendor",
                type: "Text",
                required: false,
            },
            {
                id: 15,
                assetType: "Equipment",
                field: "Model",
                type: "Text",
                required: false,
            },
        ],

        "asset-status": [
            {
                id: 1,
                code: "PLANNED",
                name: "Planned",
                description: "Asset is planned for deployment.",
                status: "Active",
            },
            {
                id: 2,
                code: "PROVISIONED",
                name: "Provisioned",
                description: "Asset has been provisioned.",
                status: "Active",
            },
            {
                id: 3,
                code: "ACTIVE",
                name: "Active",
                description: "Asset is currently active.",
                status: "Active",
            },
            {
                id: 4,
                code: "MAINTENANCE",
                name: "Maintenance",
                description: "Asset is currently under maintenance.",
                status: "Active",
            },
            {
                id: 5,
                code: "RETIRED",
                name: "Retired",
                description: "Asset is no longer operational.",
                status: "Active",
            },
        ],

        "operational-status": [
            {
                id: 1,
                code: "OPERATIONAL",
                name: "Operational",
                description: "Operating normally.",
                status: "Active",
            },
            {
                id: 2,
                code: "DEGRADED",
                name: "Degraded",
                description: "Operating with reduced performance.",
                status: "Active",
            },
            {
                id: 3,
                code: "DOWN",
                name: "Down",
                description: "Currently unavailable.",
                status: "Active",
            },
            {
                id: 4,
                code: "MAINTENANCE",
                name: "Maintenance",
                description: "Temporarily unavailable for maintenance.",
                status: "Active",
            },
            {
                id: 5,
                code: "UNKNOWN",
                name: "Unknown",
                description: "Operational state is unknown.",
                status: "Active",
            },
        ],

        "location-types": [
            {
                id: 1,
                code: "DC",
                name: "Data Center",
                description: "Primary or secondary data center.",
                status: "Active",
            },
            {
                id: 2,
                code: "POP",
                name: "POP",
                description: "Point of Presence.",
                status: "Active",
            },
            {
                id: 3,
                code: "BRANCH",
                name: "Branch",
                description: "Branch or regional office.",
                status: "Active",
            },
            {
                id: 4,
                code: "OFFICE",
                name: "Office",
                description: "Corporate or operational office.",
                status: "Active",
            },
            {
                id: 5,
                code: "WAREHOUSE",
                name: "Warehouse",
                description: "Equipment storage location.",
                status: "Active",
            },
            {
                id: 6,
                code: "CUSTOMER",
                name: "Customer Site",
                description: "Customer premises.",
                status: "Active",
            },
        ],

        "relationship-types": [
            {
                id: 1,
                code: "CONNECTED_TO",
                name: "Connected To",
                description: "Network connection between assets.",
                status: "Active",
            },
            {
                id: 2,
                code: "DEPENDS_ON",
                name: "Depends On",
                description: "Asset depends on another asset.",
                status: "Active",
            },
            {
                id: 3,
                code: "HOSTED_ON",
                name: "Hosted On",
                description: "Resource is hosted on another asset.",
                status: "Active",
            },
            {
                id: 4,
                code: "PARENT_OF",
                name: "Parent Of",
                description: "Parent-child asset relationship.",
                status: "Active",
            },
            {
                id: 5,
                code: "MEMBER_OF",
                name: "Member Of",
                description: "Asset belongs to a logical group.",
                status: "Active",
            },
        ],

        "ip-types": [
            {
                id: 1,
                code: "IPV4",
                name: "IPv4",
                description: "Internet Protocol version 4.",
                status: "Active",
            },
            {
                id: 2,
                code: "IPV6",
                name: "IPv6",
                description: "Internet Protocol version 6.",
                status: "Active",
            },
        ],

        "vlan-types": [
            {
                id: 1,
                code: "DATA",
                name: "Data",
                description: "Standard data VLAN.",
                status: "Active",
            },
            {
                id: 2,
                code: "VOICE",
                name: "Voice",
                description: "Voice or telephony VLAN.",
                status: "Active",
            },
            {
                id: 3,
                code: "MGMT",
                name: "Management",
                description: "Network management VLAN.",
                status: "Active",
            },
        ],

        "interface-types": [
            {
                id: 1,
                code: "ETHERNET",
                name: "Ethernet",
                description: "Standard Ethernet interface.",
                status: "Active",
            },
            {
                id: 2,
                code: "SFP",
                name: "SFP",
                description: "Small Form-factor Pluggable interface.",
                status: "Active",
            },
            {
                id: 3,
                code: "SFP_PLUS",
                name: "SFP+",
                description: "Enhanced SFP interface.",
                status: "Active",
            },
            {
                id: 4,
                code: "QSFP",
                name: "QSFP",
                description: "Quad Small Form-factor Pluggable interface.",
                status: "Active",
            },
            {
                id: 5,
                code: "MANAGEMENT",
                name: "Management",
                description: "Dedicated management interface.",
                status: "Active",
            },
            {
                id: 6,
                code: "LOOPBACK",
                name: "Loopback",
                description: "Logical loopback interface.",
                status: "Active",
            },
        ],
    };

    /* =====================================================
       SETTINGS DEFAULTS
    ====================================================== */

    const defaultSettings = {
        systemName: "NETASSET",

        organizationName: "ISP Network",

        systemDescription: "ISP Asset Management System",

        environment: "development",

        timezone: "Asia/Jakarta",

        dateFormat: "DD MMM YYYY",

        timeFormat: "24",

        firstDay: "monday",

        theme: "light",

        expandedSidebar: true,

        compactTables: false,

        certificateWarning: "30",

        licenseWarning: "30",

        vlanMinimum: 1,

        vlanMaximum: 4094,

        allowHierarchicalLocations: true,
        requireLocationCode: true,
        requireLocationAddress: false,
        auditRetention: "365",

        requireUniqueAssetCode: true,

        enableAssetAudit: true,
    };

    /* =====================================================
       APPLICATION STATE
    ====================================================== */

    let state = loadState();

    let activeSection = "general";

    let activeMasterData = null;

    let editingId = null;

    const ASSET_TYPES_API = "/asset-types";

    const ASSET_TYPE_FIELDS_API = "/asset-type-fields";

    function getCsrfToken() {
        return document.querySelector('meta[name="csrf-token"]')?.content;
    }

    async function assetTypesRequest(url, method = "GET", payload = null) {
        const headers = {
            Accept: "application/json",
            "X-CSRF-TOKEN": getCsrfToken(),
        };

        if (payload) {
            headers["Content-Type"] = "application/json";
        }

        const response = await fetch(url, {
            method,
            headers,
            body: payload ? JSON.stringify(payload) : null,
        });

        const result = await response.json();

        if (!response.ok) {
            const message = result.errors
                ? Object.values(result.errors).flat().join(" ")
                : result.message;

            throw new Error(message || "Asset Types request failed.");
        }

        return result;
    }

    async function loadAssetTypes() {
        const result = await assetTypesRequest(ASSET_TYPES_API);

        state.masterData["asset-types"] = result.data;

        updateAssetTypeCount();

        return result.data;
    }

    function updateAssetTypeCount() {
        const card = document.querySelector('[data-master-data="asset-types"]');

        const count = card
            ?.closest(".master-data-card")
            ?.querySelector(".master-data-card-meta span");

        const total = state.masterData["asset-types"]?.length ?? 0;

        if (count) {
            count.textContent = `${total} records`;
        }
    }

    async function loadAssetTypeFields() {
        const result = await assetTypesRequest(ASSET_TYPE_FIELDS_API);

        state.masterData["asset-type-fields"] = result.data.map((item) => ({
            id: item.id,
            asset_type_id: item.asset_type_id,
            assetTypeId: String(item.asset_type_id),
            assetType: item.asset_type?.name || "—",
            field: item.field_label,
            type: item.field_type,
            required: Boolean(item.is_required),
            is_active: Boolean(item.is_active),
            options: item.options || null,
            sort_order: item.sort_order,
        }));

        updateAssetTypeFieldCount();

        return state.masterData["asset-type-fields"];
    }

    function updateAssetTypeFieldCount() {
        const card = document.querySelector(
            '[data-master-data="asset-type-fields"]',
        );

        const count = card
            ?.closest(".master-data-card")
            ?.querySelector(".master-data-card-meta span");

        if (count) {
            const total = state.masterData["asset-type-fields"]?.length || 0;

            count.textContent = `${total} records`;
        }
    }

    /* =====================================================
       DOM REFERENCES
    ====================================================== */

    const settingsNavItems = document.querySelectorAll(
        "[data-settings-section]",
    );

    const settingsPanels = document.querySelectorAll("[data-settings-panel]");

    const masterDataButtons = document.querySelectorAll("[data-master-data]");

    const settingsRefresh = document.getElementById("settingsRefresh");

    const settingsToast = document.getElementById("settingsToast");

    const masterDataDialog = document.getElementById("masterDataDialog");

    const masterDataDialogTitle = document.getElementById(
        "masterDataDialogTitle",
    );

    const masterDataDialogDescription = document.getElementById(
        "masterDataDialogDescription",
    );

    const masterDataDialogBody = document.getElementById(
        "masterDataDialogBody",
    );

    const closeMasterDataDialog = document.getElementById(
        "closeMasterDataDialog",
    );

    const cancelMasterDataDialog = document.getElementById(
        "cancelMasterDataDialog",
    );

    const saveMasterData = document.getElementById("saveMasterData");

    const auditRetentionSelect = document.getElementById("auditRetention");

    const auditRetentionSaveButton = document.querySelector(
        '[data-settings-panel="audit-logs"] [data-settings-action="save"]',
    );

    /* =====================================================
   INTEGRATION DOM REFERENCES
====================================================== */

    const integrationDialog = document.getElementById("integrationDialog");

    const integrationDialogTitle = document.getElementById(
        "integrationDialogTitle",
    );

    const integrationDialogDescription = document.getElementById(
        "integrationDialogDescription",
    );

    const integrationDialogBody = document.getElementById(
        "integrationDialogBody",
    );

    const integrationForm = document.getElementById("integrationForm");

    const closeIntegrationDialog = document.getElementById(
        "closeIntegrationDialog",
    );

    const cancelIntegrationDialog = document.getElementById(
        "cancelIntegrationDialog",
    );

    const saveIntegrationButton = document.getElementById("saveIntegration");

    let activeIntegration = null;

    /* =====================================================
       LOAD STATE
    ====================================================== */

    function loadState() {
        try {
            const stored = localStorage.getItem(STORAGE_KEY);

            if (!stored) {
                return {
                    settings: clone(defaultSettings),
                    masterData: clone(defaultMasterData),
                };
            }

            const parsed = JSON.parse(stored);

            return {
                settings: {
                    ...clone(defaultSettings),
                    ...(parsed.settings || {}),
                },

                masterData: {
                    ...clone(defaultMasterData),
                    ...(parsed.masterData || {}),
                },
            };
        } catch (error) {
            console.warn("NETASSET settings could not be loaded.", error);

            return {
                settings: clone(defaultSettings),
                masterData: clone(defaultMasterData),
            };
        }
    }

    /* =====================================================
       SAVE STATE
    ====================================================== */
    function saveState() {
        try {
            const stateToSave = clone(state);

            // These collections are managed by Laravel database.
            delete stateToSave.masterData["asset-types"];
            delete stateToSave.masterData["asset-type-fields"];

            localStorage.setItem(STORAGE_KEY, JSON.stringify(stateToSave));
        } catch (error) {
            console.warn("NETASSET settings could not be saved.", error);
        }
    }

    /* =====================================================
       CLONE HELPER
    ====================================================== */

    function clone(value) {
        return JSON.parse(JSON.stringify(value));
    }

    /* =====================================================
       SETTINGS NAVIGATION
    ====================================================== */

    settingsNavItems.forEach((item) => {
        item.addEventListener("click", () => {
            const section = item.dataset.settingsSection;

            activateSection(section);
        });
    });

    function activateSection(section) {
        activeSection = section;

        settingsNavItems.forEach((item) => {
            const isActive = item.dataset.settingsSection === section;

            item.classList.toggle("active", isActive);
        });

        settingsPanels.forEach((panel) => {
            const isActive = panel.dataset.settingsPanel === section;

            panel.hidden = !isActive;

            panel.classList.toggle("active", isActive);
        });
    }

    /* =====================================================
       JUMP TO SETTINGS SECTION
    ====================================================== */

    document.querySelectorAll("[data-jump-settings]").forEach((button) => {
        button.addEventListener("click", (event) => {
            event.preventDefault();

            const section = button.dataset.jumpSettings;

            activateSection(section);

            window.scrollTo({
                top: 0,
                behavior: "smooth",
            });
        });
    });

    /* =====================================================
       MASTER DATA CONFIGURATION
    ====================================================== */

    const masterDataConfig = {
        "asset-types": {
            title: "Asset Types",

            description: "Manage physical and logical asset classifications.",

            searchPlaceholder: "Search asset type...",

            columns: ["Code", "Name", "Category", "Status"],

            fields: [
                {
                    name: "code",
                    label: "Code",
                    type: "text",
                    required: true,
                },
                {
                    name: "name",
                    label: "Name",
                    type: "text",
                    required: true,
                },
                {
                    name: "category",
                    label: "Category",
                    type: "select",
                    options: ["Physical", "Logical", "Virtual"],
                    required: true,
                },
                {
                    name: "status",
                    label: "Status",
                    type: "select",
                    options: ["Active", "Inactive"],
                    required: true,
                },
            ],
        },

        "asset-type-fields": {
            title: "Asset Type Fields",
            description:
                "Configure dynamic fields associated with asset types.",
            searchPlaceholder: "Search field...",
            columns: ["Asset Type", "Field", "Type", "Required"],
            fields: [
                {
                    name: "assetTypeId",
                    label: "Asset Type",
                    type: "select",
                    options: [],
                    required: true,
                },
                {
                    name: "field",
                    label: "Field Name",
                    type: "text",
                    required: true,
                },
                {
                    name: "type",
                    label: "Field Type",
                    type: "select",
                    options: [
                        { value: "text", label: "Text" },
                        { value: "number", label: "Number" },
                        { value: "ip_address", label: "IP Address" },
                        { value: "date", label: "Date" },
                        { value: "boolean", label: "Boolean" },
                        { value: "select", label: "Select" },
                    ],
                    required: true,
                },
                {
                    name: "required",
                    label: "Required",
                    type: "checkbox",
                    required: false,
                },
            ],
        },

        "asset-status": {
            title: "Asset Status",

            description: "Manage lifecycle values used by asset records.",

            searchPlaceholder: "Search status...",

            columns: ["Code", "Name", "Description", "Status"],

            fields: [
                {
                    name: "code",
                    label: "Code",
                    type: "text",
                    required: true,
                },
                {
                    name: "name",
                    label: "Name",
                    type: "text",
                    required: true,
                },
                {
                    name: "description",
                    label: "Description",
                    type: "text",
                    required: false,
                },
                {
                    name: "status",
                    label: "Status",
                    type: "select",
                    options: ["Active", "Inactive"],
                    required: true,
                },
            ],
        },

        "operational-status": {
            title: "Operational Status",

            description: "Manage operational condition values for assets.",

            searchPlaceholder: "Search operational status...",

            columns: ["Code", "Name", "Description", "Status"],

            fields: [
                {
                    name: "code",
                    label: "Code",
                    type: "text",
                    required: true,
                },
                {
                    name: "name",
                    label: "Name",
                    type: "text",
                    required: true,
                },
                {
                    name: "description",
                    label: "Description",
                    type: "text",
                    required: false,
                },
                {
                    name: "status",
                    label: "Status",
                    type: "select",
                    options: ["Active", "Inactive"],
                    required: true,
                },
            ],
        },

        "location-types": {
            title: "Location Types",

            description: "Manage classifications used by network locations.",

            searchPlaceholder: "Search location type...",

            columns: ["Code", "Name", "Description", "Status"],

            fields: [
                {
                    name: "code",
                    label: "Code",
                    type: "text",
                    required: true,
                },
                {
                    name: "name",
                    label: "Name",
                    type: "text",
                    required: true,
                },
                {
                    name: "description",
                    label: "Description",
                    type: "text",
                    required: false,
                },
                {
                    name: "status",
                    label: "Status",
                    type: "select",
                    options: ["Active", "Inactive"],
                    required: true,
                },
            ],
        },

        "relationship-types": {
            title: "Relationship Types",

            description: "Manage asset and topology relationship types.",

            searchPlaceholder: "Search relationship...",

            columns: ["Code", "Name", "Description", "Status"],

            fields: [
                {
                    name: "code",
                    label: "Code",
                    type: "text",
                    required: true,
                },
                {
                    name: "name",
                    label: "Name",
                    type: "text",
                    required: true,
                },
                {
                    name: "description",
                    label: "Description",
                    type: "text",
                    required: false,
                },
                {
                    name: "status",
                    label: "Status",
                    type: "select",
                    options: ["Active", "Inactive"],
                    required: true,
                },
            ],
        },

        "ip-types": {
            title: "IP Types",

            description: "Manage IP address classifications.",

            searchPlaceholder: "Search IP type...",

            columns: ["Code", "Name", "Description", "Status"],

            fields: [
                {
                    name: "code",
                    label: "Code",
                    type: "text",
                    required: true,
                },
                {
                    name: "name",
                    label: "Name",
                    type: "text",
                    required: true,
                },
                {
                    name: "description",
                    label: "Description",
                    type: "text",
                    required: false,
                },
                {
                    name: "status",
                    label: "Status",
                    type: "select",
                    options: ["Active", "Inactive"],
                    required: true,
                },
            ],
        },

        "vlan-types": {
            title: "VLAN Types",

            description: "Manage VLAN classification values.",

            searchPlaceholder: "Search VLAN type...",

            columns: ["Code", "Name", "Description", "Status"],

            fields: [
                {
                    name: "code",
                    label: "Code",
                    type: "text",
                    required: true,
                },
                {
                    name: "name",
                    label: "Name",
                    type: "text",
                    required: true,
                },
                {
                    name: "description",
                    label: "Description",
                    type: "text",
                    required: false,
                },
                {
                    name: "status",
                    label: "Status",
                    type: "select",
                    options: ["Active", "Inactive"],
                    required: true,
                },
            ],
        },

        "interface-types": {
            title: "Interface Types",

            description: "Manage network interface classifications.",

            searchPlaceholder: "Search interface type...",

            columns: ["Code", "Name", "Description", "Status"],

            fields: [
                {
                    name: "code",
                    label: "Code",
                    type: "text",
                    required: true,
                },
                {
                    name: "name",
                    label: "Name",
                    type: "text",
                    required: true,
                },
                {
                    name: "description",
                    label: "Description",
                    type: "text",
                    required: false,
                },
                {
                    name: "status",
                    label: "Status",
                    type: "select",
                    options: ["Active", "Inactive"],
                    required: true,
                },
            ],
        },
    };

    /* =====================================================
       MASTER DATA BUTTONS
    ====================================================== */

    masterDataButtons.forEach((button) => {
        button.addEventListener("click", () => {
            const type = button.dataset.masterData;

            openMasterData(type);
        });
    });

    /* =====================================================
       OPEN MASTER DATA
    ====================================================== */

    async function openMasterData(type) {
        // All configured roles can view Master Data; mutation controls are permission-gated.
        const config = masterDataConfig[type];

        if (!config) {
            return;
        }

        activeMasterData = type;
        editingId = null;

        masterDataDialogTitle.textContent = config.title;
        masterDataDialogDescription.textContent = config.description;

        try {
            if (type === "asset-type-fields") {
                await loadAssetTypes();

                const assetTypeField = masterDataConfig[
                    "asset-type-fields"
                ].fields.find((field) => field.name === "assetTypeId");

                assetTypeField.options = state.masterData["asset-types"].map(
                    (item) => ({
                        value: String(item.id),
                        label: item.name,
                    }),
                );

                await loadAssetTypeFields();
            }

            renderMasterDataWorkspace();

            if (typeof masterDataDialog.showModal === "function") {
                masterDataDialog.showModal();
            } else {
                masterDataDialog.setAttribute("open", "");
            }
        } catch (error) {
            console.error(error);
            showToast(error.message, "error");
        }
    }

    /* =====================================================
       RENDER MASTER DATA WORKSPACE
    ====================================================== */

    function renderMasterDataWorkspace(searchTerm = "") {
        const config = masterDataConfig[activeMasterData];

        const records = state.masterData[activeMasterData] || [];

        const normalizedSearch = searchTerm.trim().toLowerCase();

        const filteredRecords = records.filter((record) => {
            return Object.values(record).some((value) =>
                String(value).toLowerCase().includes(normalizedSearch),
            );
        });

        masterDataDialogBody.innerHTML = `

            <div class="md-workspace">

                <div class="md-toolbar">

                    <div class="md-search">

                        <input
                            type="search"
                            id="masterDataSearch"
                            placeholder="${escapeHtml(
                                config.searchPlaceholder,
                            )}"
                            value="${escapeHtml(searchTerm)}"
                            autocomplete="off"
                        />

                    </div>


                    ${
                        canEditMasterData
                            ? `<button type="button" class="button button-primary" id="addMasterData">+ Add</button>`
                            : ""
                    }

                </div>


                <div class="md-count">

                    <span>
                        ${filteredRecords.length}
                        record${filteredRecords.length === 1 ? "" : "s"}
                    </span>

                    <span>
                        ${records.length} total
                    </span>

                </div>


                <div class="md-table-wrap">

                    <table class="md-table">

                        <thead>

                            <tr>

                                ${config.columns
                                    .map(
                                        (column) => `
                                            <th>
                                                ${escapeHtml(column)}
                                            </th>
                                        `,
                                    )
                                    .join("")}

                                ${canEditMasterData ? '<th class="md-actions-heading">Actions</th>' : ""}

                            </tr>

                        </thead>


                        <tbody>

                            ${
                                filteredRecords.length
                                    ? filteredRecords
                                          .map((record) =>
                                              renderMasterDataRow(
                                                  record,
                                                  config,
                                              ),
                                          )
                                          .join("")
                                    : `
                                        <tr>

                                            <td
                                                colspan="${
                                                    config.columns.length +
                                                    (canEditMasterData ? 1 : 0)
                                                }"
                                                class="md-empty"
                                            >

                                                <div class="md-empty-title">
                                                    No records found
                                                </div>

                                                <div class="md-empty-text">
                                                    Try another search or add
                                                    a new configuration value.
                                                </div>

                                            </td>

                                        </tr>
                                    `
                            }

                        </tbody>

                    </table>

                </div>

            </div>
        `;

        const searchInput = document.getElementById("masterDataSearch");

        if (searchInput) {
            searchInput.addEventListener("input", () => {
                renderMasterDataWorkspace(searchInput.value);

                const newSearch = document.getElementById("masterDataSearch");

                if (newSearch) {
                    newSearch.focus();

                    newSearch.setSelectionRange(
                        newSearch.value.length,
                        newSearch.value.length,
                    );
                }
            });
        }

        const addButton = document.getElementById("addMasterData");

        if (addButton) {
            addButton.addEventListener("click", () => {
                openMasterDataForm();
            });
        }

        masterDataDialogBody
            .querySelectorAll("[data-edit-master-data]")
            .forEach((button) => {
                button.addEventListener("click", () => {
                    const id = Number(button.dataset.editMasterData);

                    openMasterDataForm(id);
                });
            });

        masterDataDialogBody
            .querySelectorAll("[data-delete-master-data]")
            .forEach((button) => {
                button.addEventListener("click", () => {
                    const id = Number(button.dataset.deleteMasterData);

                    deleteMasterDataRecord(id);
                });
            });
    }

    /* =====================================================
       RENDER MASTER DATA ROW
    ====================================================== */

    function renderMasterDataRow(record, config) {
        const cells = config.columns
            .map((column) => {
                const key = getRecordKey(record, column);

                const value = record[key];

                if (key === "status") {
                    return `
                                <td>
                                    <span class="md-status ${
                                        String(value).toLowerCase() === "active"
                                            ? "is-active"
                                            : "is-inactive"
                                    }">
                                        ${escapeHtml(value)}
                                    </span>
                                </td>
                            `;
                }

                if (key === "type") {
                    const typeLabels = {
                        text: "Text",
                        number: "Number",
                        ip_address: "IP Address",
                        date: "Date",
                        boolean: "Boolean",
                        select: "Select",
                    };

                    return `
        <td>
            ${escapeHtml(typeLabels[value] || value || "—")}
        </td>
    `;
                }

                return `
                            <td>
                                ${escapeHtml(value ?? "—")}
                            </td>
                        `;
            })
            .join("");

        return `
            <tr>

                ${cells}

                ${
                    canEditMasterData
                        ? `<td class="md-actions">
                            <button type="button" class="md-action-button" data-edit-master-data="${record.id}" title="Edit">Edit</button>
                            <button type="button" class="md-action-button md-action-danger" data-delete-master-data="${record.id}" title="Delete">Delete</button>
                        </td>`
                        : ""
                }

            </tr>
        `;
    }

    /* =====================================================
       GET RECORD KEY
    ====================================================== */

    function getRecordKey(record, column) {
        const mapping = {
            Code: "code",

            Name: "name",

            Category: "category",

            Status: "status",

            Description: "description",

            "Asset Type": "assetType",

            Field: "field",

            Type: "type",

            Required: "required",
        };

        if (mapping[column]) {
            return mapping[column];
        }

        const key = Object.keys(record).find(
            (item) => item.toLowerCase() === column.toLowerCase(),
        );

        return key || column;
    }

    /* =====================================================
       OPEN MASTER DATA FORM
    ====================================================== */

    function openMasterDataForm(id = null) {
        if (!canEditMasterData) {
            showToast(
                "You do not have permission to modify Master Data.",
                "error",
            );
            return;
        }
        const config = masterDataConfig[activeMasterData];

        const records = state.masterData[activeMasterData] || [];

        const record =
            id !== null
                ? records.find((item) => Number(item.id) === Number(id))
                : null;

        editingId = id;

        masterDataDialogBody.innerHTML = `

            <div class="md-form-wrapper">

                <div class="md-form-header">

                    <div>

                        <span class="md-form-kicker">
                            ${record ? "EDIT RECORD" : "NEW RECORD"}
                        </span>

                        <h3>
                            ${
                                record
                                    ? `Edit ${escapeHtml(config.title)}`
                                    : `Add ${escapeHtml(config.title)}`
                            }
                        </h3>

                    </div>

                </div>


                <form
                    id="masterDataForm"
                    class="md-form"
                >

                    <div class="md-form-grid">

                        ${config.fields
                            .map((field) =>
                                renderFormField(
                                    field,
                                    record ? record[field.name] : undefined,
                                ),
                            )
                            .join("")}

                    </div>


                    <div class="md-form-actions">

                        <button
                            type="button"
                            class="button button-secondary"
                            id="cancelMasterDataForm"
                        >
                            Cancel
                        </button>

                        <button
                            type="submit"
                            class="button button-primary"
                        >
                            ${record ? "Update Record" : "Create Record"}
                        </button>

                    </div>

                </form>

            </div>
        `;

        const form = document.getElementById("masterDataForm");

        if (form) {
            form.addEventListener("submit", handleMasterDataSubmit);
        }

        const cancelButton = document.getElementById("cancelMasterDataForm");

        if (cancelButton) {
            cancelButton.addEventListener("click", () => {
                renderMasterDataWorkspace();
            });
        }
    }

    /* =====================================================
       RENDER FORM FIELD
    ====================================================== */

    function renderFormField(field, value) {
        const id = `md-field-${field.name}`;

        if (field.type === "checkbox") {
            return `
                <label class="md-checkbox-field">

                    <input
                        type="checkbox"
                        id="${id}"
                        name="${escapeHtml(field.name)}"
                        ${value ? "checked" : ""}
                    />

                    <span>

                        <strong>
                            ${escapeHtml(field.label)}
                        </strong>

                        <small>
                            ${field.required ? "Required" : "Optional"}
                        </small>

                    </span>

                </label>
            `;
        }

        if (field.type === "select") {
            return `
                <div class="md-form-field">

                    <label for="${id}">
                        ${escapeHtml(field.label)}
                    </label>

                    <select
                        id="${id}"
                        name="${escapeHtml(field.name)}"
                        ${field.required ? "required" : ""}
                    >

                        <option value="">
                            Select...
                        </option>

            ${field.options
                .map((option) => {
                    const optionValue =
                        typeof option === "object" ? option.value : option;

                    const optionLabel =
                        typeof option === "object" ? option.label : option;

                    return `
            <option
                value="${escapeHtml(optionValue)}"
                ${String(value ?? "") === String(optionValue) ? "selected" : ""}
            >
                ${escapeHtml(optionLabel)}
            </option>
        `;
                })
                .join("")}

                    </select>

                </div>
            `;
        }

        return `
            <div class="md-form-field">

                <label for="${id}">
                    ${escapeHtml(field.label)}
                </label>

                <input
                    type="${escapeHtml(field.type)}"
                    id="${id}"
                    name="${escapeHtml(field.name)}"
                    value="${escapeHtml(value ?? "")}"
                    ${field.required ? "required" : ""}
                />

            </div>
        `;
    }

    /* =====================================================
       HANDLE MASTER DATA SUBMIT
    ====================================================== */

    async function handleMasterDataSubmit(event) {
        event.preventDefault();
        if (!canEditMasterData) {
            showToast(
                "You do not have permission to modify Master Data.",
                "error",
            );
            return;
        }

        const config = masterDataConfig[activeMasterData];

        const form = event.currentTarget;

        const formData = new FormData(form);

        const newRecord = {};

        config.fields.forEach((field) => {
            if (field.type === "checkbox") {
                const input = form.querySelector(`[name="${field.name}"]`);

                newRecord[field.name] = Boolean(input?.checked);

                return;
            }

            newRecord[field.name] = String(
                formData.get(field.name) || "",
            ).trim();
        });

        const requiredFields = config.fields.filter((field) => field.required);

        const invalidField = requiredFields.find(
            (field) => !newRecord[field.name],
        );

        if (invalidField) {
            showToast(`${invalidField.label} is required.`, "error");

            const invalidInput = form.querySelector(
                `[name="${invalidField.name}"]`,
            );

            invalidInput?.focus();

            return;
        }

        // Asset Type Fields are persisted through Laravel API.

        // Asset Type Fields are persisted through Laravel API.
        if (activeMasterData === "asset-type-fields") {
            try {
                const payload = {
                    asset_type_id: Number(newRecord.assetTypeId),
                    field_label: newRecord.field,
                    field_type: newRecord.type,
                    is_required: Boolean(newRecord.required),
                    is_active:
                        editingId !== null
                            ? Boolean(
                                  state.masterData["asset-type-fields"].find(
                                      (item) =>
                                          Number(item.id) === Number(editingId),
                                  )?.is_active,
                              )
                            : true,
                };

                const isEditing = editingId !== null;

                const url = isEditing
                    ? `${ASSET_TYPE_FIELDS_API}/${editingId}`
                    : ASSET_TYPE_FIELDS_API;

                const result = await assetTypesRequest(
                    url,
                    isEditing ? "PUT" : "POST",
                    payload,
                );

                await loadAssetTypeFields();

                editingId = null;

                showToast(
                    result.message || "Asset Type Field saved successfully.",
                );

                renderMasterDataWorkspace();
            } catch (error) {
                console.error("Asset Type Field save failed:", error);
                showToast(error.message, "error");
            }

            return;
        }

        // Asset Types are persisted through Laravel API.
        // Asset Type Fields are persisted through Laravel API.
        // Asset Types are persisted through Laravel API.

        // KEEP EXISTING LOCAL STORAGE LOGIC FOR OTHER MASTER DATA
        const records = state.masterData[activeMasterData];

        if (editingId !== null) {
            const index = records.findIndex(
                (record) => Number(record.id) === Number(editingId),
            );

            if (index !== -1) {
                records[index] = {
                    ...records[index],
                    ...newRecord,
                };

                showToast(`${config.title} updated successfully.`);
            }
        } else {
            const nextId = getNextId(records);

            records.push({
                id: nextId,
                ...newRecord,
            });

            showToast(`${config.title} created successfully.`);
        }

        saveState();

        editingId = null;

        renderMasterDataWorkspace();
    }

    /* =====================================================
       DELETE MASTER DATA
    ====================================================== */

    /* =====================================================
       DELETE MASTER DATA
    ====================================================== */

    async function deleteMasterDataRecord(id) {
        if (!canEditMasterData) {
            showToast(
                "You do not have permission to delete Master Data.",
                "error",
            );
            return;
        }
        const config = masterDataConfig[activeMasterData];

        const records = state.masterData[activeMasterData];

        const record = records.find((item) => Number(item.id) === Number(id));

        if (!record) {
            return;
        }

        const recordName =
            record.name || record.field || record.code || "this record";

        masterDataDialogBody.innerHTML = `
        <div class="md-delete-confirm">

            <div class="md-delete-icon">!</div>

            <h3>Delete Record?</h3>

            <p>
                Are you sure you want to delete
                <strong>${escapeHtml(recordName)}</strong>
                from ${escapeHtml(config.title)}?
                This action cannot be undone.
            </p>

            <div class="md-delete-actions">

                <button
                    type="button"
                    class="md-delete-cancel"
                    id="cancelMasterDataDelete"
                >
                    Cancel
                </button>

                <button
                    type="button"
                    class="md-delete-confirm-button"
                    id="confirmMasterDataDelete"
                >
                    Delete Record
                </button>

            </div>

        </div>
    `;

        document
            .getElementById("cancelMasterDataDelete")
            ?.addEventListener("click", () => {
                renderMasterDataWorkspace();
            });

        document
            .getElementById("confirmMasterDataDelete")
            ?.addEventListener("click", async () => {
                // DELETE ASSET TYPE FIELDS THROUGH LARAVEL API
                if (activeMasterData === "asset-type-fields") {
                    try {
                        const result = await assetTypesRequest(
                            `${ASSET_TYPE_FIELDS_API}/${id}`,
                            "DELETE",
                        );

                        await loadAssetTypeFields();

                        showToast(
                            result.message ||
                                "Asset Type Field deleted successfully.",
                        );

                        renderMasterDataWorkspace();
                    } catch (error) {
                        console.error("Asset Type Field delete failed:", error);
                        showToast(error.message, "error");
                    }

                    return;
                }
                // DELETE ASSET TYPES THROUGH LARAVEL API
                if (activeMasterData === "asset-types") {
                    try {
                        const result = await assetTypesRequest(
                            `${ASSET_TYPES_API}/${id}`,
                            "DELETE",
                        );

                        await loadAssetTypes();

                        showToast(
                            result.message ||
                                "Asset Type deleted successfully.",
                        );

                        renderMasterDataWorkspace();
                    } catch (error) {
                        console.error("Asset Type delete failed:", error);

                        showToast(error.message, "error");
                    }

                    return;
                }

                // KEEP EXISTING DELETE LOGIC FOR OTHER MASTER DATA
                state.masterData[activeMasterData] = state.masterData[
                    activeMasterData
                ].filter((item) => Number(item.id) !== Number(id));

                saveState();

                showToast(`${config.title} record deleted.`);

                renderMasterDataWorkspace();
            });
    }

    /* =====================================================
       NEXT ID
    ====================================================== */

    function getNextId(records) {
        if (!records.length) {
            return 1;
        }

        return Math.max(...records.map((record) => Number(record.id) || 0)) + 1;
    }

    /* =====================================================
       MASTER DATA DIALOG CLOSE
    ====================================================== */

    function closeDialog() {
        if (masterDataDialog.open) {
            masterDataDialog.close();
        }

        activeMasterData = null;

        editingId = null;
    }

    closeMasterDataDialog?.addEventListener("click", closeDialog);

    cancelMasterDataDialog?.addEventListener("click", closeDialog);

    masterDataDialog?.addEventListener("click", (event) => {
        if (event.target === masterDataDialog) {
            closeDialog();
        }
    });

    /* =====================================================
       MASTER DATA SAVE BUTTON
    ====================================================== */

    saveMasterData?.addEventListener("click", () => {
        if (!activeMasterData) {
            return;
        }

        showToast("Changes are saved automatically in this prototype.");
    });

    /* =====================================================
       SAVE SETTINGS
    ====================================================== */

    /* =====================================================
       SAVE SETTINGS
       Persist General Settings to Laravel database.
       Keep other sections using existing localStorage.
    ====================================================== */

    document
        .querySelectorAll('[data-settings-action="save"]')
        .forEach((button) => {
            button.addEventListener("click", async () => {
                collectSettings();

                // Keep existing behavior for sections other than General
                // and Notifications.
                const isGeneral = activeSection === "general";
                const isNotifications = activeSection === "notifications";
                const isAssetConfiguration =
                    activeSection === "asset-configuration";

                const isNetworkConfiguration =
                    activeSection === "network-configuration";
                const isLocationConfiguration =
                    activeSection === "location-configuration";

                if (
                    !isGeneral &&
                    !isNotifications &&
                    !isAssetConfiguration &&
                    !isNetworkConfiguration &&
                    !isLocationConfiguration
                ) {
                    saveState();
                    applyGlobalSettings();
                    showToast("Settings saved successfully.");
                    return;
                }

                const csrfToken = document.querySelector(
                    'meta[name="csrf-token"]',
                )?.content;

                if (!csrfToken) {
                    showToast(
                        "CSRF token not found. Check app.blade.php.",
                        "error",
                    );
                    return;
                }

                const originalText = button.textContent;

                button.disabled = true;
                button.textContent = "Saving...";

                try {
                    const endpoint = isNotifications
                        ? "/settings/notifications"
                        : isAssetConfiguration
                          ? "/settings/asset-configuration"
                          : isNetworkConfiguration
                            ? "/settings/network-configuration"
                            : isLocationConfiguration
                              ? "/settings/location-configuration"
                              : "/settings/general";

                    const payload = isNotifications
                        ? {
                              settings: {
                                  certificateWarning:
                                      state.settings.certificateWarning,

                                  licenseWarning: state.settings.licenseWarning,
                              },
                          }
                        : isAssetConfiguration
                          ? {
                                settings: {
                                    requireUniqueAssetCode:
                                        state.settings.requireUniqueAssetCode,

                                    enableAssetAudit:
                                        state.settings.enableAssetAudit,
                                },
                            }
                          : isNetworkConfiguration
                            ? {
                                  settings: {
                                      minimumVlan: state.settings.vlanMinimum,
                                      maximumVlan: state.settings.vlanMaximum,
                                  },
                              }
                            : isLocationConfiguration
                              ? {
                                    settings: {
                                        allowHierarchicalLocations:
                                            state.settings
                                                .allowHierarchicalLocations,
                                        requireLocationCode:
                                            state.settings.requireLocationCode,
                                        requireLocationAddress:
                                            state.settings
                                                .requireLocationAddress,
                                    },
                                }
                              : {
                                    settings: {
                                        systemName: state.settings.systemName,
                                        organizationName:
                                            state.settings.organizationName,
                                        systemDescription:
                                            state.settings.systemDescription,
                                        environment: state.settings.environment,
                                        timezone: state.settings.timezone,
                                        dateFormat: state.settings.dateFormat,
                                        timeFormat: state.settings.timeFormat,
                                        firstDay: state.settings.firstDay,
                                    },
                                };

                    const response = await fetch(endpoint, {
                        method: "POST",
                        headers: {
                            "Content-Type": "application/json",
                            Accept: "application/json",
                            "X-CSRF-TOKEN": csrfToken,
                        },
                        body: JSON.stringify(payload),
                    });

                    const result = await response.json();

                    if (!response.ok) {
                        const validationMessage = result.errors
                            ? Object.values(result.errors).flat().join(" ")
                            : result.message;

                        throw new Error(
                            validationMessage || "Failed to save settings.",
                        );
                    }

                    // Update local state only after database confirms success.
                    state.settings = {
                        ...state.settings,
                        ...result.settings,
                    };

                    saveState();
                    applyGlobalSettings();

                    showToast(result.message || "Settings saved successfully.");
                } catch (error) {
                    console.error("Settings save failed:", error);

                    showToast(
                        error.message ||
                            "Unable to save settings. Please try again.",
                        "error",
                    );
                } finally {
                    button.disabled = false;
                    button.textContent = originalText;
                }
            });
        });

    /* =====================================================
       COLLECT SETTINGS FROM FORM
    ====================================================== */

    function collectSettings() {
        const getValue = (id) => document.getElementById(id)?.value;

        const getChecked = (id) =>
            Boolean(document.getElementById(id)?.checked);

        state.settings.systemName =
            getValue("systemName") ?? state.settings.systemName;

        state.settings.organizationName =
            getValue("organizationName") ?? state.settings.organizationName;

        state.settings.systemDescription =
            getValue("systemDescription") ?? state.settings.systemDescription;

        state.settings.environment =
            getValue("environment") ?? state.settings.environment;

        state.settings.timezone =
            getValue("timezone") ?? state.settings.timezone;

        state.settings.dateFormat =
            getValue("dateFormat") ?? state.settings.dateFormat;

        state.settings.timeFormat =
            getValue("timeFormat") ?? state.settings.timeFormat;

        state.settings.firstDay =
            getValue("firstDay") ?? state.settings.firstDay;

        state.settings.theme =
            document.querySelector('input[name="theme"]:checked')?.value ??
            state.settings.theme;

        state.settings.expandedSidebar = getChecked("expandedSidebar");

        state.settings.compactTables = getChecked("compactTables");

        state.settings.certificateWarning =
            getValue("certificateWarning") ?? state.settings.certificateWarning;

        state.settings.licenseWarning =
            getValue("licenseWarning") ?? state.settings.licenseWarning;

        state.settings.requireUniqueAssetCode = getChecked(
            "requireUniqueAssetCode",
        );

        state.settings.enableAssetAudit = getChecked("enableAssetAudit");

        state.settings.allowHierarchicalLocations = document.getElementById(
            "allowHierarchicalLocations",
        )
            ? getChecked("allowHierarchicalLocations")
            : state.settings.allowHierarchicalLocations;
        state.settings.requireLocationCode = document.getElementById(
            "requireLocationCode",
        )
            ? getChecked("requireLocationCode")
            : state.settings.requireLocationCode;
        state.settings.requireLocationAddress = document.getElementById(
            "requireLocationAddress",
        )
            ? getChecked("requireLocationAddress")
            : state.settings.requireLocationAddress;

        state.settings.vlanMinimum =
            Number(getValue("vlanMinimum")) || state.settings.vlanMinimum;

        state.settings.vlanMaximum =
            Number(getValue("vlanMaximum")) || state.settings.vlanMaximum;

        state.settings.auditRetention =
            getValue("auditRetention") ?? state.settings.auditRetention;
    }

    /* =====================================================
       RESET CURRENT SETTINGS
    ====================================================== */

    document
        .querySelectorAll('[data-settings-action="reset"]')
        .forEach((button) => {
            button.addEventListener("click", () => {
                if (!canEditGeneral) {
                    showToast(
                        "You do not have permission to reset General Settings.",
                        "error",
                    );
                    return;
                }
                const confirmed = window.confirm(
                    "Reset this settings section to its default values?",
                );

                if (!confirmed) {
                    return;
                }

                state.settings = {
                    ...state.settings,
                    ...clone(defaultSettings),
                };

                saveState();

                applySettingsToForm();
                applyGlobalSettings();

                showToast("Settings restored to defaults.");
            });
        });

    /* =====================================================
       RESET ALL
    ====================================================== */

    document
        .querySelectorAll('[data-settings-action="reset-all"]')
        .forEach((button) => {
            button.addEventListener("click", () => {
                if (!canResetAll) {
                    showToast(
                        "You do not have permission to reset all configuration.",
                        "error",
                    );
                    return;
                }
                const confirmed = window.confirm(
                    "Reset all NETASSET prototype settings and master data to their default values?",
                );

                if (!confirmed) {
                    return;
                }

                state = {
                    settings: clone(defaultSettings),

                    masterData: clone(defaultMasterData),
                };

                saveState();

                applySettingsToForm();
                applyGlobalSettings();

                showToast("All prototype configuration has been reset.");
            });
        });

    /* =====================================================
       APPLY SETTINGS TO FORM
    ====================================================== */

    function applyGlobalSettings() {
        const settings = state.settings;
        const root = document.documentElement;

        root.dataset.theme = settings.theme === "dark" ? "dark" : "light";
        root.dataset.sidebar = settings.expandedSidebar
            ? "expanded"
            : "compact";
        root.dataset.tables = settings.compactTables
            ? "compact"
            : "comfortable";

        document.body.dataset.theme = root.dataset.theme;
    }

    function applySettingsToForm() {
        const settings = state.settings;

        setValue("systemName", settings.systemName);

        setValue("organizationName", settings.organizationName);

        setValue("systemDescription", settings.systemDescription);

        setValue("environment", settings.environment);

        setValue("timezone", settings.timezone);

        setValue("dateFormat", settings.dateFormat);

        setValue("timeFormat", settings.timeFormat);

        setValue("firstDay", settings.firstDay);

        setValue("vlanMinimum", settings.vlanMinimum);

        setValue("vlanMaximum", settings.vlanMaximum);

        setValue("auditRetention", settings.auditRetention);
        setChecked(
            "allowHierarchicalLocations",
            settings.allowHierarchicalLocations,
        );
        setChecked("requireLocationCode", settings.requireLocationCode);
        setChecked("requireLocationAddress", settings.requireLocationAddress);
        setChecked("expandedSidebar", settings.expandedSidebar);

        setChecked("compactTables", settings.compactTables);

        const theme = document.querySelector(
            `input[name="theme"][value="${settings.theme}"]`,
        );

        if (theme) {
            theme.checked = true;
        }
    }

    /* =====================================================
       SET VALUE
    ====================================================== */

    function setValue(id, value) {
        const element = document.getElementById(id);

        if (element) {
            element.value = value ?? "";
        }
    }

    /* =====================================================
       SET CHECKED
    ====================================================== */

    function setChecked(id, value) {
        const element = document.getElementById(id);

        if (element) {
            element.checked = Boolean(value);
        }
    }

    /* =====================================================
       REFRESH
    ====================================================== */

    settingsRefresh?.addEventListener("click", () => {
        state = loadState();

        applySettingsToForm();

        if (activeMasterData) {
            renderMasterDataWorkspace();
        }

        showToast("Settings refreshed.");
    });

    /* =====================================================
   INTEGRATIONS
====================================================== */

    const integrationConfig = {
        "rest-api": {
            title: "REST API Configuration",
            description: "Configure NETASSET API access.",
            fields: [
                {
                    name: "endpoint",
                    label: "API Endpoint",
                    type: "url",
                    placeholder: "https://api.example.com",
                },
                {
                    name: "api_key",
                    label: "API Key",
                    type: "password",
                    placeholder: "Enter API Key",
                    secret: true,
                },
                {
                    name: "api_secret",
                    label: "API Secret",
                    type: "password",
                    placeholder: "Enter API Secret",
                    secret: true,
                },
            ],
        },

        ldap: {
            title: "LDAP Configuration",
            description: "Configure directory authentication.",
            fields: [
                {
                    name: "host",
                    label: "LDAP Host",
                    type: "text",
                    placeholder: "ldap.example.com",
                    required: true,
                },
                {
                    name: "port",
                    label: "Port",
                    type: "number",
                    placeholder: "389",
                    required: true,
                },
                {
                    name: "base_dn",
                    label: "Base DN",
                    type: "text",
                    placeholder: "dc=example,dc=com",
                    required: true,
                },
                {
                    name: "bind_username",
                    label: "Bind Username",
                    type: "text",
                    placeholder: "Enter Bind Username",
                },
                {
                    name: "bind_password",
                    label: "Bind Password",
                    type: "password",
                    placeholder: "Enter Bind Password",
                    secret: true,
                },
            ],
            ssl: true,
        },

        "external-system": {
            title: "External System Configuration",
            description: "Configure external system connectivity.",
            fields: [
                {
                    name: "name",
                    label: "System Name",
                    type: "text",
                    placeholder: "External System",
                    required: true,
                },
                {
                    name: "endpoint",
                    label: "Endpoint URL",
                    type: "url",
                    placeholder: "https://example.com/api",
                    required: true,
                },
            ],
            authentication: true,
        },
    };

    function renderIntegrationFields(integration, config = {}) {
        const definition = integrationConfig[integration];

        if (!definition || !integrationDialogBody) {
            return;
        }

        let html = definition.fields
            .map((field) => {
                const value = field.secret ? "" : (config[field.name] ?? "");

                const configured = field.secret
                    ? Boolean(config[`${field.name}_configured`])
                    : false;

                return `
            <div class="integration-field">
                <label for="integration_${field.name}">
                    ${escapeHtml(field.label)}
                    ${field.required ? "<span>*</span>" : ""}
                </label>

                <input
                    id="integration_${field.name}"
                    name="${escapeHtml(field.name)}"
                    type="${escapeHtml(field.type)}"
                    value="${escapeHtml(value)}"
                    placeholder="${escapeHtml(field.placeholder || "")}"
                    ${field.required ? "required" : ""}
                    ${canEditIntegrations ? "" : "disabled"}
                >

                ${
                    field.secret && configured
                        ? "<small>Credential already configured. Leave blank to keep the existing value.</small>"
                        : ""
                }
            </div>
        `;
            })
            .join("");

        if (definition.authentication) {
            html += `
            <div class="integration-field">
                <label for="integration_auth_type">
                    Authentication Type
                </label>

                <select id="integration_auth_type" name="auth_type" ${canEditIntegrations ? "" : "disabled"}>
                    <option value="none" ${config.auth_type === "none" ? "selected" : ""}>
                        None
                    </option>

                    <option value="api_key" ${config.auth_type === "api_key" ? "selected" : ""}>
                        API Key
                    </option>

                    <option value="bearer" ${config.auth_type === "bearer" ? "selected" : ""}>
                        Bearer Token
                    </option>

                    <option value="basic" ${config.auth_type === "basic" ? "selected" : ""}>
                        Basic Authentication
                    </option>
                </select>
            </div>

            <div class="integration-field">
                <label for="integration_api_key">API Key / Bearer Token</label>

                <input
                    id="integration_api_key"
                    name="api_key"
                    type="password"
                    placeholder="Enter API Key or Token"
                    ${canEditIntegrations ? "" : "disabled"}
                >

                ${
                    config.api_key_configured
                        ? "<small>Credential already configured. Leave blank to keep it.</small>"
                        : ""
                }
            </div>

            <div class="integration-field">
                <label for="integration_username">Username</label>

                <input
                    id="integration_username"
                    name="username"
                    type="text"
                    value="${escapeHtml(config.username || "")}"
                    ${canEditIntegrations ? "" : "disabled"}
                >
            </div>

            <div class="integration-field">
                <label for="integration_password">Password</label>

                <input
                    id="integration_password"
                    name="password"
                    type="password"
                    placeholder="Enter Password"
                    ${canEditIntegrations ? "" : "disabled"}
                >

                ${
                    config.password_configured
                        ? "<small>Password already configured. Leave blank to keep it.</small>"
                        : ""
                }
            </div>
        `;
        }

        if (definition.ssl) {
            html += `
            <div class="integration-field integration-checkbox">
                <label>
                    <input
                        type="checkbox"
                        name="use_ssl"
                        id="integration_use_ssl"
                        ${config.use_ssl ? "checked" : ""}
                        ${canEditIntegrations ? "" : "disabled"}
                    >
                    Enable SSL
                </label>
            </div>
        `;
        }

        integrationDialogBody.innerHTML = html;
        if (saveIntegrationButton) {
            saveIntegrationButton.hidden = !canEditIntegrations;
        }
    }

    async function openIntegrationDialog(integration) {
        const definition = integrationConfig[integration];

        if (!definition || !integrationDialog) {
            return;
        }

        activeIntegration = integration;

        integrationDialogTitle.textContent = definition.title;

        integrationDialogDescription.textContent = definition.description;

        integrationDialogBody.innerHTML = "<p>Loading configuration...</p>";

        integrationDialog.showModal();

        try {
            const response = await fetch(
                `/settings/integrations/${integration}`,
                {
                    headers: {
                        Accept: "application/json",
                    },
                },
            );

            const result = await response.json();

            if (!response.ok) {
                throw new Error(
                    result.message ||
                        "Unable to load integration configuration.",
                );
            }

            renderIntegrationFields(integration, result.config || {});
        } catch (error) {
            console.error("Integration loading failed:", error);

            integrationDialogBody.innerHTML = `
            <p class="integration-error">
                ${escapeHtml(error.message)}
            </p>
        `;

            showToast(error.message, "error");
        }
    }

    document.querySelectorAll("[data-integration-config]").forEach((button) => {
        button.addEventListener("click", () => {
            openIntegrationDialog(button.dataset.integrationConfig);
        });
    });

    async function submitIntegrationConfiguration(event) {
        event.preventDefault();
        if (!canEditIntegrations) {
            showToast("You have read-only access to Integrations.", "error");
            return;
        }
        if (!activeIntegration || !integrationForm || !saveIntegrationButton) {
            return;
        }

        const csrfToken = getCsrfToken();

        if (!csrfToken) {
            showToast("CSRF token not found.", "error");
            return;
        }

        const formData = new FormData(integrationForm);

        const payload = Object.fromEntries(formData.entries());

        payload.use_ssl = Boolean(
            document.getElementById("integration_use_ssl")?.checked,
        );

        const originalText = saveIntegrationButton.textContent;

        saveIntegrationButton.disabled = true;
        saveIntegrationButton.textContent = "Saving...";

        try {
            const response = await fetch(
                `/settings/integrations/${activeIntegration}`,
                {
                    method: "PUT",
                    headers: {
                        "Content-Type": "application/json",
                        Accept: "application/json",
                        "X-CSRF-TOKEN": csrfToken,
                    },
                    body: JSON.stringify({
                        settings: payload,
                    }),
                },
            );

            const result = await response.json();

            if (!response.ok) {
                const message = result.errors
                    ? Object.values(result.errors).flat().join(" ")
                    : result.message;

                throw new Error(message || "Unable to save integration.");
            }

            integrationDialog.close();

            showToast(
                result.message ||
                    "Integration configuration saved successfully.",
            );
        } catch (error) {
            console.error("Integration save failed:", error);

            showToast(error.message, "error");
        } finally {
            saveIntegrationButton.disabled = false;
            saveIntegrationButton.textContent = originalText;
        }
    }

    integrationForm?.addEventListener("submit", submitIntegrationConfiguration);

    function closeIntegrationConfiguration() {
        if (integrationDialog?.open) {
            integrationDialog.close();
        }

        activeIntegration = null;
    }

    closeIntegrationDialog?.addEventListener(
        "click",
        closeIntegrationConfiguration,
    );

    cancelIntegrationDialog?.addEventListener(
        "click",
        closeIntegrationConfiguration,
    );

    integrationDialog?.addEventListener("click", (event) => {
        if (event.target === integrationDialog) {
            closeIntegrationConfiguration();
        }
    });

    /* =====================================================
   AUDIT RETENTION CONFIGURATION
====================================================== */

    async function loadAuditRetention() {
        if (!canViewAuditRetention || !auditRetentionSelect) return;

        try {
            const response = await fetch("/settings/audit-retention", {
                method: "GET",
                headers: {
                    Accept: "application/json",
                },
            });

            const result = await response.json();

            if (!response.ok) {
                throw new Error(
                    result.message ||
                        "Failed to load audit retention settings.",
                );
            }

            auditRetentionSelect.value = String(result.retention);

            state.settings.auditRetention = String(result.retention);
            saveState();
        } catch (error) {
            console.error("Audit retention loading failed:", error);

            showToast(
                error.message || "Unable to load audit retention settings.",
                "error",
            );
        }
    }

    async function saveAuditRetention() {
        if (
            !canViewAuditRetention ||
            !auditRetentionSelect ||
            !auditRetentionSaveButton
        )
            return;

        const retention = auditRetentionSelect.value;

        const originalText = auditRetentionSaveButton.textContent;

        auditRetentionSaveButton.disabled = true;
        auditRetentionSaveButton.textContent = "Saving...";

        try {
            const response = await fetch("/settings/audit-retention", {
                method: "PUT",
                headers: {
                    Accept: "application/json",
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": getCsrfToken(),
                },
                body: JSON.stringify({
                    retention: retention,
                }),
            });

            const result = await response.json();

            if (!response.ok) {
                const message = result.errors
                    ? Object.values(result.errors).flat().join(" ")
                    : result.message;

                throw new Error(
                    message || "Failed to save audit retention settings.",
                );
            }

            state.settings.auditRetention = String(result.retention);
            saveState();

            auditRetentionSelect.value = String(result.retention);

            showToast(
                result.message ||
                    "Audit retention settings saved successfully.",
            );
        } catch (error) {
            console.error("Audit retention save failed:", error);

            showToast(
                error.message || "Unable to save audit retention settings.",
                "error",
            );
        } finally {
            auditRetentionSaveButton.disabled = false;
            auditRetentionSaveButton.textContent = originalText;
        }
    }

    auditRetentionSaveButton?.addEventListener("click", saveAuditRetention);

    /* =====================================================
       TOAST
    ====================================================== */

    let toastTimer = null;

    function showToast(message, type = "success") {
        if (!settingsToast) {
            return;
        }

        clearTimeout(toastTimer);

        settingsToast.textContent = message;

        settingsToast.hidden = false;

        settingsToast.dataset.type = type;

        toastTimer = setTimeout(() => {
            settingsToast.hidden = true;
        }, 2600);
    }

    /* =====================================================
       HTML ESCAPE
    ====================================================== */

    function escapeHtml(value) {
        return String(value ?? "")
            .replace(/&/g, "&amp;")
            .replace(/</g, "&lt;")
            .replace(/>/g, "&gt;")
            .replace(/"/g, "&quot;")
            .replace(/'/g, "&#039;");
    }

    /* =====================================================
   SYSTEM INFORMATION
====================================================== */

    async function loadSystemInformation() {
        const applicationName = document.getElementById(
            "systemApplicationName",
        );

        const applicationDescription = document.getElementById(
            "systemApplicationDescription",
        );

        const environment = document.getElementById("systemEnvironment");

        const framework = document.getElementById("systemFramework");

        const database = document.getElementById("systemDatabase");

        const databaseStatus = document.getElementById("systemDatabaseStatus");

        const applicationStatus = document.getElementById(
            "systemApplicationStatus",
        );

        if (!applicationName) return;

        try {
            const response = await fetch("/settings/system-information", {
                method: "GET",
                headers: {
                    Accept: "application/json",
                },
            });

            const result = await response.json();

            if (!response.ok || !result.success) {
                throw new Error(
                    result.message || "Unable to retrieve system information.",
                );
            }

            applicationName.textContent = result.application.name;

            applicationDescription.textContent = result.application.description;

            environment.textContent = result.environment.name;

            framework.textContent = result.environment.framework;

            database.textContent = String(result.database.driver).toUpperCase();

            databaseStatus.textContent = result.database.connected
                ? "Database connection available"
                : "Database connection unavailable";

            applicationStatus.textContent = result.status;
        } catch (error) {
            console.error("System information loading failed:", error);

            environment.textContent = "Unavailable";
            framework.textContent = "Unable to retrieve information";

            database.textContent = "Unavailable";
            databaseStatus.textContent = "Connection check failed";

            applicationStatus.textContent = "Unavailable";
        }
    }

    /* =====================================================
   SYSTEM HEALTH
====================================================== */

    async function loadSystemHealth() {
        if (!canViewSystemHealth) return;
        const healthTitle = document.getElementById("systemHealthTitle");

        const healthMessage = document.getElementById("systemHealthMessage");

        const healthBadge = document.getElementById("systemHealthBadge");

        const healthDot = document.getElementById("systemHealthDot");

        const healthChecks = document.getElementById("systemHealthChecks");

        if (!healthTitle || !healthBadge) return;

        try {
            const response = await fetch("/settings/system-health", {
                method: "GET",
                headers: {
                    Accept: "application/json",
                },
            });

            const result = await response.json();

            if (!response.ok || !result.success) {
                throw new Error(
                    result.message || "Unable to check system health.",
                );
            }

            const isHealthy = result.status === "healthy";

            healthTitle.textContent = result.label;
            healthMessage.textContent = result.message;

            healthBadge.textContent = isHealthy ? "HEALTHY" : "DEGRADED";

            healthBadge.dataset.status = result.status;

            if (healthDot) {
                healthDot.dataset.status = result.status;
            }

            if (healthChecks) {
                healthChecks.innerHTML = result.checks
                    .map((check) => {
                        const healthy = check.status === "healthy";

                        return `
                <div class="system-health-check">
                    <div class="system-health-check-info">
                        <strong>${escapeHtml(check.label)}</strong>
                        <small>${escapeHtml(check.message)}</small>
                    </div>

                    <span class="system-health-check-badge"
                        data-status="${escapeHtml(check.status)}">
                        ${healthy ? "HEALTHY" : "UNHEALTHY"}
                    </span>
                </div>
            `;
                    })
                    .join("");
            }
        } catch (error) {
            console.error("System health check failed:", error);

            healthTitle.textContent = "Health Check Unavailable";
            healthMessage.textContent =
                "Unable to retrieve system health information.";

            healthBadge.textContent = "UNKNOWN";
            healthBadge.dataset.status = "unknown";

            if (healthDot) {
                healthDot.dataset.status = "unknown";
            }
        }
    }

    /* =====================================================
       INITIALIZE
    ====================================================== */

    /* =====================================================
   INITIALIZE
====================================================== */

    applyGlobalSettings();

    applySettingsToForm();

    activateSection("general");

    // Load current system information.
    loadSystemInformation();

    // Load current system health only for authorized roles.
    if (canViewSystemHealth) {
        loadSystemHealth();
    }
    // Load Asset Types after application state is initialized.
    loadAssetTypes().catch((error) => {
        console.error("Unable to load Asset Types:", error);
    });

    // Load Audit Retention only for authorized roles.
    if (canViewAuditRetention) {
        loadAuditRetention();
    }

    /* =====================================================
       DEBUG ACCESS
       Useful during frontend prototype development.
    ====================================================== */

    window.NETASSETSettings = {
        getState() {
            return clone(state);
        },

        reset() {
            state = {
                settings: clone(defaultSettings),
                masterData: clone(defaultMasterData),
            };

            saveState();
            applySettingsToForm();
        },

        openMasterData(type) {
            openMasterData(type);
        },
    };

    // End of DOMContentLoaded callback
});
