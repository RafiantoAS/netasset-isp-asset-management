<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;

class MainWorkspace
{
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->session()->get('netasset_demo', false)) {

            config(['database.default' => 'mysql_demo']);
            DB::setDefaultConnection('mysql_demo');

            Auth::logout();

            $request->session()->forget('netasset_demo');
        }

        config(['database.default' => 'mysql']);
        DB::setDefaultConnection('mysql');

        return $next($request);
    }
}
