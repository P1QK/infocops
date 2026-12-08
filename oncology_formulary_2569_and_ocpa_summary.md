# สรุปบัญชียารักษาโรคมะเร็งและยาร่วม (ฉบับปรับปรุงตามบัญชียาหลักแห่งชาติ พ.ศ. 2569 และระบบ OCPA กรมบัญชีกลาง)

> **บริบทไฟล์สำหรับเปิดต่อใน Antigravity เครื่องอื่น:**  
> เอกสารนี้รวบรวมข้อมูลทั้งหมดจากการวิเคราะห์และปรับปรุงบัญชียารักษามะเร็งและยาร่วมของโรงพยาบาล (ฐานข้อมูลเดิมปี 2558–2559) เทียบกับ **ประกาศคณะกรรมการพัฒนาระบบยาแห่งชาติ เรื่อง บัญชียาหลักแห่งชาติ พ.ศ. 2569** (ลงวันที่ 12 ก.พ. 2569 / ราชกิจจานุเบกษา 30 มี.ค. 2569) และ **รายการยาในระบบ OCPA ของกรมบัญชีกลาง (อัปเดตถึง ธ.ค. 2569)** หากต้องการให้ Antigravity เครื่องใหม่ช่วยทำต่อ (เช่น ทำสไลด์ PowerPoint, แปลงเป็น Excel, คำนวณวงเงิน หรือปรับแก้รายตัว) สามารถลากไฟล์นี้เข้าช่องแชตแล้วสั่งงานต่อได้ทันทีครับ

---

## ส่วนที่ 1: ข้อมูลสำหรับนำเสนอ — บัญชียาโรงพยาบาลปรับปรุงตามบัญชียาหลักแห่งชาติ พ.ศ. 2569

### Slide 1: ภาพรวมผู้บริหาร (Executive Summary)

* **ขอบเขตข้อมูลหลังปรับแก้:** **9 กลุ่มยา** | **60 ชนิดยา (ชื่อสามัญไม่ซ้ำ)** | **73 รายการ (แยกตามรูปแบบ/ความแรง)** *(ตัดรายการ `Nilotinib 150 mg` ที่ซ้ำออกแล้ว 1 รายการ)*
* **การเปลี่ยนโครงสร้างระดับประเทศ:** บัญชียาหลักแห่งชาติ พ.ศ. 2569 เปลี่ยนรหัสจาก `ก, ข, ค, ง, จ(1), จ(2)` เป็น **`b` (พื้นฐาน), `s` (ทางเลือก), `ex` (เฉพาะโรค), `R1` (โครงการพิเศษ), `R2` (ยาพิเศษที่กำหนดแนวทางการใช้ยา)**
* **ผลกระทบสำคัญต่อบัญชีโรงพยาบาล:**
  * **ยาในบัญชียาหลักแห่งชาติ (ED)** เพิ่มจาก 39 → **48 ชนิดยา** (49 → **60 รายการ**) คิดเป็น **80.0%** ของชนิดยาทั้งหมด
  * **ยานอกบัญชียาหลักแห่งชาติ (NED)** ลดลงจาก 21 → **12 ชนิดยา** (24 → **13 รายการ**) เหลือ **20.0%**
  * มีรายการที่ต้อง **ปรับสถานะข้ามหมวด/ปรับระดับบัญชีรวม 13 ชนิดยา** (เข้าบัญชีฯ 10 ชนิด, ถอดออกจากบัญชีฯ 1 ชนิด, ปรับลดระดับจาก จ(2) → `ex` 2 ชนิด)
  * ยาในบัญชี รพ. ที่ต้องขออนุมัติผ่านระบบ **OCPA กรมบัญชีกลาง** มีทั้งหมด **11 ชนิดยา** (`R2` 7 ชนิด + `NED` 4 ชนิด)

```mermaid
flowchart LR
    A["ข้อมูลเดิม ปี 2559\n60 ชนิดยา (73 รายการ)\nในบัญชีฯ 39 | นอกบัญชีฯ 21"] --> B["ย้ายเข้าบัญชีฯ 2569 (+10 ชนิด)\nR2: Rituximab, Bortezomib, Erlotinib\nex: Irinotecan, Pemetrexed, Topotecan,\nAnastrozole, Bicalutamide, Isotretinoin\nb: Fludarabine"]
    A --> C["ถอดออกจากบัญชีฯ (-1 ชนิด)\nTegafur + uracil (UFT)"]
    A --> D["ปรับลดระดับภายในบัญชีฯ\nจ(2) → ex: Docetaxel, Letrozole\nค/ง → b: ยาเคมีบำบัดมาตรฐานหลายรายการ"]
    B --> E["ข้อมูลปรับปรุง ปี 2569\n60 ชนิดยา (73 รายการ)\nในบัญชีฯ 48 (80%) | นอกบัญชีฯ 12 (20%)"]
    C --> E
    D --> E
```

---

### Slide 2: เทียบโครงสร้างเดิม (2559) กับ ฉบับปรับปรุง (2569)

| หมวดหมู่ / บัญชีย่อย | เดิม (ปี 2559) | ปรับปรุงใหม่ (ปี 2569) | การเปลี่ยนแปลง |
| :--- | :---: | :---: | :--- |
| **ยาในบัญชียาหลักแห่งชาติ (ED)** | **39 ชนิด (49 รายการ)** | **48 ชนิด (60 รายการ)** | **+9 ชนิด / +11 รายการ** |
| — บัญชี `b` *(ยาพื้นฐาน)* | — *(เดิมไม่มีในกลุ่มมะเร็ง)* | 25 ชนิด (32 รายการ) | ยาเคมีบำบัดหลักเดิมจาก ค/ง + `Fludarabine` |
| — บัญชี `b / ex` *(แยกตามข้อบ่งใช้)* | — | 1 ชนิด (1 รายการ) | `Ifosfamide` |
| — บัญชี `s` *(ทางเลือก / ค เดิม)* | 22 ชนิด (27 รายการ) | 3 ชนิด (3 รายการ) | เหลือกลุ่ม Vinca alkaloids & Etoposide |
| — บัญชี `ex` *(เฉพาะโรค / ง เดิม)* | 11 ชนิด (13 รายการ) | 12 ชนิด (13 รายการ) | รับเข้า 6 ชนิด + ลดระดับ 2 ชนิด − ปรับเป็น `b` / ตัดออก |
| — บัญชี `R2` *(ยาพิเศษ / จ(2) เดิม)* | 6 ชนิด (9 รายการ) | 7 ชนิด (11 รายการ) | รับเข้า 3 ชนิด (`Rituximab`, `Bortezomib`, `Erlotinib`) − ลดระดับ 2 ชนิด |
| **ยานอกบัญชียาหลักแห่งชาติ (NED)** | **21 ชนิด (24 รายการ)\*** | **12 ชนิด (13 รายการ)** | **−9 ชนิด / −11 รายการ** |
| **รวมทั้งหมด** | **60 ชนิด (73 รายการ)** | **60 ชนิด (73 รายการ)** | *(\*ตัด `Nilotinib 150 mg` ที่ซ้ำออกแล้ว)* |

---

### Slide 3: สรุปจำนวนยาแยกตามกลุ่ม (9 กลุ่มยา — ฉบับปรับปรุง 2569)

#### 1. ยาในบัญชียาหลักแห่งชาติ (7 กลุ่ม | 48 ชนิดยา | 60 รายการ)

| กลุ่มยา | ชนิดยา (ไม่ซ้ำ) | รายการ (รูปแบบ/ความแรง) | จำแนกตามรหัสบัญชี พ.ศ. 2569 |
| :--- | :---: | :---: | :--- |
| **1. Alkylating agents** *(รวม Platinum\*)* | 7 ชนิด | 8 รายการ | `b` (6), `b/ex` (1), `ex` (1) |
| **2. Antimetabolites** | 8 ชนิด | 12 รายการ | `b` (11), `ex` (1) |
| **3. Vinca alkaloids and etoposide** | 3 ชนิด | 3 รายการ | `s` (3) |
| **4. Cytotoxic antibiotics** | 6 ชนิด | 7 รายการ | `b` (7) |
| **5. Other antineoplastic drugs** | 18 ชนิด | 24 รายการ | `b` (7), `ex` (6), `R2` (11) |
| **6. Hormone antagonists in malignant disease** | 5 ชนิด | 5 รายการ | `b` (1), `ex` (4) |
| **7. Drug used for febrile neutropenia** | 1 ชนิด | 1 รายการ | `ex` (1) |
| **รวมยาในบัญชียาหลักแห่งชาติ** | **48 ชนิด** | **60 รายการ** | **`b`: 32 \| `b/ex`: 1 \| `s`: 3 \| `ex`: 13 \| `R2`: 11** |

> \*ตามโครงสร้าง NLEM พ.ศ. 2569 ยากลุ่ม Platinum (`Cisplatin`, `Carboplatin`, `Oxaliplatin`) ถูกจัดอยู่ในหมวด **8.1.5 Other antineoplastic drugs**

#### 2. ยานอกบัญชียาหลักแห่งชาติ (2 กลุ่ม | 12 ชนิดยา | 13 รายการ)

| กลุ่มยา | ชนิดยา (ไม่ซ้ำ) | รายการ (รูปแบบ/ความแรง) | หมายเหตุสิทธิเบิกจ่าย |
| :--- | :---: | :---: | :--- |
| **8. Injection cancer drugs (NED)** | 2 ชนิด | 2 รายการ | `Cetuximab`, `Eribulin` *(ไม่อยู่ในระบบ OCPA)* |
| **9. Oral cancer drugs (NED)** | 10 ชนิด | 11 รายการ | 4 ชนิดเบิกได้ในสิทธิข้าราชการ OCPA (`Crizotinib`, `Pazopanib`, `Sorafenib`, `Sunitinib`) |
| **รวมยานอกบัญชียาหลักแห่งชาติ** | **12 ชนิด** | **13 รายการ** | รวม `Tegafur + uracil` ที่ถูกถอดออกจากบัญชีฯ |

---

### Slide 4: ไฮไลต์รายการที่ต้องปรับสถานะสำคัญ (13 ชนิดยา)

#### ย้ายจาก "นอกบัญชีฯ" → เข้า "บัญชียาหลักแห่งชาติ 2569" (10 ชนิดยา)
| ลำดับ | ชื่อยา | รูปแบบ / ความแรง | บัญชี 2569 | เงื่อนไขข้อบ่งใช้สำคัญ |
| :---: | :--- | :--- | :---: | :--- |
| 1 | **Rituximab \*** | Sterile sol 500 mg/50 ml, 100 mg/10 ml | **`R2`** | NHL (DLBCL ฯลฯ) และโรคภูมิคุ้มกันตามเกณฑ์ |
| 2 | **Bortezomib \*** | Sterile pwdr 1 mg, 3.5 mg | **`R2`** | Multiple Myeloma ตามเกณฑ์แนวทางกำกับฯ |
| 3 | **Erlotinib** | Tablet 150 mg × 30's | **`R2`** | NSCLC ระยะลุกลาม/แพร่กระจายที่มี EGFR mutation |
| 4 | **Irinotecan** | Sterile sol 40 mg/2 ml | **`ex`** | mCRC และมะเร็งตับอ่อนตามสูตรที่กำหนด |
| 5 | **Pemetrexed** | Sterile pwdr 500 mg/vial | **`ex`** | Malignant pleural mesothelioma / NSCLC ตามเงื่อนไข |
| 6 | **Topotecan \*** | Sterile pwdr 4 mg/vial | **`ex`** | High-risk neuroblastoma / Retinoblastoma ในเด็ก |
| 7 | **Anastrozole** | Tablet 1 mg × 28's | **`ex`** | เฉพาะ 1 mg, มะเร็งเต้านม HR+ |
| 8 | **Bicalutamide** | Tablet 50 mg × 30's | **`ex`** | เฉพาะ 50 mg, มะเร็งต่อมลูกหมากตามเงื่อนไข |
| 9 | **Isotretinoin** | Capsule 10 mg × 10's | **`ex`** | เฉพาะ High-risk neuroblastoma ในผู้ป่วยเด็ก |
| 10 | **Fludarabine** | Sterile pwdr **50 mg/vial** *(เดิมพิมพ์ 5 mg)* | **`b`** | เฉพาะ 50 mg, มะเร็งเม็ดเลือดขาว CLL ฯลฯ |

#### ปรับระดับ / ถอดออกจากบัญชียาหลักแห่งชาติ (3 ชนิดยา)
| ชื่อยา | เดิม (2559) | ใหม่ (2569) | เหตุผล / การดำเนินการ |
| :--- | :---: | :---: | :--- |
| **Docetaxel** *(80 mg, 20 mg)* | จ(2) | **`ex`** | ปรับลดระดับความเข้มงวดจาก จ(2) → บัญชีเฉพาะโรค (`ex`) |
| **Letrozole** *(2.5 mg)* | จ(2) | **`ex`** | ปรับลดระดับจาก จ(2) → บัญชีเฉพาะโรค (`ex`) เช่นเดียวกับ `Anastrozole` |
| **Tegafur 100 mg + uracil 224 mg** | ง | **NED** | ถูกถอดออกจากบัญชียาหลักฯ (มี `Capecitabine` ทดแทน) |

---

### Slide 5: บัญชีรายการยาในบัญชียาหลักแห่งชาติ พ.ศ. 2569 — บัญชี `b` และ `s`

#### บัญชียาพื้นฐาน — `b` (25 ชนิดยา + 1 ชนิดคาบเกี่ยว `b/ex` | 33 รายการ)

| ลำดับ | กลุ่มยา | ชื่อยา | รูปแบบ / ความแรง | เดิม (2559) | 2569 |
| :---: | :--- | :--- | :--- | :---: | :---: |
| 1 | Alkylating *(NLEM 8.1.5)* | Cisplatin | Sterile solution 50 mg/50 ml | ค | **`b`** |
| 2 | Alkylating *(NLEM 8.1.5)* | Carboplatin | Sterile solution 450 mg/45 ml | ค | **`b`** |
| 3 | Alkylating | Cyclophosphamide * | Sterile powder 1 g/vial | ค | **`b`** |
| 4 | Alkylating | Cyclophosphamide | Tablet 50 mg × 50's | ค | **`b`** |
| 5 | Alkylating | Melphalan | Tablet 2 mg × 25's | ค | **`b`** |
| 6 | Alkylating | Chlorambucil | Tablet | ค | **`b`** |
| 7 | Alkylating | Ifosfamide * | Sterile powder 1 g/vial | ง | **`b` / `ex`** |
| 8 | Antimetabolites | Cytarabine * | Sterile solution 100 mg/5 ml | ค | **`b`** |
| 9 | Antimetabolites | Cytarabine * | Sterile solution 2000 mg/20 ml | ค | **`b`** |
| 10 | Antimetabolites | Fluorouracil (5-FU) | Sterile solution 1000 mg/20 ml | ค | **`b`** |
| 11 | Antimetabolites | Methotrexate (as sodium) | Sterile solution 50 mg/2 ml | ค | **`b`** |
| 12 | Antimetabolites | Methotrexate (as sodium) | Sterile solution 1000 mg/10 ml | ค | **`b`** |
| 13 | Antimetabolites | Methotrexate (as sodium) | Tablet 2.5 mg × 100's | ค | **`b`** |
| 14 | Antimetabolites | Mercaptopurine | Tablet 50 mg × 100's | ค | **`b`** |
| 15 | Antimetabolites | Gemcitabine | Sterile powder 1000 mg/vial | ง | **`b`** |
| 16 | Antimetabolites | Gemcitabine | Sterile powder 200 mg/vial | ง | **`b`** |
| 17 | Antimetabolites | Thioguanine (6-TG) | Tablet × 25's | ง | **`b`** |
| 18 | Antimetabolites | **Fludarabine** *(ย้ายเข้า)* | Sterile powder **50 mg/vial** *(เดิมพิมพ์ 5 mg)* | นอกบัญชีฯ | **`b`** |
| 19 | Cytotoxic antibiotics | Bleomycin | Sterile powder 15 units/vial | ค | **`b`** |
| 20 | Cytotoxic antibiotics | Dactinomycin | Sterile powder **0.5 mg/vial** *(เดิมพิมพ์ 5 mcg)* | ค | **`b`** |
| 21 | Cytotoxic antibiotics | Doxorubicin | Sterile solution 50 mg/25 ml | ค | **`b`** |
| 22 | Cytotoxic antibiotics | Idarubicin HCl * | Sterile powder 10 mg/vial | ง | **`b`** |
| 23 | Cytotoxic antibiotics | Mitomycin C | Sterile powder 2 mg/vial | ง | **`b`** |
| 24 | Cytotoxic antibiotics | Mitomycin C | Sterile powder 10 mg/vial | ง | **`b`** |
| 25 | Cytotoxic antibiotics | Mitoxantrone HCl | Sterile solution 10 mg/5 ml | ง | **`b`** |
| 26 | Other antineoplastic | Asparaginase | Sterile powder 10,000 units/vial | ค | **`b`** |
| 27 | Other antineoplastic | Hydroxycarbamide | Capsule × 100's | ค | **`b`** |
| 28 | Other antineoplastic | Dacarbazine | Sterile powder 100 mg/vial | ค | **`b`** |
| 29 | Other antineoplastic | Dacarbazine | Sterile powder 500 mg/vial | ค | **`b`** |
| 30 | Other antineoplastic | Tretinoin (ATRA) | Capsule × 100's | ค | **`b`** |
| 31 | Other antineoplastic | Paclitaxel | Sterile solution 300 mg/50 ml | ค | **`b`** |
| 32 | Other antineoplastic | Arsenic trioxide | Sterile solution 10 mg/10 ml | ค | **`b`** |
| 33 | Hormone antagonists | Tamoxifen citrate | Tablet 20 mg × 30's | ค | **`b`** |

#### บัญชียาทางเลือก — `s` (3 ชนิดยา | 3 รายการ)

| ลำดับ | กลุ่มยา | ชื่อยา | รูปแบบ / ความแรง | เดิม (2559) | 2569 |
| :---: | :--- | :--- | :--- | :---: | :---: |
| 1 | Vinca alkaloids & etoposide | Etoposide | Sterile solution 100 mg/5 ml | ค | **`s`** |
| 2 | Vinca alkaloids & etoposide | Vinblastine | Sterile powder 10 mg/vial | ค | **`s`** |
| 3 | Vinca alkaloids & etoposide | Vincristine (as sulfate) * | Sterile solution 2 mg/2 ml | ค | **`s`** |

---

### Slide 6: บัญชีรายการยาในบัญชียาหลักแห่งชาติ พ.ศ. 2569 — บัญชี `ex` และ `R2`

#### บัญชียาเฉพาะโรค — `ex` *(ง เดิม)* (12 ชนิดยา + Ifosfamide | 13 รายการ)

| ลำดับ | กลุ่มยา | ชื่อยา | รูปแบบ / ความแรง | เดิม (2559) | 2569 |
| :---: | :--- | :--- | :--- | :---: | :---: |
| 1 | Alkylating *(NLEM 8.1.5)* | Oxaliplatin | Sterile solution 100 mg/20 ml | ง | **`ex`** |
| 2 | Antimetabolites | Capecitabine | Tablet × 120's | ง | **`ex`** |
| 3 | Other antineoplastic | **Docetaxel** *(ปรับลดระดับ)* | Sterile solution 80 mg/vial | จ(2) | **`ex`** |
| 4 | Other antineoplastic | **Docetaxel** *(ปรับลดระดับ)* | Sterile solution 20 mg/vial | จ(2) | **`ex`** |
| 5 | Other antineoplastic | **Irinotecan** *(ย้ายเข้า)* | Sterile solution 40 mg/2 ml | นอกบัญชีฯ | **`ex`** |
| 6 | Other antineoplastic | **Pemetrexed** *(ย้ายเข้า)* | Sterile powder 500 mg/vial | นอกบัญชีฯ | **`ex`** |
| 7 | Other antineoplastic | **Topotecan \*** *(ย้ายเข้า)* | Sterile powder 4 mg/vial | นอกบัญชีฯ | **`ex`** |
| 8 | Other antineoplastic | **Isotretinoin** *(ย้ายเข้า)* | Capsule 10 mg × 10's *(เด็ก HR-NB)* | นอกบัญชีฯ | **`ex`** |
| 9 | Hormone antagonists | Megestrol acetate | Tablet 160 mg × 30's | ง | **`ex`** |
| 10 | Hormone antagonists | **Letrozole** *(ปรับลดระดับ)* | Tablet 2.5 mg × 100's | จ(2) | **`ex`** |
| 11 | Hormone antagonists | **Anastrozole** *(ย้ายเข้า)* | Tablet 1 mg × 28's | นอกบัญชีฯ | **`ex`** |
| 12 | Hormone antagonists | **Bicalutamide** *(ย้ายเข้า)* | Tablet 50 mg × 30's | นอกบัญชีฯ | **`ex`** |
| 13 | Febrile neutropenia | Filgrastim | Sterile solution 300 mcg/syringe | ง | **`ex`** |

> *(หมายเหตุ: `Ifosfamide` มีสถานะ **`ex`** เพิ่มเติมสำหรับข้อบ่งใช้ sarcoma, Wilms' tumor, neuroblastoma และ germ cell tumor)*

#### บัญชียาพิเศษที่กำหนดแนวทางการใช้ยา — `R2` *(จ(2) เดิม)* (7 ชนิดยา | 11 รายการ)

| ลำดับ | กลุ่มยา | ชื่อยา | รูปแบบ / ความแรง | เดิม (2559) | 2569 | OCPA |
| :---: | :--- | :--- | :--- | :---: | :---: | :---: |
| 1 | Other antineoplastic | Imatinib mesilate | Tablet 100 mg × 60's | จ(2) | **`R2`** | ✅ |
| 2 | Other antineoplastic | Nilotinib | Capsule 200 mg × 28's | จ(2) | **`R2`** | ✅ |
| 3 | Other antineoplastic | Nilotinib *(ตัดซ้ำนอกบัญชีฯแล้ว)* | Capsule 150 mg × 28's | จ(2) | **`R2`** | ✅ |
| 4 | Other antineoplastic | Dasatinib | Tablet 70 mg × 60's | จ(2) | **`R2`** | ✅ |
| 5 | Other antineoplastic | Trastuzumab | Sterile powder 440 mg/vial | จ(2) | **`R2`** | ✅ |
| 6 | Other antineoplastic | Trastuzumab | Sterile powder 150 mg/vial | จ(2) | **`R2`** | ✅ |
| 7 | Other antineoplastic | **Rituximab \*** *(ย้ายเข้า)* | Sterile solution 500 mg/50 ml | นอกบัญชีฯ | **`R2`** | ✅ |
| 8 | Other antineoplastic | **Rituximab \*** *(ย้ายเข้า)* | Sterile solution 100 mg/10 ml | นอกบัญชีฯ | **`R2`** | ✅ |
| 9 | Other antineoplastic | **Bortezomib \*** *(ย้ายเข้า)* | Sterile powder 1 mg | นอกบัญชีฯ | **`R2`** | ✅ |
| 10 | Other antineoplastic | **Bortezomib \*** *(ย้ายเข้า)* | Sterile powder 3.5 mg | นอกบัญชีฯ | **`R2`** | ✅ |
| 11 | Other antineoplastic | **Erlotinib** *(ย้ายเข้า)* | Tablet 150 mg × 30's | นอกบัญชีฯ | **`R2`** | ✅ |

---

### Slide 7: บัญชีรายการยานอกบัญชียาหลักแห่งชาติ พ.ศ. 2569 — `NED` (12 ชนิดยา | 13 รายการ)

| ลำดับ | กลุ่มยา | ชื่อยา | รูปแบบ / ความแรง | เดิม (2559) | หมายเหตุสิทธิการเบิกจ่าย |
| :---: | :--- | :--- | :--- | :---: | :--- |
| 1 | Injection (NED) | Cetuximab * | Sterile solution 100 mg/20 ml | นอกบัญชีฯ | ไม่อยู่ในระบบเบิกจ่ายตรง OCPA |
| 2 | Injection (NED) | Eribulin * | Sterile solution *(ทะเบียน 0.5 mg/ml)* | นอกบัญชีฯ | ต้นฉบับพิมพ์ 5 mcg/ml |
| 3 | Oral (NED) | **Tegafur + uracil (UFT)** | Capsule 100/224 mg × 1's | **บัญชี ง** | **ถูกถอดออกจากบัญชีฯ แล้ว** |
| 4 | Oral (NED) | Exemestane | Tablet 25 mg × 30's | นอกบัญชีฯ | — |
| 5 | Oral (NED) | Axitinib | Tablet 5 mg × 14's | นอกบัญชีฯ | — |
| 6 | Oral (NED) | Crizotinib | Capsule 250 mg × 30's | นอกบัญชีฯ | ✅ เบิกได้สิทธิข้าราชการ (OCPA ว.185) / PAP |
| 7 | Oral (NED) | Everolimus | Tablet 10 mg × 30's | นอกบัญชีฯ | เฉพาะ 10 mg (มะเร็ง) เป็น NED; 0.25/0.5 mg เป็น `ex` (ปลูกถ่ายอวัยวะ) |
| 8 | Oral (NED) | Lapatinib | Tablet 250 mg × 70's | นอกบัญชีฯ | ไม่อยู่ในระบบเบิกจ่ายตรง OCPA |
| 9 | Oral (NED) | Pazopanib | Tablet 200 mg × 20's | นอกบัญชีฯ | ✅ เบิกได้สิทธิข้าราชการ (OCPA ว.424) |
| 10 | Oral (NED) | Pazopanib | Tablet 400 mg × 30's | นอกบัญชีฯ | ✅ เบิกได้สิทธิข้าราชการ (OCPA ว.424) |
| 11 | Oral (NED) | Regorafenib *(เดิม Regorafinib)* | Tablet 40 mg × 28's | นอกบัญชีฯ | — |
| 12 | Oral (NED) | Sorafenib | Tablet 200 mg × 60's | นอกบัญชีฯ | ✅ เบิกได้สิทธิข้าราชการ (OCPA ว.62) |
| 13 | Oral (NED) | Sunitinib | Capsule 12.5 mg × 28's | นอกบัญชีฯ | ✅ เบิกได้สิทธิข้าราชการ (OCPA ว.34) |

---

### Slide 8: ประเด็นเสนอพิจารณาต่อคณะกรรมการ PTC และงานทะเบียนยา

1. **ปรับฐานข้อมูลทะเบียนยาและระบบเบิกจ่าย (HIS / Drug Formulary):**
   * อัปเดตรหัสบัญชีย่อยทั้งหมดเป็นระบบปี 2569 (`b`, `s`, `ex`, `R2`)
   * โอนรายการยาที่เข้าบัญชีฯ แล้ว **10 ชนิดยา** จากหมวด NED เข้าสู่หมวด ED เพื่อให้ทุกสิทธิการรักษาเข้าถึงได้ตามเงื่อนไข
   * ปรับลดเงื่อนไขการควบคุม `Docetaxel` และ `Letrozole` จาก `R2` (จ(2)) เป็น `ex` (ง เดิม)
2. **แก้ไขความคลาดเคลื่อนในข้อมูลต้นฉบับ (Data Cleanup):**
   * **ตัดรายการซ้ำ:** ลบ `Nilotinib 150 mg` ออกจากหมวดยานอกบัญชีฯ (ป้องกันการนับวงเงิน 3.25 ล้านบาทซ้ำซ้อน)
   * **แก้ไขความแรงที่พิมพ์คลาดเคลื่อน:** `Fludarabine` (`5 mg` → `50 mg/vial`), `Dactinomycin` (`5 mcg` → `0.5 mg/vial`), `Eribulin` (`5 mcg/ml` → `0.5 mg/ml`), `Regorafinib` → `Regorafenib`
3. **มติคงไว้ / ตัดออก / กำกับสิทธิ์เฉพาะราย (ต่อเนื่องจากปี 2559):**
   * **ตัดออกจากบัญชี รพ.:** `Flutamide` (Prostate cancer — มี `Bicalutamide` ที่เข้าบัญชี `ex` ทดแทน) และพิจารณา `Tegafur + uracil` ซึ่งถูกถอดออกจากบัญชียาหลักฯ แล้ว
   * **คงไว้แม้ใช้น้อย:** `Fludarabine` (`b`) และ `Arsenic trioxide` (`b`) สำหรับ Adult hematologic malignancy
   * **เงื่อนไขเฉพาะราย:** `Isotretinoin` เข้าบัญชี `ex` เฉพาะ **High-risk neuroblastoma ในผู้ป่วยเด็ก** สอดคล้องกับมติเดิมของ รพ. ที่กำหนดให้ พญ.กิตติมา กาญจนกำแหง สั่งจ่ายเฉพาะผู้ป่วยเด็ก
4. **ข้อแนะนำก่อนประกาศใช้จริง:** ตรวจสอบรหัส `Oxaliplatin` (`ex` vs `b`) และรายละเอียดเงื่อนไขข้อบ่งใช้รายตัว (Criteria for Use) จากเอกสารแนบท้ายราชกิจจานุเบกษา เล่ม 143 ตอนพิเศษ 85 ง (30 มี.ค. 2569)

---

## ส่วนที่ 2 (Slide 9): รายการยาในระบบ OCPA ของกรมบัญชีกลางทั้งหมด (อัปเดต ธ.ค. 2569)

> **ภาพรวม:** ยารักษาโรคมะเร็งและโลหิตวิทยาที่มีค่าใช้จ่ายสูงที่ต้องขออนุมัติล่วงหน้าผ่าน **ระบบ OCPA (สิทธิสวัสดิการรักษาพยาบาลข้าราชการ)** มี **28 ชนิดยาหลัก** *(เดิม 27 รายการ + เพิ่ม `Olaparib` ตาม ว.915 มีผล 15 ธ.ค. 2569; หากรวม `Ceritinib` แนวทางร่วม/รายเดิม เป็น **29 ชนิดยา**)*  
> *(สัญลักษณ์ `✅` = มียาอยู่ในบัญชี รพ. ที่ส่งมา รวม 11 ชนิดยา)*

### ก. กลุ่มมะเร็งเต้านมและมะเร็งรังไข่ (4 ชนิดยา)
| ลำดับ | ชื่อยา | ข้อบ่งใช้ในระบบ OCPA | หนังสือเวียน | ในบัญชี รพ. |
| :---: | :--- | :--- | :---: | :---: |
| 1 | **Trastuzumab** | มะเร็งเต้านม (EBC / MBC HER2+) และมะเร็งกระเพาะอาหาร (GC) | ว.1342 | ✅ (`R2`) |
| 2 | **Pertuzumab** | มะเร็งเต้านม (EBC / MBC HER2+) ร่วมกับ Trastuzumab | ว.1342 | — |
| 3 | **Palbociclib** | มะเร็งเต้านมระยะแพร่กระจาย (MBC: HR+, HER2- postmenopausal) *(แทน Ribociclib)* | ว.185 | — |
| 4 | **Olaparib** *(ใหม่)* | มะเร็งรังไข่ (1st-line maintenance, gBRCA+) และมะเร็งเต้านม (Adjuvant, gBRCA1/2+, HER2-) | ว.915 *(15 ธ.ค. 69)* | — |

### ข. กลุ่มมะเร็งปอดชนิดไม่ใช่เซลล์เล็ก — NSCLC (9 ชนิดยา)
| ลำดับ | ชื่อยา | ข้อบ่งใช้ในระบบ OCPA | หนังสือเวียน | ในบัญชี รพ. |
| :---: | :--- | :--- | :---: | :---: |
| 5 | **Erlotinib** | NSCLC ระยะลุกลาม/แพร่กระจาย (EGFR+) | ว.1287 | ✅ (`R2`) |
| 6 | **Gefitinib** | NSCLC ระยะลุกลาม/แพร่กระจาย (EGFR+) | ว.1287 | — |
| 7 | **Osimertinib** | NSCLC ระยะลุกลาม/แพร่กระจาย (EGFR+) | ว.1287 | — |
| 8 | **Brigatinib** | NSCLC ระยะแพร่กระจาย (ALK+) | ว.185 | — |
| 9 | **Ceritinib** | NSCLC ระยะแพร่กระจาย (ALK+) *(ปรับแนวทางร่วมกับ Brigatinib / รายเดิม)* | ว.185 | — |
| 10 | **Crizotinib** | NSCLC ระยะแพร่กระจาย (ROS-1 fusion) | ว.185 | ✅ (`NED`) |
| 11 | **Atezolizumab** | NSCLC ตามเงื่อนไขข้อบ่งใช้ | ว.340 | — |
| 12 | **Durvalumab** | NSCLC ตามเงื่อนไขข้อบ่งใช้ | ว.609 | — |
| 13 | **Pembrolizumab** | NSCLC และ Melanoma (MMN) ตามเงื่อนไข | ว.375 | — |

### ค. กลุ่มมะเร็งต่อมลูกหมาก — CRPC (2 ชนิดยา)
| ลำดับ | ชื่อยา | ข้อบ่งใช้ในระบบ OCPA | หนังสือเวียน | ในบัญชี รพ. |
| :---: | :--- | :--- | :---: | :---: |
| 14 | **Abiraterone** | มะเร็งต่อมลูกหมากดื้อต่อการตัดฮอร์โมน (CRPC) *(250 mg / 1000 mg)* | ว.693 | — |
| 15 | **Enzalutamide** | มะเร็งต่อมลูกหมากดื้อต่อการตัดฮอร์โมน (CRPC) | ว.693 | — |

### ง. กลุ่มมะเร็งลำไส้ใหญ่-ทวารหนัก และรังไข่ (2 ชนิดยา)
| ลำดับ | ชื่อยา | ข้อบ่งใช้ในระบบ OCPA | หนังสือเวียน | ในบัญชี รพ. |
| :---: | :--- | :--- | :---: | :---: |
| 16 | **Bevacizumab** | มะเร็งลำไส้ใหญ่และทวารหนัก (CRC) และมะเร็งรังไข่ (OVC) | ว.424 | — |
| 17 | **Panitumumab** | มะเร็งลำไส้ใหญ่และทวารหนัก (CRC ชนิด RAS-WT) | ว.424 | — |

### จ. กลุ่มมะเร็งตับ / ไทรอยด์ / ไต / เนื้อเยื่ออ่อน / GIST (4 ชนิดยา)
| ลำดับ | ชื่อยา | ข้อบ่งใช้ในระบบ OCPA | หนังสือเวียน | ในบัญชี รพ. |
| :---: | :--- | :--- | :---: | :---: |
| 18 | **Sorafenib** | มะเร็งตับ (HCC) และมะเร็งไทรอยด์ (ThC) | ว.62 | ✅ (`NED`) |
| 19 | **Lenvatinib** | มะเร็งตับ (HCC) และมะเร็งไทรอยด์ (ThC) | ว.62 | — |
| 20 | **Pazopanib** | มะเร็งไต (RCC) และมะเร็งเนื้อเยื่ออ่อน (STS) | ว.424 | ✅ (`NED`) |
| 21 | **Sunitinib** | มะเร็งเนื้องอกทางเดินอาหาร (GIST) | ว.34 | ✅ (`NED`) |

### ฉ. กลุ่มโรคทางโลหิตวิทยาและมะเร็งเม็ดเลือด (8 ชนิดยา)
| ลำดับ | ชื่อยา | ข้อบ่งใช้ในระบบ OCPA | หนังสือเวียน | ในบัญชี รพ. |
| :---: | :--- | :--- | :---: | :---: |
| 22 | **Imatinib** | CML, Ph+ ALL, GIST และ DFSP | ว.34, ว.1342 | ✅ (`R2`) |
| 23 | **Nilotinib** | CML *(ปรับแนวทางใหม่ตาม ว.185)* | ว.185 | ✅ (`R2`) |
| 24 | **Dasatinib** | CML *(ว.185)* และ Ph+ ALL *(ว.34)* | ว.34, ว.185 | ✅ (`R2`) |
| 25 | **Ponatinib** | CML ตามเงื่อนไขข้อบ่งใช้ | ว.442 | — |
| 26 | **Bortezomib** | Multiple Myeloma (MM) และ Amyloidosis (AMY) | ว.243, ว.1551 | ✅ (`R2`) |
| 27 | **Lenalidomide** | Multiple Myeloma (MM) และ MDS 5q- syndrome | ว.85 | — |
| 28 | **Rituximab** | DLBCL, FCL, LPL, MCL, MZL, pNHL ในเด็ก *(ว.243)* และ CLL/SLL *(ว.442)* | ว.243, ว.442 | ✅ (`R2`) |
| 29 | **Ruxolitinib** | Primary Myelofibrosis (PMF) | ว.532 | — |

### ข้อควรทราบเพิ่มเติมสำหรับงานปฏิบัติ OCPA
* **ยาที่ยกเลิกเกณฑ์รายใหม่ (เบิกต่อได้เฉพาะผู้ป่วยรายเดิม / Old Case):** `Ribociclib` (ใช้ `Palbociclib` แทนในรายใหม่ตาม ว.185) และ `Alectinib`
* **ยากำหนดอัตราเบิกจ่ายกลาง (หนังสือ ว.537 ลว. 13 ส.ค. 2568 มีผล 1 พ.ย. 2568):** กำหนดเพดานอัตราเบิกจ่ายกลางสำหรับยามะเร็งราคาสูงหลายรายการ (เช่น `Fulvestrant`, `Bendamustine`, `Azacitidine`, `Abiraterone`, `Bortezomib`, `Dasatinib`, `Imatinib`, `Rituximab`, `Trastuzumab` ฯลฯ)
* **ช่องทางตรวจสอบ Protocol และดาวน์โหลดแบบฟอร์มล่าสุด:** [cgd.go.th](https://www.cgd.go.th), [mra.or.th](https://mra.or.th), [rama.mahidol.ac.th/cancer_center](https://www.rama.mahidol.ac.th/cancer_center/)

---

## ภาคผนวก: ข้อมูลต้นฉบับเดิมของโรงพยาบาล (ยอดใช้ปี 2558 และแผนซื้อ/วงเงินปี 2559)

### 1. ยาในบัญชียาหลักแห่งชาติ (ข้อมูลเดิมปี 2559)
| กลุ่มยา (เดิม) | บัญชีเดิม | ชื่อยา | รูปแบบ | ราคากลาง | ราคาอ้างอิง | ราคาปัจจุบัน | บริษัท | ยอดใช้ 2558 | แผนซื้อ 2559 (วงเงิน) |
| :--- | :---: | :--- | :--- | :---: | :---: | :---: | :--- | :---: | :--- |
| Alkylating agents | ค | Cisplatin | Steriled solution 50mg/50ml | 447.26 | - | 447.26 | FK | 204 | 215 (335,000.00) |
| Alkylating agents | ค | Carboplatin | Steriled solution 450 mg/45ml | 1,250.83 | - | 963.00 | FK | 576 | 704 (880,584.32) |
| Alkylating agents | ค | Cyclophosphamide * | Steriled powder 1 gm/vial | 422.65 | - | 422.65 | Baxtor | 1,320 | 1,550 (655,107.50) |
| Alkylating agents | ค | Cyclophosphamide | Tablet 50 mg × 50's | 250.059 | - | 250.00 | Pinyo Pha | 364 | 376 (94,000.00) |
| Alkylating agents | ค | Melphalan | Tablet 2 mg × 25's | - | 2,113.25 | 2,113.25 | Zuellig | 43 | 37 (17,617.55) |
| Alkylating agents | ค | Chlorambucil | Tablet | 342.40 | - | 342.40 | Zuellig | 112 | 121 (44,019.80) |
| Alkylating agents | ง | Ifosfamide * | Steriled powder 1 gm/vial | - | 1,190.55 | 1,027.20 | Baxter | 228 | 216 (250,765.20) |
| Alkylating agents | ง | Oxaliplatin | Sterile solution 100 mg/20ml | - | 2,495.00 | 1,926.00 | FK | 642 (150mg) | 820 (10,704,280.00) |
| Antimetabolites | ค | Cytosine arabinoside * | Steriled solution 100 mg/5ml | - | 219.56 | 236.47 | Pfizer | 108 | 100 (23,647.00) |
| Antimetabolites | ค | Cytosine arabinoside * | Steriled solution 2000 mg/20ml | - | 2,562.65 | 2,562.65 | Pfizer | 289 | 284 (727,792.60) |
| Antimetabolites | ค | Fluorouracil (5-FU) | Steriled solution 1000 mg/20ml | 179.99 | - | 120.00 | Biochem | 2,856 | 3,556 (426,720.00) |
| Antimetabolites | ค | Methotrexate (as sodium salt) | Steriled solution 50 mg/2ml | 160.00 | - | 110.00 | Pacific | 301 | 347 (40,470.61) |
| Antimetabolites | ค | Methotrexate (as sodium salt) | Steriled solution 1000 mg/10ml | - | 1,500.00 | 1,700.00 | Pacific | - | - |
| Antimetabolites | ค | Methotrexate (as sodium salt) | Tablet 2.5 mg × 100's | 590.10 | - | 380.00 | pharmadiea | 1,067 | 1,097 (416,860.00) |
| Antimetabolites | ค | Mercaptopurine | Tablet 50 mg × 100's | - | 1,800.00 | 1,800.00 | Kenyaku | 84 | 59 (106,200.00) |
| Antimetabolites | ง | Capecitabine | Tablet × 120's | - | 15,116.96 | 15,116.96 | Roche | 265 | 304 (4,595,555.84) |
| Antimetabolites | ง | Gemcitabine | Steriled powder 1000 mg/vial | - | 10,356.53 [lilly] / 2,209.12 [FK] / 3,100 [Hospira] | 2,900.00 [หลังแถม 1,833.33] 2 แถม 1 | Pacific | 295 | 339 (983,100.00) |
| Antimetabolites | ง | Gemcitabine | Steriled powder 200 mg/vial | - | 2,171.03 [lilly] / 710.48 [FK] / 800.00 [Hospira] | 700.00 | Pacific | 516 | 470 (329,000.00) |
| Antimetabolites | ง | Tegafur 100 mg + uracil 224 mg | Capsule × 1's | 56.00 | - | 55.94 | ATB | 370 | 411 (1,609,558.20) |
| Antimetabolites | ง | Thioguanine (6-TG) | Tablet × 25's | - | 2,097.20 | 1,700.00 | GPO | 7 | 16 (27,200.00) |
| Vinca alkaloids & etoposide | ค | Etoposide | Steriled solution 100 mg/5ml | 321.00 | - | 280.00 (10+2) | Pacific | 374 | 397 (111,160.00) |
| Vinca alkaloids & etoposide | ค | Vinblastine | Steriled powder 10 mg/vial | - | 310.00 | 365.00 | Naprod | 80 | 68 (21,080.00) |
| Vinca alkaloids & etoposide | ค | Vincristine (as sulfate salt) * | Sterile solution 2 mg/2ml | - | 257.87 | 257.87 | Masu | 756 | 934 (240,850.58) |
| Cytotoxic antibiotics | ค | Bleomycin | Steriled powder 15 units/vial | 1,200.00 | - | 1,200.00 | Pharmaland | 120 | 135 (162,000.00) |
| Cytotoxic antibiotics | ค | Dactinomycin | Steriled powder 5 mcg/vial | - | 780.00 | 780.00 | Celon | 50 | 57 (44,460.00) |
| Cytotoxic antibiotics | ค | Doxorubicin | Steriled solution 50 mg/25ml | 738.30 | - | 738.30 | Pfizer | 1,704 | 1,910 (1,410,153.00) |
| Cytotoxic antibiotics | ง | Idarubicin HCl * | Steriled powder 10 mg/vial | - | 6,931.34 | 6,868.33 | Pfizer | 145 | 176 (1,208,944.00) |
| Cytotoxic antibiotics | ง | Mitomycin C | Steriled powder 2 mg/vial | 295.00 | - | 220.00 | Atlanta medicare | 67 | 67 (14,740.00) |
| Cytotoxic antibiotics | ง | Mitomycin C | Steriled powder 10 mg/vial | - | 700.00 | 710.00 | Atlanta medicare | 152 | 123 (86,100.00) |
| Cytotoxic antibiotics | ง | Mitoxantrone HCl | Steriled solution 10 mg/5ml | - | 4,026.41 | 4,162.30 | Baxter | - | - |
| Other antineoplastic drugs | ค | Asparaginase | Steriled powder 10000 units/vial | 1,675.00 | - | 1,675.00 | Kyowa hakko | 252 | 200 (553,000.00) |
| Other antineoplastic drugs | ค | Hydroxycarbamide (Hydroxyurea) | Capsule × 100's | - | 2,108.97 | 2,108.97 | Bristol | 716 | 879 (1,853,969.22) |
| Other antineoplastic drugs | ค | Dacarbazine | Steriled powder 100 mg/vial | - | 1,921.19 | 1,310.75 | BL Hua | 132 | 97 (186,822.00) |
| Other antineoplastic drugs | ค | Dacarbazine | Steriled powder 500 mg/vial | - | 8,381.67 | 6,553.75 | BL Hua | 48 | 48 (385,200.00) |
| Other antineoplastic drugs | ค | Tretinoin (ATRA) | Capsule × 100's | - | 8,839.34 | 9,458.80 | Roche | 31 | 35 (309,374.45) |
| Other antineoplastic drugs | ค | Paclitaxel | Steriled solution 300 mg/50ml | - | 3,725.00 | 3,600.00 | Pacific | 396 | 472 (1,888,000.00) |
| Other antineoplastic drugs | ค | Arsenic trioxide | Steriled solution 10mg/10ml | - | - | - | - | - | - |
| Other antineoplastic drugs | จ(2) | Docetaxel | Steriled solution 80 mg/vial | - | - | 6,000.00 | Sanofi | 1 | 5 (30,000.00) |
| Other antineoplastic drugs | จ(2) | Docetaxel | Steriled solution 20 mg/vial | - | - | 2,300.00 | Sanofi | - | - |
| Other antineoplastic drugs | จ(2) | Imatinib mesilate | Tablet 100 mg × 60's | - | 54,891.00 | 54,891.00 | Zuellig | 58 | 76 (4,171,716.00) |
| Other antineoplastic drugs | จ(2) | Nilotinib | Capsule 200 mg × 28's | - | 41,623.00 | - | โครงการ | - | - |
| Other antineoplastic drugs | จ(2) | Nilotinib | Capsule 150 mg × 28's | - | - | 24,449.50 | Zuellig | 114 | 133 (3,251,783.50) |
| Other antineoplastic drugs | จ(2) | Dasatinib | Tablet 70 mg × 60's | - | 165,019.69 | - | โครงการ | - | - |
| Other antineoplastic drugs | จ(2) | Trastuzumab | Steriled powder 440 mg/vial | - | 77,040.00 | - | Roche | - | - |
| Other antineoplastic drugs | จ(2) | Trastuzumab | Steriled powder 150 mg/vial | - | 15,312.80 | - | Roche | 7 | 7 (199,870.65) |
| Hormone antagonists | ค | Tamoxifen citrate | Tablet 20 mg × 30's | - | 175.00 | 159.43 | Zuellig | 2,518 | 3,262 (520,060.66) |
| Hormone antagonists | ง | Megestrol acetate | Tablet 160 mg × 30's | 1,950.61 | - | 1,950.61 | Bristol | 43 | 46 (89,728.06) |
| Hormone antagonists | จ(2) | Letrozole | Tablet 2.5 mg × 100's | - | 4,601/30's [Femara] | 499.50 กำลังจะทำ CL | GPO | 373 | 391 (1,798,991.00) |
| Drug for febrile neutropenia | ง | Filgrastim | Steriled solution 300 mcg/syringe | 1,500.14 | - | 658.05 | Cosma medical | - | - |

### 2. ยานอกบัญชียาหลักแห่งชาติ (ข้อมูลเดิมปี 2559)
| กลุ่มยา (เดิม) | ชื่อยา | รูปแบบ | ราคากลาง | ราคาอ้างอิง | ราคาปัจจุบัน | บริษัท | ยอดใช้ 2558 | แผนซื้อ 2559 (วงเงิน) |
| :--- | :--- | :--- | :---: | :---: | :---: | :--- | :---: | :--- |
| Injection cancer drugs | Bortezomib * | Steriled powder 1 mg | - | 21,025.50 | 21,025.50 | Janssen | 100 | 126 (2,649,213.00) |
| Injection cancer drugs | Bortezomib * | Steriled powder 3.5 mg | - | 57,138.00 | 57,138.00 | Janssen | 40 | 37 (2,114,106.00) |
| Injection cancer drugs | Cetuximab * | Steriled solution 100 mg/20ml | - | 12,305.00 | 12,305.00 | Merck | - | - |
| Injection cancer drugs | Eribulin * | Steriled solution 5 mcg/ml | - | 12,305.00 | 12,305.00 | Pfizer | 10 | 10 (123,050.00) |
| Injection cancer drugs | Irinotecan | Sterile solution 40 mg/2ml | - | 1,500.00 [Hospira] | 6,420.00 [1+2] | Pfizer | 327 | 284 (1,823,280.00) |
| Injection cancer drugs | Pemetrexed | Sterile powder 500 mg/vial | - | 33,705.00 | 33,705.00 | ATB | 14 | 18 (606,690.00) |
| Injection cancer drugs | Rituximab * | Steriled solution 500 mg/50ml | - | 60,455.00 | 60,455.00 | Roche | 61 | 78 (4,715,490.00) |
| Injection cancer drugs | Rituximab * | Steriled solution 100 mg/10 ml | - | 31,262.19 | 31,262.19 | Roche | 29 | 33 (1,031,652.27) |
| Injection cancer drugs | Topotecan * | Sterile powder 4 mg/vial | - | 15,515.00 | 15,515.00 | Glaxo | - | - |
| Injection cancer drugs | Fludarabine | Steriled powder 5mg/vial | - | - | - | - | - | - |
| Oral cancer drugs | Anastrozole | Tablet 1 mg × 28's | - | 5,885.00 | 5,590.75 [5+1] | Astra Zeneca | 145 | 163 (911,292.25) |
| Oral cancer drugs | Axitinib | Tablet 5 mg × 14's | - | - | 36,594.00 | Pfizer | - | - |
| Oral cancer drugs | Bicalutamide | Tablet 50 mg × 30's | - | 6,420.00 | 4,458.33 | FCP | 181 | 168 (898,800.00) |
| Oral cancer drugs | Crizotinib | Capsule 250 mg × 30's | - | - | 33,170.00 | Pfizer | 12 | 22 (729,740.00) |
| Oral cancer drugs | Erlotinib | Tablet 150 mg × 30's | - | 59,443.85 | 59,443.85 | Roche | 28 | 47 (2,793,860.95) |
| Oral cancer drugs | Exemestane | Tablet 25 mg × 30's | - | 3,370.50 | 3,370.50 | Pfizer | 6 | 2 (6,615.00) |
| Oral cancer drugs | Everolimus | Tablet 10 mg × 30's | - | 149,790.00 | 149,800.00 [ราคาเดิม] | Novartis | - | - |
| Oral cancer drugs | Lapatinib | Tablet 250 mg × 70's | - | 19,260.00 | - | - | - | - |
| Oral cancer drugs | Nilotinib *(ซ้ำกับ จ(2))* | Capsule 150 mg × 28's | - | 24,449.50 | 24,449.50 | Novartis | 114 | 133 (3,251,783.50) |
| Oral cancer drugs | Pazopanib | Tablet 200 mg × 20's | - | 19,099.50 | 19,099.50 | Novartis | 6 | 4 (76,398.00) |
| Oral cancer drugs | Pazopanib | Tablet 400 mg × 30's | - | - | 38,199.00 | Novartis | 6 | 6 (229,194.00) |
| Oral cancer drugs | Regorafinib | Tablet 40 mg × 28's | - | 56,528.05 | 56,528.10 | Bayer | 0 | 3 (169,584.30) |
| Oral cancer drugs | Sorafenib | Tablet 200 mg × 60's | - | 83,525.24 | 83,525.24 | Bayer | - | - |
| Oral cancer drugs | Sunitinib | Capsule 12.5 mg × 28's | - | 30,814.00 | 30,814.00 | Pfizer | 6 | 12 (369,779.16) |
| Oral cancer drugs | Isotretinoin (Raacutane) | Capsule 10 mg × 10's *(พญ.กิตติมา สั่งจ่ายเท่านั้น)* | - | - | - | - | - | - |

### 3. บันทึกเพิ่มเติมต้นฉบับ (ปี 2559)
* ตัดยาออกจากบัญชียารักษามะเร็งและยาร่วม จำนวน 1 รายการ ได้แก่ **Flutamide** สำหรับ Prostate cancer
* **Isotretinoin** กำหนดให้ พญ.กิตติมา กาญจนกำแหง เป็นผู้สั่งจ่ายในผู้ป่วยเด็กเท่านั้นเป็นกรณีพิเศษ เนื่องจากยาติดบัญชีเป็นเวชสำอาง
* คงไว้ในบัญชี 2 รายการ ได้แก่ **Fludarabine** และ **Arsenic trioxide** สำหรับ adult hematologic malignancy เนื่องจากใช้ปริมาณน้อยมากแต่มีความจำเป็นต่อการรักษา
