<?php

namespace Tests\Feature;

use App\Models\DrugLicense;
use App\Models\Medicine;
use App\Models\MedicineCategory;
use App\Models\Pharmacist;
use App\Models\StoreProfile;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminDashboardTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
        $this->admin = User::where('is_admin', true)->firstOrFail();
    }

    public function test_admin_routes_require_authentication_and_admin_privileges(): void
    {
        $this->get(route('admin.dashboard'))
            ->assertRedirect(route('admin.login'));

        $nonAdmin = User::factory()->create(['is_admin' => false]);

        $this->actingAs($nonAdmin)
            ->get(route('admin.dashboard'))
            ->assertForbidden();
    }

    public function test_admin_can_login_view_dashboard_and_logout(): void
    {
        $this->post(route('admin.login.submit'), [
            'email' => 'admin@citycare-demo.in',
            'password' => 'CityCare@2026',
        ])->assertRedirect(route('admin.dashboard'));

        $this->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Dashboard Overview')
            ->assertSee('Total Medicines');

        $this->post(route('admin.logout'))
            ->assertRedirect(route('admin.login'));

        $this->assertGuest();
    }

    public function test_admin_can_update_store_profile_and_reflect_on_public_site(): void
    {
        Storage::fake('public');

        $this->actingAs($this->admin)
            ->put(route('admin.store-profile.update'), [
                'store_name' => 'CityCare Health Pharmacy',
                'tagline' => 'Trusted Care Every Day',
                'owner_name' => 'Rajesh Kumar',
                'phone' => '+91 98765 00001',
                'whatsapp_number' => '919876500001',
                'email' => 'care@citycare-demo.in',
                'address' => 'Vibhuti Khand, Gomti Nagar, Lucknow',
                'business_days' => 'Monday – Sunday',
                'opening_time' => '8:30 AM',
                'closing_time' => '10:30 PM',
                'is_hospital_pharmacy' => '1',
                'logo' => UploadedFile::fake()->image('logo.png', 120, 120),
            ])
            ->assertRedirect(route('admin.store-profile.edit'));

        $profile = StoreProfile::current();
        $this->assertSame('CityCare Health Pharmacy', $profile->store_name);
        $this->assertTrue($profile->is_hospital_pharmacy);
        Storage::disk('public')->assertExists($profile->logo_path);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('CityCare Health Pharmacy');
    }

    public function test_admin_can_manage_drug_licenses_and_pharmacists(): void
    {
        Storage::fake('public');

        // Create Drug License
        $this->actingAs($this->admin)
            ->post(route('admin.licenses.store'), [
                'pharmacy_name' => 'CityCare Medical Store',
                'license_holder_name' => 'Rajesh Kumar',
                'license_number' => 'DEMO-TEST-2026-99',
                'license_type' => 'Form 20B (Wholesale Demo)',
                'store_address' => 'Gomti Nagar, Lucknow',
                'issue_date' => '2026-02-01',
                'valid_until' => '2031-02-01',
                'is_active' => '1',
                'document' => UploadedFile::fake()->create('license.pdf', 100, 'application/pdf'),
            ])
            ->assertRedirect(route('admin.licenses.index'));

        $license = DrugLicense::where('license_number', 'DEMO-TEST-2026-99')->firstOrFail();
        Storage::disk('public')->assertExists($license->document_path);

        // Delete Drug License
        $this->actingAs($this->admin)
            ->delete(route('admin.licenses.destroy', $license))
            ->assertRedirect(route('admin.licenses.index'));
        $this->assertDatabaseMissing('drug_licenses', ['id' => $license->id]);

        // Create Pharmacist
        $this->actingAs($this->admin)
            ->post(route('admin.pharmacists.store'), [
                'full_name' => 'Neha Verma',
                'registration_number' => 'DEMO-UP-2026-009',
                'qualification' => 'M.Pharm, Registered Pharmacist',
                'experience_years' => 6,
                'is_active' => '1',
                'photo' => UploadedFile::fake()->image('neha.jpg', 300, 300),
            ])
            ->assertRedirect(route('admin.pharmacists.index'));

        $pharmacist = Pharmacist::where('registration_number', 'DEMO-UP-2026-009')->firstOrFail();
        Storage::disk('public')->assertExists($pharmacist->photo_path);

        $this->actingAs($this->admin)
            ->delete(route('admin.pharmacists.destroy', $pharmacist))
            ->assertRedirect(route('admin.pharmacists.index'));
        $this->assertDatabaseMissing('pharmacists', ['id' => $pharmacist->id]);
    }

    public function test_admin_can_crud_medicines_and_record_stock_updates(): void
    {
        $category = MedicineCategory::firstOrFail();

        $this->actingAs($this->admin)
            ->post(route('admin.medicines.store'), [
                'medicine_name' => 'Calpol 650mg Tablet',
                'generic_name' => 'Paracetamol IP 650 mg',
                'category_id' => $category->id,
                'manufacturer' => 'GlaxoSmithKline',
                'pack_size' => 'Strip of 15 Tablets',
                'price' => 31.50,
                'stock_quantity' => 50,
                'availability_status' => Medicine::STATUS_AVAILABLE,
            ])
            ->assertRedirect(route('admin.medicines.index'));

        $medicine = Medicine::where('medicine_name', 'Calpol 650mg Tablet')->firstOrFail();

        $this->actingAs($this->admin)
            ->patch(route('admin.stock-updates.update', $medicine), [
                'availability_status' => Medicine::STATUS_OUT_OF_STOCK,
                'stock_quantity' => 0,
                'notes' => 'Sold out during morning shift',
            ])
            ->assertSessionHas('success');

        $medicine->refresh();
        $this->assertSame(Medicine::STATUS_OUT_OF_STOCK, $medicine->availability_status);
        $this->assertDatabaseHas('stock_updates', [
            'medicine_id' => $medicine->id,
            'new_status' => Medicine::STATUS_OUT_OF_STOCK,
            'notes' => 'Sold out during morning shift',
        ]);

        $this->actingAs($this->admin)
            ->delete(route('admin.medicines.destroy', $medicine))
            ->assertRedirect(route('admin.medicines.index'));

        $this->assertDatabaseMissing('medicines', ['id' => $medicine->id]);
    }

    public function test_admin_qr_code_generator_and_password_change_work(): void
    {
        $this->actingAs($this->admin)
            ->get(route('admin.qr-code.index', ['preset' => 'medicines']))
            ->assertOk()
            ->assertSee('<svg', false);

        $this->actingAs($this->admin)
            ->get(route('admin.qr-code.download', [
                'url' => route('medicines'),
                'format' => 'png',
                'label' => 'Medicines QR',
            ]))
            ->assertOk()
            ->assertHeader('Content-Type', 'image/png');

        $this->actingAs($this->admin)
            ->put(route('admin.password.update'), [
                'current_password' => 'CityCare@2026',
                'password' => 'NewSecurePass#2026',
                'password_confirmation' => 'NewSecurePass#2026',
            ])
            ->assertRedirect(route('admin.password.edit'))
            ->assertSessionHas('success');

        $this->admin->refresh();
        $this->assertTrue(Hash::check('NewSecurePass#2026', $this->admin->password));
    }

    public function test_admin_can_manage_categories_filter_stock_updates_and_view_preview(): void
    {
        $this->actingAs($this->admin)
            ->post(route('admin.categories.store'), [
                'name' => 'Pediatric Care',
                'description' => 'Children formulations',
            ])
            ->assertRedirect(route('admin.medicines.index'));

        $category = MedicineCategory::where('name', 'Pediatric Care')->firstOrFail();

        $this->actingAs($this->admin)
            ->put(route('admin.categories.update', $category), [
                'name' => 'Pediatric & Infant Care',
                'description' => 'Updated description',
            ])
            ->assertRedirect(route('admin.medicines.index'));

        $this->actingAs($this->admin)
            ->delete(route('admin.categories.destroy', $category))
            ->assertRedirect(route('admin.medicines.index'));
        $this->assertDatabaseMissing('medicine_categories', ['id' => $category->id]);

        // Prevent deleting a category that still has medicines
        $usedCategory = MedicineCategory::has('medicines')->firstOrFail();
        $this->actingAs($this->admin)
            ->delete(route('admin.categories.destroy', $usedCategory))
            ->assertSessionHas('error');

        $this->actingAs($this->admin)
            ->get(route('admin.stock-updates.index', ['availability_status' => 'out_of_stock']))
            ->assertOk()
            ->assertSee('Taxim-O 200 Tablet');

        $this->actingAs($this->admin)
            ->get(route('admin.preview'))
            ->assertOk()
            ->assertSee('Public Website Preview');

        $this->get('/non-existent-pharmacy-page')
            ->assertNotFound()
            ->assertSee('Page Not Found');
    }

    public function test_admin_can_manage_inquiries_compliance_and_csv_import_export(): void
    {
        // Customer Inquiries Inbox
        $inquiry = \App\Models\ContactInquiry::firstOrFail();

        $this->actingAs($this->admin)
            ->get(route('admin.inquiries.index'))
            ->assertOk()
            ->assertSee($inquiry->name);

        $this->actingAs($this->admin)
            ->patch(route('admin.inquiries.update', $inquiry), [
                'status' => 'resolved',
                'admin_notes' => 'Called customer back',
            ])
            ->assertSessionHas('success');

        $this->assertDatabaseHas('contact_inquiries', [
            'id' => $inquiry->id,
            'status' => 'resolved',
            'admin_notes' => 'Called customer back',
        ]);

        // Digital Compliance Checklist
        $this->actingAs($this->admin)
            ->get(route('admin.compliance.index'))
            ->assertOk()
            ->assertSee('Digital Compliance Checklist');

        $this->actingAs($this->admin)
            ->post(route('admin.compliance.store'), [
                'title' => 'Fire Extinguisher Inspection',
                'category' => 'Safety',
                'status' => 'compliant',
                'next_review_date' => '2027-03-01',
            ])
            ->assertRedirect(route('admin.compliance.index'));

        $check = \App\Models\ComplianceCheck::where('title', 'Fire Extinguisher Inspection')->firstOrFail();

        $this->actingAs($this->admin)
            ->put(route('admin.compliance.update', $check), [
                'status' => 'attention_needed',
                'remarks' => 'Refill due next month',
            ])
            ->assertRedirect(route('admin.compliance.index'));

        $this->actingAs($this->admin)
            ->delete(route('admin.compliance.destroy', $check))
            ->assertRedirect(route('admin.compliance.index'));
        $this->assertDatabaseMissing('compliance_checks', ['id' => $check->id]);

        // Bulk CSV Export, Template & Import
        $this->actingAs($this->admin)
            ->get(route('admin.medicines.export'))
            ->assertOk()
            ->assertHeader('Content-Type', 'text/csv; charset=UTF-8');

        $this->actingAs($this->admin)
            ->get(route('admin.medicines.template'))
            ->assertOk()
            ->assertHeader('Content-Type', 'text/csv; charset=UTF-8');

        $csvContent = implode("\n", [
            'medicine_name,generic_name,category,manufacturer,pack_size,price,stock_quantity,availability_status,ptr,ptc',
            'CsvDemo Tablet,Paracetamol 500mg,Analgesics & Antipyretics,Demo Labs,Strip of 10,25.00,40,available,18.00,20.00',
        ]);
        $csvFile = UploadedFile::fake()->createWithContent('medicines.csv', $csvContent);

        $this->actingAs($this->admin)
            ->post(route('admin.medicines.import'), [
                'csv_file' => $csvFile,
            ])
            ->assertRedirect(route('admin.medicines.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('medicines', [
            'medicine_name' => 'CsvDemo Tablet',
            'manufacturer' => 'Demo Labs',
        ]);
    }
}
