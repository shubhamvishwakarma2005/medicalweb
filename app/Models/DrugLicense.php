<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class DrugLicense extends Model
{
    protected $fillable = [
        'pharmacy_name',
        'license_holder_name',
        'license_number',
        'license_type',
        'store_address',
        'issuing_authority',
        'issue_date',
        'valid_until',
        'document_path',
        'notes',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'issue_date' => 'date',
            'valid_until' => 'date',
            'is_active' => 'boolean',
        ];
    }

    public function getDocumentUrlAttribute(): ?string
    {
        if (! $this->document_path) {
            return null;
        }

        if (Str::startsWith($this->document_path, ['http://', 'https://'])) {
            return $this->document_path;
        }

        return asset('storage/' . ltrim($this->document_path, '/'));
    }
}
