<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;

class DemoAccess
{
    public function handle(Request $request, Closure $next): Response
    {
        $isDemo = $request->session()->get('netasset_demo', false);

        if ($isDemo) {
            // Demo Workspace menggunakan database terpisah.
            config(['database.default' => 'mysql_demo']);
            DB::setDefaultConnection('mysql_demo');
        } else {
            // Main Workspace menggunakan database utama.
            config(['database.default' => 'mysql']);
            DB::setDefaultConnection('mysql');
        }

        return $next($request);
    }
}
