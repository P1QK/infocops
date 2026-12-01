@php
    $isEdit = isset($drug);
    $criteriaText = old('indication_criteria_text', $isEdit ? implode("\n", $drug->indication_criteria ?? []) : '');
@endphp

<div class="form-grid">
    <div class="form-field">
        <label class="form-label" for="drug_code">รหัสแบบฟอร์ม / รหัสยา <span class="req">*</span></label>
        <input type="text" id="drug_code" name="drug_code" class="form-control tabular" required
               value="{{ old('drug_code', $drug->drug_code ?? '') }}" placeholder="เช่น HC-TAG-2019, HC-PEM-01">
        @error('drug_code') <span class="form-error">{{ $message }}</span> @enderror
    </div>

    <div class="form-field">
        <label class="form-label" for="clinical_group">กลุ่มสาขาคลินิก <span class="req">*</span></label>
        <select id="clinical_group" name="clinical_group" class="form-control" required>
            @foreach (\App\Models\CgdRegulation::CLINICAL_GROUPS as $k => $v)
                <option value="{{ $k }}" @selected(old('clinical_group', $drug->clinical_group ?? 'Oncology') === $k)>{{ $v }}</option>
            @endforeach
        </select>
        @error('clinical_group') <span class="form-error">{{ $message }}</span> @enderror
    </div>

    <div class="form-field">
        <label class="form-label" for="generic_name">ชื่อสามัญทางยา (Generic Name) <span class="req">*</span></label>
        <input type="text" id="generic_name" name="generic_name" class="form-control" required
               value="{{ old('generic_name', $drug->generic_name ?? '') }}" placeholder="เช่น Osimertinib">
        @error('generic_name') <span class="form-error">{{ $message }}</span> @enderror
    </div>

    <div class="form-field">
        <label class="form-label" for="trade_name">ชื่อการค้า (Trade Name)</label>
        <input type="text" id="trade_name" name="trade_name" class="form-control"
               value="{{ old('trade_name', $drug->trade_name ?? '') }}" placeholder="เช่น Tagrisso®">
        @error('trade_name') <span class="form-error">{{ $message }}</span> @enderror
    </div>

    <div class="form-field">
        <label class="form-label" for="strength_options">ตัวเลือกขนาดยา (คั่นด้วยเครื่องหมายจุลภาค ,)</label>
        <input type="text" id="strength_options" name="strength_options" class="form-control"
               value="{{ old('strength_options', $drug->strength_options ?? '') }}" placeholder="เช่น 80 mg/day, 40 mg/day">
        @error('strength_options') <span class="form-error">{{ $message }}</span> @enderror
    </div>

    <div class="form-grid" style="gap:12px;">
        <div class="form-field">
            <label class="form-label" for="estimated_monthly_cost">ราคายาต่อเดือนประมาณการ (บาท)</label>
            <input type="number" step="0.01" min="0" id="estimated_monthly_cost" name="estimated_monthly_cost" class="form-control tabular"
                   value="{{ old('estimated_monthly_cost', $drug->estimated_monthly_cost ?? '') }}" placeholder="เช่น 135000">
        </div>
        <div class="form-field">
            <label class="form-label" for="max_approval_months">อนุมัติครั้งละไม่เกิน (เดือน) <span class="req">*</span></label>
            <input type="number" min="1" max="24" id="max_approval_months" name="max_approval_months" class="form-control tabular" required
                   value="{{ old('max_approval_months', $drug->max_approval_months ?? 6) }}">
        </div>
    </div>

    <div class="form-field col-span-full" style="background:var(--surface-muted); padding:14px; border:1px solid var(--border); border-radius:10px;">
        <label style="display:inline-flex; align-items:center; gap:8px; cursor:pointer; font-weight:700; font-size:14.5px;">
            <input type="checkbox" name="is_w34_listed" value="1" @checked(old('is_w34_listed', $drug->is_w34_listed ?? false))>
            ยานี้อยู่ในรายการตามหนังสือกรมบัญชีกลาง ว.34 (ผู้ป่วยสิทธิเบิกได้ต้อง "ชำระเงินไปเบิกคืน" หากไม่ติ๊ก = "เบิกผ่านระบบจ่ายตรง")
        </label>
        <div style="margin-top:10px;">
            <input type="text" name="w34_note" class="form-control" value="{{ old('w34_note', $drug->w34_note ?? '') }}"
                   placeholder="หมายเหตุอ้างอิง ว.34 หรือเกณฑ์การเบิกจ่าย (ไม่บังคับ)">
        </div>
    </div>

    <div class="form-field col-span-full">
        <label class="form-label" for="default_cpg_ref">แนวทาง CPG / Protocol อ้างอิง</label>
        <input type="text" id="default_cpg_ref" name="default_cpg_ref" class="form-control"
               value="{{ old('default_cpg_ref', $drug->default_cpg_ref ?? '') }}" placeholder="เช่น NCCN Guidelines NSCLC / Thai Oncology CPG">
    </div>

    <div class="form-field col-span-full">
        <label class="form-label" for="indication_header">หัวข้อข้อบ่งชี้ (แสดงบนใบกำกับการใช้ยา)</label>
        <input type="text" id="indication_header" name="indication_header" class="form-control"
               value="{{ old('indication_header', $drug->indication_header ?? '') }}"
               placeholder="เช่น สำหรับผู้ป่วย Advance stage Non-small cell lung cancer ที่มีข้อบ่งชี้ดังนี้">
    </div>

    <div class="form-field col-span-full">
        <label class="form-label" for="indication_criteria_text">รายการ Checklist ข้อบ่งชี้เฉพาะยา (บรรทัดละ 1 ข้อ)</label>
        <textarea id="indication_criteria_text" name="indication_criteria_text" rows="5" class="form-control"
                  placeholder="ใช้เป็นยาขนานที่ 2 ในผู้ป่วยที่ไม่ตอบสนองด้วยยา Gefitinib หรือ Erlotinib หรือ Afatinib&#10;มีผลการตรวจ EGFR mutation ชนิด T790M เป็นบวก&#10;ใช้เป็น Monotherapy เท่านั้น&#10;ECOG performance status 0-2, ECOG 3 ต้องเป็นจากโรคมะเร็งปอด">{{ $criteriaText }}</textarea>
    </div>

    <div class="form-field col-span-full">
        <label style="display:inline-flex; align-items:center; gap:8px; cursor:pointer; font-weight:600;">
            <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $drug->is_active ?? true))>
            เปิดให้แพทย์เลือกขออนุมัติยานี้ในระบบออนไลน์
        </label>
    </div>
</div>
