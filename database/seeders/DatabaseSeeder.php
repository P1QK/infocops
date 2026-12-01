<?php

namespace Database\Seeders;

use App\Models\CgdRegulation;
use App\Models\DownloadableForm;
use App\Models\DrugApprovalRequest;
use App\Models\DrugRequestCommitteeReview;
use App\Models\HighCostDrug;
use App\Models\PatientProfile;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->seedUsers();
        $this->seedRegulations();
        $this->seedPatients();
        $this->seedForms();
        $this->seedHighCostDrugs();
        $this->call(SawanpracharukDrugTemplatesSeeder::class);
        $this->seedSampleDrugRequests();
    }

    private function seedUsers(): void
    {
        $accounts = [
            [
                'username' => 'superadmin',
                'name' => 'ภญ.หัวหน้าหน่วยเภสัชมะเร็ง (Superadmin)',
                'email' => 'superadmin@infocops.local',
                'role' => User::ROLE_SUPERADMIN,
                'position' => 'หัวหน้าหน่วยเภสัชมะเร็งวิทยาคลินิก',
                'is_active' => true,
                'password' => 'password123',
            ],
            [
                'username' => 'admin',
                'name' => 'ภก.ผู้ดูแลข้อมูลหน่วยเภสัชฯ (Admin)',
                'email' => 'admin@infocops.local',
                'role' => User::ROLE_ADMIN,
                'position' => 'เภสัชกรชำนาญการ (ผู้ดูแลข้อมูล)',
                'is_active' => true,
                'password' => 'password123',
            ],
            [
                'username' => 'pharmacist',
                'name' => 'ภญ.สมฤดี เภสัชกรคลินิก',
                'email' => 'pharmacist@infocops.local',
                'role' => User::ROLE_PHARMACIST,
                'position' => 'เภสัชกรปฏิบัติการ หน่วยเภสัชมะเร็งฯ',
                'is_active' => true,
                'password' => 'password123',
            ],
            [
                'username' => 'pharassist',
                'name' => 'น.ส.สุภาวดี เจ้าพนักงานเภสัชกรรม',
                'email' => 'pharassist@infocops.local',
                'role' => User::ROLE_PHAR_ASSIST,
                'position' => 'เจ้าพนักงานเภสัชกรรม (Phar Assist)',
                'is_active' => true,
                'password' => 'password123',
            ],
            [
                'username' => 'physician',
                'name' => 'นพ.ศิริชัย อายุรศาสตร์มะเร็ง',
                'email' => 'physician@infocops.local',
                'role' => User::ROLE_PHYSICIAN,
                'position' => 'อายุรแพทย์มะเร็งวิทยา',
                'license_number' => 'ว.34567',
                'specialty' => 'อายุรแพทย์สาขา Oncology',
                'is_active' => true,
                'password' => 'password123',
            ],
            [
                'username' => 'committee1',
                'name' => 'พญ.กานดา กรรมการมะเร็งวิทยา',
                'email' => 'committee1@infocops.local',
                'role' => User::ROLE_COMMITTEE,
                'position' => 'คณะกรรมการพิจารณายามูลค่าสูง (ฝ่ายแพทย์)',
                'license_number' => 'ว.28901',
                'specialty' => 'อายุรแพทย์สาขา Oncology',
                'committee_type' => User::COMMITTEE_PHYSICIAN,
                'is_active' => true,
                'password' => 'password123',
            ],
            [
                'username' => 'committee2',
                'name' => 'ภญ.กนกวรรณ กรรมการเภสัชมะเร็ง',
                'email' => 'committee2@infocops.local',
                'role' => User::ROLE_COMMITTEE,
                'position' => 'คณะกรรมการพิจารณายามูลค่าสูง (ฝ่ายเภสัชกร)',
                'license_number' => 'ภ.41230',
                'specialty' => 'เภสัชกรเชี่ยวชาญมะเร็งวิทยาคลินิก',
                'committee_type' => User::COMMITTEE_PHARMACIST,
                'is_active' => true,
                'password' => 'password123',
            ],
            [
                'username' => 'committee3',
                'name' => 'นพ.ธนพล กรรมการโลหิตวิทยา',
                'email' => 'committee3@infocops.local',
                'role' => User::ROLE_COMMITTEE,
                'position' => 'คณะกรรมการพิจารณายามูลค่าสูง (ฝ่ายแพทย์)',
                'license_number' => 'ว.31120',
                'specialty' => 'อายุรแพทย์สาขา Hematology',
                'committee_type' => User::COMMITTEE_PHYSICIAN,
                'is_active' => true,
                'password' => 'password123',
            ],
            [
                'username' => 'executive',
                'name' => 'นพ.ผู้อำนวยการ โรงพยาบาล (Executive)',
                'email' => 'executive@infocops.local',
                'role' => User::ROLE_EXECUTIVE,
                'position' => 'ผู้อำนวยการโรงพยาบาล / ผู้บริหารอนุมัติใช้ยา',
                'license_number' => 'ว.19876',
                'specialty' => 'ผู้บริหารโรงพยาบาล',
                'is_active' => true,
                'password' => 'password123',
            ],
        ];

        foreach ($accounts as $account) {
            User::firstOrCreate(
                ['username' => $account['username']],
                $account
            );
        }
    }

    private function seedRegulations(): void
    {
        if (CgdRegulation::count() > 0) {
            return;
        }

        // โครงสร้างรายการหนังสือแนวทางกำกับการเบิกจ่ายยาโครงการ OCPA แยกตามกลุ่มสาขา (Breast / Hematology / Oncology)
        $catalog = [
            // Breast
            ['Breast', 'Palbociclib', 'MBC', 'ว.185', '2024-03-29', 'มะเร็งเต้านม', 'Palbociclib-MBC ว.185'],
            ['Breast', 'Pertuzumab', 'EBC-MBC', 'ว.1342', '2022-10-27', 'มะเร็งเต้านม', 'Pertuzumab-EBC-MBC ว.1342'],
            ['Breast', 'Trastuzumab', 'EBC-MBC', 'ว.1342', '2022-10-27', 'มะเร็งเต้านม', 'Trastuzumab-EBC-MBC ว.1342'],

            // Hematology
            ['Hematology', 'Bortezomib', 'AMY', 'ว.243', '2022-03-29', 'มะเร็งเม็ดเลือดขาว/ต่อมน้ำเหลือง', 'Bortezomib-AMY ว.243'],
            ['Hematology', 'Bortezomib', 'MM', 'ว.1551', '2022-12-20', 'มะเร็งเม็ดเลือดขาว/ต่อมน้ำเหลือง', 'Bortezomib-MM ว.1551'],
            ['Hematology', 'Dasatinib', 'CML', 'ว.185', '2024-03-29', 'มะเร็งเม็ดเลือดขาว/ต่อมน้ำเหลือง', 'Dasatinib-CML ว.185'],
            ['Hematology', 'Imatinib', 'CML', 'ว.34', '2018-01-19', 'มะเร็งเม็ดเลือดขาว/ต่อมน้ำเหลือง', 'Imatinib-CML ว.34'],
            ['Hematology', 'Imatinib / Dasatinib', 'ALL', 'ว.34', '2018-01-19', 'มะเร็งเม็ดเลือดขาว/ต่อมน้ำเหลือง', 'Imatinib-Dasatinib-ALL ว.34'],
            ['Hematology', 'Lenalidomide', 'MDS 5q-', 'ว.85', '2019-02-22', 'มะเร็งเม็ดเลือดขาว/ต่อมน้ำเหลือง', 'Lenalidomide-MDS 5q- ว.85'],
            ['Hematology', 'Lenalidomide', 'MM', 'ว.85', '2019-02-22', 'มะเร็งเม็ดเลือดขาว/ต่อมน้ำเหลือง', 'Lenalidomide-MM ว.85'],
            ['Hematology', 'Nilotinib', 'CML', 'ว.185', '2024-03-29', 'มะเร็งเม็ดเลือดขาว/ต่อมน้ำเหลือง', 'Nilotinib-CML ว.185'],
            ['Hematology', 'Olaparib', 'BRCA / OCPA', 'ว.915', '2026-11-16', 'มะเร็งรังไข่/นรีเวช', 'Olaparib ว.915'],
            ['Hematology', 'Ponatinib', 'CML', 'ว.442', '2020-09-17', 'มะเร็งเม็ดเลือดขาว/ต่อมน้ำเหลือง', 'Ponatinib-CML ว.442'],
            ['Hematology', 'Rituximab', 'CLL-SLL', 'ว.442', '2020-09-17', 'มะเร็งเม็ดเลือดขาว/ต่อมน้ำเหลือง', 'Rituximab-CLL-SLL ว.442'],
            ['Hematology', 'Rituximab', 'DLBCL', 'ว.243', '2022-03-29', 'มะเร็งเม็ดเลือดขาว/ต่อมน้ำเหลือง', 'Rituximab-DLBCL ว.243'],
            ['Hematology', 'Rituximab', 'FCL', 'ว.243', '2022-03-29', 'มะเร็งเม็ดเลือดขาว/ต่อมน้ำเหลือง', 'Rituximab-FCL ว.243'],
            ['Hematology', 'Rituximab', 'LPL', 'ว.243', '2022-03-29', 'มะเร็งเม็ดเลือดขาว/ต่อมน้ำเหลือง', 'Rituximab-LPL ว.243'],
            ['Hematology', 'Rituximab', 'MCL', 'ว.243', '2022-03-29', 'มะเร็งเม็ดเลือดขาว/ต่อมน้ำเหลือง', 'Rituximab-MCL ว.243'],
            ['Hematology', 'Rituximab', 'MZL', 'ว.243', '2022-03-29', 'มะเร็งเม็ดเลือดขาว/ต่อมน้ำเหลือง', 'Rituximab-MZL ว.243'],
            ['Hematology', 'Rituximab', 'pNHL ในเด็ก', 'ว.243', '2022-03-29', 'มะเร็งเม็ดเลือดขาว/ต่อมน้ำเหลือง', 'Rituximab-pNHL ในเด็ก ว.243'],
            ['Hematology', 'Ruxolitinib', 'PMF', 'ว.532', '2019-11-12', 'มะเร็งเม็ดเลือดขาว/ต่อมน้ำเหลือง', 'Ruxolitinib-PMF ว.532'],

            // Oncology
            ['Oncology', 'Abiraterone 250 mg', 'CRPC', 'ว.693', '2022-06-28', 'มะเร็งต่อมลูกหมาก/ไต', 'Abiraterone 250mg-CRPC ว.693'],
            ['Oncology', 'Abiraterone 1000 mg / Enzalutamide', 'CRPC', 'ว.693', '2022-06-28', 'มะเร็งต่อมลูกหมาก/ไต', 'Abiraterone 1000mg-Enzalutamide-CRPC ว.693'],
            ['Oncology', 'Atezolizumab', 'NSL', 'ว.340', '2019-07-12', 'มะเร็งปอด', 'Atezolizumab-NSL ว.340'],
            ['Oncology', 'Bevacizumab', 'CRC', 'ว.424', '2018-09-20', 'มะเร็งลำไส้ใหญ่และไส้ตรง', 'Bevacizumab-CRC ว.424'],
            ['Oncology', 'Bevacizumab', 'OVC', 'ว.424', '2018-09-20', 'มะเร็งรังไข่/นรีเวช', 'Bevacizumab-OVC ว.424'],
            ['Oncology', 'Brigatinib / Ceritinib', 'NSL', 'ว.185', '2024-03-29', 'มะเร็งปอด', 'Brigatinib-Ceritinib-NSL ว.185'],
            ['Oncology', 'Crizotinib', 'NSL', 'ว.185', '2024-03-29', 'มะเร็งปอด', 'Crizotinib-NSL ว.185'],
            ['Oncology', 'Durvalumab', 'NSL', 'ว.609', '2024-10-09', 'มะเร็งปอด', 'Durvalumab-NSL ว.609'],
            ['Oncology', 'Erlotinib / Gefitinib', 'NSL', 'ว.1287', '2021-12-28', 'มะเร็งปอด', 'Erlotinib-Gefitinib-NSL ว.1287'],
            ['Oncology', 'Imatinib', 'GIST', 'ว.34', '2018-01-19', 'มะเร็งกระเพาะอาหาร/GIST', 'Imatinib-GIST ว.34'],
            ['Oncology', 'Imatinib', 'GIST-DFSP', 'ว.1342', '2022-10-27', 'มะเร็งกระเพาะอาหาร/GIST', 'Imatinib-GIST-DFSP ว.1342'],
            ['Oncology', 'Lenvatinib', 'HCC', 'ว.62', '2023-01-26', 'มะเร็งตับและท่อน้ำดี', 'Lenvatinib-HCC ว.62'],
            ['Oncology', 'Lenvatinib', 'ThC', 'ว.62', '2023-01-26', 'มะเร็งไทรอยด์/ศีรษะและลำคอ', 'Lenvatinib-ThC ว.62'],
            ['Oncology', 'Lenvatinib / Sorafenib (อัตราเบิกจ่าย)', 'HCC / ThC', 'ว.62', '2023-01-26', 'มะเร็งตับและท่อน้ำดี', 'อัตราเบิกจ่ายค่ายา Lenvatinib-Sorafenib ว.62'],
            ['Oncology', 'Osimertinib', 'NSL', 'ว.1287', '2021-12-28', 'มะเร็งปอด', 'Osimertinib-NSL ว.1287'],
            ['Oncology', 'Panitumumab', 'CRC', 'ว.424', '2018-09-20', 'มะเร็งลำไส้ใหญ่และไส้ตรง', 'Panitumumab-CRC ว.424'],
            ['Oncology', 'Pazopanib', 'RCC', 'ว.424', '2018-09-20', 'มะเร็งต่อมลูกหมาก/ไต', 'Pazopanib-RCC ว.424'],
            ['Oncology', 'Pazopanib', 'STS', 'ว.424', '2018-09-20', 'อื่นๆ', 'Pazopanib-STS ว.424'],
            ['Oncology', 'Pembrolizumab', 'NSL-MMN', 'ว.375', '2024-06-27', 'มะเร็งปอด', 'Pembrolizumab-NSL-MMN ว.375'],
            ['Oncology', 'Sorafenib', 'HCC', 'ว.62', '2023-01-26', 'มะเร็งตับและท่อน้ำดี', 'Sorafenib-HCC ว.62'],
            ['Oncology', 'Sorafenib', 'ThC', 'ว.62', '2023-01-26', 'มะเร็งไทรอยด์/ศีรษะและลำคอ', 'Sorafenib-ThC ว.62'],
            ['Oncology', 'Sunitinib', 'GIST', 'ว.34', '2018-01-19', 'มะเร็งกระเพาะอาหาร/GIST', 'Sunitinib-GIST ว.34'],
            ['Oncology', 'Trastuzumab', 'GC', 'ว.1342', '2022-10-27', 'มะเร็งกระเพาะอาหาร/GIST', 'Trastuzumab-GC ว.1342'],
        ];

        foreach ($catalog as $idx => [$group, $drug, $indication, $docNo, $issuedDate, $cancerType, $title]) {
            $slug = strtolower(preg_replace('/[^a-zA-Z0-9]+/', '_', $group.'_'.$drug.'_'.$indication.'_'.($idx + 1)));
            $filename = trim($slug, '_').'.pdf';
            $category = str_contains($title, 'อัตราเบิกจ่าย')
                ? 'อัตราเบิกจ่ายค่ายาและเวชภัณฑ์'
                : 'แนวทางกำกับการเบิกจ่ายยาโครงการ OCPA';

            $pdfBytes = $this->buildSimplePdf([
                'InfoCOPS - Clinical Oncology Pharmacy Information Center',
                'CGD OCPA Guideline Sample PDF ('.$group.')',
                'Drug: '.$drug,
                'Indication: '.$indication,
                'Circular Ref: '.preg_replace('/[^A-Za-z0-9.\/ -]/', 'W', $docNo).' | Issued: '.$issuedDate,
                'Note: Replace this placeholder PDF with the official CGD document via Edit.',
            ]);

            $path = 'regulations/'.$filename;
            Storage::disk('public')->put($path, $pdfBytes);

            CgdRegulation::create([
                'document_number' => $docNo,
                'clinical_group' => $group,
                'title' => $title,
                'category' => $category,
                'cancer_type' => $cancerType,
                'indication_code' => $indication,
                'related_drugs' => $drug,
                'issued_date' => $issuedDate,
                'effective_date' => $issuedDate,
                'status' => 'active',
                'summary' => "แนวทางกำกับการเบิกจ่ายยา {$drug} สำหรับข้อบ่งชี้ {$indication} ตามหนังสือกรมบัญชีกลาง {$docNo} (ไฟล์ตัวอย่าง สามารถอัปโหลด PDF ฉบับจริงแทนที่ได้ผ่านปุ่มแก้ไข)",
                'file_path' => $path,
                'original_filename' => $filename,
                'file_size' => strlen($pdfBytes),
                'view_count' => 10 + ($idx % 25),
                'download_count' => 4 + ($idx % 12),
            ]);
        }
    }

    private function seedPatients(): void
    {
        if (PatientProfile::count() > 0) {
            return;
        }

        $p1 = PatientProfile::create([
            'hn' => '69001425',
            'cid_last4' => '4821',
            'prefix' => 'นาง',
            'first_name' => 'สมหญิง',
            'last_name' => 'ใจดี (ตัวอย่าง)',
            'birth_date' => '1971-05-14',
            'gender' => 'female',
            'weight_kg' => 58.0,
            'height_cm' => 158.0,
            'phone' => '081-234-5678',
            'rights_type' => 'ข้าราชการ/กรมบัญชีกลาง (OCPA)',
            'ocpa_pa_number' => 'OCPA-69-001842',
            'approval_start_date' => now()->subMonths(5)->toDateString(),
            'approval_expiry_date' => now()->addDays(14)->toDateString(),
            'cancer_diagnosis' => 'HER2-Positive Invasive Ductal Carcinoma of Breast',
            'icd10_code' => 'C50.9',
            'cancer_stage' => 'Stage III',
            'primary_drug' => 'Trastuzumab (Biosimilar)',
            'regimen_protocol' => 'Paclitaxel + Trastuzumab q3w x 17 cycles',
            'attending_physician' => 'พญ.กานดา มะเร็งวิทยา',
            'treatment_status' => 'active',
            'allergy_history' => null,
            'clinical_notes' => "HER2 IHC 3+, ER+/PR-\nBaseline LVEF 66% (ปกติ) นัดทำ Echo ซ้ำก่อน Cycle 5\nเตรียมเอกสารต่ออายุ OCPA ล่วงหน้าก่อนครบกำหนด",
        ]);

        $p1->medicationLogs()->createMany([
            [
                'cycle_number' => 'Cycle 1 (Loading)',
                'dispensed_date' => now()->subDays(63)->toDateString(),
                'drug_name' => 'Trastuzumab 8 mg/kg',
                'dose' => '464 mg IV infusion over 90 min',
                'estimated_cost' => 28500.00,
                'approval_ref' => 'OCPA-69-001842',
                'pharmacist_name' => 'ภญ.กนกวรรณ',
                'adverse_events' => 'ไม่มี Infusion reaction ทนยาได้ดี',
            ],
            [
                'cycle_number' => 'Cycle 2',
                'dispensed_date' => now()->subDays(42)->toDateString(),
                'drug_name' => 'Trastuzumab 6 mg/kg',
                'dose' => '348 mg IV infusion over 30 min',
                'estimated_cost' => 21400.00,
                'approval_ref' => 'OCPA-69-001842',
                'pharmacist_name' => 'ภญ.กนกวรรณ',
                'adverse_events' => 'ปกติ ไม่มีอาการเหนื่อยหอบ',
            ],
            [
                'cycle_number' => 'Cycle 3',
                'dispensed_date' => now()->subDays(21)->toDateString(),
                'drug_name' => 'Trastuzumab 6 mg/kg',
                'dose' => '348 mg IV infusion over 30 min',
                'estimated_cost' => 21400.00,
                'approval_ref' => 'OCPA-69-001842',
                'pharmacist_name' => 'ภก.ธนกร',
                'adverse_events' => 'LVEF 64%, ทนยาได้ดี',
            ],
        ]);

        $p2 = PatientProfile::create([
            'hn' => '69002891',
            'cid_last4' => '7309',
            'prefix' => 'นาย',
            'first_name' => 'วิชัย',
            'last_name' => 'สุขสันต์ (ตัวอย่าง)',
            'birth_date' => '1962-11-02',
            'gender' => 'male',
            'weight_kg' => 64.5,
            'height_cm' => 168.0,
            'phone' => '089-876-5432',
            'rights_type' => 'ข้าราชการ/กรมบัญชีกลาง (OCPA)',
            'ocpa_pa_number' => 'OCPA-69-002310',
            'approval_start_date' => now()->subMonths(2)->toDateString(),
            'approval_expiry_date' => now()->addDays(115)->toDateString(),
            'cancer_diagnosis' => 'EGFR-Mutated Non-Small Cell Lung Cancer (NSCLC)',
            'icd10_code' => 'C34.9',
            'cancer_stage' => 'Stage IV',
            'primary_drug' => 'Osimertinib 80 mg',
            'regimen_protocol' => 'Osimertinib 80 mg PO OD continuously',
            'attending_physician' => 'นพ.ศิริชัย อายุรศาสตร์มะเร็ง',
            'treatment_status' => 'active',
            'allergy_history' => 'Sulfonamides (ผื่นลมพิษ)',
            'clinical_notes' => 'EGFR Exon 19 deletion positive, QTc baseline 425 ms, ให้คำแนะนำการรับประทานยาต่อเนื่องและสังเกตอาการผื่น/ท้องเสียแล้ว',
        ]);

        $p2->medicationLogs()->createMany([
            [
                'cycle_number' => 'Month 1',
                'dispensed_date' => now()->subDays(30)->toDateString(),
                'drug_name' => 'Osimertinib 80 mg tab (#30)',
                'dose' => '80 mg PO once daily',
                'estimated_cost' => 135000.00,
                'approval_ref' => 'OCPA-69-002310',
                'pharmacist_name' => 'ภญ.กนกวรรณ',
                'adverse_events' => 'ผิวแห้งเล็กน้อย Grade 1 แนะนำทาโลชั่น',
            ],
            [
                'cycle_number' => 'Month 2',
                'dispensed_date' => now()->subDays(2)->toDateString(),
                'drug_name' => 'Osimertinib 80 mg tab (#30)',
                'dose' => '80 mg PO once daily',
                'estimated_cost' => 135000.00,
                'approval_ref' => 'OCPA-69-002310',
                'pharmacist_name' => 'ภญ.กนกวรรณ',
                'adverse_events' => 'Adherence 100%, CBC/LFT ปกติ',
            ],
        ]);

        PatientProfile::create([
            'hn' => '69003510',
            'cid_last4' => '1154',
            'prefix' => 'นางสาว',
            'first_name' => 'อรุณี',
            'last_name' => 'รักษ์สุขภาพ (ตัวอย่าง)',
            'birth_date' => '1978-08-22',
            'gender' => 'female',
            'weight_kg' => 52.0,
            'height_cm' => 160.0,
            'phone' => '086-555-1212',
            'rights_type' => 'หลักประกันสุขภาพแห่งชาติ สปสช. (UC)',
            'ocpa_pa_number' => 'NHSO-PA-69-0884',
            'approval_start_date' => null,
            'approval_expiry_date' => null,
            'cancer_diagnosis' => 'Diffuse Large B-Cell Lymphoma (CD20+)',
            'icd10_code' => 'C83.3',
            'cancer_stage' => 'Stage II',
            'primary_drug' => 'Rituximab',
            'regimen_protocol' => 'R-CHOP q21d x 6 cycles',
            'attending_physician' => 'พญ.นภัสสร โลหิตวิทยา',
            'treatment_status' => 'pending_approval',
            'allergy_history' => 'Penicillin (Anaphylaxis)',
            'clinical_notes' => 'อยู่ระหว่างยื่นใบขออนุมัติใช้ยา สปสช. พร้อมผล HBsAg / Anti-HBc (Negative) และผล CD20 positive',
        ]);

        PatientProfile::create([
            'hn' => '68009742',
            'cid_last4' => '9032',
            'prefix' => 'นาย',
            'first_name' => 'ประเสริฐ',
            'last_name' => 'มั่นคง (ตัวอย่าง)',
            'birth_date' => '1959-02-19',
            'gender' => 'male',
            'weight_kg' => 69.0,
            'height_cm' => 170.0,
            'phone' => '084-321-0099',
            'rights_type' => 'องค์กรปกครองส่วนท้องถิ่น (อปท.)',
            'ocpa_pa_number' => 'OCPA-LGO-68-4412',
            'approval_start_date' => now()->subMonths(6)->toDateString(),
            'approval_expiry_date' => now()->subDays(5)->toDateString(),
            'cancer_diagnosis' => 'Metastatic Colorectal Cancer (mCRC)',
            'icd10_code' => 'C18.9',
            'cancer_stage' => 'Stage IV',
            'primary_drug' => 'Bevacizumab',
            'regimen_protocol' => 'mFOLFOX6 + Bevacizumab q14d',
            'attending_physician' => 'นพ.ศิริชัย อายุรศาสตร์มะเร็ง',
            'treatment_status' => 'active',
            'allergy_history' => null,
            'clinical_notes' => 'รอผล CT chest/abdomen ประเมินตอบสนองเพื่อยื่นต่ออายุสิทธิ OCPA รอบถัดไป ตรวจ Urine protein dipstick ก่อนให้ยาทุกครั้ง',
        ]);
    }

    private function seedForms(): void
    {
        if (DownloadableForm::count() > 0) {
            return;
        }

        $forms = [
            [
                'form_code' => 'OCPA-CA-01',
                'title' => 'ใบขออนุมัติใช้ยารักษามะเร็งมูลค่าสูงในระบบ OCPA (กรมบัญชีกลาง)',
                'agency' => 'กรมบัญชีกลาง (OCPA)',
                'category' => 'ใบขออนุมัติใช้ยารักษามะเร็ง (PA/OCPA)',
                'drug_group' => 'ยามะเร็งมูลค่าสูงทุกรายการในระบบ OCPA',
                'version' => 'v2.4 (พ.ศ. 2569)',
                'description' => 'ใช้สำหรับขออนุมัติเริ่มใช้ยาครั้งแรกในระบบ OCPA แนบผลพยาธิวิทยา ผล Biomarker และลายเซ็นแพทย์ผู้เชี่ยวชาญ',
                'is_featured' => true,
                'download_count' => 54,
                'filename' => 'OCPA_CA_01_Request_Form.pdf',
                'pdf_lines' => [
                    'InfoCOPS - Downloadable Approval Form (Sample)',
                    'Form Code: OCPA-CA-01',
                    'Title: High-Cost Oncology Drug Approval Request Form (CGD OCPA)',
                    'Required Attachments: Pathology Report, Biomarker/IHC/Mutation, Staging CT',
                    'Note: Replace with your hospital/CGD official PDF, Word, or Excel file.',
                ],
            ],
            [
                'form_code' => 'NHSO-CA-01',
                'title' => 'ใบขออนุมัติใช้ยารักษามะเร็ง สปสช. (กลุ่มยามุ่งเป้าและชีววัตถุ)',
                'agency' => 'สปสช. (NHSO)',
                'category' => 'ใบขออนุมัติใช้ยารักษามะเร็ง (PA/OCPA)',
                'drug_group' => 'Trastuzumab, Rituximab, Imatinib, Erlotinib',
                'version' => 'v3.1 (พ.ศ. 2569)',
                'description' => 'แบบฟอร์มขออนุมัติเบิกจ่ายยารักษามะเร็งตามสิทธิหลักประกันสุขภาพแห่งชาติ (สปสช.) สำหรับหน่วยบริการรับส่งต่อโรคมะเร็ง',
                'is_featured' => true,
                'download_count' => 63,
                'filename' => 'NHSO_CA_01_Oncology_Drug_Approval.pdf',
                'pdf_lines' => [
                    'InfoCOPS - Downloadable Approval Form (Sample)',
                    'Form Code: NHSO-CA-01',
                    'Title: NHSO Oncology Drug Prior Approval Request Form',
                    'Target Drugs: Trastuzumab, Rituximab, Imatinib, Erlotinib',
                    'Note: Replace with the official NHSO template file via Edit.',
                ],
            ],
            [
                'form_code' => 'NHSO-HER2-02',
                'title' => 'แบบฟอร์มขออนุมัติและติดตามผลการใช้ยา Trastuzumab (สปสช.)',
                'agency' => 'สปสช. (NHSO)',
                'category' => 'ใบขออนุมัติใช้ยารักษามะเร็ง (PA/OCPA)',
                'drug_group' => 'Trastuzumab (HER2+ Breast Cancer)',
                'version' => 'v2.0 (พ.ศ. 2569)',
                'description' => 'สำหรับผู้ป่วยมะเร็งเต้านมระยะเริ่มต้นและระยะลุกลามที่มีผล HER2 positive พร้อมตารางบันทึกค่า LVEF',
                'is_featured' => true,
                'download_count' => 38,
                'filename' => 'NHSO_HER2_02_Trastuzumab_Form.pdf',
                'pdf_lines' => [
                    'InfoCOPS - Downloadable Approval Form (Sample)',
                    'Form Code: NHSO-HER2-02',
                    'Title: NHSO Trastuzumab Approval and LVEF Monitoring Form',
                    'Indication: HER2-Positive Breast Cancer (IHC 3+ or FISH+)',
                ],
            ],
            [
                'form_code' => 'OCPA-RENEW-03',
                'title' => 'แบบฟอร์มขอต่ออายุการใช้ยารักษามะเร็งในระบบ OCPA (ประเมินผลตอบสนอง)',
                'agency' => 'กรมบัญชีกลาง (OCPA)',
                'category' => 'แบบฟอร์มต่ออายุและประเมินผลการรักษา',
                'drug_group' => 'Osimertinib, Bevacizumab, Pertuzumab, Pembrolizumab',
                'version' => 'v1.8 (พ.ศ. 2569)',
                'description' => 'ใช้ยื่นก่อนวันหมดอายุอนุมัติ OCPA อย่างน้อย 14-30 วัน พร้อมแนบผลภาพถ่ายรังสีประเมินการตอบสนอง (CR/PR/SD)',
                'is_featured' => false,
                'download_count' => 29,
                'filename' => 'OCPA_RENEW_03_Continuation_Form.pdf',
                'pdf_lines' => [
                    'InfoCOPS - Downloadable Approval Form (Sample)',
                    'Form Code: OCPA-RENEW-03',
                    'Title: OCPA Oncology Drug Renewal & Response Assessment Form',
                    'Criteria: Attach RECIST evaluation showing CR, PR, or SD.',
                ],
            ],
            [
                'form_code' => 'J2-ONCO-01',
                'title' => 'แบบฟอร์มกำกับการใช้ยาบัญชี จ(2) กลุ่มยารักษามะเร็งมูลค่าสูง',
                'agency' => 'ยาบัญชี จ(2) / อย.',
                'category' => 'แบบฟอร์มกำกับการใช้ยาบัญชี จ(2)',
                'drug_group' => 'ยาบัญชี จ(2) โรคมะเร็งและโลหิตวิทยา',
                'version' => 'v2.2 (พ.ศ. 2569)',
                'description' => 'แบบฟอร์มตรวจสอบเกณฑ์ความถูกต้องตามเงื่อนไขบัญชียาหลักแห่งชาติ บัญชี จ(2) ก่อนอนุมัติสั่งจ่าย',
                'is_featured' => false,
                'download_count' => 24,
                'filename' => 'J2_ONCO_01_Checklist.pdf',
                'pdf_lines' => [
                    'InfoCOPS - Downloadable Approval Form (Sample)',
                    'Form Code: J2-ONCO-01',
                    'Title: National List of Essential Medicines (NLEM) J(2) Oncology Form',
                ],
            ],
            [
                'form_code' => 'COPS-TKI-01',
                'title' => 'เอกสารให้คำปรึกษาผู้ป่วยและการจัดการอาการไม่พึงประสงค์จากยามุ่งเป้าชนิดรับประทาน (Oral TKI)',
                'agency' => 'หน่วยเภสัชมะเร็งวิทยาคลินิก',
                'category' => 'เอกสารให้คำปรึกษาผู้ป่วย (Counseling)',
                'drug_group' => 'Osimertinib, Gefitinib, Erlotinib, Imatinib',
                'version' => 'v1.2 (พ.ศ. 2569)',
                'description' => 'คู่มือสำหรับเภสัชกรแจกผู้ป่วยและญาติ แนะนำวิธีรับประทาน การเก็บรักษา ปฏิกิริยาระหว่างยา และอาการที่ต้องมาพบแพทย์ก่อนนัด',
                'is_featured' => false,
                'download_count' => 17,
                'filename' => 'COPS_TKI_01_Patient_Counseling.pdf',
                'pdf_lines' => [
                    'InfoCOPS - Clinical Oncology Pharmacy Counseling Sheet (Sample)',
                    'Form Code: COPS-TKI-01',
                    'Title: Oral Targeted Therapy (TKI) Patient Counseling Guide',
                    'Topics: Dosing schedule, Drug-Food Interactions, Side Effect Management',
                ],
            ],
        ];

        foreach ($forms as $form) {
            $pdfBytes = $this->buildSimplePdf($form['pdf_lines']);
            $path = 'forms/'.$form['filename'];
            Storage::disk('public')->put($path, $pdfBytes);

            DownloadableForm::create([
                'form_code' => $form['form_code'],
                'title' => $form['title'],
                'agency' => $form['agency'],
                'category' => $form['category'],
                'drug_group' => $form['drug_group'],
                'version' => $form['version'],
                'description' => $form['description'],
                'file_path' => $path,
                'original_filename' => $form['filename'],
                'file_extension' => 'pdf',
                'file_size' => strlen($pdfBytes),
                'download_count' => $form['download_count'],
                'is_featured' => $form['is_featured'],
            ]);
        }
    }

    private function seedHighCostDrugs(): void
    {
        if (HighCostDrug::count() > 0) {
            return;
        }

        // รายการยาหลักที่มี Checklist ข้อบ่งชี้ละเอียด + รายการยาตามบัญชี ว.34 (สิ่งที่ส่งมาด้วย 3 ลงวันที่ 19 ม.ค. 2561)
        $detailedDrugs = [
            // Non-W.34 (ไม่มีในสิ่งที่ส่งมาด้วย 3 ว.34 -> สิทธิเบิกได้เบิกผ่านระบบจ่ายตรง)
            [
                'drug_code' => 'HC-TAG-2019',
                'generic_name' => 'Osimertinib',
                'trade_name' => 'Tagrisso®',
                'strength_options' => '80 mg/day, 40 mg/day',
                'clinical_group' => 'Oncology',
                'is_w34_listed' => false,
                'w34_note' => 'ไม่มีในรายการสิ่งที่ส่งมาด้วย 3 ว.34 — สิทธิเบิกได้เบิกผ่านระบบจ่ายตรง (กรณีไม่เข้า OCPA)',
                'estimated_monthly_cost' => 135000.00,
                'max_approval_months' => 6,
                'indication_header' => 'สำหรับผู้ป่วย Advance stage Non-small cell lung cancer ที่มีข้อบ่งชี้ดังนี้',
                'indication_criteria' => [
                    'ใช้เป็นยาขนานที่ 2 ในผู้ป่วยที่ไม่ตอบสนองด้วยยา Gefitinib หรือ Erlotinib หรือ Afatinib',
                    'มีผลการตรวจ EGFR mutation ชนิด T790M เป็นบวก',
                    'ใช้เป็น Monotherapy เท่านั้น',
                    'ECOG performance status 0-2, ECOG 3 ต้องเป็นจากโรคมะเร็งปอด',
                ],
                'default_cpg_ref' => 'NCCN Guidelines NSCLC / แนวทางเวชปฏิบัติมะเร็งปอด',
            ],
            [
                'drug_code' => 'HC-PAL-2024',
                'generic_name' => 'Palbociclib',
                'trade_name' => 'Ibrance®',
                'strength_options' => '125 mg/day (21d on / 7d off), 100 mg/day, 75 mg/day',
                'clinical_group' => 'Breast',
                'is_w34_listed' => false,
                'w34_note' => 'ไม่มีในรายการสิ่งที่ส่งมาด้วย 3 ว.34 — สิทธิเบิกได้เบิกผ่านระบบจ่ายตรง',
                'estimated_monthly_cost' => 72000.00,
                'max_approval_months' => 6,
                'indication_header' => 'สำหรับผู้ป่วยมะเร็งเต้านมระยะลุกลาม (HR+/HER2- MBC) ที่มีข้อบ่งชี้ดังนี้',
                'indication_criteria' => [
                    'ผลพยาธิวิทยา HR positive (ER+ และ/หรือ PR+) และ HER2 negative',
                    'ใช้ร่วมกับ Aromatase Inhibitor หรือ Fulvestrant ตามแนวทางมาตรฐาน',
                    'ECOG performance status 0-2 และผล CBC/LFT อยู่ในเกณฑ์ปลอดภัย',
                ],
                'default_cpg_ref' => 'NCCN Breast Cancer Guidelines',
            ],
            [
                'drug_code' => 'HC-TDXD-2025',
                'generic_name' => 'Trastuzumab deruxtecan',
                'trade_name' => 'Enhertu®',
                'strength_options' => '5.4 mg/kg IV q3w, 6.4 mg/kg IV q3w',
                'clinical_group' => 'Breast',
                'is_w34_listed' => false,
                'w34_note' => 'ไม่มีในรายการสิ่งที่ส่งมาด้วย 3 ว.34 — สิทธิเบิกได้เบิกผ่านระบบจ่ายตรง',
                'estimated_monthly_cost' => 168000.00,
                'max_approval_months' => 6,
                'indication_header' => 'สำหรับผู้ป่วย HER2+ หรือ HER2-low Breast Cancer ที่ดื้อต่อการรักษาก่อนหน้า',
                'indication_criteria' => [
                    'มีผลยืนยัน HER2 IHC 3+ / ISH+ หรือ HER2-low (IHC 1+ / 2+ ISH-)',
                    'เคยได้รับยาต้าน HER2 หรือเคมีบำบัดมาก่อนอย่างน้อย 1 ขนาน',
                    'LVEF >= 50% และไม่มีประวัติ Interstitial Lung Disease (ILD)',
                ],
                'default_cpg_ref' => 'NCCN Breast Cancer / DESTINY-Breast Protocol',
            ],
            [
                'drug_code' => 'HC-OLA-2025',
                'generic_name' => 'Olaparib',
                'trade_name' => 'Lynparza®',
                'strength_options' => '300 mg PO BID, 250 mg PO BID',
                'clinical_group' => 'Oncology',
                'is_w34_listed' => false,
                'w34_note' => 'ไม่มีในรายการสิ่งที่ส่งมาด้วย 3 ว.34 — สิทธิเบิกได้เบิกผ่านระบบจ่ายตรง',
                'estimated_monthly_cost' => 118000.00,
                'max_approval_months' => 6,
                'indication_header' => 'สำหรับผู้ป่วยมะเร็งรังไข่/เต้านมที่มีการกลายพันธุ์ยีน BRCA1/2',
                'indication_criteria' => [
                    'มีผลตรวจ Germline หรือ Somatic BRCA1/2 mutation เป็นบวก',
                    'ตอบสนองต่อ Platinum-based chemotherapy (CR หรือ PR) สำหรับ Maintenance therapy',
                    'ECOG performance status 0-2',
                ],
                'default_cpg_ref' => 'NCCN Ovarian & Breast Cancer Guidelines',
            ],
            [
                'drug_code' => 'HC-LEN-2025',
                'generic_name' => 'Lenvatinib',
                'trade_name' => 'Lenvima®',
                'strength_options' => '12 mg/day, 8 mg/day, 24 mg/day',
                'clinical_group' => 'Oncology',
                'is_w34_listed' => false,
                'w34_note' => 'ไม่มีในรายการสิ่งที่ส่งมาด้วย 3 ว.34 — สิทธิเบิกได้เบิกผ่านระบบจ่ายตรง',
                'estimated_monthly_cost' => 65000.00,
                'max_approval_months' => 6,
                'indication_header' => 'สำหรับผู้ป่วย Unresectable HCC หรือ Differentiated Thyroid Cancer',
                'indication_criteria' => [
                    'Child-Pugh Class A (กรณี HCC) หรือ Radioactive iodine-refractory DTC',
                    'ECOG performance status 0-1',
                ],
                'default_cpg_ref' => 'NCCN Hepatobiliary / Thyroid Guidelines',
            ],
            [
                'drug_code' => 'HC-DUR-2025',
                'generic_name' => 'Durvalumab',
                'trade_name' => 'Imfinzi®',
                'strength_options' => '10 mg/kg IV q2w, 1500 mg IV q4w',
                'clinical_group' => 'Oncology',
                'is_w34_listed' => false,
                'w34_note' => 'ไม่มีในรายการสิ่งที่ส่งมาด้วย 3 ว.34 — สิทธิเบิกได้เบิกผ่านระบบจ่ายตรง',
                'estimated_monthly_cost' => 142000.00,
                'max_approval_months' => 6,
                'indication_header' => 'สำหรับผู้ป่วย Unresectable Stage III NSCLC หรือ Biliary Tract Cancer',
                'indication_criteria' => [
                    'ไม่พบ Disease progression หลังได้รับ Concurrent chemoradiation (Stage III NSCLC)',
                    'ECOG performance status 0-1',
                ],
                'default_cpg_ref' => 'NCCN NSCLC / PACIFIC Protocol',
            ],

            // W.34 Annex 3 — Detailed entries for high-volume drugs
            [
                'drug_code' => 'W34-ONC-14',
                'generic_name' => 'Pembrolizumab',
                'trade_name' => 'Keytruda®',
                'strength_options' => '200 mg IV q3w, 400 mg IV q6w',
                'clinical_group' => 'Oncology',
                'is_w34_listed' => true,
                'w34_note' => 'ว.34 สิ่งที่ส่งมาด้วย 3 (มะเร็ง #14) — สิทธิเบิกได้ให้ชำระเงินไปเบิกคืนต้นสังกัด',
                'estimated_monthly_cost' => 145000.00,
                'max_approval_months' => 6,
                'indication_header' => 'สำหรับผู้ป่วยมะเร็งระยะลุกลามที่มีข้อบ่งชี้ Immunotherapy ดังนี้',
                'indication_criteria' => [
                    'มีผลตรวจ PD-L1 TPS / CPS หรือ MSI-H / dMMR เป็นบวกตามข้อบ่งชี้ที่ขึ้นทะเบียน อย.',
                    'ECOG performance status 0-1 และไม่มีข้อห้ามทางภูมิคุ้มกัน (Active autoimmune disease)',
                    'ได้รับการประเมินความคุ้มค่าและเป็นไปตามแนวทาง CPG / Protocol',
                ],
                'default_cpg_ref' => 'NCCN Immunotherapy Protocol',
            ],
            [
                'drug_code' => 'W34-ONC-15',
                'generic_name' => 'Pertuzumab',
                'trade_name' => 'Perjeta®',
                'strength_options' => '840 mg loading -> 420 mg IV q3w',
                'clinical_group' => 'Breast',
                'is_w34_listed' => true,
                'w34_note' => 'ว.34 สิ่งที่ส่งมาด้วย 3 (มะเร็ง #15) — สิทธิเบิกได้ให้ชำระเงินไปเบิกคืนต้นสังกัด',
                'estimated_monthly_cost' => 98000.00,
                'max_approval_months' => 6,
                'indication_header' => 'สำหรับผู้ป่วย HER2-Positive Breast Cancer (EBC / MBC)',
                'indication_criteria' => [
                    'ผลตรวจ HER2 IHC 3+ หรือ ISH/FISH positive',
                    'ใช้ร่วมกับ Trastuzumab และเคมีบำบัดตามแนวทางมาตรฐาน',
                    'Baseline LVEF >= 50-55%',
                ],
                'default_cpg_ref' => 'NCCN Breast Cancer HER2+ Protocol',
            ],
            [
                'drug_code' => 'W34-ONC-21',
                'generic_name' => 'Trastuzumab Emtansine',
                'trade_name' => 'Kadcyla® (T-DM1)',
                'strength_options' => '3.6 mg/kg IV q3w',
                'clinical_group' => 'Breast',
                'is_w34_listed' => true,
                'w34_note' => 'ว.34 สิ่งที่ส่งมาด้วย 3 (มะเร็ง #21) — สิทธิเบิกได้ให้ชำระเงินไปเบิกคืนต้นสังกัด',
                'estimated_monthly_cost' => 115000.00,
                'max_approval_months' => 6,
                'indication_header' => 'สำหรับผู้ป่วย HER2-Positive Breast Cancer (Residual disease / MBC)',
                'indication_criteria' => [
                    'ผลยืนยัน HER2 positive และเคยได้รับ Trastuzumab + Taxane มาก่อน',
                    'Baseline LVEF >= 50% และผลตับ/เกล็ดเลือดอยู่ในเกณฑ์ปลอดภัย',
                ],
                'default_cpg_ref' => 'NCCN Breast Cancer / KATHERINE-EMILIA Protocol',
            ],
        ];

        foreach ($detailedDrugs as $d) {
            HighCostDrug::create($d);
        }

        // รายการยาตามหนังสือ ว.34 สิ่งที่ส่งมาด้วย 3 (ลงวันที่ 19 มกราคม 2561) ครบทุกรายการ
        $w34Annex3 = [
            // มะเร็ง (Oncology) — ที่ยังไม่ได้สร้างใน $detailedDrugs
            ['W34-ONC-01', 'Afatinib', 'Giotrif®', 'Oncology', '40 mg/day, 30 mg/day', 'ว.34 สิ่งที่ส่งมาด้วย 3 (มะเร็ง #1) — ชำระเงินไปเบิกคืน'],
            ['W34-ONC-02', 'Aflibercept', 'Zaltrap®', 'Oncology', '4 mg/kg IV q2w', 'ว.34 สิ่งที่ส่งมาด้วย 3 (มะเร็ง #2) — ชำระเงินไปเบิกคืน'],
            ['W34-ONC-03', 'Atezolizumab', 'Tecentriq®', 'Oncology', '1200 mg IV q3w', 'ว.34 สิ่งที่ส่งมาด้วย 3 (มะเร็ง #3) — ชำระเงินไปเบิกคืน'],
            ['W34-ONC-04', 'Cabazitaxel', 'Jevtana®', 'Oncology', '20-25 mg/m² IV q3w', 'ว.34 สิ่งที่ส่งมาด้วย 3 (มะเร็ง #4) — ชำระเงินไปเบิกคืน'],
            ['W34-ONC-05', 'Darbepoetin alfa', 'Aranesp® / Nesp®', 'Oncology', '500 mcg SC q3w', 'ว.34 สิ่งที่ส่งมาด้วย 3 (มะเร็ง #5 & โลหิตวิทยา #9) — ชำระเงินไปเบิกคืน'],
            ['W34-ONC-06', 'Degarelix', 'Firmagon®', 'Oncology', '240 mg loading -> 80 mg SC q4w', 'ว.34 สิ่งที่ส่งมาด้วย 3 (มะเร็ง #6) — ชำระเงินไปเบิกคืน'],
            ['W34-ONC-07', 'Denosumab', 'Xgeva®', 'Oncology', '120 mg SC q4w', 'ว.34 สิ่งที่ส่งมาด้วย 3 (มะเร็ง #7) — ชำระเงินไปเบิกคืน'],
            ['W34-ONC-08', 'Erlotinib', 'Tarceva® / Generic', 'Oncology', '150 mg/day, 100 mg/day', 'ว.34 สิ่งที่ส่งมาด้วย 3 (มะเร็ง #8) — ชำระเงินไปเบิกคืน (ผู้ป่วยเดิม OCPA คงสิทธิจนครบรอบ)'],
            ['W34-ONC-09', 'Ipilimumab', 'Yervoy®', 'Oncology', '3 mg/kg IV q3w, 1 mg/kg IV q6w', 'ว.34 สิ่งที่ส่งมาด้วย 3 (มะเร็ง #9) — ชำระเงินไปเบิกคืน'],
            ['W34-ONC-10', 'Nab-paclitaxel', 'Abraxane®', 'Oncology', '100-125 mg/m² IV D1,8,15', 'ว.34 สิ่งที่ส่งมาด้วย 3 (มะเร็ง #10) — ชำระเงินไปเบิกคืน'],
            ['W34-ONC-11', 'Nintedanib', 'Vargatef® / Ofev®', 'Oncology', '200 mg PO BID', 'ว.34 สิ่งที่ส่งมาด้วย 3 (มะเร็ง #11) — ชำระเงินไปเบิกคืน'],
            ['W34-ONC-12', 'Nivolumab', 'Opdivo®', 'Oncology', '240 mg IV q2w, 480 mg IV q4w', 'ว.34 สิ่งที่ส่งมาด้วย 3 (มะเร็ง #12 & โลหิตวิทยา #11) — ชำระเงินไปเบิกคืน'],
            ['W34-ONC-13', 'PEG-filgrastim', 'Neulasta® / Peglasta®', 'Oncology', '6 mg SC per cycle', 'ว.34 สิ่งที่ส่งมาด้วย 3 (มะเร็ง #13 & โลหิตวิทยา #14) — ชำระเงินไปเบิกคืน'],
            ['W34-ONC-16', 'Radium-223', 'Xofigo®', 'Oncology', '55 kBq/kg IV q4w x 6', 'ว.34 สิ่งที่ส่งมาด้วย 3 (มะเร็ง #16) — ชำระเงินไปเบิกคืน'],
            ['W34-ONC-17', 'Ramucirumab', 'Cyramza®', 'Oncology', '8 mg/kg IV q2w', 'ว.34 สิ่งที่ส่งมาด้วย 3 (มะเร็ง #17) — ชำระเงินไปเบิกคืน'],
            ['W34-ONC-18', 'Regorafenib', 'Stivarga®', 'Oncology', '160 mg/day (21d on / 7d off)', 'ว.34 สิ่งที่ส่งมาด้วย 3 (มะเร็ง #18) — ชำระเงินไปเบิกคืน'],
            ['W34-ONC-19', 'Sorafenib', 'Nexavar® / Generic', 'Oncology', '400 mg PO BID', 'ว.34 สิ่งที่ส่งมาด้วย 3 (มะเร็ง #19) — ชำระเงินไปเบิกคืน'],
            ['W34-ONC-20', 'Temsirolimus', 'Torisel®', 'Oncology', '25 mg IV weekly', 'ว.34 สิ่งที่ส่งมาด้วย 3 (มะเร็ง #20) — ชำระเงินไปเบิกคืน'],
            ['W34-ONC-22', 'Vinorelbine oral', 'Navelbine® Oral', 'Oncology', '60-80 mg/m² PO D1,8', 'ว.34 สิ่งที่ส่งมาด้วย 3 (มะเร็ง #22) — ชำระเงินไปเบิกคืน'],

            // โลหิตวิทยา (Hematology)
            ['W34-HEM-01', 'Alemtuzumab', 'MabCampath®', 'Hematology', '30 mg IV/SC 3x/week', 'ว.34 สิ่งที่ส่งมาด้วย 3 (โลหิตวิทยา #1) — ชำระเงินไปเบิกคืน'],
            ['W34-HEM-02', 'Azacitidine', 'Vidaza® / Generic', 'Hematology', '75 mg/m² SC/IV D1-7 q28d', 'ว.34 สิ่งที่ส่งมาด้วย 3 (โลหิตวิทยา #2) — ชำระเงินไปเบิกคืน'],
            ['W34-HEM-03', 'Basiliximab', 'Simulect®', 'Hematology', '20 mg IV D0 & D4', 'ว.34 สิ่งที่ส่งมาด้วย 3 (โลหิตวิทยา #3) — ชำระเงินไปเบิกคืน'],
            ['W34-HEM-04', 'Bendamustine Hydrochloride', 'Ribomustin® / Generic', 'Hematology', '90 mg/m² IV D1-2 q28d', 'ว.34 สิ่งที่ส่งมาด้วย 3 (โลหิตวิทยา #4) — ชำระเงินไปเบิกคืน'],
            ['W34-HEM-05', 'Brentuximab', 'Adcetris®', 'Hematology', '1.8 mg/kg IV q3w', 'ว.34 สิ่งที่ส่งมาด้วย 3 (โลหิตวิทยา #5) — ชำระเงินไปเบิกคืน'],
            ['W34-HEM-06', 'Carfilzomib', 'Kyprolis®', 'Hematology', '20/27 mg/m² IV', 'ว.34 สิ่งที่ส่งมาด้วย 3 (โลหิตวิทยา #6) — ชำระเงินไปเบิกคืน'],
            ['W34-HEM-07', 'Clofarabine', 'Evoltra®', 'Hematology', '52 mg/m² IV D1-5', 'ว.34 สิ่งที่ส่งมาด้วย 3 (โลหิตวิทยา #7) — ชำระเงินไปเบิกคืน'],
            ['W34-HEM-08', 'Daratumumab', 'Darzalex®', 'Hematology', '16 mg/kg IV / 1800 mg SC', 'ว.34 สิ่งที่ส่งมาด้วย 3 (โลหิตวิทยา #8) — ชำระเงินไปเบิกคืน'],
            ['W34-HEM-10', 'Decitabine', 'Dacogen®', 'Hematology', '20 mg/m² IV D1-5 q28d', 'ว.34 สิ่งที่ส่งมาด้วย 3 (โลหิตวิทยา #10) — ชำระเงินไปเบิกคืน'],
            ['W34-HEM-12', 'Obinutuzumab', 'Gazyva®', 'Hematology', '1000 mg IV per protocol', 'ว.34 สิ่งที่ส่งมาด้วย 3 (โลหิตวิทยา #12) — ชำระเงินไปเบิกคืน'],
            ['W34-HEM-13', 'Plerixafor', 'Mozobil®', 'Hematology', '0.24 mg/kg SC', 'ว.34 สิ่งที่ส่งมาด้วย 3 (โลหิตวิทยา #13) — ชำระเงินไปเบิกคืน'],
            ['W34-HEM-15', 'Pomalidomide', 'Pomalyst®', 'Hematology', '4 mg PO OD D1-21 q28d', 'ว.34 สิ่งที่ส่งมาด้วย 3 (โลหิตวิทยา #15) — ชำระเงินไปเบิกคืน'],
            ['W34-HEM-16', 'Ponatinib', 'Iclusig®', 'Hematology', '45 mg/day, 30 mg/day, 15 mg/day', 'ว.34 สิ่งที่ส่งมาด้วย 3 (โลหิตวิทยา #16) — ชำระเงินไปเบิกคืน'],
            ['W34-HEM-17', 'Pralatrexate', 'Folotyn®', 'Hematology', '30 mg/m² IV weekly x 6/7w', 'ว.34 สิ่งที่ส่งมาด้วย 3 (โลหิตวิทยา #17) — ชำระเงินไปเบิกคืน'],
            ['W34-HEM-18', 'Romiplostim', 'Nplate®', 'Hematology', '1-10 mcg/kg SC weekly', 'ว.34 สิ่งที่ส่งมาด้วย 3 (โลหิตวิทยา #18) — ชำระเงินไปเบิกคืน'],
            ['W34-HEM-19', 'Ruxolitinib', 'Jakavi®', 'Hematology', '20 mg BID, 15 mg BID, 10 mg BID', 'ว.34 สิ่งที่ส่งมาด้วย 3 (โลหิตวิทยา #19) — ชำระเงินไปเบิกคืน'],
        ];

        foreach ($w34Annex3 as [$code, $generic, $trade, $group, $strength, $note]) {
            HighCostDrug::create([
                'drug_code' => $code,
                'generic_name' => $generic,
                'trade_name' => $trade,
                'strength_options' => $strength,
                'clinical_group' => $group,
                'is_w34_listed' => true,
                'w34_note' => $note,
                'max_approval_months' => 6,
                'indication_header' => "ข้อบ่งชี้การใช้ยา {$generic} ({$trade}) ตามแนวทาง CPG / ข้อบ่งชี้ที่ขึ้นทะเบียน อย.",
                'indication_criteria' => [
                    'สั่งใช้ตามข้อบ่งชี้ที่ขึ้นทะเบียนกับสำนักงานคณะกรรมการอาหารและยา (อย.)',
                    'เป็นไปตามแนวทางเวชปฏิบัติ (CPG) หรือ Protocol ของโรงพยาบาล',
                    'ECOG performance status 0-2 และผล Lab อยู่ในเกณฑ์ปลอดภัย',
                ],
                'default_cpg_ref' => 'NCCN / Thai Oncology & Hematology CPG',
                'is_active' => true,
            ]);
        }
    }

    private function seedSampleDrugRequests(): void
    {
        if (DrugApprovalRequest::count() > 0) {
            return;
        }

        $physician = User::where('username', 'physician')->first();
        $c1 = User::where('username', 'committee1')->first(); // กรรมการฝ่ายแพทย์
        $c2 = User::where('username', 'committee2')->first(); // กรรมการฝ่ายเภสัชกร
        $exec = User::where('username', 'executive')->first();

        $pembro = HighCostDrug::where('drug_code', 'W34-ONC-14')->first();
        $osimertinib = HighCostDrug::where('drug_code', 'HC-TAG-2019')->first();
        $palbo = HighCostDrug::where('drug_code', 'HC-PAL-2024')->first();

        if (! $physician || ! $osimertinib || ! $pembro || ! $palbo) {
            return;
        }

        // Case 1: ข้าราชการนอก OCPA + Pembrolizumab (อยู่ใน ว.34 -> ชำระเงินไปเบิกคืน) — แพทย์อนุมัติแล้ว รอเภสัชกร (committee2)
        $r1 = DrugApprovalRequest::create([
            'request_number' => 'DUE-'.(now()->year + 543).'-0001',
            'requested_by_user_id' => $physician->id,
            'high_cost_drug_id' => $pembro->id,
            'hn' => '69004120',
            'patient_name' => 'นายสมบัติ ตัวอย่างที่หนึ่ง',
            'gender' => 'male',
            'weight_kg' => 62.0,
            'height_cm' => 167.0,
            'rights_type' => 'ข้าราชการ/กรมบัญชีกลาง (นอกระบบ OCPA)',
            'payment_classification' => DrugApprovalRequest::PAY_W34_REIMBURSE,
            'is_w34_snapshot' => true,
            'cancer_diagnosis' => 'Metastatic NSCLC (PD-L1 TPS 75%, EGFR/ALK negative)',
            'cancer_stage' => 'Stage IV',
            'checked_indications' => $pembro->indication_criteria,
            'requested_dose' => '200 mg IV q3w',
            'monthly_cost' => 145000.00,
            'requested_months' => 6,
            'estimated_total_cost' => 870000.00,
            'planned_start_date' => now()->addDays(5)->toDateString(),
            'request_type' => 'initial',
            'ned_reason' => 'C',
            'cpg_protocol_reference' => 'NCCN NSCLC Immunotherapy Protocol',
            'clinical_justification' => 'PD-L1 TPS 75%, ECOG 1, ไม่มีประวัติ Autoimmune disease (ยานี้อยู่ในบัญชี ว.34 สิทธิข้าราชการชำระเงินไปเบิกคืน)',
            'physician_name' => $physician->name,
            'physician_license_no' => $physician->license_number,
            'physician_specialty' => $physician->specialty,
            'requested_date' => now()->subDays(2)->toDateString(),
            'status' => DrugApprovalRequest::STATUS_PENDING_COMMITTEE,
            'required_committee_approvals' => 2,
            'review_round' => 1,
        ]);

        $r1->dueHistories()->create([
            'line_of_therapy' => 1,
            'previous_drug_regimen' => 'ไม่เคยได้รับยารักษามะเร็งมาก่อน (1st-line therapy)',
            'duration_or_cycles' => '-',
            'treatment_response' => '-',
            'reason_for_discontinuation' => '-',
            'adverse_events_notes' => 'Baseline CBC/LFT/TFT ปกติ',
        ]);

        if ($c1) {
            DrugRequestCommitteeReview::create([
                'drug_approval_request_id' => $r1->id,
                'reviewer_user_id' => $c1->id,
                'reviewer_committee_type' => User::COMMITTEE_PHYSICIAN,
                'review_round' => 1,
                'is_data_complete' => true,
                'is_cpg_compliant' => true,
                'decision' => 'approved',
                'comment' => 'ข้อมูล DUE และผล PD-L1 ครบถ้วน สอดคล้องตาม CPG เห็นควรอนุมัติ (รอกรรมการฝ่ายเภสัชกร)',
                'reviewed_at' => now()->subDay(),
            ]);
        }

        // Case 2: ข้าราชการนอก OCPA + Osimertinib (ไม่มีใน ว.34 -> เบิกผ่านระบบจ่ายตรง) — ผ่านกรรมการ แพทย์ 1 + เภสัชกร 1 แล้ว! (พิมพ์ได้ทันที)
        $r2 = DrugApprovalRequest::create([
            'request_number' => 'DUE-'.(now()->year + 543).'-0002',
            'requested_by_user_id' => $physician->id,
            'high_cost_drug_id' => $osimertinib->id,
            'hn' => '69005288',
            'patient_name' => 'นางวรรณา ตัวอย่างที่สอง',
            'gender' => 'female',
            'weight_kg' => 54.0,
            'height_cm' => 156.0,
            'rights_type' => 'ข้าราชการ/กรมบัญชีกลาง (นอกระบบ OCPA)',
            'payment_classification' => DrugApprovalRequest::PAY_DIRECT_BILLING,
            'is_w34_snapshot' => false,
            'cancer_diagnosis' => 'Advance stage Non-small cell lung cancer (EGFR T790M+)',
            'cancer_stage' => 'Stage IV',
            'checked_indications' => $osimertinib->indication_criteria,
            'requested_dose' => '80 mg/day',
            'monthly_cost' => 135000.00,
            'requested_months' => 6,
            'estimated_total_cost' => 810000.00,
            'planned_start_date' => now()->addDays(3)->toDateString(),
            'request_type' => 'initial',
            'ned_reason' => 'B',
            'cpg_protocol_reference' => 'NCCN Guidelines NSCLC v2026',
            'clinical_justification' => 'Progressive disease หลังได้รับ Gefitinib 11 เดือน, ผลตรวจ EGFR T790M positive, ECOG 1',
            'physician_name' => $physician->name,
            'physician_license_no' => $physician->license_number,
            'physician_specialty' => $physician->specialty,
            'requested_date' => now()->subDays(4)->toDateString(),
            'status' => DrugApprovalRequest::STATUS_COMMITTEE_APPROVED,
            'required_committee_approvals' => 2,
            'review_round' => 1,
        ]);

        $r2->dueHistories()->create([
            'line_of_therapy' => 1,
            'previous_drug_regimen' => 'Gefitinib 250 mg PO OD',
            'duration_or_cycles' => '11 เดือน',
            'treatment_response' => 'PR -> PD',
            'reason_for_discontinuation' => 'Disease progression พบ EGFR T790M mutation',
            'adverse_events_notes' => 'ผื่นสิว Grade 1',
        ]);

        if ($c1) {
            DrugRequestCommitteeReview::create([
                'drug_approval_request_id' => $r2->id,
                'reviewer_user_id' => $c1->id,
                'reviewer_committee_type' => User::COMMITTEE_PHYSICIAN,
                'review_round' => 1,
                'is_data_complete' => true,
                'is_cpg_compliant' => true,
                'decision' => 'approved',
                'comment' => 'ยืนยันข้อบ่งชี้ T790M+ ตาม CPG เห็นควรอนุมัติ',
                'reviewed_at' => now()->subDays(2),
            ]);
        }
        if ($c2) {
            DrugRequestCommitteeReview::create([
                'drug_approval_request_id' => $r2->id,
                'reviewer_user_id' => $c2->id,
                'reviewer_committee_type' => User::COMMITTEE_PHARMACIST,
                'review_round' => 1,
                'is_data_complete' => true,
                'is_cpg_compliant' => true,
                'decision' => 'approved',
                'comment' => 'ตรวจสอบประวัติยาเดิม DUE และขนาดยาครบถ้วน เห็นควรอนุมัติ',
                'reviewed_at' => now()->subDays(2),
            ]);
        }

        // Case 3: สปสช. (UC) -> ชำระเงินเองทุกกรณี (ผ่านกรรมการ แพทย์ 1 + เภสัชกร 1 + ผู้บริหารอนุมัติออนไลน์แล้ว)
        $r3 = DrugApprovalRequest::create([
            'request_number' => 'DUE-'.(now()->year + 543).'-0003',
            'requested_by_user_id' => $physician->id,
            'high_cost_drug_id' => $palbo->id,
            'hn' => '69006319',
            'patient_name' => 'นางสาวนภา ตัวอย่างที่สาม',
            'gender' => 'female',
            'weight_kg' => 56.0,
            'height_cm' => 160.0,
            'rights_type' => 'หลักประกันสุขภาพแห่งชาติ สปสช. (UC)',
            'payment_classification' => DrugApprovalRequest::PAY_SELF_PAY,
            'is_w34_snapshot' => false,
            'cancer_diagnosis' => 'HR+/HER2- Metastatic Breast Cancer',
            'cancer_stage' => 'Stage IV',
            'checked_indications' => $palbo->indication_criteria,
            'requested_dose' => '125 mg/day (21d on / 7d off)',
            'monthly_cost' => 72000.00,
            'requested_months' => 6,
            'estimated_total_cost' => 432000.00,
            'planned_start_date' => now()->toDateString(),
            'request_type' => 'renewal',
            'renewal_response' => 'PR',
            'ned_reason' => 'F',
            'cpg_protocol_reference' => 'NCCN Breast Cancer HR+/HER2- Protocol',
            'clinical_justification' => 'ผู้ป่วยสิทธิ สปสช. แสดงความจำนงชำระเงินเองต่อเนื่อง CT ล่าสุดตอบสนองแบบ PR',
            'physician_name' => $physician->name,
            'physician_license_no' => $physician->license_number,
            'physician_specialty' => $physician->specialty,
            'requested_date' => now()->subDays(7)->toDateString(),
            'status' => DrugApprovalRequest::STATUS_EXECUTIVE_APPROVED,
            'required_committee_approvals' => 2,
            'review_round' => 1,
            'executive_user_id' => $exec?->id,
            'executive_decision_type' => 'approved_reimbursable',
            'executive_comment' => 'อนุมัติให้ใช้ยาโดยผู้ป่วยชำระเงินเองตามสิทธิ สปสช.',
            'executive_decided_at' => now()->subDay(),
        ]);

        $r3->dueHistories()->create([
            'line_of_therapy' => 1,
            'previous_drug_regimen' => 'Letrozole 2.5 mg OD + Palbociclib 125 mg (รอบที่ 1)',
            'duration_or_cycles' => '6 เดือน',
            'treatment_response' => 'PR',
            'reason_for_discontinuation' => 'ครบกำหนดขอต่ออายุ 6 เดือน',
            'adverse_events_notes' => 'Neutropenia Grade 2 ไม่ต้องลดขนาดยา',
        ]);

        if ($c1) {
            DrugRequestCommitteeReview::create([
                'drug_approval_request_id' => $r3->id,
                'reviewer_user_id' => $c1->id,
                'reviewer_committee_type' => User::COMMITTEE_PHYSICIAN,
                'review_round' => 1,
                'is_data_complete' => true,
                'is_cpg_compliant' => true,
                'decision' => 'approved',
                'comment' => 'ตอบสนอง PR ต่อเนื่อง เห็นควรอนุมัติต่ออายุ',
                'reviewed_at' => now()->subDays(3),
            ]);
        }
        if ($c2) {
            DrugRequestCommitteeReview::create([
                'drug_approval_request_id' => $r3->id,
                'reviewer_user_id' => $c2->id,
                'reviewer_committee_type' => User::COMMITTEE_PHARMACIST,
                'review_round' => 1,
                'is_data_complete' => true,
                'is_cpg_compliant' => true,
                'decision' => 'approved',
                'comment' => 'ตรวจสอบ DUE และ CBC ครบถ้วน เห็นควรอนุมัติต่ออายุ',
                'reviewed_at' => now()->subDays(3),
            ]);
        }
    }

    /**
     * Generates a valid minimal PDF 1.4 document with readable text lines so inline preview
     * and download work cleanly out-of-the-box without external dependencies.
     */
    private function buildSimplePdf(array $lines): string
    {
        $contentLines = ['BT', '/F1 14 Tf', '50 760 Td', '22 TL'];
        foreach ($lines as $index => $line) {
            $escaped = str_replace(['\\', '(', ')'], ['\\\\', '\\(', '\\)'], $line);
            if ($index === 0) {
                $contentLines[] = "({$escaped}) Tj";
                $contentLines[] = '/F1 11 Tf';
            } else {
                $contentLines[] = "T* ({$escaped}) Tj";
            }
        }
        $contentLines[] = 'ET';
        $stream = implode("\n", $contentLines)."\n";

        $objects = [
            1 => '<< /Type /Catalog /Pages 2 0 R >>',
            2 => '<< /Type /Pages /Kids [3 0 R] /Count 1 >>',
            3 => '<< /Type /Page /Parent 2 0 R /MediaBox [0 0 595 842] /Resources << /Font << /F1 4 0 R >> >> /Contents 5 0 R >>',
            4 => '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica >>',
            5 => '<< /Length '.strlen($stream)." >>\nstream\n".$stream.'endstream',
        ];

        $pdf = "%PDF-1.4\n";
        $offsets = [0];

        foreach ($objects as $num => $body) {
            $offsets[$num] = strlen($pdf);
            $pdf .= "{$num} 0 obj\n{$body}\nendobj\n";
        }

        $xrefOffset = strlen($pdf);
        $pdf .= "xref\n0 ".(count($objects) + 1)."\n";
        $pdf .= "0000000000 65535 f \n";
        foreach ($objects as $num => $_) {
            $pdf .= sprintf("%010d 00000 n \n", $offsets[$num]);
        }

        $pdf .= "trailer\n<< /Size ".(count($objects) + 1)." /Root 1 0 R >>\n";
        $pdf .= "startxref\n{$xrefOffset}\n%%EOF\n";

        return $pdf;
    }
}
