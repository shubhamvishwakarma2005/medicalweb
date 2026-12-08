<?php

namespace Database\Seeders;

use App\Models\StoreProfile;
use Illuminate\Database\Seeder;

class StoreProfileSeeder extends Seeder
{
    public function run(): void
    {
        StoreProfile::updateOrCreate(
            ['id' => 1],
            [
                'store_name' => 'CityCare Medical Store',
                'tagline' => 'Your Trusted Partner in Healthcare',
                'logo_path' => null,
                'owner_name' => 'Rajesh Kumar',
                'phone' => '+91 98765 43210',
                'whatsapp_number' => '919876543210',
                'email' => 'info@citycare-demo.in',
                'address' => 'Gomti Nagar, Lucknow, Uttar Pradesh, India',
                'business_days' => 'Monday – Sunday',
                'opening_time' => '9:00 AM',
                'closing_time' => '10:00 PM',
                'about_intro' => 'CityCare Medical Store is a neighborhood retail pharmacy dedicated to delivering genuine medicines, transparent stock information, and attentive pharmacist guidance for families across Gomti Nagar, Lucknow. (Demo Sample Profile)',
                'commitment_text' => 'We prioritize patient safety by dispensing medicines strictly under registered pharmacist supervision, maintaining temperature-controlled storage for sensitive formulations, and providing clear, honest availability updates.',
                'google_maps_embed_url' => 'https://www.google.com/maps?q=Gomti+Nagar,Lucknow,Uttar+Pradesh,India&output=embed',
                'google_maps_directions_url' => 'https://www.google.com/maps/search/?api=1&query=Gomti+Nagar,Lucknow,Uttar+Pradesh,India',
                'is_hospital_pharmacy' => false,
                'last_website_updated_at' => now()->subHours(2),
            ]
        );
    }
}
