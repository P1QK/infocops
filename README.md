# InfoCOPS — ศูนย์ข้อมูลข่าวสารหน่วยเภสัชมะเร็งวิทยาคลินิก

**InfoCOPS (Information Center for Clinical Oncology Pharmacy Services)** เป็นเว็บแอปพลิเคชันสำหรับหน่วยเภสัชมะเร็งวิทยาคลินิก พัฒนาด้วย **Laravel 12 (PHP 8.2+)** ออกแบบให้ทำงานได้อย่างรวดเร็วและเสถียรแม้บนเครือข่ายภายในโรงพยาบาล (Hospital Intranet / Offline-ready) โดยไม่ต้องเชื่อมต่อฐานข้อมูล HosXP

---

## ความสามารถหลักของระบบ

1. **ระเบียบกรมบัญชีกลางและแนวทางกำกับการเบิกจ่ายยา (OCPA — PDF)**
   - จัดหมวดหมู่แยกตามสาขาคลินิก (**Breast**, **Hematology**, **Oncology**, **ทั่วไป**)
   - แสดงชื่อยา รหัสข้อบ่งชี้โรค (เช่น `EBC-MBC`, `DLBCL`, `CML`, `NSL`, `CRC`, `HCC`) เลขหนังสือ `ว.` (รองรับเลขหนังสือซ้ำข้ามรายการยา) และวันที่ประกาศแบบ พ.ศ.
   - เปิดดู PDF ออนไลน์ผ่าน Modal (`Content-Disposition: inline`), ดาวน์โหลด, พิมพ์รายการ และนับสถิติการเข้าดู/ดาวน์โหลด
2. **ระบบจัดเก็บ Profile ผู้ป่วยที่ใช้ยารักษามะเร็งมูลค่าสูง (Manual Input — ไม่พึ่งพา HosXP)**
   - ผู้ใช้งานกรอกข้อมูล HN, ข้อมูลผู้ป่วย (เก็บเลข ปชช. เพียง 4 หลักท้ายตามแนวทาง PDPA), สิทธิการรักษา, เลขที่อนุมัติ OCPA/PA และวันหมดอายุสิทธิเองทั้งหมด
   - คำนวณค่า **BSA (Mosteller formula)** แบบ Real-time, แจ้งเตือนสิทธิใกล้หมดอายุ (≤ 30 วัน) / หมดอายุแล้ว และแจ้งเตือนประวัติแพ้ยา
   - บันทึกประวัติการรับยารายรอบ (**Medication Cycle Logs**) พร้อมรวมมูลค่ายาสะสม, พิมพ์สรุป Profile (`@media print`) และส่งออก **CSV (UTF-8 BOM)** เปิดใน Excel ภาษาไทยได้ทันที
3. **ศูนย์เอกสารและแบบฟอร์มสำหรับดาวน์โหลด (สปสช. / OCPA / บัญชี จ(2) / หน่วยเภสัชฯ)**
   - รองรับไฟล์ `.pdf`, `.doc`, `.docx`, `.xls`, `.xlsx` (ไม่เกิน 20 MB), กรองตามหน่วยงานในคลิกเดียว, ปักหมุดแบบฟอร์มใช้บ่อย และดูตัวอย่าง PDF ออนไลน์ได้ทันที
4. **ระบบขออนุมัติใช้ยารักษามะเร็งมูลค่าสูง (Non-OCPA) & DUE**
   - คำนวณเงื่อนไขการชำระเงินอัตโนมัติ (สิทธิเบิกได้ + ว.34 = ชำระเงินไปเบิกคืน | สิทธิเบิกได้ + นอก ว.34 = จ่ายตรง | สปสช./ประกันสังคม = ชำระเงินเองทุกกรณี)
   - แพทย์เลือกยาจากทะเบียนยา (ว.34) หรือใบเปล่าสำหรับยาใหม่ ติ๊ก Checklist ข้อบ่งชี้เฉพาะยา ระบุประวัติยาเดิม (DUE) ทุกครั้ง และส่งให้คณะกรรมการ (แพทย์ 1 + เภสัชกร 1) ตรวจ CPG/Protocol ออนไลน์
   - เมื่อผ่านกรรมการครบ 2 ท่านแล้ว ระบบปลดล็อกให้พิมพ์ใบกำกับการใช้ยา A4 ได้ 2 ชุด (ใบจริงเสนอผู้บริหารลงนาม + สำเนาประทับตราสำหรับฝ่ายจัดซื้อ) พร้อมส่งออกรายงาน DUE CSV
5. **ระบบสิทธิ์ผู้ใช้งานแบบ Role-Based Access Control (RBAC — 6 บทบาท)**
   - **Superadmin**, **Admin**, **Physician / Doctor**, **Physician / Committee**, **Pharmacist / Committee**, **Phar Assist**

---

## สารบัญเอกสารอ้างอิงทั้งหมด (`docs/`)

| เอกสาร | เนื้อหาสำคัญ |
|---|---|
| [01-PROJECT-OVERVIEW-AND-SCOPE.md](docs/01-PROJECT-OVERVIEW-AND-SCOPE.md) | ภาพรวมโครงการ ขอบเขต MVP ตารางสิทธิ์ RBAC และรายการ Specialist Agent Skills |
| [02-ARCHITECTURE-AND-DATABASE.md](docs/02-ARCHITECTURE-AND-DATABASE.md) | สถาปัตยกรรมระบบ แผนผัง ER โครงสร้างฐานข้อมูล ลอจิกทางคลินิก และรายการ Routes ทั้งหมด |
| [03-USER-MANUAL.md](docs/03-USER-MANUAL.md) | คู่มือการใช้งานภาษาไทย แยกตามบทบาท (Pharmacist / Phar Assist, Admin, Superadmin) |
| [04-DEPLOYMENT-AND-MAINTENANCE.md](docs/04-DEPLOYMENT-AND-MAINTENANCE.md) | คู่มือติดตั้งใช้งานจริง (MAMP / MySQL / Production), การสำรองข้อมูล และการรัน Automated Tests |

---

## เริ่มต้นใช้งานอย่างรวดเร็ว (Quick Start)

### ความต้องการของระบบ
- PHP `^8.2` (ทดสอบบน PHP 8.4) พร้อมส่วนขยาย `pdo_sqlite` หรือ `pdo_mysql`, `fileinfo`, `mbstring`
- SQLite (ค่าเริ่มต้น พร้อมใช้งานทันที) หรือ MySQL/MariaDB (เช่น MAMP)
- *ไม่ต้องรัน Vite หรือเชื่อมอินเทอร์เน็ต* เนื่องจาก CSS/JS อยู่ใน `public/css/infocops.css` และ `public/js/infocops.js`

### คำสั่งติดตั้งและเปิดใช้งาน
```bash
cd /Applications/MAMP/htdocs/infocops

# 1. รัน Migration และเชื่อม Symbolic Link สำหรับไฟล์ PDF/แบบฟอร์ม
php artisan migrate
php artisan storage:link

# 2. สร้างบัญชีเริ่มต้นและข้อมูลตัวอย่างพร้อมไฟล์ PDF ตัวอย่าง
php artisan db:seed

# 3. เปิดเซิร์ฟเวอร์ทดสอบ (รองรับอัปโหลดไฟล์สูงสุด 25 MB)
composer serve
# เปิดเบราว์เซอร์ไปที่ http://127.0.0.1:8000
```

### บัญชีทดสอบเริ่มต้น (รหัสผ่าน: `password123`)
> **คำเตือน:** กรุณาเปลี่ยนรหัสผ่านเริ่มต้นทั้งหมดผ่านเมนู **จัดการผู้ใช้งาน** ก่อนนำขึ้นใช้งานจริงในโรงพยาบาล

| บทบาท | Username | Email | สิทธิ์ |
|---|---|---|---|
| **Superadmin** | `superadmin` | `superadmin@infocops.local` | เข้าถึงและจัดการได้ทั้งหมด รวมถึงข้อมูลผู้ใช้งาน |
| **Admin** | `admin` | `admin@infocops.local` | เข้าถึงและจัดการได้ทั้งหมด ยกเว้นข้อมูลผู้ใช้งาน |
| **Physician / Doctor** | `physician` | `physician@infocops.local` | เข้าดูข้อมูลได้ทั้งหมด และยื่นคำขออนุมัติใช้ยาได้ |
| **Physician / Committee** | `committee1` | `committee1@infocops.local` | เข้าดูข้อมูลได้ ขออนุมัติใช้ยาได้ และอนุมัติการใช้ยา (ฝ่ายแพทย์) ได้ |
| **Pharmacist / Committee** | `committee2` | `committee2@infocops.local` | เข้าดูข้อมูลทั้งหมดได้ อนุมัติการขอใช้ยา (ฝ่ายเภสัชกร) และบันทึกการส่งต่อได้ |
| **Phar Assist** | `pharassist` | `pharassist@infocops.local` | เข้าดูข้อมูล ค้นหา ดาวน์โหลด และพิมพ์ได้ทั้งหมดเท่านั้น |

### รันชุดทดสอบอัตโนมัติ (PHPUnit)
```bash
php artisan test
```
