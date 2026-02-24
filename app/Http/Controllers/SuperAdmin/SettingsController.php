<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\PlatformSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SettingsController extends Controller
{
    /**
     * Tampilkan halaman settings
     */
    public function index()
    {
        $settings = PlatformSetting::firstOrCreate(
            ['id' => 1],
            [
                'platform_name' => 'CodeAkademyX',
                'default_role' => 'student',
                'enable_public_registration' => true,
                'require_course_review' => true,
                'sender_name' => 'CodeAkademyX Team',
                'sender_address' => 'noreply@codeakademyx.test',
                'payment_gateway' => 'midtrans_sandbox',
                'currency' => 'IDR',
                'primary_color' => '#4c1d95',
            ]
        );

        return view('superadmin.settings.index', compact('settings'));
    }

    /**
     * Update settings
     */
    public function update(Request $request)
    {
        $settings = PlatformSetting::firstOrFail();

        // ⬇⬇ PERHATIKAN: checkbox TIDAK ikut dalam validate()
        $data = $request->validate([
            'platform_name'      => 'required|string|max:255',
            'default_role'       => 'required|in:student,instructor',
            'sender_name'        => 'nullable|string|max:255',
            'sender_address'     => 'nullable|email',
            'payment_gateway'    => 'required|string|max:255',
            'currency'           => 'required|string|max:10',
            'webhook_secret'     => 'nullable|string|max:255',
            'cert_accent_color'  => 'nullable|string|max:7',
            'cert_template'      => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'cert_signature'     => 'nullable|image|mimes:png|max:1024',
        ]);

        // Cek Upload Background Sertifikat
        if ($request->hasFile('cert_template')) {
            if ($settings->cert_template_path) {
                Storage::disk('public')->delete($settings->cert_template_path);
            }
            $data['cert_template_path'] = $request->file('cert_template')->store('settings', 'public');
        }

        // Cek Upload Tanda Tangan
        if ($request->hasFile('cert_signature')) {
            if ($settings->cert_signature_path) {
                Storage::disk('public')->delete($settings->cert_signature_path);
            }
            $data['cert_signature_path'] = $request->file('cert_signature')->store('settings', 'public');
        }

        // ⬇⬇ BOOLEAN DITANGANI MANUAL (tidak divalidasi sebagai rule)
        $data['enable_public_registration'] = $request->boolean('enable_public_registration');
        $data['require_course_review']      = $request->boolean('require_course_review');

        $settings->update($data);

        return back()->with('success', 'Settings updated successfully.');
    }
}
