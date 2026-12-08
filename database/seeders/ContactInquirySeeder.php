<?php

namespace Database\Seeders;

use App\Models\ContactInquiry;
use Illuminate\Database\Seeder;

class ContactInquirySeeder extends Seeder
{
    public function run(): void
    {
        $inquiries = [
            [
                'name' => 'Rohan Srivastava',
                'phone' => '+91 98111 22334',
                'email' => 'rohan.demo@example.in',
                'subject' => 'Medicine Availability Inquiry',
                'message' => 'Hello, is Janumet 50/500mg Tablet available today at the Gomti Nagar store? (Demo sample inquiry)',
                'status' => ContactInquiry::STATUS_NEW,
                'admin_notes' => null,
            ],
            [
                'name' => 'Priya Verma',
                'phone' => '+91 97999 44556',
                'email' => 'priya.demo@example.in',
                'subject' => 'Store Timing Confirmation',
                'message' => 'Confirming if the pharmacy desk remains open until 10:00 PM on Sundays. (Demo sample inquiry)',
                'status' => ContactInquiry::STATUS_RESOLVED,
                'admin_notes' => 'Confirmed store hours 9:00 AM – 10:00 PM Monday to Sunday.',
            ],
        ];

        foreach ($inquiries as $item) {
            ContactInquiry::updateOrCreate(
                ['phone' => $item['phone'], 'subject' => $item['subject']],
                $item
            );
        }
    }
}
