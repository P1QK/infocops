<?php

namespace Tests\Feature;

use App\Models\CgdRegulation;
use App\Models\DownloadableForm;
use App\Models\PatientProfile;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class InfoCopsFeatureTest extends TestCase
{
    use RefreshDatabase;

    private function makeUser(string $role, array $overrides = []): User
    {
        return User::create(array_merge([
            'name' => 'Test '.$role,
            'username' => $role.'_'.uniqid(),
            'email' => $role.'_'.uniqid().'@infocops.local',
            'role' => $role,
            'position' => 'Unit Staff',
            'is_active' => true,
            'password' => 'password123',
        ], $overrides));
    }

    public function test_login_by_username_and_inactive_user_blocked(): void
    {
        $active = $this->makeUser(User::ROLE_PHARMACIST_COMMITTEE, ['username' => 'phar_login']);
        $inactive = $this->makeUser(User::ROLE_PHAR_ASSIST, ['username' => 'assist_off', 'is_active' => false]);

        $this->post(route('login.submit'), [
            'login' => 'assist_off',
            'password' => 'password123',
        ])->assertSessionHasErrors('login');
        $this->assertGuest();

        $this->post(route('login.submit'), [
            'login' => 'phar_login',
            'password' => 'password123',
        ])->assertRedirect(route('drug-requests.index'));
        $this->assertAuthenticatedAs($active);

        $this->post(route('logout'));

        $admin = $this->makeUser(User::ROLE_ADMIN, ['username' => 'admin_login']);
        $this->post(route('login.submit'), [
            'login' => 'admin_login',
            'password' => 'password123',
        ])->assertRedirect(route('dashboard'));
        $this->assertAuthenticatedAs($admin);
    }

    public function test_dashboard_renders_and_supports_global_search(): void
    {
        $this->actingAs($this->makeUser(User::ROLE_ADMIN));

        Storage::fake('public');
        $path = Storage::disk('public')->putFile('regulations', UploadedFile::fake()->create('cgd.pdf', 50, 'application/pdf'));

        CgdRegulation::create([
            'document_number' => 'กค 0416.2/ว 999',
            'title' => 'หลักเกณฑ์ Trastuzumab มะเร็งเต้านม',
            'category' => 'OCPA / เบิกจ่ายตรงค่ายามะเร็ง',
            'status' => 'active',
            'file_path' => $path,
            'original_filename' => 'cgd.pdf',
            'file_size' => 51200,
        ]);

        PatientProfile::create([
            'hn' => '69998877',
            'first_name' => 'ทดสอบ',
            'last_name' => 'ผู้ป่วย',
            'rights_type' => 'ข้าราชการ/กรมบัญชีกลาง (OCPA)',
            'cancer_diagnosis' => 'HER2+ Breast Cancer',
            'primary_drug' => 'Trastuzumab',
            'treatment_status' => 'active',
        ]);

        $response = $this->get('/?q=Trastuzumab');

        $response->assertOk();
        $response->assertSee('กค 0416.2/ว 999');
        $response->assertSee('69998877');
    }

    public function test_admin_can_crud_all_clinical_data_but_cannot_access_users(): void
    {
        $admin = $this->makeUser(User::ROLE_ADMIN);
        $this->actingAs($admin);

        // Admin is blocked from User Management
        $this->get(route('users.index'))->assertForbidden();
        $this->get(route('users.create'))->assertForbidden();
        $this->post(route('users.store'), [])->assertForbidden();
        $this->get(route('dashboard'))->assertOk()->assertDontSee('จัดการผู้ใช้งาน');

        // Admin can CRUD CGD Regulations (PDF only)
        Storage::fake('public');

        $badUpload = $this->post(route('regulations.store'), [
            'document_number' => 'ว.101',
            'clinical_group' => 'Oncology',
            'title' => 'ทดสอบไฟล์ไม่ใช่ PDF',
            'category' => 'แนวทางกำกับการเบิกจ่ายยาโครงการ OCPA',
            'status' => 'active',
            'pdf_file' => UploadedFile::fake()->create('notes.txt', 10, 'text/plain'),
        ]);
        $badUpload->assertSessionHasErrors('pdf_file');

        $pdf = UploadedFile::fake()->create('ocpa_guide.pdf', 120, 'application/pdf');
        $storeResponse = $this->post(route('regulations.store'), [
            'document_number' => 'ว.1342',
            'clinical_group' => 'Breast',
            'title' => 'Trastuzumab-EBC-MBC ว.1342',
            'category' => 'แนวทางกำกับการเบิกจ่ายยาโครงการ OCPA',
            'cancer_type' => 'มะเร็งเต้านม',
            'indication_code' => 'EBC-MBC',
            'related_drugs' => 'Trastuzumab',
            'issued_date' => '2022-10-27',
            'status' => 'active',
            'pdf_file' => $pdf,
        ]);

        // Another drug sharing the same circular number ว.1342 is allowed
        $pdf2 = UploadedFile::fake()->create('pertuzumab.pdf', 110, 'application/pdf');
        $this->post(route('regulations.store'), [
            'document_number' => 'ว.1342',
            'clinical_group' => 'Breast',
            'title' => 'Pertuzumab-EBC-MBC ว.1342',
            'category' => 'แนวทางกำกับการเบิกจ่ายยาโครงการ OCPA',
            'indication_code' => 'EBC-MBC',
            'related_drugs' => 'Pertuzumab',
            'issued_date' => '2022-10-27',
            'status' => 'active',
            'pdf_file' => $pdf2,
        ])->assertRedirect();

        $regulation = CgdRegulation::where('title', 'Trastuzumab-EBC-MBC ว.1342')->firstOrFail();
        $storeResponse->assertRedirect(route('regulations.show', $regulation));
        Storage::disk('public')->assertExists($regulation->file_path);

        // Grouped table shows Breast section and Thai B.E. date (27/10/2565)
        $this->get(route('regulations.index', ['clinical_group' => 'Breast']))
            ->assertOk()
            ->assertSee('Breast (มะเร็งเต้านม)')
            ->assertSee('Trastuzumab')
            ->assertSee('Pertuzumab')
            ->assertSee('EBC-MBC')
            ->assertSee('27/10/2565');

        $this->get(route('regulations.view-pdf', $regulation))
            ->assertOk()
            ->assertHeader('Content-Type', 'application/pdf');
        $this->assertSame(1, $regulation->fresh()->view_count);

        $this->get(route('regulations.download', $regulation))->assertOk();
        $this->assertSame(1, $regulation->fresh()->download_count);

        $storedPath = $regulation->file_path;
        $this->delete(route('regulations.destroy', $regulation))
            ->assertRedirect(route('regulations.index'));
        Storage::disk('public')->assertMissing($storedPath);

        // Admin can CRUD Manual Patient Profile & Medication Logs & CSV Export
        $this->post(route('patients.store'), [
            'hn' => '69123456',
            'cid_last4' => '5522',
            'prefix' => 'นาง',
            'first_name' => 'มะลิ',
            'last_name' => 'ทองดี',
            'gender' => 'female',
            'weight_kg' => 60,
            'height_cm' => 160,
            'rights_type' => 'ข้าราชการ/กรมบัญชีกลาง (OCPA)',
            'ocpa_pa_number' => 'OCPA-69-9001',
            'approval_start_date' => now()->subDays(10)->toDateString(),
            'approval_expiry_date' => now()->addDays(15)->toDateString(),
            'cancer_diagnosis' => 'HER2+ Breast Cancer',
            'icd10_code' => 'C50.9',
            'cancer_stage' => 'Stage III',
            'primary_drug' => 'Trastuzumab',
            'regimen_protocol' => 'TH q3w',
            'treatment_status' => 'active',
        ]);

        $patient = PatientProfile::where('hn', '69123456')->firstOrFail();
        $this->assertSame(1.63, $patient->bsa);
        $this->assertSame('expiring_soon', $patient->approval_alert);

        $this->post(route('patients.medications.store', $patient), [
            'cycle_number' => 'Cycle 1',
            'dispensed_date' => now()->toDateString(),
            'drug_name' => 'Trastuzumab 440 mg',
            'dose' => '480 mg IV',
            'estimated_cost' => 28000,
            'pharmacist_name' => 'ภญ.ทดสอบ',
            'adverse_events' => 'ปกติ',
        ])->assertRedirect(route('patients.show', $patient));

        // Admin can CRUD Downloadable Forms
        $formPdf = UploadedFile::fake()->create('nhso_approval.pdf', 80, 'application/pdf');
        $this->post(route('forms.store'), [
            'form_code' => 'NHSO-TEST-01',
            'title' => 'ใบขออนุมัติใช้ยา สปสช. ทดสอบ',
            'agency' => 'สปสช. (NHSO)',
            'category' => 'ใบขออนุมัติใช้ยารักษามะเร็ง (PA/OCPA)',
            'drug_group' => 'Rituximab',
            'version' => 'v1.0',
            'is_featured' => true,
            'form_file' => $formPdf,
        ])->assertRedirect(route('forms.index'));

        $form = DownloadableForm::where('form_code', 'NHSO-TEST-01')->firstOrFail();
        $this->get(route('forms.download', $form))->assertOk();
        $this->assertSame(1, $form->fresh()->download_count);
    }

    public function test_superadmin_has_full_access_including_user_crud_and_self_protection(): void
    {
        $superadmin = $this->makeUser(User::ROLE_SUPERADMIN, ['username' => 'boss_sa']);
        $this->actingAs($superadmin);

        $this->get(route('dashboard'))->assertOk()->assertSee('จัดการผู้ใช้งาน');
        $this->get(route('users.index'))->assertOk();
        $this->get(route('users.create'))->assertOk();

        // Create new Pharmacist / Committee user (auto-assigned pharmacist committee_type)
        $this->post(route('users.store'), [
            'name' => 'ภญ.ใหม่ ทดสอบ',
            'username' => 'new_phar',
            'email' => 'new_phar@infocops.local',
            'role' => User::ROLE_PHARMACIST_COMMITTEE,
            'position' => 'เภสัชกรปฏิบัติการ',
            'is_active' => true,
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
        ])->assertRedirect(route('users.index'));

        $created = User::where('username', 'new_phar')->firstOrFail();
        $this->assertSame(User::ROLE_PHARMACIST_COMMITTEE, $created->role);
        $this->assertSame(User::COMMITTEE_PHARMACIST, $created->committee_type);

        // Update user role to Phar Assist
        $this->put(route('users.update', $created), [
            'name' => 'น.ส.ใหม่ ผู้ช่วยเภสัช',
            'username' => 'new_phar',
            'email' => 'new_phar@infocops.local',
            'role' => User::ROLE_PHAR_ASSIST,
            'position' => 'เจ้าพนักงานเภสัชกรรม',
            'is_active' => true,
        ])->assertRedirect(route('users.index'));
        $this->assertSame(User::ROLE_PHAR_ASSIST, $created->fresh()->role);
        $this->assertNull($created->fresh()->committee_type);

        // Executive role is no longer allowed
        $this->assertArrayNotHasKey('executive', User::ROLES);
        $this->post(route('users.store'), [
            'name' => 'Test Exec',
            'username' => 'exec_invalid',
            'email' => 'exec_invalid@infocops.local',
            'role' => 'executive',
            'is_active' => true,
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
        ])->assertSessionHasErrors('role');

        // Superadmin cannot delete own account
        $this->delete(route('users.destroy', $superadmin))
            ->assertRedirect(route('users.index'))
            ->assertSessionHas('error');
        $this->assertDatabaseHas('users', ['id' => $superadmin->id]);

        // Superadmin can delete other users
        $this->delete(route('users.destroy', $created))->assertRedirect(route('users.index'));
        $this->assertDatabaseMissing('users', ['id' => $created->id]);
    }

    public function test_non_admin_users_can_only_access_due_menu_and_routes(): void
    {
        Storage::fake('public');
        $regPath = Storage::disk('public')->putFile('regulations', UploadedFile::fake()->create('reg.pdf', 60, 'application/pdf'));
        $formPath = Storage::disk('public')->putFile('forms', UploadedFile::fake()->create('form.pdf', 60, 'application/pdf'));

        $regulation = CgdRegulation::create([
            'document_number' => 'กค 0416.2/ว 555',
            'title' => 'ระเบียบทดสอบสิทธิ์อ่าน',
            'category' => 'OCPA / เบิกจ่ายตรงค่ายามะเร็ง',
            'status' => 'active',
            'file_path' => $regPath,
            'original_filename' => 'reg.pdf',
            'file_size' => 61440,
        ]);

        $patient = PatientProfile::create([
            'hn' => '69554433',
            'first_name' => 'สมชาย',
            'last_name' => 'ทดสอบสิทธิ์',
            'rights_type' => 'ข้าราชการ/กรมบัญชีกลาง (OCPA)',
            'cancer_diagnosis' => 'NSCLC',
            'primary_drug' => 'Osimertinib',
            'treatment_status' => 'active',
        ]);

        $form = DownloadableForm::create([
            'form_code' => 'OCPA-READ-01',
            'title' => 'แบบฟอร์ม OCPA ทดสอบ',
            'agency' => 'กรมบัญชีกลาง (OCPA)',
            'category' => 'ใบขออนุมัติใช้ยารักษามะเร็ง (PA/OCPA)',
            'file_path' => $formPath,
            'original_filename' => 'form.pdf',
            'file_extension' => 'pdf',
            'file_size' => 61440,
        ]);

        foreach ([
            User::ROLE_PHYSICIAN,
            User::ROLE_PHYSICIAN_COMMITTEE,
            User::ROLE_PHARMACIST_COMMITTEE,
            User::ROLE_PHAR_ASSIST,
        ] as $role) {
            $staff = $this->makeUser($role);
            $this->actingAs($staff);

            // Dashboard redirects straight to DUE module
            $this->get(route('dashboard'))->assertRedirect(route('drug-requests.index'));

            // Allowed: DUE menu + High-cost drug list (read-only), with ONLY DUE item in top-left hamburger drawer
            $this->get(route('drug-requests.index'))
                ->assertOk()
                ->assertSee('id="hamburgerBtn"', false)
                ->assertSee('ขออนุมัติใช้ยา (DUE)')
                ->assertDontSee('ระเบียบกรมบัญชีกลาง')
                ->assertDontSee('Profile ผู้ป่วยยามูลค่าสูง')
                ->assertDontSee('เอกสารดาวน์โหลด')
                ->assertDontSee('จัดการผู้ใช้งาน');
            $this->get(route('high-cost-drugs.index'))->assertOk();

            // Forbidden: ALL non-DUE modules (both read & write) and user management
            $this->get(route('regulations.index'))->assertForbidden();
            $this->get(route('regulations.show', $regulation))->assertForbidden();
            $this->get(route('regulations.view-pdf', $regulation))->assertForbidden();
            $this->get(route('regulations.download', $regulation))->assertForbidden();
            $this->get(route('regulations.create'))->assertForbidden();
            $this->post(route('regulations.store'), [])->assertForbidden();
            $this->get(route('regulations.edit', $regulation))->assertForbidden();
            $this->put(route('regulations.update', $regulation), [])->assertForbidden();
            $this->delete(route('regulations.destroy', $regulation))->assertForbidden();

            $this->get(route('patients.index'))->assertForbidden();
            $this->get(route('patients.show', $patient))->assertForbidden();
            $this->get(route('patients.export-csv'))->assertForbidden();
            $this->get(route('patients.create'))->assertForbidden();
            $this->post(route('patients.store'), [])->assertForbidden();
            $this->get(route('patients.edit', $patient))->assertForbidden();
            $this->put(route('patients.update', $patient), [])->assertForbidden();
            $this->delete(route('patients.destroy', $patient))->assertForbidden();
            $this->post(route('patients.medications.store', $patient), [])->assertForbidden();

            $this->get(route('forms.index'))->assertForbidden();
            $this->get(route('forms.view-pdf', $form))->assertForbidden();
            $this->get(route('forms.download', $form))->assertForbidden();
            $this->get(route('forms.create'))->assertForbidden();
            $this->post(route('forms.store'), [])->assertForbidden();
            $this->get(route('forms.edit', $form))->assertForbidden();
            $this->put(route('forms.update', $form), [])->assertForbidden();
            $this->delete(route('forms.destroy', $form))->assertForbidden();

            $this->get(route('users.index'))->assertForbidden();
            $this->get(route('users.create'))->assertForbidden();
        }
    }

    public function test_all_database_tables_use_info_prefix(): void
    {
        $pdo = DB::connection()->getPdo();
        $tables = $pdo
            ->query("SELECT name FROM sqlite_master WHERE type = 'table' AND name NOT LIKE 'sqlite_%' ORDER BY name")
            ->fetchAll(\PDO::FETCH_COLUMN);

        $this->assertNotEmpty($tables);

        foreach ($tables as $table) {
            $this->assertStringStartsWith('info_', $table, "Expected table {$table} to have info_ prefix");
        }

        foreach ([
            'info_users',
            'info_cgd_regulations',
            'info_patient_profiles',
            'info_patient_medication_logs',
            'info_downloadable_forms',
            'info_high_cost_drugs',
            'info_drug_approval_requests',
            'info_drug_request_due_histories',
            'info_drug_request_committee_reviews',
            'info_migrations',
            'info_sessions',
            'info_cache',
            'info_cache_locks',
            'info_jobs',
            'info_job_batches',
            'info_failed_jobs',
            'info_password_reset_tokens',
        ] as $expected) {
            $this->assertContains($expected, $tables);
        }
    }
}
