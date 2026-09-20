document.addEventListener("DOMContentLoaded", () => {
    const topologyData = window.topologyData || {};

    let allAssets = Array.isArray(topologyData.assets)
        ? topologyData.assets
        : [];

    let allRelationships = Array.isArray(topologyData.relationships)
        ? topologyData.relationships
        : [];

    const nodeLayer = document.getElementById("topologyNodes");
    const svg = document.getElementById("topologyLinks");

    const statNodes = document.getElementById("topologyStatNodes");
    const statLinks = document.getElementById("topologyStatLinks");
    const statActive = document.getElementById("topologyStatActive");
    const statLocations = document.getElementById("topologyStatLocations");
    const resultCount = document.getElementById("topologyResultCount");

    if (!nodeLayer || !svg) {
        console.warn("Network Topology: required elements not found.");
        return;
    }

    console.log("TOPOLOGY ASSETS:", allAssets);
    console.log("TOPOLOGY RELATIONSHIPS:", allRelationships);

    /*
    |--------------------------------------------------------------------------
    | CONFIGURATION
    |--------------------------------------------------------------------------
    */

    const CONFIG = {
        nodeWidth: 215,
        nodeHeight: 128,

        columnGap: 70,
        rowGap: 55,

        paddingX: 120,
        paddingY: 70,

        minScale: 0.45,
        maxScale: 1.35,

        defaultScale: 0.95,

        animationDuration: 280,
    };

    /*
    |--------------------------------------------------------------------------
    | STATE
    |--------------------------------------------------------------------------
    */

    const state = {
        assets: [...allAssets],
        relationships: [...allRelationships],

        positions: {},

        scale: CONFIG.defaultScale,

        offsetX: 0,
        offsetY: 0,

        isPanning: false,
        panStartX: 0,
        panStartY: 0,
        panOriginX: 0,
        panOriginY: 0,

        draggingNode: null,
        dragNodeOffsetX: 0,
        dragNodeOffsetY: 0,

        autoLayout: "network",
    };

    /*
    |--------------------------------------------------------------------------
    | HELPERS
    |--------------------------------------------------------------------------
    */

    function escapeHtml(value) {
        return String(value ?? "")
            .replaceAll("&", "&amp;")
            .replaceAll("<", "&lt;")
            .replaceAll(">", "&gt;")
            .replaceAll('"', "&quot;")
            .replaceAll("'", "&#039;");
    }

    function normalize(value) {
        return String(value ?? "")
            .trim()
            .toLowerCase();
    }

    function normalizeType(asset) {
        const raw = asset.asset_type || asset.asset_class || asset.type || "";

        return normalize(raw);
    }

    function typeLabel(type) {
        const labels = {
            router: "Router",
            switch: "Switch",
            server: "Server",
            olt: "OLT",
            equipment: "Equipment",
            vm: "Virtual Machine",
            vpn: "VPN",
            certificate: "Certificate",
            license: "License",
            storage: "Storage",
        };

        return labels[type] || "Virtual";
    }

    function typeIcon(type) {
        const icons = {
            router: "RTR",
            switch: "SW",
            server: "SRV",
            olt: "OLT",
            equipment: "EQP",
            vm: "VM",
            vpn: "VPN",
            certificate: "CRT",
            license: "LIC",
            storage: "STG",
        };

        return icons[type] || "NET";
    }

    function typeClass(type) {
        const allowed = [
            "router",
            "switch",
            "server",
            "olt",
            "equipment",
            "vm",
            "vpn",
        ];

        return allowed.includes(type) ? type : "virtual";
    }

    function statusClass(status) {
        const value = normalize(status);

        if (value === "active") {
            return "active";
        }

        if (value === "maintenance") {
            return "maintenance";
        }

        if (value === "inactive") {
            return "inactive";
        }

        if (value === "retired") {
            return "retired";
        }

        return "unknown";
    }

    function getAssetId(asset) {
        return String(asset.id);
    }

    function getAssetLocation(asset) {
        return (
            asset.location?.name || asset.location_name || asset.location || "-"
        );
    }

    function getRelationshipSource(relationship) {
        return (
            relationship.source_asset_id ??
            relationship.source_id ??
            relationship.from_asset_id ??
            relationship.from_id
        );
    }

    function getRelationshipTarget(relationship) {
        return (
            relationship.target_asset_id ??
            relationship.target_id ??
            relationship.to_asset_id ??
            relationship.to_id
        );
    }

    /*
    |--------------------------------------------------------------------------
    | CANVAS SIZE
    |--------------------------------------------------------------------------
    */

    function getCanvas() {
        return nodeLayer.parentElement;
    }

    function updateCanvasSize() {
        if (!nodeLayer) {
            return;
        }

        const positions = Object.values(state.positions);

        if (!positions.length) {
            nodeLayer.style.width = "100%";
            nodeLayer.style.height = "100%";
            return;
        }

        const maxX = Math.max(...positions.map((position) => position.x));

        const maxY = Math.max(...positions.map((position) => position.y));

        const width = Math.max(1200, maxX + CONFIG.nodeWidth + CONFIG.paddingX);

        const height = Math.max(
            650,
            maxY + CONFIG.nodeHeight + CONFIG.paddingY,
        );

        nodeLayer.style.width = `${width}px`;
        nodeLayer.style.height = `${height}px`;

        svg.setAttribute("width", width);
        svg.setAttribute("height", height);
        svg.setAttribute("viewBox", `0 0 ${width} ${height}`);
    }

    /*
    |--------------------------------------------------------------------------
    | STATISTICS
    |--------------------------------------------------------------------------
    */

    function updateStatistics() {
        if (statNodes) {
            statNodes.textContent = state.assets.length;
        }

        if (statLinks) {
            statLinks.textContent = state.relationships.length;
        }

        if (statActive) {
            statActive.textContent = state.assets.filter(
                (asset) => normalize(asset.status) === "active",
            ).length;
        }

        if (statLocations) {
            const locations = new Set();

            state.assets.forEach((asset) => {
                const location = getAssetLocation(asset);

                if (location && location !== "-") {
                    locations.add(location);
                }
            });

            statLocations.textContent = locations.size;
        }

        if (resultCount) {
            resultCount.textContent = `${state.assets.length} nodes shown`;
        }
    }

    /*
    |--------------------------------------------------------------------------
    | BUILD CONNECTION GRAPH
    |--------------------------------------------------------------------------
    */

    function buildGraph() {
        const graph = {};

        state.assets.forEach((asset) => {
            graph[getAssetId(asset)] = [];
        });

        state.relationships.forEach((relationship) => {
            const source = String(getRelationshipSource(relationship));
            const target = String(getRelationshipTarget(relationship));

            if (!graph[source]) {
                graph[source] = [];
            }

            if (!graph[target]) {
                graph[target] = [];
            }

            graph[source].push(target);
            graph[target].push(source);
        });

        return graph;
    }

    /*
    |--------------------------------------------------------------------------
    | NETWORK LAYOUT
    |--------------------------------------------------------------------------
    */

    function calculateNetworkLayout() {
        const graph = buildGraph();

        const positions = {};
        const visited = new Set();

        /*
    |--------------------------------------------------------------------------
    | 1. FIND CONNECTED COMPONENTS
    |--------------------------------------------------------------------------
    */

        const components = [];

        state.assets.forEach((asset) => {
            const startId = getAssetId(asset);

            if (visited.has(startId)) {
                return;
            }

            const queue = [startId];
            const component = [];

            visited.add(startId);

            while (queue.length > 0) {
                const current = queue.shift();

                component.push(current);

                const neighbors = graph[current] || [];

                neighbors.forEach((neighbor) => {
                    if (!visited.has(neighbor)) {
                        visited.add(neighbor);
                        queue.push(neighbor);
                    }
                });
            }

            components.push(component);
        });

        /*
    |--------------------------------------------------------------------------
    | 2. SORT COMPONENTS
    |--------------------------------------------------------------------------
    |
    | Bigger connected networks first.
    |
    */

        components.sort((a, b) => {
            return b.length - a.length;
        });

        /*
    |--------------------------------------------------------------------------
    | 3. FLATTEN COMPONENTS INTO BALANCED ROWS
    |--------------------------------------------------------------------------
    */

        const canvasWidth = getCanvas().clientWidth || 1400;

        const availableWidth = Math.max(1000, canvasWidth - 220);

        const columnWidth = CONFIG.nodeWidth + CONFIG.columnGap;

        /*
         * Instead of stacking disconnected
         * components vertically, distribute
         * them horizontally.
         */
        const maxColumns = Math.max(
            3,
            Math.floor(availableWidth / columnWidth),
        );

        let row = 0;
        let column = 0;

        components.forEach((component) => {
            /*
             * Keep connected nodes together.
             */
            if (column + component.length > maxColumns) {
                row += 1;
                column = 0;
            }

            /*
             * Put the component nodes
             * next to each other.
             */
            component.forEach((id) => {
                positions[id] = {
                    x: CONFIG.paddingX + column * columnWidth,

                    y:
                        CONFIG.paddingY +
                        row * (CONFIG.nodeHeight + CONFIG.rowGap),
                };

                column += 1;
            });

            /*
             * Small separation after a component.
             */
            if (column < maxColumns) {
                column += 0.35;
            }

            /*
             * If the row is already full,
             * start a new row.
             */
            if (column >= maxColumns) {
                row += 1;
                column = 0;
            }
        });

        /*
    |--------------------------------------------------------------------------
    | 4. FALLBACK
    |--------------------------------------------------------------------------
    */

        state.assets.forEach((asset, index) => {
            const id = getAssetId(asset);

            if (!positions[id]) {
                positions[id] = {
                    x: CONFIG.paddingX + (index % maxColumns) * columnWidth,

                    y:
                        CONFIG.paddingY +
                        Math.floor(index / maxColumns) *
                            (CONFIG.nodeHeight + CONFIG.rowGap),
                };
            }
        });

        return positions;
    }

    /*
    |--------------------------------------------------------------------------
    | CLEAN GRID LAYOUT
    |--------------------------------------------------------------------------
    */

    function calculateGridLayout() {
        const positions = {};

        const canvasWidth = getCanvas().clientWidth || 1200;

        const usableWidth = Math.max(800, canvasWidth - 300);

        const columns = Math.max(
            2,
            Math.floor(usableWidth / (CONFIG.nodeWidth + CONFIG.columnGap)),
        );

        state.assets.forEach((asset, index) => {
            const column = index % columns;
            const row = Math.floor(index / columns);

            positions[getAssetId(asset)] = {
                x:
                    CONFIG.paddingX +
                    column * (CONFIG.nodeWidth + CONFIG.columnGap),

                y: CONFIG.paddingY + row * (CONFIG.nodeHeight + CONFIG.rowGap),
            };
        });

        return positions;
    }

    /*
    |--------------------------------------------------------------------------
    | RENDER
    |--------------------------------------------------------------------------
    */

    function render() {
        nodeLayer.innerHTML = "";

        svg.innerHTML = `
            <defs>
                <filter
                    id="topologyLinkShadow"
                    x="-20%"
                    y="-20%"
                    width="140%"
                    height="140%"
                >
                    <feDropShadow
                        dx="0"
                        dy="1"
                        stdDeviation="1"
                        flood-opacity="0.12"
                    />
                </filter>
            </defs>
        `;

        state.assets.forEach((asset) => {
            renderNode(asset);
        });

        renderRelationships();

        updateCanvasSize();

        updateTransform();
    }

    /*
    |--------------------------------------------------------------------------
    | RENDER NODE
    |--------------------------------------------------------------------------
    */

    function renderNode(asset) {
        const id = getAssetId(asset);

        const position = state.positions[id] || {
            x: CONFIG.paddingX,
            y: CONFIG.paddingY,
        };

        const type = normalizeType(asset);
        const normalizedType = typeClass(type);

        const assetCode = asset.asset_code || asset.code || "-";

        const assetName = asset.name || asset.asset_name || "Unnamed Asset";

        const status = asset.status || "Unknown";

        const location = getAssetLocation(asset);

        const node = document.createElement("div");

        node.className = `topology-node topology-node-${normalizedType}`;

        node.dataset.nodeId = id;

        node.style.left = `${position.x}px`;

        node.style.top = `${position.y}px`;

        node.innerHTML = `
            <div class="topology-node-header">

                <div class="topology-node-icon">
                    ${escapeHtml(typeIcon(type))}
                </div>

                <div class="topology-node-type">
                    ${escapeHtml(typeLabel(type))}
                </div>

            </div>

            <div class="topology-node-name">
                ${escapeHtml(assetName)}
            </div>

            <div class="topology-node-code">
                ${escapeHtml(assetCode)}
            </div>

            <div class="topology-node-status ${statusClass(status)}">
                <span class="topology-status-dot"></span>
                ${escapeHtml(status)}
            </div>

            ${
                location && location !== "-"
                    ? `
                        <div class="topology-node-location">
                            ${escapeHtml(location)}
                        </div>
                    `
                    : ""
            }
        `;

        nodeLayer.appendChild(node);

        /*
         * Individual node dragging.
         */
        node.addEventListener("pointerdown", (event) => {
            startNodeDrag(event, node, id);
        });
    }

    /*
    |--------------------------------------------------------------------------
    | RENDER RELATIONSHIPS
    |--------------------------------------------------------------------------
    */

    function renderRelationships() {
        state.relationships.forEach((relationship) => {
            const sourceId = String(getRelationshipSource(relationship));

            const targetId = String(getRelationshipTarget(relationship));

            const source = state.positions[sourceId];

            const target = state.positions[targetId];

            if (!source || !target) {
                return;
            }

            drawConnection(source, target, relationship);
        });
    }

    /*
    |--------------------------------------------------------------------------
    | CONNECTION
    |--------------------------------------------------------------------------
    */

    function drawConnection(source, target, relationship) {
        const sourceCenterX = source.x + CONFIG.nodeWidth / 2;

        const sourceCenterY = source.y + CONFIG.nodeHeight / 2;

        const targetCenterX = target.x + CONFIG.nodeWidth / 2;

        const targetCenterY = target.y + CONFIG.nodeHeight / 2;

        const dx = targetCenterX - sourceCenterX;

        const dy = targetCenterY - sourceCenterY;

        /*
         * Horizontal relationship.
         */
        if (Math.abs(dx) > Math.abs(dy)) {
            const direction = dx >= 0 ? 1 : -1;

            const x1 = sourceCenterX + direction * (CONFIG.nodeWidth / 2);

            const x2 = targetCenterX - direction * (CONFIG.nodeWidth / 2);

            const y1 = sourceCenterY;
            const y2 = targetCenterY;

            const path = document.createElementNS(
                "http://www.w3.org/2000/svg",
                "path",
            );

            const curve = Math.max(20, Math.abs(x2 - x1) * 0.12);

            const d = `
                M ${x1} ${y1}
                C
                    ${x1 + direction * curve} ${y1},
                    ${x2 - direction * curve} ${y2},
                    ${x2} ${y2}
            `;

            path.setAttribute("d", d);

            path.setAttribute("class", "topology-link");

            path.setAttribute("fill", "none");

            svg.appendChild(path);

            return;
        }

        /*
         * Vertical relationship.
         */
        const direction = dy >= 0 ? 1 : -1;

        const x1 = sourceCenterX;

        const y1 = sourceCenterY + direction * (CONFIG.nodeHeight / 2);

        const x2 = targetCenterX;

        const y2 = targetCenterY - direction * (CONFIG.nodeHeight / 2);

        const path = document.createElementNS(
            "http://www.w3.org/2000/svg",
            "path",
        );

        const curve = Math.max(20, Math.abs(y2 - y1) * 0.18);

        const d = `
            M ${x1} ${y1}
            C
                ${x1} ${y1 + direction * curve},
                ${x2} ${y2 - direction * curve},
                ${x2} ${y2}
        `;

        path.setAttribute("d", d);

        path.setAttribute("class", "topology-link");

        path.setAttribute("fill", "none");

        svg.appendChild(path);
    }

    /*
    |--------------------------------------------------------------------------
    | TRANSFORM
    |--------------------------------------------------------------------------
    */

    function updateTransform() {
        const canvas = getCanvas();

        if (!canvas) {
            return;
        }

        nodeLayer.style.transform = `translate(${state.offsetX}px, ${state.offsetY}px) scale(${state.scale})`;

        svg.style.transform = `translate(${state.offsetX}px, ${state.offsetY}px) scale(${state.scale})`;

        /*
         * Keep transform origin consistent.
         */
        nodeLayer.style.transformOrigin = "0 0";

        svg.style.transformOrigin = "0 0";
    }

    /*
    |--------------------------------------------------------------------------
    | ZOOM
    |--------------------------------------------------------------------------
    */

    function zoomAt(newScale, centerX, centerY) {
        newScale = Math.max(
            CONFIG.minScale,
            Math.min(CONFIG.maxScale, newScale),
        );

        const oldScale = state.scale;

        if (oldScale === newScale) {
            return;
        }

        /*
         * Keep the point under cursor
         * stationary while zooming.
         */
        const worldX = (centerX - state.offsetX) / oldScale;

        const worldY = (centerY - state.offsetY) / oldScale;

        state.scale = newScale;

        state.offsetX = centerX - worldX * newScale;

        state.offsetY = centerY - worldY * newScale;

        updateTransform();
    }

    function zoomIn() {
        const canvas = getCanvas();

        if (!canvas) {
            return;
        }

        const rect = canvas.getBoundingClientRect();

        const centerX = rect.width / 2;
        const centerY = rect.height / 2;

        zoomAt(state.scale + 0.2, centerX, centerY);
    }

    function zoomOut() {
        const canvas = getCanvas();

        if (!canvas) {
            return;
        }

        const rect = canvas.getBoundingClientRect();

        const centerX = rect.width / 2;
        const centerY = rect.height / 2;

        zoomAt(state.scale - 0.2, centerX, centerY);
    }

    /*
    |--------------------------------------------------------------------------
    | FIT TO CONTENT
    |--------------------------------------------------------------------------
    */

    function fitToContent() {
        const canvas = getCanvas();

        if (!canvas) {
            return;
        }

        const positions = Object.values(state.positions);

        if (!positions.length) {
            state.scale = CONFIG.defaultScale;
            state.offsetX = 0;
            state.offsetY = 0;

            updateTransform();

            return;
        }

        const canvasWidth = canvas.clientWidth;
        const canvasHeight = canvas.clientHeight;

        const minX = Math.min(...positions.map((position) => position.x));

        const minY = Math.min(...positions.map((position) => position.y));

        const maxX = Math.max(
            ...positions.map((position) => position.x + CONFIG.nodeWidth),
        );

        const maxY = Math.max(
            ...positions.map((position) => position.y + CONFIG.nodeHeight),
        );

        const contentWidth = Math.max(CONFIG.nodeWidth, maxX - minX);

        const contentHeight = Math.max(CONFIG.nodeHeight, maxY - minY);

        const padding = 80;

        const availableWidth = Math.max(200, canvasWidth - padding * 2);

        const availableHeight = Math.max(200, canvasHeight - padding * 2);

        const scaleX = availableWidth / contentWidth;

        const scaleY = availableHeight / contentHeight;

        let scale = Math.min(scaleX, scaleY);

        /*
         * Keep topology readable.
         */
        scale = Math.min(CONFIG.maxScale, Math.max(CONFIG.minScale, scale));

        state.scale = scale;

        /*
         * Center the topology.
         */
        state.offsetX = (canvasWidth - contentWidth * scale) / 2 - minX * scale;

        state.offsetY =
            (canvasHeight - contentHeight * scale) / 2 - minY * scale;

        updateTransform();
    }

    /*
    |--------------------------------------------------------------------------
    | RESET VIEW
    |--------------------------------------------------------------------------
    */

    function resetView() {
        state.scale = CONFIG.defaultScale;

        state.offsetX = 0;
        state.offsetY = 0;

        state.positions = calculateNetworkLayout();

        render();

        requestAnimationFrame(() => {
            fitToContent();
        });
    }

    /*
    |--------------------------------------------------------------------------
    | NODE DRAG
    |--------------------------------------------------------------------------
    */

    function startNodeDrag(event, node, nodeId) {
        event.stopPropagation();

        node.setPointerCapture(event.pointerId);

        state.draggingNode = {
            node,
            nodeId,
        };

        const position = state.positions[nodeId];

        const rect = getCanvas().getBoundingClientRect();

        const worldX =
            (event.clientX - rect.left - state.offsetX) / state.scale;

        const worldY = (event.clientY - rect.top - state.offsetY) / state.scale;

        state.dragNodeOffsetX = worldX - position.x;

        state.dragNodeOffsetY = worldY - position.y;

        node.classList.add("is-dragging");

        node.addEventListener("pointermove", onNodeDrag);

        node.addEventListener("pointerup", stopNodeDrag);

        node.addEventListener("pointercancel", stopNodeDrag);
    }

    function onNodeDrag(event) {
        if (!state.draggingNode) {
            return;
        }

        const { node, nodeId } = state.draggingNode;

        const rect = getCanvas().getBoundingClientRect();

        const worldX =
            (event.clientX - rect.left - state.offsetX) / state.scale;

        const worldY = (event.clientY - rect.top - state.offsetY) / state.scale;

        const x = worldX - state.dragNodeOffsetX;

        const y = worldY - state.dragNodeOffsetY;

        state.positions[nodeId] = {
            x,
            y,
        };

        node.style.left = `${x}px`;

        node.style.top = `${y}px`;

        redrawLinksOnly();
    }

    function stopNodeDrag(event) {
        if (!state.draggingNode) {
            return;
        }

        const { node } = state.draggingNode;

        node.classList.remove("is-dragging");

        node.releasePointerCapture?.(event.pointerId);

        node.removeEventListener("pointermove", onNodeDrag);

        node.removeEventListener("pointerup", stopNodeDrag);

        node.removeEventListener("pointercancel", stopNodeDrag);

        state.draggingNode = null;
    }

    /*
    |--------------------------------------------------------------------------
    | REDRAW LINKS
    |--------------------------------------------------------------------------
    */

    function redrawLinksOnly() {
        svg.innerHTML = `
            <defs>
                <filter
                    id="topologyLinkShadow"
                    x="-20%"
                    y="-20%"
                    width="140%"
                    height="140%"
                >
                    <feDropShadow
                        dx="0"
                        dy="1"
                        stdDeviation="1"
                        flood-opacity="0.12"
                    />
                </filter>
            </defs>
        `;

        renderRelationships();
    }

    /*
    |--------------------------------------------------------------------------
    | CANVAS PAN
    |--------------------------------------------------------------------------
    */

    const canvas = getCanvas();

    canvas.addEventListener("pointerdown", (event) => {
        if (event.target.closest(".topology-node")) {
            return;
        }

        state.isPanning = true;

        state.panStartX = event.clientX;

        state.panStartY = event.clientY;

        state.panOriginX = state.offsetX;

        state.panOriginY = state.offsetY;

        canvas.classList.add("is-panning");

        canvas.setPointerCapture(event.pointerId);
    });

    canvas.addEventListener("pointermove", (event) => {
        if (!state.isPanning) {
            return;
        }

        state.offsetX = state.panOriginX + (event.clientX - state.panStartX);

        state.offsetY = state.panOriginY + (event.clientY - state.panStartY);

        updateTransform();
    });

    canvas.addEventListener("pointerup", stopPan);

    canvas.addEventListener("pointercancel", stopPan);

    function stopPan(event) {
        if (!state.isPanning) {
            return;
        }

        state.isPanning = false;

        canvas.classList.remove("is-panning");

        canvas.releasePointerCapture?.(event.pointerId);
    }

    /*
    |--------------------------------------------------------------------------
    | MOUSE WHEEL ZOOM
    |--------------------------------------------------------------------------
    */

    canvas.addEventListener(
        "wheel",
        (event) => {
            event.preventDefault();

            const rect = canvas.getBoundingClientRect();

            const mouseX = event.clientX - rect.left;

            const mouseY = event.clientY - rect.top;

            const direction = event.deltaY < 0 ? 1 : -1;

            zoomAt(
                state.scale + direction * 0.08,

                mouseX,
                mouseY,
            );
        },
        {
            passive: false,
        },
    );

    /*
    |--------------------------------------------------------------------------
    | BUTTONS
    |--------------------------------------------------------------------------
    */

    const zoomInButton = document.getElementById("topologyZoomIn");

    const zoomOutButton = document.getElementById("topologyZoomOut");

    const fitButtons = document.querySelectorAll(
        "#topologyFitBtn, #topologyFitCanvas",
    );

    /*
     * ZOOM IN
     */
    zoomInButton?.addEventListener("pointerdown", (event) => {
        event.preventDefault();
        event.stopPropagation();
    });

    zoomInButton?.addEventListener("click", (event) => {
        event.preventDefault();
        event.stopPropagation();

        zoomIn();
    });

    /*
     * ZOOM OUT
     */
    zoomOutButton?.addEventListener("pointerdown", (event) => {
        event.preventDefault();
        event.stopPropagation();
    });

    zoomOutButton?.addEventListener("click", (event) => {
        event.preventDefault();
        event.stopPropagation();

        zoomOut();
    });

    /*
     * FIT
     */
    fitButtons.forEach((button) => {
        button.addEventListener("pointerdown", (event) => {
            event.preventDefault();
            event.stopPropagation();
        });

        button.addEventListener("click", (event) => {
            event.preventDefault();
            event.stopPropagation();

            fitToContent();
        });
    });

    const resetViewButton = document.getElementById("topologyResetViewBtn");
    const fullscreenButton = document.getElementById("topologyFullscreenBtn");
    const topologySection = document.querySelector(".topology-card");

    /*
     * RESET VIEW
     */
    resetViewButton?.addEventListener("click", (event) => {
        event.preventDefault();
        event.stopPropagation();

        resetView();
    });

    /*
     * FULLSCREEN
     */
    fullscreenButton?.addEventListener("click", async (event) => {
        event.preventDefault();
        event.stopPropagation();

        const target = topologySection || getCanvas();

        if (!document.fullscreenElement) {
            try {
                await target.requestFullscreen();
            } catch (error) {
                console.error("Network Topology fullscreen failed:", error);
            }
        } else {
            try {
                await document.exitFullscreen();
            } catch (error) {
                console.error(
                    "Network Topology exit fullscreen failed:",
                    error,
                );
            }
        }
    });

    /*
     * UPDATE FULLSCREEN BUTTON LABEL
     */
    document.addEventListener("fullscreenchange", () => {
        if (!fullscreenButton) {
            return;
        }

        fullscreenButton.textContent = document.fullscreenElement
            ? "⛶ Exit Fullscreen"
            : "⛶ Fullscreen";
    });

    /*
    |--------------------------------------------------------------------------
    | FILTERS
    |--------------------------------------------------------------------------
    */

    const searchInput = document.getElementById("topologySearch");

    const typeFilter = document.getElementById("topologyTypeFilter");

    const locationFilter = document.getElementById("topologyLocationFilter");

    const statusFilter = document.getElementById("topologyStatusFilter");

    const layoutFilter = document.getElementById("topologyLayoutSelect");

    function applyFilters() {
        const search = normalize(searchInput?.value);

        const type = normalize(typeFilter?.value);

        const location = normalize(locationFilter?.value);

        const status = normalize(statusFilter?.value);

        state.assets = allAssets.filter((asset) => {
            const assetType = normalizeType(asset);

            const assetLocation = normalize(getAssetLocation(asset));

            const assetStatus = normalize(asset.status);

            const searchable = [
                asset.asset_code,
                asset.name,
                asset.ip_address,
                asset.ip,
                asset.vlan,
                asset.asn,
                getAssetLocation(asset),
                typeLabel(assetType),
            ]
                .map(normalize)
                .join(" ");

            const matchesSearch = !search || searchable.includes(search);

            const matchesType = !type || type === "all" || assetType === type;

            const matchesLocation =
                !location || location === "all" || assetLocation === location;

            const matchesStatus =
                !status || status === "all" || assetStatus === status;

            return (
                matchesSearch && matchesType && matchesLocation && matchesStatus
            );
        });

        const visibleIds = new Set(state.assets.map(getAssetId));

        state.relationships = allRelationships.filter((relationship) => {
            const source = String(getRelationshipSource(relationship));

            const target = String(getRelationshipTarget(relationship));

            return visibleIds.has(source) && visibleIds.has(target);
        });

        state.positions = calculateNetworkLayout();

        updateStatistics();

        render();

        requestAnimationFrame(() => {
            fitToContent();
        });
    }

    searchInput?.addEventListener("input", applyFilters);

    typeFilter?.addEventListener("change", applyFilters);

    locationFilter?.addEventListener("change", applyFilters);

    statusFilter?.addEventListener("change", applyFilters);

    /*
    |--------------------------------------------------------------------------
    | AUTO LAYOUT
    |--------------------------------------------------------------------------
    */

    layoutFilter?.addEventListener("change", () => {
        const value = normalize(layoutFilter.value);

        state.autoLayout = value;

        switch (value) {
            case "hierarchical":
                state.positions = calculateHierarchicalLayout();
                break;

            case "horizontal":
                state.positions = calculateDirectionalLayout("horizontal");
                break;

            case "vertical":
                state.positions = calculateDirectionalLayout("vertical");
                break;

            case "auto":
            default:
                state.positions = calculateNetworkLayout();
                break;
        }

        render();

        requestAnimationFrame(() => {
            fitToContent();
        });
    });

    /*
    |--------------------------------------------------------------------------
    | INITIALIZE
    |--------------------------------------------------------------------------
    */

    state.positions = calculateNetworkLayout();

    updateStatistics();

    render();

    /*
     * Wait until browser has calculated
     * the actual canvas dimensions.
     */
    requestAnimationFrame(() => {
        requestAnimationFrame(() => {
            fitToContent();
        });
    });

    /*
    |--------------------------------------------------------------------------
    | RESPONSIVE REFIT
    |--------------------------------------------------------------------------
    */

    let resizeTimer = null;

    window.addEventListener("resize", () => {
        clearTimeout(resizeTimer);

        resizeTimer = setTimeout(() => {
            if (state.autoLayout === "grid") {
                state.positions = calculateGridLayout();

                render();
            }

            fitToContent();
        }, 180);
    });

    function calculateDirectionalLayout(direction) {
        const positions = {};

        if (direction === "horizontal") {
            state.assets.forEach((asset, index) => {
                positions[getAssetId(asset)] = {
                    x:
                        CONFIG.paddingX +
                        index * (CONFIG.nodeWidth + CONFIG.columnGap),

                    y: CONFIG.paddingY,
                };
            });

            return positions;
        }

        if (direction === "vertical") {
            state.assets.forEach((asset, index) => {
                positions[getAssetId(asset)] = {
                    x: CONFIG.paddingX,

                    y:
                        CONFIG.paddingY +
                        index * (CONFIG.nodeHeight + CONFIG.rowGap),
                };
            });

            return positions;
        }

        return positions;
    }

    function calculateHierarchicalLayout() {
        const positions = {};
        const graph = buildGraph();

        const levels = {};
        const visited = new Set();

        /*
         * Find a root node.
         * Prefer a node with the most connections.
         */
        let rootId = null;
        let maxConnections = -1;

        state.assets.forEach((asset) => {
            const id = getAssetId(asset);
            const connectionCount = (graph[id] || []).length;

            if (connectionCount > maxConnections) {
                maxConnections = connectionCount;
                rootId = id;
            }
        });

        /*
         * Empty topology
         */
        if (!rootId) {
            return positions;
        }

        /*
         * Build hierarchy using BFS.
         */
        const queue = [
            {
                id: rootId,
                level: 0,
            },
        ];

        visited.add(rootId);

        while (queue.length > 0) {
            const current = queue.shift();

            if (!levels[current.level]) {
                levels[current.level] = [];
            }

            levels[current.level].push(current.id);

            const neighbors = graph[current.id] || [];

            neighbors.forEach((neighbor) => {
                if (!visited.has(neighbor)) {
                    visited.add(neighbor);

                    queue.push({
                        id: neighbor,
                        level: current.level + 1,
                    });
                }
            });
        }

        /*
         * Put disconnected nodes
         * into their own hierarchy level.
         */
        const disconnected = state.assets
            .map(getAssetId)
            .filter((id) => !visited.has(id));

        if (disconnected.length > 0) {
            const existingLevels = Object.keys(levels).map(Number);

            const nextLevel =
                existingLevels.length > 0 ? Math.max(...existingLevels) + 1 : 0;

            levels[nextLevel] = disconnected;
        }

        /*
         * Convert levels into centered positions.
         */
        const canvasWidth = getCanvas().clientWidth || 1400;

        Object.keys(levels).forEach((levelKey) => {
            const level = Number(levelKey);
            const nodes = levels[level];

            const totalWidth =
                nodes.length * CONFIG.nodeWidth +
                Math.max(0, nodes.length - 1) * CONFIG.columnGap;

            const startX = Math.max(
                CONFIG.paddingX,
                (canvasWidth - totalWidth) / 2,
            );

            nodes.forEach((id, index) => {
                positions[id] = {
                    x: startX + index * (CONFIG.nodeWidth + CONFIG.columnGap),

                    y:
                        CONFIG.paddingY +
                        level * (CONFIG.nodeHeight + CONFIG.rowGap + 30),
                };
            });
        });

        return positions;
    }
});
