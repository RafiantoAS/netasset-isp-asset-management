<?php

namespace App\Http\Controllers;

class SettingsController extends Controller
{
    /**
     * Display NETASSET Settings / Master Data.
     */
    public function index()
    {
        return view('settings.index');
    }
}
