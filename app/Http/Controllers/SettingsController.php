<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SettingsController extends Controller
{
    public function index()
    {
        return view('dashboard.settings');
    }

    public function update(Request $request)
    {
        $request->validate([
            'site_name' => 'required|string|max:255',
            'site_email' => 'required|email',
            'timezone' => 'required|string',
        ]);

        // In production, save to a settings table or config
        return back()->with('success', 'Settings updated successfully.');
    }
}
