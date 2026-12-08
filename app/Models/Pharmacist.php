<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Pharmacist extends Model
{
    protected $fillable = [
        'full_name',
        'registration_number',
        'qualification',
        'designation',
        'experience_years',
        'pharmacy_association',
        'professional_profile',
        'photo_path',
        'is_primary',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'experience_years' => 'integer',
            'is_primary' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    public function getPhotoUrlAttribute(): string
    {
        if (! $this->photo_path) {
            return asset('images/pharmacist-amit.jpg');
        }

        if (Str::startsWith($this->photo_path, ['images/', 'http://', 'https://'])) {
            return asset($this->photo_path);
        }

        return asset('storage/' . ltrim($this->photo_path, '/'));
    }
}
