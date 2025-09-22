<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Storage;

class User extends Authenticatable
{
    use Notifiable;

    protected $fillable = [
        'name', 'email', 'password',
        'business_name', 'logo_path',
        'provider', 'provider_id',
        'mfa_secret', 'mfa_enabled',
    ];

    protected $hidden = ['password', 'remember_token', 'mfa_secret'];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'mfa_enabled'       => 'boolean',
    ];

    // <— accessor untuk dipakai di Blade: auth()->user()->logo_url
    public function getLogoUrlAttribute(): ?string
    {
        if (!$this->logo_path) return null;

        // pastikan path TIDAK mengandung prefix 'public/'
        $path = str_starts_with($this->logo_path, 'public/')
            ? substr($this->logo_path, 7)
            : $this->logo_path;

        return Storage::disk('public')->url($path);
    }
}
