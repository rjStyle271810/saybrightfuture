@extends('layouts.admin')

@section('title', 'SMTP & Email Settings')
@section('page-title', 'SMTP & Email Settings')

@section('content')
<div class="row g-4">
    <div class="col-lg-8">
        <div class="apex-card">
            <div class="apex-card-header d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="fw-bold m-0">Dynamic SMTP Configuration</h6>
                    <small class="text-muted">Manage outgoing email server credentials, sender identity, and lead notification routing.</small>
                </div>
                @if($smtp->is_active)
                    <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1">Active</span>
                @else
                    <span class="badge bg-secondary-subtle text-secondary border px-2 py-1">Inactive (Using .env)</span>
                @endif
            </div>

            <form method="POST" action="{{ route('admin.smtp.update') }}" class="p-4">
                @csrf

                <div class="form-check form-switch mb-4 p-3 rounded border bg-light">
                    <input class="form-check-input ms-0 me-3" type="checkbox" role="switch" id="smtp_is_active" name="is_active" value="1" {{ old('is_active', $smtp->is_active) ? 'checked' : '' }}>
                    <label class="form-check-label fw-semibold" for="smtp_is_active">
                        Enable Dynamic SMTP Settings
                    </label>
                    <div class="small text-muted mt-1">When enabled, Laravel overrides default <code>.env</code> mail settings with the configuration below.</div>
                </div>

                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label fw-semibold small" for="mailer">Mail Driver</label>
                        <select class="form-select" id="mailer" name="mailer" required>
                            <option value="smtp" {{ old('mailer', $smtp->mailer) === 'smtp' ? 'selected' : '' }}>SMTP</option>
                            <option value="sendmail" {{ old('mailer', $smtp->mailer) === 'sendmail' ? 'selected' : '' }}>Sendmail</option>
                            <option value="log" {{ old('mailer', $smtp->mailer) === 'log' ? 'selected' : '' }}>Log (Testing)</option>
                        </select>
                    </div>

                    <div class="col-md-5">
                        <label class="form-label fw-semibold small" for="host">SMTP Host</label>
                        <input type="text" class="form-control" id="host" name="host" value="{{ old('host', $smtp->host) }}" placeholder="e.g. smtp.mailgun.org or smtp.gmail.com">
                    </div>

                    <div class="col-md-3">
                        <label class="form-label fw-semibold small" for="port">SMTP Port</label>
                        <input type="number" class="form-control" id="port" name="port" value="{{ old('port', $smtp->port ?: 587) }}" min="1" max="65535" placeholder="587">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold small" for="encryption">Encryption</label>
                        <select class="form-select" id="encryption" name="encryption">
                            <option value="tls" {{ old('encryption', $smtp->encryption) === 'tls' ? 'selected' : '' }}>TLS (Recommended)</option>
                            <option value="ssl" {{ old('encryption', $smtp->encryption) === 'ssl' ? 'selected' : '' }}>SSL</option>
                            <option value="none" {{ old('encryption', $smtp->encryption) === 'none' ? 'selected' : '' }}>None</option>
                        </select>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold small" for="username">SMTP Username</label>
                        <input type="text" class="form-control" id="username" name="username" value="{{ old('username', $smtp->username) }}" autocomplete="off" placeholder="user@example.com">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold small" for="password">SMTP Password</label>
                        <div class="input-group">
                            <input type="password" class="form-control" id="password" name="password" autocomplete="new-password" placeholder="{{ $smtp->exists && !empty($smtp->password) ? '•••••••• (saved)' : 'Enter password' }}">
                            <button class="btn btn-outline-secondary d-inline-flex align-items-center justify-content-center" type="button" aria-label="Toggle password visibility" onclick="const p=document.getElementById('password'); const isPwd=p.type==='password'; p.type=isPwd?'text':'password'; this.querySelector('.icon-eye').classList.toggle('d-none', isPwd); this.querySelector('.icon-eye-off').classList.toggle('d-none', !isPwd);">
                                <svg class="icon-eye" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                                <svg class="icon-eye-off d-none" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"/><line x1="1" y1="1" x2="23" y2="23"/></svg>
                            </button>
                        </div>
                        <div class="form-text small">Leave blank to keep existing password.</div>
                    </div>

                    <hr class="my-3">

                    <div class="col-md-6">
                        <label class="form-label fw-semibold small" for="from_address">From Email Address</label>
                        <input type="email" class="form-control" id="from_address" name="from_address" value="{{ old('from_address', $smtp->from_address) }}" placeholder="noreply@sayobrightfuture.com.au">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold small" for="from_name">From Name</label>
                        <input type="text" class="form-control" id="from_name" name="from_name" value="{{ old('from_name', $smtp->from_name) }}" placeholder="Sayo Bright Future Support">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold small" for="reply_to_address">Reply-To Address</label>
                        <input type="email" class="form-control" id="reply_to_address" name="reply_to_address" value="{{ old('reply_to_address', $smtp->reply_to_address) }}" placeholder="info@sayobrightfuture.com.au">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold small" for="admin_notification_email">Lead Notification Email</label>
                        <input type="email" class="form-control" id="admin_notification_email" name="admin_notification_email" value="{{ old('admin_notification_email', $smtp->admin_notification_email) }}" placeholder="admin@sayobrightfuture.com.au">
                        <div class="form-text small">Receives Contact &amp; Get In Touch form alerts.</div>
                    </div>
                </div>

                <div class="mt-4 d-flex justify-content-end">
                    <button type="submit" class="btn btn-brand px-4 d-inline-flex align-items-center gap-2">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                        Save SMTP Settings
                    </button>
                </div>
            </form>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="apex-card mb-4">
            <div class="apex-card-header">
                <h6 class="fw-bold m-0">Send Test Email</h6>
                <small class="text-muted">Verify your SMTP credentials immediately.</small>
            </div>
            <form method="POST" action="{{ route('admin.smtp.test') }}" class="p-4">
                @csrf
                <div class="mb-3">
                    <label class="form-label fw-semibold small" for="test_email">Recipient Email Address</label>
                    <input type="email" class="form-control" id="test_email" name="test_email" required placeholder="test@example.com" value="{{ old('test_email', $smtp->admin_notification_email ?: auth()->user()?->email) }}">
                </div>
                <button type="submit" class="btn btn-outline-brand w-100 d-inline-flex align-items-center justify-content-center gap-2">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/></svg>
                    Send Test Email
                </button>
            </form>
        </div>

        <div class="apex-card">
            <div class="apex-card-header">
                <h6 class="fw-bold m-0">Common SMTP Ports</h6>
            </div>
            <div class="p-4 small text-muted">
                <ul class="list-unstyled mb-0 d-flex flex-column gap-2">
                    <li><strong>Port 587 (TLS):</strong> Standard encrypted submission (Gmail, Mailgun, SES, Postmark).</li>
                    <li><strong>Port 465 (SSL):</strong> Implicit SSL/TLS for legacy or strict mail servers.</li>
                    <li><strong>Port 2525 (TLS):</strong> Alternative port when 587 is blocked by hosting.</li>
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection
