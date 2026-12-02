<?php

namespace Tests\Feature;

use App\Models\DrugApprovalRequest;
use App\Models\HighCostDrug;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NonOcpaDueWorkflowTest extends TestCase
{
    use RefreshDatabase;

    private int $licenseSeq = 10000;

    private function makeUser(string $role, string $username): User
    {
        $this->licenseSeq++;
        $committeeType = match ($role) {
            User::ROLE_PHYSICIAN_COMMITTEE => User::COMMITTEE_PHYSICIAN,
            User::ROLE_PHARMACIST_COMMITTEE => User::COMMITTEE_PHARMACIST,
            default => null,
        };

        return User::create([
            'name' => 'User '.$username,
            'username' => $username,
            'email' => $username.'@infocops.local',
            'role' => $role,
            'position' => $role,
            'license_number' => 'ว.'.$this->licenseSeq,
            'specialty' => 'Oncology',
            'committee_type' => $committeeType,
            'is_active' => true,
            'password' => 'password123',
        ]);
    }

    private function makeDrug(string $code, string $name, bool $isW34): HighCostDrug
    {
        return HighCostDrug::create([
            'drug_code' => $code,
            'generic_name' => $name,
            'trade_name' => $name.'®',
            'strength_options' => '80 mg/day, 40 mg/day',
            'clinical_group' => 'Oncology',
            'is_w34_listed' => $isW34,
            'estimated_monthly_cost' => 100000,
            'max_approval_months' => 6,
            'indication_header' => 'Test Indication Header',
            'indication_criteria' => ['Criteria 1', 'Criteria 2'],
            'default_cpg_ref' => 'NCCN 2026',
            'is_active' => true,
        ]);
    }

    public function test_non_ocpa_reimbursement_rules_w34_direct_and_self_pay(): void
    {
        $w34Drug = $this->makeDrug('W34-ONC-14', 'Pembrolizumab', true);
        $nonW34Drug = $this->makeDrug('HC-TAG-2019', 'Osimertinib', false);

        $this->assertSame(
            DrugApprovalRequest::PAY_W34_REIMBURSE,
            DrugApprovalRequest::determinePaymentClassification('ข้าราชการ/กรมบัญชีกลาง (นอกระบบ OCPA)', $w34Drug)
        );

        $this->assertSame(
            DrugApprovalRequest::PAY_DIRECT_BILLING,
            DrugApprovalRequest::determinePaymentClassification('ข้าราชการ/กรมบัญชีกลาง (นอกระบบ OCPA)', $nonW34Drug)
        );

        $this->assertSame(
            DrugApprovalRequest::PAY_SELF_PAY,
            DrugApprovalRequest::determinePaymentClassification('หลักประกันสุขภาพแห่งชาติ สปสช. (UC)', $w34Drug)
        );
        $this->assertSame(
            DrugApprovalRequest::PAY_SELF_PAY,
            DrugApprovalRequest::determinePaymentClassification('ประกันสังคม (SSS)', $nonW34Drug)
        );
    }

    public function test_requires_one_physician_and_one_pharmacist_committee_before_printing_is_unlocked(): void
    {
        $physician = $this->makeUser(User::ROLE_PHYSICIAN, 'doc1');
        $comDoc1 = $this->makeUser(User::ROLE_PHYSICIAN_COMMITTEE, 'com_doc1');
        $comDoc2 = $this->makeUser(User::ROLE_PHYSICIAN_COMMITTEE, 'com_doc2');
        $comPhar = $this->makeUser(User::ROLE_PHARMACIST_COMMITTEE, 'com_phar');
        $pharAssist = $this->makeUser(User::ROLE_PHAR_ASSIST, 'assist1');

        $drug = $this->makeDrug('W34-ONC-14', 'Pembrolizumab', true);

        // 1. Physician / Doctor opens create form and submits request with DUE history
        $this->actingAs($physician);
        $this->get(route('drug-requests.create'))
            ->assertOk()
            ->assertSee('drugCombobox')
            ->assertSee('drugSearchInput');

        $this->post(route('drug-requests.store'), [
            'high_cost_drug_id' => $drug->id,
            'hn' => '69887766',
            'patient_name' => 'นายทดสอบ ระบบดี',
            'gender' => 'male',
            'weight_kg' => 60,
            'height_cm' => 165,
            'rights_type' => 'ข้าราชการ/กรมบัญชีกลาง (นอกระบบ OCPA)',
            'cancer_diagnosis' => 'NSCLC PD-L1 75%',
            'cancer_stage' => 'Stage IV',
            'checked_indications' => ['Criteria 1', 'Criteria 2'],
            'requested_dose' => '200 mg IV q3w',
            'monthly_cost' => 145000,
            'requested_months' => 6,
            'planned_start_date' => now()->toDateString(),
            'request_type' => 'initial',
            'ned_reason' => 'C',
            'cpg_protocol_reference' => 'NCCN NSCLC',
            'physician_name' => $physician->name,
            'physician_license_no' => 'ว.34567',
            'physician_specialty' => 'อายุรแพทย์สาขา Oncology',
            'requested_date' => now()->toDateString(),
            'due_histories' => [
                [
                    'line_of_therapy' => 1,
                    'previous_drug_regimen' => 'Carboplatin + Paclitaxel',
                    'duration_or_cycles' => '4 cycles',
                    'treatment_response' => 'PD',
                    'reason_for_discontinuation' => 'Disease progression',
                ],
            ],
        ])->assertRedirect();

        $req = DrugApprovalRequest::where('hn', '69887766')->firstOrFail();
        $this->assertSame(DrugApprovalRequest::PAY_W34_REIMBURSE, $req->payment_classification);
        $this->assertSame(DrugApprovalRequest::STATUS_PENDING_COMMITTEE, $req->status);

        // Role boundaries on drug request actions
        $this->actingAs($physician)->post(route('drug-requests.committee-review', $req), ['decision' => 'approved'])->assertForbidden();
        $this->actingAs($pharAssist)->get(route('drug-requests.create'))->assertForbidden();
        $this->actingAs($pharAssist)->post(route('drug-requests.committee-review', $req), ['decision' => 'approved'])->assertForbidden();
        $this->actingAs($comPhar)->get(route('drug-requests.create'))->assertForbidden();

        // Print is strictly LOCKED (403) before 1 Physician + 1 Pharmacist approve
        $this->actingAs($comPhar)->get(route('drug-requests.print', [$req, 'type' => 'original']))->assertForbidden();
        $this->actingAs($comPhar)->get(route('drug-requests.print', [$req, 'type' => 'copy']))->assertForbidden();

        // 2. Physician / Committee #1 approves -> still pending_committee (waiting for Pharmacist Committee!)
        $this->actingAs($comDoc1)->post(route('drug-requests.committee-review', $req), [
            'is_data_complete' => true,
            'is_cpg_compliant' => true,
            'decision' => 'approved',
            'comment' => 'แพทย์เห็นชอบ',
        ])->assertRedirect(route('drug-requests.show', $req));
        $this->assertSame(DrugApprovalRequest::STATUS_PENDING_COMMITTEE, $req->fresh()->status);

        // Second Physician / Committee CANNOT fulfill the Pharmacist slot!
        $this->actingAs($comDoc2)->post(route('drug-requests.committee-review', $req), [
            'is_data_complete' => true,
            'is_cpg_compliant' => true,
            'decision' => 'approved',
            'comment' => 'แพทย์คนที่ 2',
        ])->assertSessionHas('error');
        $this->assertSame(DrugApprovalRequest::STATUS_PENDING_COMMITTEE, $req->fresh()->status);
        $this->actingAs($comPhar)->get(route('drug-requests.print', [$req, 'type' => 'original']))->assertForbidden();

        // 3. Pharmacist / Committee approves -> now 1 Physician + 1 Pharmacist = committee_approved!
        $this->actingAs($comPhar)->post(route('drug-requests.committee-review', $req), [
            'is_data_complete' => true,
            'is_cpg_compliant' => true,
            'decision' => 'approved',
            'comment' => 'เภสัชกรตรวจ DUE ครบถ้วน เห็นชอบ',
        ])->assertRedirect(route('drug-requests.show', $req));
        $this->assertSame(DrugApprovalRequest::STATUS_COMMITTEE_APPROVED, $req->fresh()->status);

        // 4. Printing BOTH Original and Copy for Procurement is now UNLOCKED immediately!
        $this->actingAs($comPhar);
        $this->get(route('drug-requests.print', [$req, 'type' => 'original']))
            ->assertOk()
            ->assertSee('ฉบับจริง (ORIGINAL)')
            ->assertSee('กรรมการฝ่ายแพทย์')
            ->assertSee('กรรมการฝ่ายเภสัชกร');

        $this->get(route('drug-requests.print', [$req, 'type' => 'copy']))
            ->assertOk()
            ->assertSee('สำเนา (COPY) — สำหรับส่งฝ่ายจัดซื้อ');

        // Phar Assist can view/print/export CSV, but CANNOT dispatch
        $this->actingAs($pharAssist)->get(route('drug-requests.show', $req))->assertOk();
        $this->actingAs($pharAssist)->get(route('drug-requests.print', [$req, 'type' => 'copy']))->assertOk();
        $this->actingAs($pharAssist)->post(route('drug-requests.dispatch', $req), ['action' => 'procurement'])->assertForbidden();

        // 5. Pharmacist / Committee dispatches procurement & records director wet signature
        $this->actingAs($comPhar)->post(route('drug-requests.dispatch', $req), ['action' => 'procurement'])->assertRedirect();
        $this->actingAs($comPhar)->post(route('drug-requests.dispatch', $req), ['action' => 'wet_signature'])->assertRedirect();
        $this->assertSame(DrugApprovalRequest::STATUS_COMPLETED, $req->fresh()->status);

        $csv = $this->actingAs($pharAssist)->get(route('drug-requests.export-due-csv'));
        $csv->assertOk();
        $this->assertStringStartsWith("\xEF\xBB\xBF", $csv->streamedContent());
        $this->assertStringContainsString('Carboplatin + Paclitaxel', $csv->streamedContent());
    }

    public function test_physician_committee_can_submit_requests_but_cannot_self_approve(): void
    {
        $phyCommittee1 = $this->makeUser(User::ROLE_PHYSICIAN_COMMITTEE, 'doc_com_req1');
        $phyCommittee2 = $this->makeUser(User::ROLE_PHYSICIAN_COMMITTEE, 'doc_com_req2');
        $pharCommittee = $this->makeUser(User::ROLE_PHARMACIST_COMMITTEE, 'phar_com_rev');
        $admin = $this->makeUser(User::ROLE_ADMIN, 'admin_on_behalf');
        $drug = $this->makeDrug('HC-PC-01', 'Osimertinib', false);

        // 1. Physician / Committee #1 submits a request
        $this->actingAs($phyCommittee1)->get(route('drug-requests.create'))->assertOk();
        $this->actingAs($phyCommittee1)->post(route('drug-requests.store'), [
            'high_cost_drug_id' => $drug->id,
            'hn' => '69333444',
            'patient_name' => 'นายแพทย์กรรมการ ทดสอบ',
            'rights_type' => 'ข้าราชการ/กรมบัญชีกลาง (นอกระบบ OCPA)',
            'cancer_diagnosis' => 'EGFR+ NSCLC',
            'requested_months' => 6,
            'request_type' => 'initial',
            'physician_name' => $phyCommittee1->name,
            'physician_license_no' => $phyCommittee1->license_number,
            'requested_date' => now()->toDateString(),
            'due_histories' => [
                ['line_of_therapy' => 1, 'previous_drug_regimen' => 'Gefitinib'],
            ],
        ])->assertRedirect();

        $req = DrugApprovalRequest::where('hn', '69333444')->firstOrFail();

        // Physician #1's own request is excluded from their "คิวรอฉันตรวจ" and shows self-approval warning on show page
        $this->actingAs($phyCommittee1)->get(route('drug-requests.index', ['scope' => 'my_review']))
            ->assertOk()
            ->assertDontSee('69333444');
        $this->actingAs($phyCommittee1)->get(route('drug-requests.show', $req))
            ->assertOk()
            ->assertSee('ไม่สามารถอนุมัติคำขอของตนเองได้')
            ->assertDontSee('ยืนยันลงมติคณะกรรมการ');

        // Physician #1 CANNOT self-approve via POST (strictly 403 Forbidden)
        $this->actingAs($phyCommittee1)->post(route('drug-requests.committee-review', $req), [
            'is_data_complete' => true,
            'is_cpg_compliant' => true,
            'decision' => 'approved',
        ])->assertForbidden();
        $this->assertSame(DrugApprovalRequest::STATUS_PENDING_COMMITTEE, $req->fresh()->status);

        // Another Physician / Committee (#2) + Pharmacist / Committee CAN approve it
        $this->actingAs($phyCommittee2)->post(route('drug-requests.committee-review', $req), [
            'is_data_complete' => true,
            'is_cpg_compliant' => true,
            'decision' => 'approved',
        ])->assertRedirect(route('drug-requests.show', $req));

        $this->actingAs($pharCommittee)->post(route('drug-requests.committee-review', $req), [
            'is_data_complete' => true,
            'is_cpg_compliant' => true,
            'decision' => 'approved',
        ])->assertRedirect(route('drug-requests.show', $req));

        $this->assertSame(DrugApprovalRequest::STATUS_COMMITTEE_APPROVED, $req->fresh()->status);

        // 2. If Admin submits a request on behalf of Physician #1 (same medical license number), Physician #1 is ALSO blocked from approving it
        $this->actingAs($admin)->post(route('drug-requests.store'), [
            'high_cost_drug_id' => $drug->id,
            'hn' => '69333555',
            'patient_name' => 'นายแอดมินคีย์แทน ทดสอบ',
            'rights_type' => 'ข้าราชการ/กรมบัญชีกลาง (นอกระบบ OCPA)',
            'cancer_diagnosis' => 'EGFR+ NSCLC',
            'requested_months' => 6,
            'request_type' => 'initial',
            'physician_name' => $phyCommittee1->name,
            'physician_license_no' => $phyCommittee1->license_number,
            'requested_date' => now()->toDateString(),
            'due_histories' => [
                ['line_of_therapy' => 1, 'previous_drug_regimen' => 'Erlotinib'],
            ],
        ])->assertRedirect();

        $reqOnBehalf = DrugApprovalRequest::where('hn', '69333555')->firstOrFail();
        $this->actingAs($phyCommittee1)->post(route('drug-requests.committee-review', $reqOnBehalf), [
            'is_data_complete' => true,
            'is_cpg_compliant' => true,
            'decision' => 'approved',
        ])->assertForbidden();

        // While Physician #2 can approve it cleanly
        $this->actingAs($phyCommittee2)->post(route('drug-requests.committee-review', $reqOnBehalf), [
            'is_data_complete' => true,
            'is_cpg_compliant' => true,
            'decision' => 'approved',
        ])->assertRedirect(route('drug-requests.show', $reqOnBehalf));
    }

    public function test_committee_revision_request_and_physician_resubmission_advances_round(): void
    {
        $physician = $this->makeUser(User::ROLE_PHYSICIAN, 'doc_rev');
        $committeePhar = $this->makeUser(User::ROLE_PHARMACIST_COMMITTEE, 'com_rev');
        $drug = $this->makeDrug('HC-REV', 'Palbociclib', false);

        $this->actingAs($physician)->post(route('drug-requests.store'), [
            'high_cost_drug_id' => $drug->id,
            'hn' => '69111222',
            'patient_name' => 'นางแก้ไข ทดสอบ',
            'rights_type' => 'หลักประกันสุขภาพแห่งชาติ สปสช. (UC)',
            'cancer_diagnosis' => 'MBC',
            'requested_months' => 6,
            'request_type' => 'initial',
            'physician_name' => $physician->name,
            'requested_date' => now()->toDateString(),
            'due_histories' => [
                ['line_of_therapy' => 1, 'previous_drug_regimen' => 'Letrozole'],
            ],
        ]);

        $req = DrugApprovalRequest::where('hn', '69111222')->firstOrFail();
        $this->assertSame(DrugApprovalRequest::PAY_SELF_PAY, $req->payment_classification);

        $this->actingAs($committeePhar)->post(route('drug-requests.committee-review', $req), [
            'decision' => 'revision_requested',
            'comment' => 'กรุณาระบุผล ER/PR/HER2 เพิ่มเติม',
        ])->assertRedirect(route('drug-requests.show', $req));

        $this->assertSame(DrugApprovalRequest::STATUS_REVISION_REQUESTED, $req->fresh()->status);

        $this->actingAs($physician)->put(route('drug-requests.update', $req), [
            'high_cost_drug_id' => $drug->id,
            'hn' => '69111222',
            'patient_name' => 'นางแก้ไข ทดสอบ',
            'rights_type' => 'หลักประกันสุขภาพแห่งชาติ สปสช. (UC)',
            'cancer_diagnosis' => 'HR+/HER2- MBC',
            'requested_months' => 6,
            'request_type' => 'initial',
            'clinical_justification' => 'ER+ 90%, PR+ 80%, HER2 0',
            'physician_name' => $physician->name,
            'requested_date' => now()->toDateString(),
            'due_histories' => [
                ['line_of_therapy' => 1, 'previous_drug_regimen' => 'Letrozole 2.5 mg OD'],
            ],
        ])->assertRedirect(route('drug-requests.show', $req));

        $req->refresh();
        $this->assertSame(2, $req->review_round);
        $this->assertSame(DrugApprovalRequest::STATUS_PENDING_COMMITTEE, $req->status);
    }

    public function test_blank_template_allows_physician_to_request_new_custom_drug_with_hospital_logo_on_print(): void
    {
        $physician = $this->makeUser(User::ROLE_PHYSICIAN, 'doc_new');
        $comDoc = $this->makeUser(User::ROLE_PHYSICIAN_COMMITTEE, 'com_doc_new');
        $comPhar = $this->makeUser(User::ROLE_PHARMACIST_COMMITTEE, 'com_phar_new');

        $blankTemplate = HighCostDrug::create([
            'drug_code' => 'HC-BLANK-NEW',
            'generic_name' => 'ใบเปล่า — ยาใหม่ที่ไม่มีในรายการ',
            'trade_name' => 'แพทย์ระบุชื่อยาเอง',
            'clinical_group' => 'General',
            'is_w34_listed' => false,
            'is_blank_template' => true,
            'max_approval_months' => 6,
            'is_active' => true,
        ]);

        // Reject if custom_drug_name omitted
        $this->actingAs($physician)->post(route('drug-requests.store'), [
            'high_cost_drug_id' => $blankTemplate->id,
            'hn' => '69777888',
            'patient_name' => 'นายยาใหม่ ทดสอบ',
            'rights_type' => 'ข้าราชการ/กรมบัญชีกลาง (นอกระบบ OCPA)',
            'cancer_diagnosis' => 'TNBC',
            'requested_months' => 4,
            'request_type' => 'initial',
            'physician_name' => $physician->name,
            'requested_date' => now()->toDateString(),
            'due_histories' => [
                ['line_of_therapy' => 1, 'previous_drug_regimen' => 'AC-T'],
            ],
        ])->assertSessionHasErrors('custom_drug_name');

        // Submit valid custom new drug
        $this->actingAs($physician)->post(route('drug-requests.store'), [
            'high_cost_drug_id' => $blankTemplate->id,
            'custom_drug_name' => 'Sacituzumab govitecan (Trodelvy®)',
            'custom_drug_group' => 'Targeted Therapy',
            'custom_fda_indication' => 'Unresectable locally advanced or metastatic TNBC post >=2 therapies',
            'custom_drug_w34' => false,
            'hn' => '69777888',
            'patient_name' => 'นายยาใหม่ ทดสอบ',
            'rights_type' => 'ข้าราชการ/กรมบัญชีกลาง (นอกระบบ OCPA)',
            'cancer_diagnosis' => 'Metastatic TNBC',
            'requested_months' => 4,
            'monthly_cost' => 180000,
            'request_type' => 'initial',
            'physician_name' => $physician->name,
            'requested_date' => now()->toDateString(),
            'due_histories' => [
                ['line_of_therapy' => 1, 'previous_drug_regimen' => 'AC-T'],
            ],
        ])->assertRedirect();

        $req = DrugApprovalRequest::where('hn', '69777888')->firstOrFail();
        $this->assertSame('Sacituzumab govitecan (Trodelvy®)', $req->requested_drug_display_name);
        $this->assertSame('Targeted Therapy', $req->custom_drug_group);
        $this->assertSame(DrugApprovalRequest::PAY_DIRECT_BILLING, $req->payment_classification);

        // Approve by 1 Physician + 1 Pharmacist then verify A4 print shows custom drug, group, FDA indication & hospital logo
        $this->actingAs($comDoc)->post(route('drug-requests.committee-review', $req), [
            'is_data_complete' => true,
            'is_cpg_compliant' => true,
            'decision' => 'approved',
        ]);
        $this->actingAs($comPhar)->post(route('drug-requests.committee-review', $req), [
            'is_data_complete' => true,
            'is_cpg_compliant' => true,
            'decision' => 'approved',
        ]);

        $this->actingAs($comPhar)->get(route('drug-requests.print', [$req, 'type' => 'original']))
            ->assertOk()
            ->assertSee('Sacituzumab govitecan (Trodelvy®)')
            ->assertSee('Targeted Therapy')
            ->assertSee('Unresectable locally advanced or metastatic TNBC')
            ->assertSee('images/hospital-logo.jpg');
    }

    public function test_high_cost_drugs_index_supports_custom_per_page_and_show_all(): void
    {
        $user = $this->makeUser(User::ROLE_PHARMACIST_COMMITTEE, 'phar_pager');
        for ($i = 1; $i <= 30; $i++) {
            $this->makeDrug('HC-PG-'.str_pad((string) $i, 2, '0', STR_PAD_LEFT), 'DrugTest'.str_pad((string) $i, 2, '0', STR_PAD_LEFT), false);
        }

        $this->actingAs($user);

        // Default 15 per page
        $res15 = $this->get(route('high-cost-drugs.index'))->assertOk();
        $this->assertSame(15, $res15->viewData('drugs')->count());

        // Select 25 per page
        $res25 = $this->get(route('high-cost-drugs.index', ['per_page' => '25']))->assertOk();
        $this->assertSame(25, $res25->viewData('drugs')->count());

        // Select "all" -> all 30 items on one page
        $resAll = $this->get(route('high-cost-drugs.index', ['per_page' => 'all']))->assertOk();
        $this->assertSame(30, $resAll->viewData('drugs')->count());

        // Invalid per_page falls back safely to 15
        $resInvalid = $this->get(route('high-cost-drugs.index', ['per_page' => '99999']))->assertOk();
        $this->assertSame(15, $resInvalid->viewData('drugs')->count());
    }
}
