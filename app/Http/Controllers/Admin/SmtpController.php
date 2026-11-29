<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SmtpSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class SmtpController extends Controller
{
    public function index()
    {
        $smtp = SmtpSetting::firstOrNew([], [
            'mailer' => config('mail.default', 'smtp'),
            'host' => config('mail.mailers.smtp.host', ''),
            'port' => config('mail.mailers.smtp.port', 587),
            'encryption' => config('mail.mailers.smtp.encryption', 'tls') ?: 'tls',
            'username' => config('mail.mailers.smtp.username', ''),
            'from_address' => config('mail.from.address', ''),
            'from_name' => config('mail.from.name', config('app.name')),
            'is_active' => false,
        ]);

        return view('admin.smtp.index', compact('smtp'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'mailer' => 'required|in:smtp,sendmail,log',
            'host' => 'nullable|string|max:255',
            'port' => 'nullable|integer|min:1|max:65535',
            'encryption' => 'nullable|in:tls,ssl,none',
            'username' => 'nullable|string|max:255',
            'password' => 'nullable|string|max:255',
            'from_address' => 'nullable|email|max:255',
            'from_name' => 'nullable|string|max:255',
            'reply_to_address' => 'nullable|email|max:255',
            'admin_notification_email' => 'nullable|email|max:255',
            'is_active' => 'nullable|boolean',
        ]);

        $smtp = SmtpSetting::first() ?? new SmtpSetting();
        $smtp->mailer = $validated['mailer'];
        $smtp->host = $validated['host'] ?? null;
        $smtp->port = $validated['port'] ?? 587;
        $smtp->encryption = $validated['encryption'] ?? 'tls';
        $smtp->username = $validated['username'] ?? null;
        if (!empty($validated['password'])) {
            $smtp->password = $validated['password'];
        }
        $smtp->from_address = $validated['from_address'] ?? null;
        $smtp->from_name = $validated['from_name'] ?? null;
        $smtp->reply_to_address = $validated['reply_to_address'] ?? null;
        $smtp->admin_notification_email = $validated['admin_notification_email'] ?? null;
        $smtp->is_active = $request->boolean('is_active');
        $smtp->save();

        SmtpSetting::applyConfig($smtp);

        return redirect()->route('admin.smtp.index')->with('success', 'SMTP settings updated successfully.');
    }

    public function sendTest(Request $request)
    {
        $validated = $request->validate([
            'test_email' => 'required|email|max:255',
        ]);

        $smtp = SmtpSetting::current();
        if ($smtp) {
            SmtpSetting::applyConfig($smtp);
        }

        try {
            Mail::raw(
                'This is a test email from Sayo Bright Future CMS confirming your dynamic SMTP configuration is working.',
                function ($message) use ($validated) {
                    $message->to($validated['test_email'])
                        ->subject('SMTP Test Email — ' . config('app.name'));
                }
            );

            return redirect()->route('admin.smtp.index')->with('success', 'Test email sent successfully to ' . $validated['test_email'] . '.');
        } catch (\Throwable $e) {
            return redirect()->route('admin.smtp.index')->with('error', 'Failed to send test email: ' . $e->getMessage());
        }
    }
}
