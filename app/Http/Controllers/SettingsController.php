<?php

namespace App\Http\Controllers;

class SettingsController extends Controller
{
    public function index()
    {
        // Form pengaturan profil ditangani oleh komponen Livewire (SettingsProfil).
        if (request()->routeIs('sekretaris.settings.*')) {
            return view('sekretaris.settings.index');
        }

        return view('admin.settings');
    }
}
