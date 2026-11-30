<!doctype html>
<html lang="en">
<head>

    @php
    $appSettings = \App\Models\AppSetting::query()
        ->whereIn('key', [
            'systemName',
            'organizationName',
            'systemDescription',
        ])
        ->pluck('value', 'key');

    $systemName = $appSettings->get('systemName', 'NETASSET');
    $organizationName = $appSettings->get('organizationName', 'ISP Network');
    $systemDescription = $appSettings->get(
        'systemDescription',
        'ISP Asset Management System'
    );
@endphp

    <meta charset="UTF-8">
    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >
<meta name="csrf-token" content="{{ csrf_token() }}">
    <title>
    @yield('title', $systemName)
</title>

<meta name="description" content="{{ $systemDescription }}">
{{-- =========================================================
     GLOBAL + ROUTE-SPECIFIC ASSETS
     app.css / app.js are loaded on every authenticated page.
     Page assets are loaded only on the route that needs them.
========================================================= --}}

@php
    $pageStyles = [];
    $pageScripts = [];

    /*
|--------------------------------------------------------------------------
| Switches
|--------------------------------------------------------------------------
*/
if (request()->routeIs('switches.*')) {
    $pageStyles[] = 'resources/css/switches.css';
}

/*
|--------------------------------------------------------------------------
| Reports
|--------------------------------------------------------------------------
*/
if (request()->routeIs('reports.*')) {
    $pageStyles[] = 'resources/css/reports.css';
}

    /*
    |--------------------------------------------------------------------------
    | Physical Assets
    |--------------------------------------------------------------------------
    */
  if (request()->routeIs('routers.*')) {
    $pageStyles[] = 'resources/css/routers.css';
    $pageScripts[] = 'resources/js/routers.js';

} elseif (request()->routeIs('servers.*')) {
    $pageStyles[] = 'resources/css/servers.css';
    $pageScripts[] = 'resources/js/servers.js';

} elseif (request()->routeIs('vms.*')) {
    $pageStyles[] = 'resources/css/vms.css';
    $pageScripts[] = 'resources/js/vms.js';

} elseif (request()->routeIs('storage.*')) {
    $pageStyles[] = 'resources/css/storage.css';
}

/*
    |--------------------------------------------------------------------------
    | Master Data JavaScript
    | Their CSS is supplied by each page through @push('styles').
    |--------------------------------------------------------------------------
    */
    if (request()->routeIs('users.*')) {
        $pageScripts[] = 'resources/js/users.js';
    } elseif (request()->routeIs('departments.*')) {
        $pageScripts[] = 'resources/js/departments.js';
    }


    $viteEntries = array_merge(
        [
            'resources/css/app.css',
            'resources/js/app.js',
        ],
        $pageStyles,
        $pageScripts
    );
@endphp

@vite($viteEntries)

{{-- Page-specific CSS pushed by individual Blade views --}}
@stack('styles')

{{-- Apply saved appearance settings before the page is painted --}}
<script>
    (() => {
        const STORAGE_KEY = 'netasset_settings_master_data';

        try {
            const stored = JSON.parse(
                localStorage.getItem(STORAGE_KEY) || '{}'
            );

            const settings = stored.settings || {};
            const root = document.documentElement;

            root.dataset.theme =
                settings.theme === 'dark' ? 'dark' : 'light';

            root.dataset.sidebar =
                settings.expandedSidebar === false
                    ? 'compact'
                    : 'expanded';

            root.dataset.tables =
                settings.compactTables === true
                    ? 'compact'
                    : 'comfortable';
        } catch (error) {
            const root = document.documentElement;

            root.dataset.theme = 'light';
            root.dataset.sidebar = 'expanded';
            root.dataset.tables = 'comfortable';
        }
    })();
</script>
</head>


<body class="@yield('body_class')">

  <div class="shell @yield('shell_class')">

       {{-- =====================================================
     SIDEBAR
====================================================== --}}
<aside class="sidebar">

    {{-- Brand --}}
    <div class="sidebar-brand">

        <div class="brand-mark">
            N
        </div>

        <div class="brand-text">

    <span class="brand-name">
        {{ $systemName }}
    </span>

    <span class="brand-sub">
        {{ $organizationName }}
    </span>

</div>

    </div>


    {{-- =================================================
         SIDEBAR NAVIGATION
    ================================================== --}}
    <nav class="sidebar-nav">


        {{-- Dashboard --}}
        <a
            href="{{ route('dashboard') }}"
            class="nav-top
                @if(request()->routeIs('dashboard', 'dashboard.index'))
                    active
                @endif
            "
        >
            Dashboard
        </a>


        {{-- =================================================
             PHYSICAL ASSETS
        ================================================== --}}
        <details
            class="nav-group"
            @if(request()->routeIs(
                 'racks.*',
                'routers.*',
                'switches.*',
                'servers.*',
                'olts.*',
                'equipments.*'
    
            ))
                open
            @endif
        >

            <summary>
                Physical Assets
            </summary>

            <div class="nav-children">

                {{-- Racks --}}
<a
    href="{{ route('racks.index') }}"
    class="nav-sub
        @if(request()->routeIs('racks.*'))
            active
        @endif
    "
>
    Racks
</a>

                {{-- Router --}}
                <a
                    href="{{ route('routers.index') }}"
                    class="nav-sub
                        @if(request()->routeIs('routers.*'))
                            active
                        @endif
                    "
                >
                    Router
                </a>

                {{-- Switch --}}
                <a
                    href="{{ route('switches.index') }}"
                    class="nav-sub
                        @if(request()->routeIs('switches.*'))
                            active
                        @endif
                    "
                >
                    Switch
                </a>

                {{-- Server --}}
                <a
                    href="{{ route('servers.index') }}"
                    class="nav-sub
                        @if(request()->routeIs('servers.*'))
                            active
                        @endif
                    "
                >
                    Server
                </a>

                {{-- OLT --}}
                <a
                    href="{{ route('olts.index') }}"
                    class="nav-sub
                        @if(request()->routeIs('olts.*'))
                            active
                        @endif
                    "
                >
                    OLT
                </a>

                {{-- Equipment --}}
                <a
                    href="{{ route('equipments.index') }}"
                    class="nav-sub
                        @if(request()->routeIs('equipments.*'))
                            active
                        @endif
                    "
                >
                    Equipment
                </a>

            </div>

        </details>


        {{-- =================================================
             NETWORK RESOURCES
        ================================================== --}}
        <details
            class="nav-group"
            @if(request()->routeIs(
                'ip-addresses.*',
                'ip-pools.*',
                'vlans.*',
                'asns.*',
                'interfaces.*'
            ))
                open
            @endif
        >

            <summary>
                Network Resources
            </summary>

            <div class="nav-children">

                {{-- IP Address --}}
                <a
                    href="{{ route('ip-addresses.index') }}"
                    class="nav-sub
                        @if(request()->routeIs('ip-addresses.*'))
                            active
                        @endif
                    "
                >
                    IP Address
                </a>

                {{-- IP Prefix / Pool --}}
                <a
                    href="{{ route('ip-pools.index') }}"
                    class="nav-sub
                        @if(request()->routeIs('ip-pools.*'))
                            active
                        @endif
                    "
                >
                    IP Prefix / Pool
                </a>

                {{-- VLAN --}}
                <a
                    href="{{ route('vlans.index') }}"
                    class="nav-sub
                        @if(request()->routeIs('vlans.*'))
                            active
                        @endif
                    "
                >
                    VLAN
                </a>

                {{-- ASN --}}
                <a
                    href="{{ route('asns.index') }}"
                    class="nav-sub
                        @if(request()->routeIs('asns.*'))
                            active
                        @endif
                    "
                >
                    ASN
                </a>

                {{-- Interface --}}
                <a
                    href="{{ route('interfaces.index') }}"
                    class="nav-sub
                        @if(request()->routeIs('interfaces.*'))
                            active
                        @endif
                    "
                >
                    Interface
                </a>

            </div>

        </details>


        {{-- =================================================
             VIRTUAL RESOURCES
        ================================================== --}}
        <details
            class="nav-group"
            @if(request()->routeIs(
                'vms.*',
                'vpns.*',
                'licenses.*',
                'certificates.*',
                'storage.*'
            ))
                open
            @endif
        >

            <summary>
                Virtual Resources
            </summary>

            <div class="nav-children">

                {{-- VM --}}
                <a
                    href="{{ route('vms.index') }}"
                    class="nav-sub
                        @if(request()->routeIs('vms.*'))
                            active
                        @endif
                    "
                >
                    VM
                </a>

                {{-- VPN --}}
                <a
                    href="{{ route('vpns.index') }}"
                    class="nav-sub
                        @if(request()->routeIs('vpns.*'))
                            active
                        @endif
                    "
                >
                    VPN
                </a>

                {{-- License --}}
                <a
                    href="{{ route('licenses.index') }}"
                    class="nav-sub
                        @if(request()->routeIs('licenses.*'))
                            active
                        @endif
                    "
                >
                    License
                </a>

                {{-- Certificate --}}
                <a
                    href="{{ route('certificates.index') }}"
                    class="nav-sub
                        @if(request()->routeIs('certificates.*'))
                            active
                        @endif
                    "
                >
                    Certificate
                </a>

                {{-- Storage --}}
<a
    href="{{ route('storage.index') }}"
    class="nav-sub
        @if(request()->routeIs('storage.*'))
            active
        @endif
    "
>
    Storage
</a>

            </div>

        </details>


        {{-- =================================================
             NETWORK TOPOLOGY
        ================================================== --}}
        <a
            href="{{ route('network-topology.index') }}"
            class="nav-top
                @if(request()->routeIs('network-topology.*'))
                    active
                @endif
            "
        >
            Network Topology
        </a>


        {{-- =================================================
             LOCATIONS
        ================================================== --}}
        <details
            class="nav-group"
            @if(request()->routeIs('locations.*'))
                open
            @endif
        >

            <summary>
                Locations
            </summary>

            <div class="nav-children">

                <a
                    href="{{ route('locations.index') }}"
                    class="nav-sub
                        @if(request()->routeIs('locations.*'))
                            active
                        @endif
                    "
                >
                    All Locations
                </a>

            </div>

        </details>


        {{-- =================================================
             CUSTOMERS / USERS
        ================================================== --}}
        <details
            class="nav-group"
            @if(request()->routeIs(
                'customers.*',
                'users.*',
                'departments.*'
            ))
                open
            @endif
        >

            <summary>
                Business Management
            </summary>

            <div class="nav-children">

                {{-- Customers --}}
                <a
                    href="{{ route('customers.index') }}"
                    class="nav-sub
                        @if(request()->routeIs('customers.*'))
                            active
                        @endif
                    "
                >
                    Customers
                </a>

                {{-- Users --}}
                <a
                    href="{{ route('users.index') }}"
                    class="nav-sub
                        @if(request()->routeIs('users.*'))
                            active
                        @endif
                    "
                >
                    Users
                </a>

                {{-- Departments --}}
                <a
                    href="{{ route('departments.index') }}"
                    class="nav-sub
                        @if(request()->routeIs('departments.*'))
                            active
                        @endif
                    "
                >
                    Departments
                </a>

            </div>

        </details>


        {{-- =================================================
             PROVIDERS
        ================================================== --}}
        <details
            class="nav-group"
            @if(request()->routeIs('providers.*'))
                open
            @endif
        >

            <summary>
                Providers
            </summary>

            <div class="nav-children">

                <a
                    href="{{ route('providers.index') }}"
                    class="nav-sub
                        @if(request()->routeIs('providers.*'))
                            active
                        @endif
                    "
                >
                    All Providers
                </a>

            </div>

        </details>


        {{-- =================================================
             LIFECYCLE / STATUS
        ================================================== --}}
        <a
            href="{{ route('lifecycle.index') }}"
            class="nav-top
                @if(request()->routeIs('lifecycle.*'))
                    active
                @endif
            "
        >
            Lifecycle 
        </a>


        {{-- =================================================
             REPORTS
        ================================================== --}}
        <a
            href="{{ route('reports.index') }}"
            class="nav-top
                @if(request()->routeIs('reports.*'))
                    active
                @endif
            "
        >
            Reports
        </a>


        {{-- =================================================
             SETTINGS / MASTER DATA
        ================================================== --}}
        <a
            href="{{ route('settings.index') }}"
            class="nav-top
                @if(request()->routeIs('settings.*'))
                    active
                @endif
            "
        >
            Settings 
        </a>


    </nav>

    {{-- =================================================
     AUTHENTICATED USER
================================================== --}}
@auth

    <details class="sidebar-user-menu">

        <summary class="sidebar-user-trigger">

            <div class="sidebar-user-avatar">
                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
            </div>

            <div class="sidebar-user-info">

                <span class="sidebar-user-name">
                    {{ auth()->user()->name }}
                </span>

                <span class="sidebar-user-role">
                    {{ auth()->user()->role }}
                </span>

            </div>

            <span class="sidebar-user-chevron">
                ▾
            </span>

        </summary>


        <div class="sidebar-user-dropdown">

            <div class="sidebar-user-header">

                <div class="sidebar-user-header-name">
                    {{ auth()->user()->name }}
                </div>

                <div class="sidebar-user-header-email">
                    {{ auth()->user()->email }}
                </div>

            </div>


            <div class="sidebar-user-divider"></div>


            <form
                method="POST"
                action="{{ route('logout') }}"
            >

                @csrf

                <button
                    type="submit"
                    class="sidebar-logout-button"
                >

                    <span class="sidebar-logout-icon">
                        ↪
                    </span>

                    <span>
                        Logout
                    </span>

                </button>

            </form>

        </div>

    </details>

@endauth

</aside>


        {{-- =====================================================
             MAIN APPLICATION AREA
        ====================================================== --}}
        <div class="main">

            {{-- =================================================
                 TOPBAR
            ================================================== --}}
          <header class="topbar">

    <div class="topbar-copy">

    @if (!request()->routeIs('dashboard', 'dashboard.index'))
        @hasSection('breadcrumb')
            <div class="breadcrumb">
                @yield('breadcrumb')
            </div>
        @endif
    @endif

    @hasSection('topbar_title')
        <h1 class="page-title">
            @yield('topbar_title')
        </h1>
    @endif

    @hasSection('topbar_subtitle')
        <div class="topbar-subtitle">
            @yield('topbar_subtitle')
        </div>
    @endif

</div>

<div class="topbar-actions">

    @hasSection('topbar_actions')
        @yield('topbar_actions')
    @endif


</div>

</header>


            {{-- =================================================
                 PAGE CONTENT
            ================================================== --}}
            @yield('content')

        </div>

    </div>


    {{-- Page-specific JavaScript --}}
    @stack('scripts')

</body>
</html>
