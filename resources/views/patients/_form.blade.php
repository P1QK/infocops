<div class="alert alert-info">
    <strong>โหมดบันทึกข้อมูลอิสระ (Manual Input):</strong>
    <span>ผู้ใช้งานสามารถระบุเลข HN ข้อมูลผู้ป่วย สิทธิการรักษา และรายละเอียดการใช้ยามะเร็งมูลค่าสูงได้เองโดยไม่ต้องดึงข้อมูลจาก HosXP</span>
</div>

<h3 class="form-section-title">1. ข้อมูลพื้นฐานผู้ป่วย (Demographics & Anthropometry)</h3>
<div class="form-grid-3">
    <div class="form-field">
        <label class="form-label" for="hn">เลข HN <span class="req">*</span></label>
        <input type="text" id="hn" name="hn" class="form-control tabular" required
               value="{{ old('hn', $patient->hn ?? '') }}" placeholder="เช่น 69001234">
        @error('hn') <span class="form-error">{{ $message }}</span> @enderror
    </div>

    <div class="form-field">
        <label class="form-label" for="cid_last4">เลขบัตร ปชช. 4 หลักท้าย (ไม่บังคับ)</label>
        <input type="text" id="cid_last4" name="cid_last4" maxlength="4" class="form-control tabular"
               value="{{ old('cid_last4', $patient->cid_last4 ?? '') }}" placeholder="เช่น 4821">
        <span class="form-hint">เก็บเฉพาะ 4 หลักท้ายเพื่อความปลอดภัยตาม PDPA</span>
        @error('cid_last4') <span class="form-error">{{ $message }}</span> @enderror
    </div>

    <div class="form-field">
        <label class="form-label" for="phone">เบอร์โทรศัพท์ติดต่อ</label>
        <input type="text" id="phone" name="phone" class="form-control tabular"
               value="{{ old('phone', $patient->phone ?? '') }}" placeholder="เช่น 081-234-5678">
        @error('phone') <span class="form-error">{{ $message }}</span> @enderror
    </div>

    <div class="form-field">
        <label class="form-label" for="prefix">คำนำหน้า</label>
        <input type="text" id="prefix" name="prefix" class="form-control"
               value="{{ old('prefix', $patient->prefix ?? '') }}" placeholder="นาย / นาง / นางสาว">
        @error('prefix') <span class="form-error">{{ $message }}</span> @enderror
    </div>

    <div class="form-field">
        <label class="form-label" for="first_name">ชื่อ <span class="req">*</span></label>
        <input type="text" id="first_name" name="first_name" class="form-control" required
               value="{{ old('first_name', $patient->first_name ?? '') }}">
        @error('first_name') <span class="form-error">{{ $message }}</span> @enderror
    </div>

    <div class="form-field">
        <label class="form-label" for="last_name">นามสกุล <span class="req">*</span></label>
        <input type="text" id="last_name" name="last_name" class="form-control" required
               value="{{ old('last_name', $patient->last_name ?? '') }}">
        @error('last_name') <span class="form-error">{{ $message }}</span> @enderror
    </div>

    <div class="form-field">
        <label class="form-label" for="gender">เพศ</label>
        <select id="gender" name="gender" class="form-control">
            <option value="">-- เลือกเพศ --</option>
            @foreach (\App\Models\PatientProfile::GENDERS as $key => $label)
                <option value="{{ $key }}" @selected(old('gender', $patient->gender ?? '') === $key)>{{ $label }}</option>
            @endforeach
        </select>
        @error('gender') <span class="form-error">{{ $message }}</span> @enderror
    </div>

    <div class="form-field">
        <label class="form-label" for="birth_date">วันเกิด</label>
        <input type="date" id="birth_date" name="birth_date" class="form-control"
               value="{{ old('birth_date', isset($patient?->birth_date) ? $patient->birth_date->format('Y-m-d') : '') }}">
        @error('birth_date') <span class="form-error">{{ $message }}</span> @enderror
    </div>

    <div class="form-field">
        <label class="form-label">ค่า BSA อัตโนมัติ (Mosteller)</label>
        <div class="bsa-box">
            <span class="sub-text" style="margin:0;">คำนวณจากน้ำหนักและส่วนสูง</span>
            <span id="liveBsaValue" class="bsa-value tabular">— m²</span>
        </div>
    </div>

    <div class="form-field">
        <label class="form-label" for="weight_kg">น้ำหนัก (kg)</label>
        <input type="number" step="0.1" min="1" max="400" id="weight_kg" name="weight_kg" class="form-control tabular"
               value="{{ old('weight_kg', $patient->weight_kg ?? '') }}" placeholder="เช่น 56.5">
        @error('weight_kg') <span class="form-error">{{ $message }}</span> @enderror
    </div>

    <div class="form-field">
        <label class="form-label" for="height_cm">ส่วนสูง (cm)</label>
        <input type="number" step="0.1" min="30" max="260" id="height_cm" name="height_cm" class="form-control tabular"
               value="{{ old('height_cm', $patient->height_cm ?? '') }}" placeholder="เช่น 160">
        @error('height_cm') <span class="form-error">{{ $message }}</span> @enderror
    </div>
</div>

<h3 class="form-section-title">2. สิทธิการรักษาและการอนุมัติ (OCPA / PA / สปสช.)</h3>
<div class="form-grid">
    <div class="form-field">
        <label class="form-label" for="rights_type">สิทธิการรักษา <span class="req">*</span></label>
        <select id="rights_type" name="rights_type" class="form-control" required>
            @foreach (\App\Models\PatientProfile::RIGHTS_TYPES as $rt)
                <option value="{{ $rt }}" @selected(old('rights_type', $patient->rights_type ?? '') === $rt)>{{ $rt }}</option>
            @endforeach
        </select>
        @error('rights_type') <span class="form-error">{{ $message }}</span> @enderror
    </div>

    <div class="form-field">
        <label class="form-label" for="ocpa_pa_number">เลขที่อนุมัติ OCPA / PA / เลขรับรองสิทธิ</label>
        <input type="text" id="ocpa_pa_number" name="ocpa_pa_number" class="form-control tabular"
               value="{{ old('ocpa_pa_number', $patient->ocpa_pa_number ?? '') }}" placeholder="เช่น OCPA-69-004182">
        @error('ocpa_pa_number') <span class="form-error">{{ $message }}</span> @enderror
    </div>

    <div class="form-field">
        <label class="form-label" for="approval_start_date">วันที่เริ่มมีผลอนุมัติ</label>
        <input type="date" id="approval_start_date" name="approval_start_date" class="form-control"
               value="{{ old('approval_start_date', isset($patient?->approval_start_date) ? $patient->approval_start_date->format('Y-m-d') : '') }}">
        @error('approval_start_date') <span class="form-error">{{ $message }}</span> @enderror
    </div>

    <div class="form-field">
        <label class="form-label" for="approval_expiry_date">วันหมดอายุการอนุมัติ</label>
        <input type="date" id="approval_expiry_date" name="approval_expiry_date" class="form-control"
               value="{{ old('approval_expiry_date', isset($patient?->approval_expiry_date) ? $patient->approval_expiry_date->format('Y-m-d') : '') }}">
        <span class="form-hint">ระบบจะแจ้งเตือนอัตโนมัติเมื่อใกล้ครบกำหนด 30 วัน</span>
        @error('approval_expiry_date') <span class="form-error">{{ $message }}</span> @enderror
    </div>
</div>

<h3 class="form-section-title">3. ข้อมูลโรคมะเร็งและแผนการใช้ยามูลค่าสูง</h3>
<div class="form-grid">
    <div class="form-field">
        <label class="form-label" for="cancer_diagnosis">การวินิจฉัยโรคมะเร็ง <span class="req">*</span></label>
        <input type="text" id="cancer_diagnosis" name="cancer_diagnosis" class="form-control" required
               value="{{ old('cancer_diagnosis', $patient->cancer_diagnosis ?? '') }}"
               placeholder="เช่น HER2-Positive Breast Cancer, EGFR+ NSCLC">
        @error('cancer_diagnosis') <span class="form-error">{{ $message }}</span> @enderror
    </div>

    <div class="form-grid" style="gap:12px;">
        <div class="form-field">
            <label class="form-label" for="icd10_code">รหัส ICD-10</label>
            <input type="text" id="icd10_code" name="icd10_code" class="form-control tabular"
                   value="{{ old('icd10_code', $patient->icd10_code ?? '') }}" placeholder="เช่น C50.9">
            @error('icd10_code') <span class="form-error">{{ $message }}</span> @enderror
        </div>
        <div class="form-field">
            <label class="form-label" for="cancer_stage">ระยะของโรค</label>
            <select id="cancer_stage" name="cancer_stage" class="form-control">
                <option value="">-- เลือกระยะ --</option>
                @foreach (\App\Models\PatientProfile::CANCER_STAGES as $st)
                    <option value="{{ $st }}" @selected(old('cancer_stage', $patient->cancer_stage ?? '') === $st)>{{ $st }}</option>
                @endforeach
            </select>
            @error('cancer_stage') <span class="form-error">{{ $message }}</span> @enderror
        </div>
    </div>

    <div class="form-field">
        <label class="form-label" for="primary_drug">ยารักษามะเร็งมูลค่าสูงหลัก <span class="req">*</span></label>
        <input type="text" id="primary_drug" name="primary_drug" class="form-control" required
               value="{{ old('primary_drug', $patient->primary_drug ?? '') }}"
               placeholder="เช่น Trastuzumab, Osimertinib, Rituximab, Pembrolizumab">
        @error('primary_drug') <span class="form-error">{{ $message }}</span> @enderror
    </div>

    <div class="form-field">
        <label class="form-label" for="regimen_protocol">สูตรยาเคมีบำบัด / ยามุ่งเป้า (Regimen)</label>
        <input type="text" id="regimen_protocol" name="regimen_protocol" class="form-control"
               value="{{ old('regimen_protocol', $patient->regimen_protocol ?? '') }}"
               placeholder="เช่น Paclitaxel + Trastuzumab q3w x 17 cycles">
        @error('regimen_protocol') <span class="form-error">{{ $message }}</span> @enderror
    </div>

    <div class="form-field">
        <label class="form-label" for="attending_physician">แพทย์เจ้าของไข้</label>
        <input type="text" id="attending_physician" name="attending_physician" class="form-control"
               value="{{ old('attending_physician', $patient->attending_physician ?? '') }}"
               placeholder="เช่น พญ.สมใจ รักษามะเร็ง">
        @error('attending_physician') <span class="form-error">{{ $message }}</span> @enderror
    </div>

    <div class="form-field">
        <label class="form-label" for="treatment_status">สถานะการรักษา <span class="req">*</span></label>
        <select id="treatment_status" name="treatment_status" class="form-control" required>
            @foreach (\App\Models\PatientProfile::TREATMENT_STATUSES as $key => $label)
                <option value="{{ $key }}" @selected(old('treatment_status', $patient->treatment_status ?? 'active') === $key)>{{ $label }}</option>
            @endforeach
        </select>
        @error('treatment_status') <span class="form-error">{{ $message }}</span> @enderror
    </div>

    <div class="form-field col-span-full">
        <label class="form-label" for="allergy_history">ประวัติแพ้ยา / ข้อควรระวังพิเศษ</label>
        <textarea id="allergy_history" name="allergy_history" rows="2" class="form-control"
                  placeholder="ระบุชื่อยาและอาการแพ้ (เว้นว่างหากไม่มีประวัติแพ้ยา)">{{ old('allergy_history', $patient->allergy_history ?? '') }}</textarea>
        @error('allergy_history') <span class="form-error">{{ $message }}</span> @enderror
    </div>

    <div class="form-field col-span-full">
        <label class="form-label" for="clinical_notes">บันทึกทางคลินิกเภสัชกร (Biomarkers, LVEF, Lab, คำแนะนำ)</label>
        <textarea id="clinical_notes" name="clinical_notes" rows="3" class="form-control"
                  placeholder="เช่น HER2 IHC 3+, Baseline LVEF 65%, ติดตาม Echo ทุก 3 เดือน, แนะนำวิธีสังเกตอาการข้างเคียงแล้ว">{{ old('clinical_notes', $patient->clinical_notes ?? '') }}</textarea>
        @error('clinical_notes') <span class="form-error">{{ $message }}</span> @enderror
    </div>
</div>
