<aside class="sidebar">

    {{-- Brand --}}
    <div class="sidebar-brand">
        <div class="brand-mark">N</div>

        <div class="brand-text">
            <span class="brand-name">NETASSET</span>
            <span class="brand-sub">ISP Asset Management</span>
        </div>
    </div>


    <nav class="sidebar-nav">

        {{-- Dashboard --}}
        <a
            href="{{ route('dashboard') }}"
            class="nav-top {{ request()->routeIs('dashboard') ? 'active' : '' }}"
        >
            Dashboard
        </a>


        {{-- Physical Assets --}}
        <details
            class="nav-group"
            {{ request()->routeIs(
                'routers.*',
                'switches.*',
                'servers.*',
                'olts.*',
                'equipments.*'
            ) ? 'open' : '' }}
        >
            <summary>Physical Assets</summary>

            <div class="nav-children">

                <a
                    href="{{ route('routers.index') }}"
                    class="nav-sub {{ request()->routeIs('routers.*') ? 'active' : '' }}"
                >
                    Router
                </a>

                <a
                    href="{{ route('switches.index') }}"
                    class="nav-sub {{ request()->routeIs('switches.*') ? 'active' : '' }}"
                >
                    Switch
                </a>

                <a
                    href="{{ route('servers.index') }}"
                    class="nav-sub {{ request()->routeIs('servers.*') ? 'active' : '' }}"
                >
                    Server
                </a>

                <a
                    href="{{ route('olts.index') }}"
                    class="nav-sub {{ request()->routeIs('olts.*') ? 'active' : '' }}"
                >
                    OLT
                </a>

                <a
                    href="{{ route('equipments.index') }}"
                    class="nav-sub {{ request()->routeIs('equipments.*') ? 'active' : '' }}"
                >
                    Equipment
                </a>

            </div>
        </details>


        {{-- Network Resources --}}
        <details
            class="nav-group"
            {{ request()->routeIs(
                'ip-addresses.*',
                'ip-pools.*',
                'vlans.*',
                'asns.*',
                'interfaces.*'
            ) ? 'open' : '' }}
        >
            <summary>Network Resources</summary>

            <div class="nav-children">

                <a
                    href="{{ route('ip-addresses.index') }}"
                    class="nav-sub {{ request()->routeIs('ip-addresses.*') ? 'active' : '' }}"
                >
                    IP Address
                </a>

                <a
                    href="{{ route('ip-pools.index') }}"
                    class="nav-sub {{ request()->routeIs('ip-pools.*') ? 'active' : '' }}"
                >
                    IP Prefix / Pool
                </a>

                <a
                    href="{{ route('vlans.index') }}"
                    class="nav-sub {{ request()->routeIs('vlans.*') ? 'active' : '' }}"
                >
                    VLAN
                </a>

                <a
                    href="{{ route('asns.index') }}"
                    class="nav-sub {{ request()->routeIs('asns.*') ? 'active' : '' }}"
                >
                    ASN
                </a>

                <a
                    href="{{ route('interfaces.index') }}"
                    class="nav-sub {{ request()->routeIs('interfaces.*') ? 'active' : '' }}"
                >
                    Interface
                </a>

            </div>
        </details>


        {{-- Virtual Resources --}}
        <details
            class="nav-group"
            {{ request()->routeIs(
                'vms.*',
                'vpns.*',
                'licenses.*',
                'certificates.*'
            ) ? 'open' : '' }}
        >
            <summary>Virtual Resources</summary>

            <div class="nav-children">

                <a
                    href="{{ route('vms.index') }}"
                    class="nav-sub {{ request()->routeIs('vms.*') ? 'active' : '' }}"
                >
                    VM
                </a>

                <a
                    href="{{ route('vpns.index') }}"
                    class="nav-sub {{ request()->routeIs('vpns.*') ? 'active' : '' }}"
                >
                    VPN
                </a>

                <a
                    href="{{ route('licenses.index') }}"
                    class="nav-sub {{ request()->routeIs('licenses.*') ? 'active' : '' }}"
                >
                    License
                </a>

                <a
                    href="{{ route('certificates.index') }}"
                    class="nav-sub {{ request()->routeIs('certificates.*') ? 'active' : '' }}"
                >
                    Certificate
                </a>

            </div>
        </details>


        {{-- Network Topology --}}
        <a
            href="{{ route('network-topology.index') }}"
            class="nav-top {{ request()->routeIs('network-topology.*') ? 'active' : '' }}"
        >
            Network Topology
        </a>


        {{-- Locations --}}
        <details
            class="nav-group"
            {{ request()->routeIs('locations.*') ? 'open' : '' }}
        >
            <summary>Locations</summary>

            <div class="nav-children">

                <a
                    href="{{ route('locations.index') }}"
                    class="nav-sub {{ request()->routeIs('locations.*') ? 'active' : '' }}"
                >
                    All Locations
                </a>

            </div>
        </details>


        {{-- Customers / Users --}}
        <details
            class="nav-group"
            {{ request()->routeIs(
                'customers.*',
                'users.*',
                'departments.*'
            ) ? 'open' : '' }}
        >
            <summary>Customers / Users</summary>

            <div class="nav-children">

                <a
                    href="{{ route('customers.index') }}"
                    class="nav-sub {{ request()->routeIs('customers.*') ? 'active' : '' }}"
                >
                    Customers
                </a>

                <a
                    href="{{ route('users.index') }}"
                    class="nav-sub {{ request()->routeIs('users.*') ? 'active' : '' }}"
                >
                    Users
                </a>

                <a
                    href="{{ route('departments.index') }}"
                    class="nav-sub {{ request()->routeIs('departments.*') ? 'active' : '' }}"
                >
                    Departments
                </a>

            </div>
        </details>


        {{-- Providers --}}
        <details
            class="nav-group"
            {{ request()->routeIs('providers.*') ? 'open' : '' }}
        >
            <summary>Providers</summary>

            <div class="nav-children">

                <a
                    href="{{ route('providers.index') }}"
                    class="nav-sub {{ request()->routeIs('providers.*') ? 'active' : '' }}"
                >
                    All Providers
                </a>

            </div>
        </details>


        {{-- Lifecycle --}}
        <a
            href="{{ route('lifecycle.index') }}"
            class="nav-top {{ request()->routeIs('lifecycle.*') ? 'active' : '' }}"
        >
            Lifecycle / Status
        </a>


        {{-- Reports --}}
        <a
            href="{{ route('reports.index') }}"
            class="nav-top {{ request()->routeIs('reports.*') ? 'active' : '' }}"
        >
            Reports
        </a>


        {{-- Settings --}}
        <a
            href="{{ route('settings.index') }}"
            class="nav-top {{ request()->routeIs('settings.*') ? 'active' : '' }}"
        >
            Settings / Master Data
        </a>

    </nav>

</aside>
