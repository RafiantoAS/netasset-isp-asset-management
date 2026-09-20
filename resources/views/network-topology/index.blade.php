@extends('layouts.app')

@section('title', 'Network Topology')


@push('styles')
    @vite('resources/css/network-topology.css')
@endpush


@section('content')

    {{-- =========================================================
         PAGE HEADER
         ========================================================= --}}

    <header class="topology-page-header">

        <div class="topology-page-header-inner">

            <div class="topology-page-header-content">

                <div class="breadcrumb">
                    <span>Network Resources</span>
                    <span class="sep">/</span>
                    <strong>Network Topology</strong>
                </div>

                <h1 class="page-title">
                    Network Topology
                </h1>

                <p class="topology-page-description">
                    Visualize relationships between physical assets,
                    network resources and virtual resources.
                </p>

            </div>


            <div class="topbar-actions">

                <button
                    class="btn btn-secondary topology-reset-btn"
                    type="button"
                    id="topologyResetViewBtn"
                >
                    ↻ Reset View
                </button>

                <button
                    class="btn btn-primary"
                    type="button"
                    id="topologyFullscreenBtn"
                >
                    ⛶ Fullscreen
                </button>

            </div>

        </div>

    </header>


    {{-- =========================================================
         MAIN PAGE CONTENT
         ========================================================= --}}

    <div class="content network-topology-page">


        {{-- =====================================================
             CONTROL / FILTER CARD
             ====================================================== --}}

        <section class="topology-control-card">

            <div class="topology-toolbar">

                {{-- Search --}}

                <div class="topology-search">

                    <span class="topology-search-icon">
                        ⌕
                    </span>

                    <input
                        type="search"
                        id="topologySearch"
                        placeholder="Search assets, IPs, VLANs..."
                        autocomplete="off"
                    >

                </div>


                {{-- Filters --}}

                <div class="topology-filter-group">

                    <select
                        id="topologyTypeFilter"
                        aria-label="Filter by type"
                    >
                        <option value="">All Types</option>
                        <option value="router">Router</option>
                        <option value="switch">Switch</option>
                        <option value="server">Server</option>
                        <option value="olt">OLT</option>
                        <option value="equipment">Equipment</option>
                        <option value="vm">VM</option>
                        <option value="vpn">VPN</option>
                    </select>


                    <select
    id="topologyLocationFilter"
    aria-label="Filter by location"
>
    <option value="">All Locations</option>

    @foreach($locations as $location)
        <option value="{{ $location->id }}">
            {{ $location->name }}
        </option>
    @endforeach
</select>


                    <select
                        id="topologyStatusFilter"
                        aria-label="Filter by status"
                    >
                        <option value="">All Status</option>
                        <option value="Active">Active</option>
                        <option value="Inactive">Inactive</option>
                        <option value="Maintenance">Maintenance</option>
                    </select>


                    <select
                        id="topologyLayoutSelect"
                        aria-label="Topology layout"
                    >
                        <option value="auto">Auto Layout</option>
                        <option value="hierarchical">Hierarchical</option>
                        <option value="horizontal">Horizontal</option>
                        <option value="vertical">Vertical</option>
                    </select>

                </div>

            </div>


            {{-- =================================================
                 STATISTICS
                 ================================================== --}}

            <div class="topology-stat-grid">

                <div class="topology-stat-card">
                    <span class="topology-stat-label">
                        NODES
                    </span>

                    <strong
                        class="topology-stat-value"
                        id="topologyStatNodes"
                    >
                        0
                    </strong>
                </div>


                <div class="topology-stat-card">
                    <span class="topology-stat-label">
                        LINKS
                    </span>

                    <strong
                        class="topology-stat-value"
                        id="topologyStatLinks"
                    >
                        0
                    </strong>
                </div>


                <div class="topology-stat-card">
                    <span class="topology-stat-label">
                        ACTIVE
                    </span>

                    <strong
                        class="topology-stat-value"
                        id="topologyStatActive"
                    >
                        0
                    </strong>
                </div>


                <div class="topology-stat-card">
                    <span class="topology-stat-label">
                        LOCATIONS
                    </span>

                    <strong
                        class="topology-stat-value"
                        id="topologyStatLocations"
                    >
                        0
                    </strong>
                </div>

            </div>

        </section>


        {{-- =====================================================
             TOPOLOGY CARD
             ====================================================== --}}

        <section
            class="topology-map-card"
            id="topologyMapCard"
        >


            {{-- Map Header --}}

            <div class="topology-map-header">

                <div>

                    <h2>
                        Topology
                    </h2>

                    <p>
                        Network infrastructure relationship map.
                    </p>

                </div>


                <div class="topology-map-header-actions">

                    <button
                        type="button"
                        class="topology-header-btn"
                        id="topologyFitBtn"
                    >
                        Fit
                    </button>

                </div>

            </div>


            {{-- =================================================
                 MAP / CANVAS
                 ================================================== --}}

            <div
                class="topology-canvas"
                id="topologyCanvas"
            >


                {{-- Grid --}}

                <div class="topology-grid"></div>


                {{-- Connection Layer --}}

                <svg
                    class="topology-links"
                    id="topologyLinks"
                    aria-hidden="true"
                >

                    <defs>

                        <marker
                            id="topologyArrow"
                            markerWidth="8"
                            markerHeight="8"
                            refX="6"
                            refY="3"
                            orient="auto"
                        >
                            <path d="M0,0 L0,6 L6,3 z"></path>
                        </marker>

                    </defs>

                </svg>


                {{-- Nodes --}}

                <div
                    class="topology-nodes"
                    id="topologyNodes"
                >

                    <div class="topology-empty-state">

                        <div class="topology-empty-icon">
                            N
                        </div>

                        <strong>
                            No topology data
                        </strong>

                        <span>
                            Network nodes and relationships will appear here.
                        </span>

                    </div>

                </div>


                {{-- Zoom Controls --}}

                <div class="topology-zoom-controls">

                    <button
                        type="button"
                        id="topologyZoomIn"
                        aria-label="Zoom in"
                    >
                        +
                    </button>

                    <button
                        type="button"
                        id="topologyZoomOut"
                        aria-label="Zoom out"
                    >
                        −
                    </button>

                    <button
                        type="button"
                        id="topologyFitCanvas"
                        aria-label="Fit topology"
                    >
                        Fit
                    </button>

                </div>


                {{-- Legend --}}

                <div class="topology-legend">

                    <div class="topology-legend-title">
                        NODE TYPES
                    </div>

                    <div class="topology-legend-item">
                        <span class="legend-dot legend-router"></span>
                        Router
                    </div>

                    <div class="topology-legend-item">
                        <span class="legend-dot legend-switch"></span>
                        Switch
                    </div>

                    <div class="topology-legend-item">
                        <span class="legend-dot legend-server"></span>
                        Server
                    </div>

                    <div class="topology-legend-item">
                        <span class="legend-dot legend-olt"></span>
                        OLT
                    </div>

                    <div class="topology-legend-item">
                        <span class="legend-dot legend-virtual"></span>
                        Virtual
                    </div>

                </div>

            </div>


            {{-- Footer --}}

            <div class="topology-map-footer">

                <span id="topologyResultCount">
                    0 nodes shown
                </span>

                <span class="topology-footer-separator">
                    ·
                </span>

                <span>
                    Drag to pan · Scroll to zoom
                </span>

            </div>

        </section>

    </div>


    {{-- =========================================================
         TOPOLOGY DATA
         ========================================================= --}}

    <script>
        window.topologyData = {
            assets: @json($assets),
            relationships: @json($relationships),
        };

        console.log(
            "TOPOLOGY DATA:",
            window.topologyData
        );
    </script>

@endsection


@push('scripts')
    @vite('resources/js/network-topology.js')
@endpush
