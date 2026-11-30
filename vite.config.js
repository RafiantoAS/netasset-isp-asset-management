import { defineConfig } from "vite";
import laravel from "laravel-vite-plugin";
import tailwindcss from "@tailwindcss/vite";

export default defineConfig({
    plugins: [
        laravel({
            input: [
                // Core
                "resources/css/app.css",
                "resources/js/app.js",

                // Auth & Dashboard
                "resources/css/auth.css",
                "resources/css/dashboard.css",

                // Master Data
                "resources/css/users.css",
                "resources/js/users.js",

                "resources/css/departments.css",
                "resources/js/departments.js",

                "resources/css/customers.css",

                "resources/css/locations.css",
                "resources/js/locations.js",

                "resources/css/providers.css",
                "resources/js/providers.js",

                // Physical Assets
                // Physical Assets
                "resources/css/routers.css",
                "resources/js/routers.js",

                // Switches
                "resources/css/switches.css",
                "resources/js/switches.js",

                "resources/css/servers.css",
                "resources/js/servers.js",

                "resources/css/olts.css",
                "resources/js/olts.js",

                "resources/css/equipments.css",
                "resources/js/equipments.js",

                "resources/css/racks.css",
                "resources/js/racks.js",

                // Network Resources
                "resources/css/ip-addresses.css",
                "resources/js/ip-addresses.js",

                "resources/css/ip-pools.css",
                "resources/js/ip-pools.js",

                "resources/css/vlans.css",
                "resources/js/vlans.js",

                "resources/css/asns.css",
                "resources/js/asns.js",

                "resources/css/interfaces.css",
                "resources/js/interfaces.js",

                "resources/css/network-topology.css",
                "resources/js/network-topology.js",

                // Virtual Resources
                "resources/css/vms.css",
                "resources/js/vms.js",

                "resources/css/vpns.css",
                "resources/js/vpns.js",

                "resources/css/licenses.css",
                "resources/js/licenses.js",

                "resources/css/certificates.css",
                "resources/js/certificates.js",

                "resources/css/storage.css",
                "resources/js/storage.js",

                // Lifecycle
                "resources/css/lifecycle.css",
                "resources/js/lifecycle.js",

                // Reports
                "resources/css/reports.css",
                "resources/css/report-detail.css",

                // Settings
                "resources/css/settings-master-data.css",
                "resources/js/settings-master-data.js",
            ],
            refresh: true,
        }),

        tailwindcss(),
    ],

    server: {
        watch: {
            ignored: ["**/storage/framework/views/**"],
        },
    },
});
