# 02 — สถาปัตยกรรมระบบ โครงสร้างฐานข้อมูล และรายการ Routes

เอกสารนี้ใช้อ้างอิงเชิงเทคนิคสำหรับนักพัฒนาและผู้ดูแลระบบในการบำรุงรักษาหรือต่อยอดฟีเจอร์ใหม่ใน InfoCOPS

---

## 1. สถาปัตยกรรมภาพรวม (System Architecture)

```mermaid
flowchart LR
    Browser["Hospital Browser / Workstation"] --> WebRoutes["routes/web.php"]
    WebRoutes --> AuthMW["auth + role Middleware\n(EnsureUserHasRole)"]
    AuthMW --> Controllers["Laravel Controllers\nDashboard / Regulation / Patient / Form / User"]
    Controllers --> Models["Eloquent Models"]
    Controllers --> Storage["Laravel Storage (public disk)\nregulations/*.pdf | forms/*"]
    Models --> DB[("SQLite / MySQL Database")]
    Controllers --> Views["Blade Views + Public Static Assets\npublic/css/infocops.css\npublic/js/infocops.js"]
```

### จุดเด่นด้านสถาปัตยกรรม
- **Zero External CDN Dependency:** สไตล์และสคริปต์ทั้งหมดอยู่ที่ `public/css/infocops.css` และ `public/js/infocops.js` ใช้งานได้แม้เครื่องในโรงพยาบาลไม่มีอินเทอร์เน็ตและไม่ต้องรัน Node/Vite dev server
- **Database Portability:** ไฟล์ Migration ทั้งหมดเขียนด้วย Blueprint มาตรฐาน รองรับทั้ง `sqlite` และ `mysql`/`mariadb` เพียงเปลี่ยนค่าใน `.env`
- **Safe File Delivery:** ไฟล์ที่อัปโหลดจะถูกจัดเก็บด้วยชื่อไฟล์สุ่มปลอดภัยบน `storage/app/public/` และส่งออกผ่าน Controller เพื่อให้ควบคุมสิทธิ์ (`auth`), นับยอด view/download และกำหนดชื่อไฟล์ดาวน์โหลดที่ปลอดภัยได้ (ป้องกันปัญหาอักขระ `/` ในเลขหนังสือ `กค 0416.2/ว 345`)

---

## 2. โครงสร้างไฟล์สำคัญของโครงการ

```text
infocops/
├── .agent/skills/                     # Specialist Agent Skills ของโครงการ
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── AuthController.php             # Login / Logout (รองรับ username และ email)
│   │   │   ├── CgdRegulationController.php    # ระเบียบกรมบัญชีกลาง PDF (จัดกลุ่ม + ดู/ดาวน์โหลด)
│   │   │   ├── DashboardController.php        # หน้าหลัก KPI + Global Search
│   │   │   ├── DownloadableFormController.php # ศูนย์แบบฟอร์ม สปสช./OCPA/จ(2)
│   │   │   ├── PatientProfileController.php   # Profile ผู้ป่วยยามูลค่าสูง + Cycle Logs + CSV
│   │   │   └── UserController.php             # จัดการผู้ใช้ (Superadmin เท่านั้น)
│   │   └── Middleware/
│   │       └── EnsureUserHasRole.php          # ตรวจสอบ is_active และ Role alias 'role'
│   └── Models/
│       ├── CgdRegulation.php
│       ├── DownloadableForm.php
│       ├── PatientMedicationLog.php
│       ├── PatientProfile.php
│       └── User.php
├── bootstrap/app.php                  # ลงทะเบียน middleware alias 'role'
├── database/
│   ├── migrations/                    # ตารางระบบ + ตารางธุรกิจทั้ง 5 ชุด
│   └── seeders/DatabaseSeeder.php     # บัญชี 4 บทบาท + รายการ OCPA 44 ฉบับ + ตัวอย่างผู้ป่วย/ฟอร์ม
├── docs/                              # ชุดเอกสารอ้างอิงโครงการ
├── public/
│   ├── css/infocops.css               # Clinical Design System + Print CSS
│   └── js/infocops.js                 # PDF Preview Modal + Live BSA Calculator + Confirmations
├── resources/views/
│   ├── auth/login.blade.php           # หน้าเข้าสู่ระบบ
│   ├── components/pagination.blade.php
│   ├── errors/403.blade.php           # หน้าแจ้งไม่มีสิทธิ์ภาษาไทย
│   ├── forms/                         # วิวศูนย์แบบฟอร์มดาวน์โหลด
│   ├── layouts/app.blade.php          # Master layout + Topbar + PDF Preview Modal
│   ├── patients/                      # วิวทะเบียนผู้ป่วย + Profile + Cycle Logs
│   ├── regulations/                   # วิวตารางหนังสือจัดกลุ่ม + รายละเอียด + PDF embed
│   ├── users/                         # วิวจัดการผู้ใช้งาน (Superadmin)
│   └── dashboard.blade.php
├── routes/web.php                     # Routes ทั้งหมดพร้อมการแบ่งกลุ่ม Middleware
└── tests/Feature/
    ├── ExampleTest.php
    └── InfoCopsFeatureTest.php        # Automated Feature Tests (7 tests / 140 assertions)
```

---

## 3. แผนผังฐานข้อมูล (ER Diagram — ทุกตารางใช้คำนำหน้า `info_`)

> **Database Table Prefix:** ระบบกำหนด `DB_TABLE_PREFIX=info_` เป็นค่าเริ่มต้นใน `config/database.php` (รองรับทั้ง SQLite, MySQL, MariaDB, PostgreSQL และ SQL Server) เพื่อให้สามารถติดตั้งร่วมฐานข้อมูลกับระบบอื่นของโรงพยาบาลได้โดยชื่อตารางไม่ชนกัน
>
> **รายชื่อตารางทั้งหมดในฐานข้อมูล (17 ตาราง):**
> - **ตารางข้อมูลหลัก (9 ตาราง):** `info_users`, `info_cgd_regulations`, `info_patient_profiles`, `info_patient_medication_logs`, `info_downloadable_forms`, `info_high_cost_drugs`, `info_drug_approval_requests`, `info_drug_request_due_histories`, `info_drug_request_committee_reviews`
> - **ตารางระบบ Laravel (8 ตาราง):** `info_migrations`, `info_sessions`, `info_cache`, `info_cache_locks`, `info_jobs`, `info_job_batches`, `info_failed_jobs`, `info_password_reset_tokens`

```mermaid
erDiagram
    INFO_USERS {
        bigint id PK
        string name
        string username UK
        string email UK
        string role
        string position
        string license_number
        string specialty
        string committee_type
        boolean is_active
        string password
        timestamps created_at_updated_at
    }

    INFO_CGD_REGULATIONS {
        bigint id PK
        string document_number
        string clinical_group
        string title
        string category
        string cancer_type
        string indication_code
        text related_drugs
        date issued_date
        date effective_date
        string status
        text summary
        string file_path
        string original_filename
        bigint file_size
        int view_count
        int download_count
        timestamps created_at_updated_at
    }

    INFO_PATIENT_PROFILES {
        bigint id PK
        string hn
        string cid_last4
        string prefix
        string first_name
        string last_name
        date birth_date
        string gender
        decimal weight_kg
        decimal height_cm
        string phone
        string rights_type
        string ocpa_pa_number
        date approval_start_date
        date approval_expiry_date
        string cancer_diagnosis
        string icd10_code
        string cancer_stage
        string primary_drug
        string regimen_protocol
        string attending_physician
        string treatment_status
        text allergy_history
        text clinical_notes
        timestamps created_at_updated_at
    }

    INFO_PATIENT_MEDICATION_LOGS {
        bigint id PK
        bigint patient_profile_id FK
        string cycle_number
        date dispensed_date
        string drug_name
        string dose
        decimal estimated_cost
        string approval_ref
        string pharmacist_name
        text adverse_events
        timestamps created_at_updated_at
    }

    INFO_DOWNLOADABLE_FORMS {
        bigint id PK
        string form_code
        string title
        string agency
        string category
        string drug_group
        string version
        text description
        string file_path
        string original_filename
        string file_extension
        bigint file_size
        int download_count
        boolean is_featured
        timestamps created_at_updated_at
    }

    INFO_PATIENT_PROFILES ||--o{ INFO_PATIENT_MEDICATION_LOGS : "has many (cascade delete)"
```

---

## 4. รายละเอียดตารางและลอจิกทางคลินิกสำคัญ

### 4.1 ตาราง `cgd_regulations`
- `document_number`: ไม่บังคับ `unique` (เป็น index ปกติ) เพื่อให้หนังสือเวียนฉบับเดียว (เช่น `ว.185`, `ว.1342`, `ว.243`) สามารถมีหลายรายการแยกตามชื่อยาและข้อบ่งชี้ได้
- `clinical_group`: ค่ามาตรฐานคือ `Breast`, `Hematology`, `Oncology`, `General` ใช้สำหรับแยกตารางแสดงผลบนหน้า `regulations.index`
- `issued_date_thai` / `effective_date_thai` (Accessor): แปลงวันที่จาก ค.ศ. เป็นรูปแบบ `dd/mm/พ.ศ.` (`year + 543`)

### 4.2 ตาราง `patient_profiles` และ `patient_medication_logs`
- **Mosteller BSA Formula** (คำนวณทั้งฝั่ง Backend ใน `PatientProfile::getBsaAttribute()` และแบบ Real-time บน Browser ใน `public/js/infocops.js`):
  $$\text{BSA}\ (\text{m}^2) = \sqrt{\frac{\text{Height (cm)} \times \text{Weight (kg)}}{3600}}$$
- **Approval Alert Logic (`approval_alert`):**
  - `expired`: `approval_expiry_date < today`
  - `expiring_soon`: เหลือเวลาไม่เกิน 30 วัน (`0 <= daysRemaining <= 30`)
  - `valid`: เหลือเวลามากกว่า 30 วัน
- **PDPA Hygiene:** เก็บเลขบัตรประชาชนเพียง 4 หลักท้าย (`cid_last4`, optional) เพื่อใช้อ้างอิงซ้ำคู่กับ HN โดยไม่เก็บเลข 13 หลักเต็ม
- **CSV Export:** เขียน UTF-8 BOM (`\xEF\xBB\xBF`) นำหน้าสตรีม CSV เพื่อให้ Microsoft Excel เปิดอ่านภาษาไทยได้ทันทีโดยไม่เพี้ยน

### 4.3 ตาราง `users`
- บทบาทที่รองรับ (`User::ROLES`): `superadmin`, `admin`, `pharmacist`, `phar_assist`
- Helper Methods บน Model:
  - `canManageUsers()` — `true` เฉพาะ `superadmin`
  - `canManageData()` — `true` สำหรับ `superadmin` และ `admin`
  - `isReadOnlyStaff()` — `true` สำหรับ `pharmacist` และ `phar_assist`

---

## 5. รายการ Routes ทั้งหมดของระบบ

| Method | URI | Route Name | สิทธิ์ที่เข้าถึงได้ | หน้าที่ |
|---|---|---|---|---|
| `GET` | `/login` | `login` | Guest | หน้าเข้าสู่ระบบ |
| `POST` | `/login` | `login.submit` | Guest | ตรวจสอบชื่อผู้ใช้/อีเมลและรหัสผ่าน |
| `POST` | `/logout` | `logout` | ทุกบทบาท | ออกจากระบบ |
| `GET` | `/` | `dashboard` | ทุกบทบาท | หน้าหลักและค้นหาทั้งระบบ |
| `GET` | `/regulations` | `regulations.index` | ทุกบทบาท | ตารางระเบียบกรมบัญชีกลางจัดกลุ่มตามสาขา |
| `GET` | `/regulations/{regulation}` | `regulations.show` | ทุกบทบาท | รายละเอียดระเบียบ + ฝัง PDF viewer |
| `GET` | `/regulations/{regulation}/view-pdf` | `regulations.view-pdf` | ทุกบทบาท | สตรีม PDF แบบ inline (`view_count++`) |
| `GET` | `/regulations/{regulation}/download` | `regulations.download` | ทุกบทบาท | ดาวน์โหลด PDF (`download_count++`) |
| `GET/POST/PUT/DELETE` | `/regulations/create`, `/regulations`, `/{id}/edit`, `/{id}` | `regulations.create/store/edit/update/destroy` | `superadmin`, `admin` | จัดการข้อมูลและไฟล์ PDF ระเบียบ |
| `GET` | `/patients` | `patients.index` | ทุกบทบาท | ทะเบียนผู้ป่วยยามะเร็งมูลค่าสูง |
| `GET` | `/patients/{patient}` | `patients.show` | ทุกบทบาท | หน้า Profile ผู้ป่วย (ดู/พิมพ์) |
| `GET` | `/patients/export/csv` | `patients.export-csv` | ทุกบทบาท | ส่งออกข้อมูลตามตัวกรองเป็น CSV |
| `GET/POST/PUT/DELETE` | `/patients/create`, `/patients`, `/{id}/edit`, `/{id}` | `patients.create/store/edit/update/destroy` | `superadmin`, `admin` | จัดการ Profile ผู้ป่วย |
| `POST/DELETE` | `/patients/{patient}/medications`, `/{log}` | `patients.medications.store/destroy` | `superadmin`, `admin` | เพิ่ม/ลบประวัติการรับยารายรอบ |
| `GET` | `/forms` | `forms.index` | ทุกบทบาท | ศูนย์เอกสารและแบบฟอร์มดาวน์โหลด |
| `GET` | `/forms/{form}/view-pdf` | `forms.view-pdf` | ทุกบทบาท | ดูตัวอย่างแบบฟอร์ม PDF ออนไลน์ |
| `GET` | `/forms/{form}/download` | `forms.download` | ทุกบทบาท | ดาวน์โหลดแบบฟอร์ม (`download_count++`) |
| `GET/POST/PUT/DELETE` | `/forms/create`, `/forms`, `/{id}/edit`, `/{id}` | `forms.create/store/edit/update/destroy` | `superadmin`, `admin` | จัดการไฟล์แบบฟอร์ม |
| `GET/POST/PUT/DELETE` | `/users/*` | `users.index/create/store/edit/update/destroy` | `superadmin` เท่านั้น | จัดการบัญชีผู้ใช้งานและสิทธิ์ |


---

## 6. ตารางและ Routes ส่วนระบบขออนุมัติใช้ยามูลค่าสูง (Non-OCPA & DUE — v1.1)

### ตารางฐานข้อมูลเพิ่มเติม (ใช้คำนำหน้า `info_` ทุกตาราง)
- `info_high_cost_drugs`: ทะเบียนรายการยามูลค่าสูง (70 รายการตั้งต้น: ว.34 สิ่งที่ส่งมาด้วย 3 จำนวน 38 รายการ + แบบฟอร์ม รพ.สวรรค์ประชารักษ์ 38 ตัวยา + 1 ใบเปล่า `HC-BLANK-NEW`), ธง `is_w34_listed`, ตัวเลือกขนาดยา, ราคา/เดือน, Checklist ข้อบ่งชี้ JSON
- `info_drug_approval_requests`: คำขออนุมัติใช้ยาออนไลน์ (Snapshot สิทธิ/เงื่อนไขชำระเงิน ว.34/จ่ายตรง/ชำระเอง, BW/Ht/BSA, Checklist ข้อบ่งชี้, ยาใหม่ใบเปล่า, ต่ออายุ CR/PR/SD/PD, เหตุผล NED A–F, เลข ว. แพทย์ และบันทึกการส่งต่อจัดซื้อ/ลงนามจริง)
- `info_drug_request_due_histories`: ตารางประวัติการใช้ยาที่ผ่านมา (Line of therapy, สูตรยาเดิม, ระยะเวลา, การตอบสนอง, เหตุผลที่หยุดยา, ADR) เพื่อทำ DUE ทุกคำขอ
- `info_drug_request_committee_reviews`: บันทึกมติของคณะกรรมการรายรอบ พร้อม `reviewer_committee_type` (`physician` / `pharmacist`), ผลตรวจความครบถ้วน DUE และ CPG/Protocol (บังคับห้ามแพทย์ผู้ยื่นคำขออนุมัติคำขอตนเอง)

### Routes หลักเพิ่มเติม
| Method | URI | สิทธิ์ | หน้าที่ |
|---|---|---|---|
| `GET` | `/high-cost-drugs` | ทุกบทบาท | ดูทะเบียนยามูลค่าสูงและสถานะ ว.34 |
| `GET/POST/PUT/DELETE` | `/high-cost-drugs/*` | `superadmin`, `admin` | จัดการรายการยาและธง ว.34 |
| `GET` | `/drug-requests` | ทุกบทบาท | รายการคำขอใช้ยาและคิวงานตามบทบาท |
| `GET/POST/PUT` | `/drug-requests/create`, `/{id}/edit` | `superadmin`, `admin`, `physician`, `physician_committee` | ยื่น/แก้ไขคำขอใช้ยาและประวัติยาเดิม DUE |
| `POST` | `/drug-requests/{id}/committee-review` | `superadmin`, `admin`, `physician_committee`, `pharmacist_committee` | กรรมการฝ่ายแพทย์/เภสัชกรลงมติตรวจสอบ (แพทย์ 1 + เภสัชกร 1) |
| `POST` | `/drug-requests/{id}/dispatch` | `superadmin`, `admin`, `pharmacist_committee` | บันทึกส่งสำเนาจัดซื้อ / รับใบจริงลงนามแล้ว |
| `GET` | `/drug-requests/{id}/print?type=original\|copy` | ทุกบทบาท *(เฉพาะคำขอที่ผ่านกรรมการ แพทย์ 1 + เภสัชกร 1 แล้ว)* | พิมพ์ใบจริงผู้บริหาร หรือ สำเนาฝ่ายจัดซื้อ |
| `GET` | `/drug-requests/export/due-csv` | ทุกบทบาท | ส่งออกรายงาน DUE เป็น CSV (UTF-8 BOM) |
