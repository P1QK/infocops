# 04 — คู่มือการติดตั้ง การบำรุงรักษา และการทดสอบ (Deployment & Maintenance Runbook)

เอกสารนี้ใช้สำหรับฝ่ายไอทีหรือผู้ดูแลระบบเมื่อต้องย้ายเครื่อง ติดตั้งบน MAMP/Server โรงพยาบาล สำรองข้อมูล หรืออัปเดตโค้ดในอนาคต

---

## 1. การตั้งค่าเพื่อใช้งานจริง (Production Checklist)

ก่อนเปิดให้เจ้าหน้าที่ใช้งานจริงบนเซิร์ฟเวอร์โรงพยาบาล ควรตรวจสอบรายการต่อไปนี้ในไฟล์ `.env`:

```env
APP_NAME=InfoCOPS
APP_ENV=production
APP_DEBUG=false
APP_URL=http://<hospital-server-ip-or-domain>
```

1. **ซ่อนบัญชีทดสอบอัตโนมัติ:** เมื่อเปลี่ยน `APP_ENV=production` กล่องแนะนำบัญชีทดสอบบนหน้า `/login` จะถูกซ่อนโดยอัตโนมัติ
2. **เปลี่ยนรหัสผ่านเริ่มต้นทั้งหมด:** เข้าสู่ระบบด้วย `superadmin` แล้วเปลี่ยนรหัสผ่านของบัญชีเริ่มต้น หรือลบ/ระงับบัญชีทดสอบที่ไม่ใช้งาน
3. **ตั้งค่าสิทธิ์โฟลเดอร์ (Linux/macOS):** ตรวจสอบให้เว็บเซิร์ฟเวอร์สามารถเขียนไฟล์ลงใน `storage/` และ `bootstrap/cache/` ได้
4. **เชื่อม Storage Link:** ตรวจสอบว่ามี symlink `public/storage` ชี้ไปยัง `storage/app/public` หากย้ายเครื่องใหม่ให้รัน:
   ```bash
   php artisan storage:link
   ```
5. **ปรับแต่งแคช Laravel (Production):**
   ```bash
   php artisan config:cache
   php artisan route:cache
   php artisan view:cache
   ```

---

## 2. การใช้งานผ่าน MAMP Apache และการย้ายฐานข้อมูลเป็น MySQL

### 2.1 ตั้งค่า DocumentRoot บน MAMP
- ชี้ DocumentRoot ของ MAMP Apache (หรือ VirtualHost) ไปที่โฟลเดอร์ `public`:
  `/Applications/MAMP/htdocs/infocops/public`
- หากเข้าผ่านโฟลเดอร์ย่อยโดยไม่ตั้ง VirtualHost สามารถเข้าได้ที่ `http://localhost:8888/infocops/public`

### 2.2 การย้ายจาก SQLite ไปใช้ MySQL / MariaDB (แนะนำสำหรับใช้งานพร้อมกันหลายคน)
1. สร้างฐานข้อมูลชื่อ `infocops` ใน phpMyAdmin (Collation: `utf8mb4_unicode_ci`)
2. แก้ไขไฟล์ `.env`:
   ```env
   DB_CONNECTION=mysql
   DB_TABLE_PREFIX=info_
   DB_HOST=127.0.0.1
   DB_PORT=8889
   DB_DATABASE=infocops
   DB_USERNAME=root
   DB_PASSWORD=root
   ```
   *(พอร์ต MySQL มาตรฐานของ MAMP คือ `8889` และเซิร์ฟเวอร์ทั่วไปคือ `3306` — ตารางทั้งหมดที่ระบบสร้างจะขึ้นต้นด้วย `info_` อัตโนมัติ เช่น `info_users`, `info_cgd_regulations`, `info_high_cost_drugs`, `info_drug_approval_requests` สามารถใช้ร่วมฐานข้อมูลเดียวกับระบบอื่นของโรงพยาบาลได้ปลอดภัย)*
3. รันคำสั่งสร้างตารางและข้อมูลเริ่มต้น:
   ```bash
   php artisan config:clear
   php artisan migrate --seed
   ```

---

## 3. แนวทางการสำรองข้อมูล (Backup & Recovery)

ข้อมูลสำคัญทั้งหมดของ InfoCOPS อยู่ใน 2 ตำแหน่งหลักเท่านั้น:
1. **ฐานข้อมูล:**
   - กรณีใช้ SQLite: สำรองไฟล์ `database/database.sqlite`
   - กรณีใช้ MySQL: ใช้ `mysqldump -u root -p infocops > infocops_backup_YYYYMMDD.sql`
2. **ไฟล์ PDF ระเบียบและแบบฟอร์มที่อัปโหลดทั้งหมด:**
   - สำรองโฟลเดอร์ `storage/app/public/regulations/` และ `storage/app/public/forms/`

แนะนำให้ตั้งตารางสำรองข้อมูลทั้ง 2 ส่วนเป็นประจำทุกสัปดาห์ไปยังไดรฟ์สำรองของหน่วยงาน

---

## 4. การทดสอบอัตโนมัติ (QA & Automated Testing)

ชุดทดสอบอยู่ที่ `tests/Feature/InfoCopsFeatureTest.php` และ `tests/Feature/ExampleTest.php` โดยรันบนฐานข้อมูล SQLite `:memory:` แยกอิสระ (ไม่กระทบข้อมูลจริงใน `database/database.sqlite`)

```bash
php artisan test
```

### สิ่งที่ชุดทดสอบตรวจสอบ (14 Tests / 339 Assertions)
- การ Redirect ผู้ที่ยังไม่ Login ไปหน้า `/login`
- การเข้าสู่ระบบด้วย Username และการบล็อกบัญชีที่ถูกระงับ (`is_active = false`)
- หน้า Dashboard และการค้นหาทั้งระบบ (Global Search)
- สิทธิ์ RBAC ทั้ง 6 บทบาท (Superadmin, Admin, Physician/Doctor, Physician/Committee, Pharmacist/Committee, Phar Assist) และยืนยันการตัด `executive` ออก
- เงื่อนไข Non-OCPA (ว.34 / จ่ายตรง / ชำระเอง), กติกาอนุมัติ แพทย์ 1 + เภสัชกร 1, ห้ามแพทย์อนุมัติคำขอของตนเอง, ใบเปล่าสำหรับยาใหม่ และตัวเลือกจำนวนรายการต่อหน้าในทะเบียนยา
- การยืนยันว่าทุกตารางในฐานข้อมูล (17 ตาราง) ใช้คำนำหน้า `info_` ครบถ้วน
- สิทธิ์ **Admin:** CRUD ระเบียบ PDF (รวมถึงการปฏิเสธไฟล์ที่ไม่ใช่ PDF และการอนุญาตเลขหนังสือ ว. ซ้ำ), การจัดกลุ่ม `Breast/Hematology/Oncology` พร้อมวันที่ พ.ศ., CRUD ผู้ป่วย + คำนวณ BSA + Cycle Logs, CRUD แบบฟอร์ม + นับยอดดาวน์โหลด และการบล็อกเข้าถึง `/users` (`403`)
- สิทธิ์ **Superadmin:** เข้าถึงและทำ CRUD หน้า `/users`, เปลี่ยนบทบาทผู้ใช้ และการป้องกันไม่ให้ลบบัญชีตนเอง
- สิทธิ์ **Pharmacist & Phar Assist:** ดูข้อมูล ดู PDF ดาวน์โหลด พิมพ์ ส่งออก CSV (UTF-8 BOM) ได้ครบ และถูกบล็อกด้วย `403` ในทุก Route ที่มีการเพิ่ม แก้ไข หรือลบข้อมูล

---

## 5. การแก้ไขปัญหาเบื้องต้น (Troubleshooting)

| อาการที่พบ | สาเหตุที่เป็นไปได้ | วิธีแก้ไข |
|---|---|---|
| อัปโหลดไฟล์ PDF ขนาดใหญ่ (> 2 MB) ไม่ผ่าน | ค่า `upload_max_filesize` หรือ `post_max_size` ใน `php.ini` ต่ำกว่า 20 MB | แก้ไข `php.ini` ของ PHP/MAMP ให้เป็น `upload_max_filesize = 25M` และ `post_max_size = 30M` แล้วรีสตาร์ต Apache/PHP |
| กดดู PDF หรือดาวน์โหลดแล้วขึ้น 404 | ไฟล์หายจาก `storage/app/public` หรือยังไม่รัน `storage:link` | ตรวจสอบไฟล์ใน `storage/app/public/` และรัน `php artisan storage:link` |
| ลืมรหัสผ่าน Superadmin ทุกคน | ไม่มีบัญชี Superadmin ที่เข้าได้ | รันคำสั่งผ่าน Terminal ในโฟลเดอร์โปรเจกต์เพื่อรีเซ็ตรหัสผ่านด้วย `php artisan tinker`: `App\Models\User::where('username','superadmin')->update(['password'=>bcrypt('NewPass123!'),'is_active'=>true]);` |
| แสดงหน้า 403 ทั้งที่เป็น Admin | เข้าถึงหน้า `/users` ซึ่งสงวนไว้สำหรับ Superadmin เท่านั้น | ใช้บัญชี `superadmin` สำหรับจัดการข้อมูลผู้ใช้งาน |
