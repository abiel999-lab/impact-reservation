<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Setting extends Model
{
    protected $fillable = [
        'address',
        'timezone',
        'qris_mode',
        'qris_static_image_path',
    ];

    protected $appends = ['qris_url'];

    public function getQrisUrlAttribute(): ?string
    {
        // DEMO: gunakan gambar di /public (konfigurasi di config/payment.php)
        if (config('payment.qris_mode') === 'demo') {
            return asset(config('payment.qris_demo_file', 'qris-demo.png'));
        }

        // STATIC (upload ke disk 'public')
        if (! $this->qris_static_image_path) return null;

        $storageUrl  = Storage::url($this->qris_static_image_path); // /storage/...
        $publicFile  = public_path(ltrim($storageUrl, '/'));
        $storageLink = public_path('storage');

        if (is_dir($storageLink) && file_exists($publicFile)) {
            // symlink valid → pakai /storage/...
            return $storageUrl;
        }

        // fallback tanpa symlink
        return route('media.public', ['path' => ltrim($this->qris_static_image_path, '/')]);
    }
}
