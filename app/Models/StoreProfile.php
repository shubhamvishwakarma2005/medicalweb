<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class StoreProfile extends Model
{
    protected $fillable = [
        'store_name',
        'tagline',
        'logo_path',
        'owner_name',
        'phone',
        'whatsapp_number',
        'email',
        'address',
        'business_days',
        'opening_time',
        'closing_time',
        'about_intro',
        'commitment_text',
        'google_maps_embed_url',
        'google_maps_directions_url',
        'is_hospital_pharmacy',
        'last_website_updated_at',
    ];

    protected function casts(): array
    {
        return [
            'is_hospital_pharmacy' => 'boolean',
            'last_website_updated_at' => 'datetime',
        ];
    }

    public static function current(): ?self
    {
        return static::query()->first();
    }

    public static function touchWebsiteUpdated(): void
    {
        $profile = static::current();
        if ($profile) {
            $profile->update(['last_website_updated_at' => now()]);
        }
    }

    public function getLogoUrlAttribute(): ?string
    {
        if (! $this->logo_path) {
            return null;
        }

        if (Str::startsWith($this->logo_path, ['images/', 'http://', 'https://'])) {
            return asset($this->logo_path);
        }

        return asset('storage/' . ltrim($this->logo_path, '/'));
    }

    public function getFormattedHoursAttribute(): string
    {
        return "{$this->business_days}, {$this->opening_time} – {$this->closing_time}";
    }

    public function getTelHrefAttribute(): string
    {
        $digits = preg_replace('/[^\d+]/', '', (string) $this->phone);

        return 'tel:' . $digits;
    }

    public function getWhatsappHrefAttribute(): string
    {
        $number = $this->whatsapp_number ?: $this->phone;
        $digits = preg_replace('/\D/', '', (string) $number);

        return 'https://wa.me/' . $digits;
    }
}
