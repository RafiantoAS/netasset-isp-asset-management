<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        $guard = 'web';

        // Clear Spatie's cached permissions before changing role assignments.
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        /*
        |--------------------------------------------------------------------------
        | PERMISSION DEFINITIONS
        |--------------------------------------------------------------------------
        */

        $modules = [
            'dashboard' => ['view'],
            'lifecycle' => ['view', 'create', 'edit', 'delete'],

            // Master Data
            'customers' => ['view', 'create', 'edit', 'delete'],
            'locations' => ['view', 'create', 'edit', 'delete'],
            'providers' => ['view', 'create', 'edit', 'delete'],
            'departments' => ['view', 'create', 'edit', 'delete'],

            // Physical Assets
            'racks' => ['view', 'create', 'edit', 'delete'],
            'routers' => ['view', 'create', 'edit', 'delete'],
            'switches' => ['view', 'create', 'edit', 'delete'],
            'servers' => ['view', 'create', 'edit', 'delete'],
            'olts' => ['view', 'create', 'edit', 'delete'],
            'equipments' => ['view', 'create', 'edit', 'delete'],

            // Network Resources
            'ip-pools' => ['view', 'create', 'edit', 'delete'],
            'ip-addresses' => ['view', 'create', 'edit', 'delete'],
            'vlans' => ['view', 'create', 'edit', 'delete'],
            'asns' => ['view', 'create', 'edit', 'delete'],
            'interfaces' => ['view', 'create', 'edit', 'delete'],
            'network-topology' => ['view'],

            // Virtual Resources
            'vms' => ['view', 'create', 'edit', 'delete'],
            'vpns' => ['view', 'create', 'edit', 'delete'],
            'certificates' => ['view', 'create', 'edit', 'delete'],
            'licenses' => ['view', 'create', 'edit', 'delete'],
            'storage' => ['view', 'create', 'edit', 'delete'],

            // Administration
            'users' => ['view', 'create', 'edit', 'delete'],
            'roles' => ['view', 'create', 'edit', 'delete'],
            // Settings page access plus section-level permissions
            'settings' => ['view', 'edit'],
            'settings.general' => ['view', 'edit'],
            'settings.appearance' => ['view', 'edit'],
            'settings.notifications' => ['view', 'edit'],
            'settings.master-data' => ['view', 'edit'],
            'settings.asset-configuration' => ['view', 'edit'],
            'settings.network-configuration' => ['view', 'edit'],
            'settings.location-configuration' => ['view', 'edit'],
            'settings.integrations' => ['view', 'edit'],
            'settings.audit-retention' => ['view', 'edit'],
            'settings.system-information' => ['view'],
            'settings.system-health' => ['view'],
            'audit-logs' => ['view'],
        ];

        $allPermissions = [];

        foreach ($modules as $module => $actions) {
            foreach ($actions as $action) {
                $permissionName = "{$module}.{$action}";

                Permission::firstOrCreate([
                    'name' => $permissionName,
                    'guard_name' => $guard,
                ]);

                $allPermissions[] = $permissionName;
            }
        }

        /*
        |--------------------------------------------------------------------------
        | ROLE DEFINITIONS
        |--------------------------------------------------------------------------
        |
        | Full       = View + Create + Edit + Delete
        | View + Edit = View + Edit
        | View       = View only
        | No access  = No permission assigned
        |
        */

        $roles = [
            /*
             * Administrator:
             * Full access to every permission defined above.
             */
            'Administrator' => $allPermissions,

            /*
             * Asset Manager:
             * - Dashboard: View
             * - Master Data: Full
             * - Physical Assets: Full
             * - Network Resources: Full (Topology is View)
             * - Virtual Resources: Full
             * - Users, Roles: No access; Settings: role-based access
             * - Audit Logs: View
             */
            'Asset Manager' => [
                'dashboard.view',

                // Master Data: Full CRUD
                'customers.view',
                'customers.create',
                'customers.edit',
                'customers.delete',

                'locations.view',
                'locations.create',
                'locations.edit',
                'locations.delete',

                'providers.view',
                'providers.create',
                'providers.edit',
                'providers.delete',

                'departments.view',
                'departments.create',
                'departments.edit',
                'departments.delete',

                // Physical Assets: Full CRUD
                'racks.view',
                'racks.create',
                'racks.edit',
                'racks.delete',

                'routers.view',
                'routers.create',
                'routers.edit',
                'routers.delete',

                'switches.view',
                'switches.create',
                'switches.edit',
                'switches.delete',

                'servers.view',
                'servers.create',
                'servers.edit',
                'servers.delete',

                'olts.view',
                'olts.create',
                'olts.edit',
                'olts.delete',

                'equipments.view',
                'equipments.create',
                'equipments.edit',
                'equipments.delete',

                // Network Resources: Full CRUD (Topology is View Only)
                'ip-pools.view',
                'ip-pools.create',
                'ip-pools.edit',
                'ip-pools.delete',

                'ip-addresses.view',
                'ip-addresses.create',
                'ip-addresses.edit',
                'ip-addresses.delete',

                'vlans.view',
                'vlans.create',
                'vlans.edit',
                'vlans.delete',

                'asns.view',
                'asns.create',
                'asns.edit',
                'asns.delete',

                'interfaces.view',
                'interfaces.create',
                'interfaces.edit',
                'interfaces.delete',

                'network-topology.view',

                // Virtual Resources: Full CRUD
                'vms.view',
                'vms.create',
                'vms.edit',
                'vms.delete',

                'vpns.view',
                'vpns.create',
                'vpns.edit',
                'vpns.delete',

                'certificates.view',
                'certificates.create',
                'certificates.edit',
                'certificates.delete',

                'licenses.view',
                'licenses.create',
                'licenses.edit',
                'licenses.delete',

                'storage.view',
                'storage.create',
                'storage.edit',
                'storage.delete',

                // Audit Logs: View Only
                'audit-logs.view',
            ],

            /*
             * Network Engineer:
             * - Dashboard: View
             * - Master Data: Full
             * - Physical Assets: Full
             * - Network Resources: Full (Topology is View)
             * - Virtual Resources: Full
             * - Users, Roles: No access; Settings: role-based access
             * - Audit Logs: View
             */
            'Network Engineer' => [
                'dashboard.view',

                // Master Data: Full CRUD
                'customers.view',
                'customers.create',
                'customers.edit',
                'customers.delete',

                'locations.view',
                'locations.create',
                'locations.edit',
                'locations.delete',

                'providers.view',
                'providers.create',
                'providers.edit',
                'providers.delete',

                'departments.view',
                'departments.create',
                'departments.edit',
                'departments.delete',

                // Physical Assets: Full CRUD
                'racks.view',
                'racks.create',
                'racks.edit',
                'racks.delete',

                'routers.view',
                'routers.create',
                'routers.edit',
                'routers.delete',

                'switches.view',
                'switches.create',
                'switches.edit',
                'switches.delete',

                'servers.view',
                'servers.create',
                'servers.edit',
                'servers.delete',

                'olts.view',
                'olts.create',
                'olts.edit',
                'olts.delete',

                'equipments.view',
                'equipments.create',
                'equipments.edit',
                'equipments.delete',

                // Network Resources: Full CRUD
                'ip-pools.view',
                'ip-pools.create',
                'ip-pools.edit',
                'ip-pools.delete',

                'ip-addresses.view',
                'ip-addresses.create',
                'ip-addresses.edit',
                'ip-addresses.delete',

                'vlans.view',
                'vlans.create',
                'vlans.edit',
                'vlans.delete',

                'asns.view',
                'asns.create',
                'asns.edit',
                'asns.delete',

                'interfaces.view',
                'interfaces.create',
                'interfaces.edit',
                'interfaces.delete',

                'network-topology.view',

                // Virtual Resources: Full CRUD
                'vms.view',
                'vms.create',
                'vms.edit',
                'vms.delete',

                'vpns.view',
                'vpns.create',
                'vpns.edit',
                'vpns.delete',

                'certificates.view',
                'certificates.create',
                'certificates.edit',
                'certificates.delete',

                'licenses.view',
                'licenses.create',
                'licenses.edit',
                'licenses.delete',

                'storage.view',
                'storage.create',
                'storage.edit',
                'storage.delete',

                // Audit Logs: View Only
                'audit-logs.view',
            ],

            /*
             * Technician:
             * - Dashboard: View
             * - Master Data: View
             * - Physical Assets: View + Edit
             * - Network Resources: View + Edit for IP Addresses only
             * - Virtual Resources: View
             * - Users, Roles, Audit Logs: No access; Settings: role-based access
             */
            'Technician' => [
                'dashboard.view',

                // Master Data: View Only
                'customers.view',
                'locations.view',
                'providers.view',
                'departments.view',

                // Physical Assets: View + Edit
                'racks.view',
                'racks.edit',

                'routers.view',
                'routers.edit',

                'switches.view',
                'switches.edit',

                'servers.view',
                'servers.edit',

                'olts.view',
                'olts.edit',

                'equipments.view',
                'equipments.edit',

                // Network Resources: View + Edit for IP Addresses only (No Add/Delete)
                'ip-pools.view',
                'ip-addresses.view',
                'ip-addresses.edit',
                'vlans.view',
                'asns.view',
                'interfaces.view',
                'network-topology.view',

                // Virtual Resources: View Only
                'vms.view',
                'vpns.view',
                'certificates.view',
                'licenses.view',
                'storage.view',
            ],

            /*
             * Viewer:
             * - Dashboard: View
             * - All operational modules: View
             * - Users, Roles, Audit Logs: No access; Settings: role-based access
             */
            'Viewer' => [
                'dashboard.view',

                // Master Data: View Only
                'customers.view',
                'locations.view',
                'providers.view',
                'departments.view',

                // Physical Assets: View Only
                'racks.view',
                'routers.view',
                'switches.view',
                'servers.view',
                'olts.view',
                'equipments.view',

                // Network Resources: View Only
                'ip-pools.view',
                'ip-addresses.view',
                'vlans.view',
                'asns.view',
                'interfaces.view',
                'network-topology.view',

                // Virtual Resources: View Only
                'vms.view',
                'vpns.view',
                'certificates.view',
                'licenses.view',
                'storage.view',
            ],
        ];

        /*
        |--------------------------------------------------------------------------
        | CREATE ROLES AND SYNCHRONIZE PERMISSIONS
        |--------------------------------------------------------------------------
        */

        // Settings access is deliberately separate from operational permissions.
        // Every role can open the Settings shell; section permissions control
        // which panels and actions are available inside that page.
        $settingsPermissionsByRole = [
            'Administrator' => [], // Administrator already receives all permissions.

            'Asset Manager' => [
                'settings.view',
                'settings.general.view',
                'settings.appearance.view', 'settings.appearance.edit',
                'settings.notifications.view', 'settings.notifications.edit',
                'settings.master-data.view', 'settings.master-data.edit',
                'settings.asset-configuration.view', 'settings.asset-configuration.edit',
                'settings.network-configuration.view',
                'settings.location-configuration.view', 'settings.location-configuration.edit',
                'settings.integrations.view',
                'settings.system-information.view',
                'settings.system-health.view',
            ],

            'Network Engineer' => [
                'settings.view',
                'settings.general.view',
                'settings.appearance.view', 'settings.appearance.edit',
                'settings.notifications.view', 'settings.notifications.edit',
                'settings.master-data.view',
                'settings.asset-configuration.view',
                'settings.network-configuration.view', 'settings.network-configuration.edit',
                'settings.location-configuration.view',
                'settings.integrations.view',
                'settings.system-information.view',
                'settings.system-health.view',
            ],

            'Technician' => [
                'settings.view',
                'settings.general.view',
                'settings.appearance.view', 'settings.appearance.edit',
                'settings.notifications.view', 'settings.notifications.edit',
                'settings.master-data.view',
                'settings.asset-configuration.view',
                'settings.network-configuration.view',
                'settings.location-configuration.view',
                'settings.system-information.view',
                'settings.system-health.view',
            ],

            'Viewer' => [
                'settings.view',
                'settings.general.view',
                'settings.appearance.view', 'settings.appearance.edit',
                'settings.notifications.view', 'settings.notifications.edit',
                'settings.master-data.view',
                'settings.asset-configuration.view',
                'settings.network-configuration.view',
                'settings.location-configuration.view',
                'settings.system-information.view',
            ],
        ];

        foreach ($roles as $roleName => $permissions) {
            $role = Role::firstOrCreate([
                'name' => $roleName,
                'guard_name' => $guard,
            ]);

            $permissions = array_values(array_unique(array_merge(
                $permissions,
                $settingsPermissionsByRole[$roleName] ?? []
            )));

            // Synchronize the role with the exact permission matrix above.
            $role->syncPermissions($permissions);
        }

        // Clear permission cache after seeding.
        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }
}
