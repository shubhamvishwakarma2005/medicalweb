<?php

namespace Tests\Feature;

use App\Models\MedicineCategory;
use App\Models\StoreProfile;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicSiteTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_all_public_pages_render_with_demo_notices(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('CityCare Medical Store')
            ->assertSee('Your Health, Our Priority.')
            ->assertSee('DEMO SAMPLE DATA');

        $this->get(route('about'))
            ->assertOk()
            ->assertSee('Rajesh Kumar')
            ->assertSee('Gomti Nagar, Lucknow, Uttar Pradesh, India');

        $this->get(route('drug-license'))
            ->assertOk()
            ->assertSee('DEMO-UP-LKO-20-2026')
            ->assertSee('Demo information for presentation purposes. Actual license details must be verified with the relevant authority.');

        $this->get(route('pharmacist'))
            ->assertOk()
            ->assertSee('Amit Sharma')
            ->assertSee('DEMO-UP-2026-001');

        $this->get(route('contact'))
            ->assertOk()
            ->assertSee('+91 98765 43210')
            ->assertSee('info@citycare-demo.in')
            ->assertSee('wa.me/919876543210');
    }

    public function test_medicines_page_supports_search_category_and_availability_filters(): void
    {
        $this->get(route('medicines', ['search' => 'Dolo']))
            ->assertOk()
            ->assertSee('Dolo 650 Tablet')
            ->assertDontSee('Telma 40 Tablet');

        $diabetesCategory = MedicineCategory::where('name', 'Diabetes Care')->firstOrFail();

        $this->get(route('medicines', ['category' => $diabetesCategory->id]))
            ->assertOk()
            ->assertSee('Glycomet-GP 2 Tablet')
            ->assertDontSee('Dolo 650 Tablet');

        $this->get(route('medicines', ['availability' => 'out_of_stock']))
            ->assertOk()
            ->assertSee('Taxim-O 200 Tablet')
            ->assertDontSee('Dolo 650 Tablet');
    }

    public function test_ptr_and_ptc_columns_only_appear_when_hospital_pharmacy_mode_is_enabled(): void
    {
        $this->get(route('medicines'))
            ->assertOk()
            ->assertDontSee('<th>PTR</th>', false)
            ->assertDontSee('<th>PTC</th>', false);

        StoreProfile::current()->update(['is_hospital_pharmacy' => true]);

        $this->get(route('medicines'))
            ->assertOk()
            ->assertSee('<th>PTR</th>', false)
            ->assertSee('<th>PTC</th>', false);
    }

    public function test_visitor_can_submit_general_store_inquiry(): void
    {
        $this->post(route('contact.submit'), [
            'name' => 'Ankit Mishra',
            'phone' => '+91 98123 45678',
            'email' => 'ankit@example.in',
            'subject' => 'Medicine Availability Inquiry',
            'message' => 'Do you have Dolo 650 in stock today?',
        ])->assertRedirect(route('contact'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('contact_inquiries', [
            'name' => 'Ankit Mishra',
            'phone' => '+91 98123 45678',
            'status' => 'new',
        ]);
    }
}
