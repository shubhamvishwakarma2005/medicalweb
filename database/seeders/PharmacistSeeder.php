<?php

namespace Database\Seeders;

use App\Models\Pharmacist;
use Illuminate\Database\Seeder;

class PharmacistSeeder extends Seeder
{
    public function run(): void
    {
        Pharmacist::updateOrCreate(
            ['registration_number' => 'DEMO-UP-2026-001'],
            [
                'full_name' => 'Amit Sharma',
                'qualification' => 'B.Pharm, Registered Pharmacist',
                'designation' => 'Chief Registered Pharmacist',
                'experience_years' => 9,
                'pharmacy_association' => 'Uttar Pradesh State Pharmacy Council (Demo Sample)',
                'professional_profile' => 'Amit Sharma oversees prescription verification, dosage counseling, cold-chain insulin storage, and inventory quality checks at CityCare Medical Store. He has over nine years of community retail pharmacy experience focused on safe medication dispensing and patient education.',
                'photo_path' => 'images/pharmacist-amit.jpg',
                'is_primary' => true,
                'is_active' => true,
            ]
        );
    }
}
