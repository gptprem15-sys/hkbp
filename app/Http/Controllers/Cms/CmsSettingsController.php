<?php

namespace App\Http\Controllers\Cms;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class CmsSettingsController extends Controller
{
    public function index(Request $request)
    {
        $settings = SiteSetting::all()->keyBy('key');
        $tab = $request->query('tab', 'profil');

        return view('cms.settings.index', compact('settings', 'tab'));
    }

    public function update(Request $request)
    {
        $tab = $request->input('_tab', 'profil');

        // All possible fields per tab
        $allFields = [
            'profil' => ['site_name', 'site_tagline', 'site_description'],
            'kontak' => ['contact_phone', 'contact_email', 'contact_whatsapp'],
            'sosial' => ['social_facebook', 'social_instagram', 'social_youtube', 'social_twitter', 'social_tiktok'],
            'alamat' => ['contact_address', 'church_map_url', 'church_city', 'church_province'],
            'tentang' => ['about_title', 'about_description', 'about_history', 'about_values'],
            'lainnya' => ['footer_text', 'meta_keywords', 'google_analytics_id'],
        ];

        $fields = $allFields[$tab] ?? [];

        foreach ($fields as $field) {
            if ($request->has($field)) {
                $group = $this->getGroupForField($field);
                SiteSetting::set($field, $request->input($field), $group);
            }
        }

        // Handle logo upload
        if ($request->hasFile('church_logo')) {
            $request->validate(['church_logo' => 'image|max:2048']);
            $path = \App\Models\Media::storeAndRegister($request->file('church_logo'), 'settings', 'public');
            SiteSetting::set('church_logo', $path, 'general', 'image');
        }

        // Handle about image upload
        if ($request->hasFile('about_image')) {
            $request->validate(['about_image' => 'image|max:5120']); // Max 5MB
            $path = \App\Models\Media::storeAndRegister($request->file('about_image'), 'settings', 'public');
            SiteSetting::set('about_image', $path, 'about', 'image');
        }

        $tabLabels = [
            'profil' => 'Profil',
            'kontak' => 'Kontak',
            'sosial' => 'Sosial Media',
            'alamat' => 'Alamat',
            'tentang' => 'Tentang Gereja',
            'lainnya' => 'Pengaturan Lainnya',
        ];

        return redirect()->route('cms.settings', ['tab' => $tab])
            ->with('success', $tabLabels[$tab] . ' berhasil disimpan.');
    }

    public function security()
    {
        return view('cms.settings.security');
    }

    public function updateSecurity(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'password' => 'required|min:6|confirmed',
        ]);

        $user = auth()->user();

        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'Password lama salah.']);
        }

        $user->update([
            'password' => Hash::make($request->password),
        ]);

        return redirect()->route('cms.settings.security')
            ->with('success', 'Password berhasil diubah.');
    }

    private function getGroupForField(string $field): string
    {
        return match(true) {
            str_starts_with($field, 'contact_') => 'contact',
            str_starts_with($field, 'social_') => 'social',
            str_starts_with($field, 'church_') => 'general',
            str_starts_with($field, 'about_') => 'about',
            str_starts_with($field, 'meta_'), str_starts_with($field, 'google_') => 'meta',
            default => 'general',
        };
    }
}
