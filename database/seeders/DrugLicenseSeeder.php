<?php

namespace Database\Seeders;

use App\Models\DrugLicense;
use Illuminate\Database\Seeder;

class DrugLicenseSeeder extends Seeder
{
    public function run(): void
    {
        DrugLicense::updateOrCreate(
            ['license_number' => 'DEMO-UP-LKO-20-2026'],
            [
                'pharmacy_name' => 'CityCare Medical Store',
                'license_holder_name' => 'Rajesh Kumar',
                'license_type' => 'Form 20 (Retail Drug License)',
                'store_address' => 'Gomti Nagar, Lucknow, Uttar Pradesh, India',
                'issuing_authority' => 'State Drug Licensing Authority, Uttar Pradesh (Demo Sample)',
                'issue_date' => '2026-01-15',
                'valid_until' => '2031-01-14',
                'notes' => 'Demo sample record for retail sale of non-schedule C & C1 drugs.',
                'is_active' => true,
            ]
        );

        DrugLicense::updateOrCreate(
            ['license_number' => 'DEMO-UP-LKO-21-2026'],
            [
                'pharmacy_name' => 'CityCare Medical Store',
                'license_holder_name' => 'Rajesh Kumar',
                'license_type' => 'Form 21 (Schedule C & C1 Retail)',
                'store_address' => 'Gomti Nagar, Lucknow, Uttar Pradesh, India',
                'issuing_authority' => 'State Drug Licensing Authority, Uttar Pradesh (Demo Sample)',
                'issue_date' => '2026-01-15',
                'valid_until' => '2031-01-14',
                'notes' => 'Demo sample record covering biologicals and special storage medicines.',
                'is_active' => true,
            ]
        );
    }
}
