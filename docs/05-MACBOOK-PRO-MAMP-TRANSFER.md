# 05 — คู่มือย้ายและเปิดทดลองระบบ InfoCOPS บน MacBook Pro (MAMP + Antigravity)

เอกสารนี้สรุปวิธีนำโปรเจกต์ **InfoCOPS** ไปเปิดทดลองใช้งานบน MacBook Pro ได้ทันทีทั้งแบบ **Copy ไฟล์ก้อนเดียว (Offline พร้อมข้อมูลจริงทั้งหมด)** และแบบ **Clone จาก GitHub** โดยรองรับทั้งการรันผ่าน **Antigravity** และ **MAMP**

---

## ความต้องการบน MacBook Pro
- **MAMP** ที่เลือก **PHP 8.2 / 8.3 / 8.4** (หรือติดตั้ง PHP 8.2+ ผ่าน Homebrew)
- **Antigravity** (เปิดโฟลเดอร์ `/Applications/MAMP/htdocs/infocops` เป็น Workspace)
- *ไม่ต้องติดตั้ง Node.js / npm และไม่ต้องเปิด MySQL* (ระบบใช้ SQLite และ CSS/JS แบบ Offline ในตัว)

---

## วิธีที่ 1: Copy แพ็กเกจก้อนเดียวไปวางบน MAMP (เร็วที่สุด / Offline 100% / ได้ข้อมูลจริงและ PDF ครบ)

เหมาะสำหรับย้ายผ่าน **AirDrop / Flash Drive / External Drive** โดยได้ฐานข้อมูลจริง (`database.sqlite`), ไฟล์ PDF ระเบียบทั้งหมด, ภาพโลโก้/พื้นหลัง, `vendor/` และ `.agent/skills/` ครบถ้วน

### ขั้นตอนบน MacBook Pro
1. นำไฟล์ `infocops-macbook-bundle.zip` แตกไฟล์แล้ววางโฟลเดอร์ `infocops` ไว้ที่:
   ```text
   /Applications/MAMP/htdocs/infocops
   ```
2. เปิด **Antigravity** บน MacBook Pro แล้วเปิด Workspace `/Applications/MAMP/htdocs/infocops`
3. รันคำสั่งตั้งค่าครั้งเดียวใน Terminal ของ Antigravity:
   ```bash
   ./setup-macbook.sh
   ```
   *(สคริปต์จะหา PHP >= 8.2 จากเครื่องหรือ MAMP ให้อัตโนมัติ, ล้างแคชเดิม, เชื่อม `public/storage` ใหม่ และตรวจสอบฐานข้อมูลโดยไม่ทับข้อมูลเดิม)*
4. สั่งเปิดเว็บแอป:
   ```bash
   ./start-infocops.sh
   ```
   แล้วเปิดเบราว์เซอร์ไปที่ **`http://127.0.0.1:8000`** ได้ทันที

---

## วิธีที่ 2: ดึงผ่าน GitHub บน MacBook Pro (เหมาะสำหรับพัฒนาต่อและทำ PR)

1. เปิด Terminal บน MacBook Pro (หรือให้ Antigravity รันให้):
   ```bash
   git clone https://github.com/P1QK/infocops.git /Applications/MAMP/htdocs/infocops
   cd /Applications/MAMP/htdocs/infocops
   ./setup-macbook.sh
   ./start-infocops.sh
   ```
   *(สคริปต์จะติดตั้ง `vendor/`, สร้าง `.env`, สร้าง `database.sqlite`, รัน `migrate` และ `db:seed` ให้อัตโนมัติ)*

---

## ทางเลือก: เปิดผ่าน MAMP Apache โดยตรง (ไม่ต้องรัน `start-infocops.sh`)

หากต้องการกดปุ่ม **Start** ในโปรแกรม **MAMP** แล้วเปิดผ่านพอร์ต `8888`:
1. เปิด **MAMP → Preferences → PHP** เลือก PHP เวอร์ชัน **8.2 ขึ้นไป** (แนะนำ 8.4 หรือ 8.3)
2. ไปที่ **MAMP → Preferences → Server (Web Server)** ตั้ง **Document Root** เป็น:
   ```text
   /Applications/MAMP/htdocs/infocops/public
   ```
3. กด **Start** แล้วเปิดเบราว์เซอร์ที่ **`http://localhost:8888`**

---

## บัญชีทดสอบเริ่มต้น (รหัสผ่านทุกบัญชี: `password123`)

| บทบาท | Username | สิทธิ์การใช้งาน |
|---|---|---|
| **Superadmin** | `superadmin` | เข้าถึงและจัดการได้ทั้งหมด รวมถึงข้อมูลผู้ใช้งาน |
| **Admin** | `admin` | เข้าถึงและจัดการได้ทั้งหมด ยกเว้นข้อมูลผู้ใช้งาน |
| **Physician / Doctor** | `physician` | ดูข้อมูลทั้งหมด และยื่นคำขออนุมัติใช้ยา (DUE) ได้ |
| **Physician / Committee** | `committee1`, `committee3` | ดูข้อมูล ยื่นคำขอ และอนุมัติฝ่ายแพทย์ (ห้ามอนุมัติคำขอตนเอง) |
| **Pharmacist / Committee** | `committee2` | ดูข้อมูล อนุมัติฝ่ายเภสัชกร พิมพ์เอกสาร และบันทึกการส่งต่อ |
| **Phar Assist** | `pharassist` | ดูข้อมูล ค้นหา ดาวน์โหลด และพิมพ์ได้ทั้งหมดเท่านั้น |
