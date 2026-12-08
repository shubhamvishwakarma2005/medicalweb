<?php

namespace Database\Seeders;

use App\Models\ComplianceCheck;
use App\Models\User;
use Illuminate\Database\Seeder;

class ComplianceCheckSeeder extends Seeder
{
    public function run(): void
    {
        $adminId = User::where('is_admin', true)->value('id');

        $items = [
            [
                'title' => 'Form 20 & Form 21 License Display at Counter (Sample Check)',
                'category' => 'Licensing & Display',
                'status' => ComplianceCheck::STATUS_COMPLIANT,
                'last_checked_at' => now()->subDays(3)->toDateString(),
                'next_review_date' => now()->addMonths(3)->toDateString(),
                'remarks' => 'Framed copies visible near main dispensing desk (demo checklist entry).',
            ],
            [
                'title' => 'Registered Pharmacist Supervision Roster',
                'category' => 'Pharmacist Supervision',
                'status' => ComplianceCheck::STATUS_COMPLIANT,
                'last_checked_at' => now()->subDays(1)->toDateString(),
                'next_review_date' => now()->addMonth()->toDateString(),
                'remarks' => 'Primary pharmacist attendance & registration copy verified.',
            ],
            [
                'title' => 'Cold-Chain Refrigerator Temperature Log (2°C – 8°C)',
                'category' => 'Storage & Cold Chain',
                'status' => ComplianceCheck::STATUS_COMPLIANT,
                'last_checked_at' => now()->toDateString(),
                'next_review_date' => now()->addDays(7)->toDateString(),
                'remarks' => 'Morning and evening readings recorded for insulin & biologics.',
            ],
            [
                'title' => 'Schedule H / H1 Dispensing Register Audit',
                'category' => 'Record Keeping',
                'status' => ComplianceCheck::STATUS_ATTENTION,
                'last_checked_at' => now()->subDays(14)->toDateString(),
                'next_review_date' => now()->addDays(2)->toDateString(),
                'remarks' => 'Monthly register reconciliation scheduled for weekend review.',
            ],
            [
                'title' => 'Near-Expiry & Expired Stock Segregation Bin Check',
                'category' => 'Inventory Hygiene',
                'status' => ComplianceCheck::STATUS_PENDING,
                'last_checked_at' => now()->subDays(28)->toDateString(),
                'next_review_date' => now()->addDays(1)->toDateString(),
                'remarks' => 'Quarterly shelf audit due for upcoming batch cycle.',
            ],
        ];

        foreach ($items as $item) {
            ComplianceCheck::updateOrCreate(
                ['title' => $item['title']],
                [
                    'category' => $item['category'],
                    'status' => $item['status'],
                    'last_checked_at' => $item['last_checked_at'],
                    'next_review_date' => $item['next_review_date'],
                    'remarks' => $item['remarks'],
                    'updated_by' => $adminId,
                ]
            );
        }
    }
}
