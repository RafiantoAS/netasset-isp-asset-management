import { defineConfig } from "vite";
import laravel from "laravel-vite-plugin";
import tailwindcss from "@tailwindcss/vite";

export default defineConfig({
    plugins: [
        laravel({
            input: [
                "resources/css/app.css",
                "resources/js/app.js",

                "resources/css/users.css",
                "resources/js/users.js",

                "resources/css/departments.css",
                "resources/js/departments.js",

                "resources/css/routers.css",
                "resources/js/routers.js",

                "resources/css/network-topology.css",
                "resources/js/network-topology.js",

                "resources/css/customers.css",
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
