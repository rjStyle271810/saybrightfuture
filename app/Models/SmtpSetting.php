<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Crypt;

class SmtpSetting extends Model
{
    protected $fillable = [
        'mailer',
        'host',
        'port',
        'encryption',
        'username',
        'password',
        'from_address',
        'from_name',
        'reply_to_address',
        'admin_notification_email',
        'is_active',
    ];

    protected $casts = [
        'port' => 'integer',
        'is_active' => 'boolean',
    ];

    public function setPasswordAttribute(?string $value): void
    {
        if ($value === null || $value === '') {
            return;
        }
        $this->attributes['password'] = Crypt::encryptString($value);
    }

    public function getDecryptedPasswordAttribute(): ?string
    {
        if (empty($this->attributes['password'])) {
            return null;
        }

        try {
            return Crypt::decryptString($this->attributes['password']);
        } catch (\Throwable $e) {
            return $this->attributes['password'];
        }
    }

    public static function current(): ?self
    {
        try {
            return static::first();
        } catch (\Throwable $e) {
            return null;
        }
    }

    public static function applyConfig(?self $setting = null): void
    {
        $setting = $setting ?? static::current();
        if (!$setting || !$setting->is_active) {
            return;
        }

        $encryption = $setting->encryption === 'none' ? null : $setting->encryption;

        config([
            'mail.default' => $setting->mailer ?: 'smtp',
            'mail.mailers.smtp.host' => $setting->host,
            'mail.mailers.smtp.port' => $setting->port ?: 587,
            'mail.mailers.smtp.encryption' => $encryption,
            'mail.mailers.smtp.username' => $setting->username,
            'mail.mailers.smtp.password' => $setting->decrypted_password,
        ]);

        if (!empty($setting->from_address)) {
            config([
                'mail.from.address' => $setting->from_address,
                'mail.from.name' => $setting->from_name ?: config('app.name'),
            ]);
        }
    }
}
