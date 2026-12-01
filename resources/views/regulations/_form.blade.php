@php
    $isEdit = isset($regulation);
@endphp

<div class="form-grid">
    <div class="form-field">
        <label class="form-label" for="clinical_group">กลุ่มสาขา / หมวดตาราง <span class="req">*</span></label>
        <select id="clinical_group" name="clinical_group" class="form-control" required>
            @foreach (\App\Models\CgdRegulation::CLINICAL_GROUPS as $groupKey => $groupLabel)
                <option value="{{ $groupKey }}" @selected(old('clinical_group', $regulation->clinical_group ?? 'Oncology') === $groupKey)>
                    {{ $groupLabel }}
                </option>
            @endforeach
        </select>
        <span class="form-hint">ใช้จัดกลุ่มแสดงตารางแยกตาม Breast, Hematology, Oncology หรือ ทั่วไป</span>
        @error('clinical_group') <span class="form-error">{{ $message }}</span> @enderror
    </div>

    <div class="form-field">
        <label class="form-label" for="document_number">เลขที่หนังสือกรมบัญชีกลาง (ว.) <span class="req">*</span></label>
        <input type="text" id="document_number" name="document_number" class="form-control tabular" required
               value="{{ old('document_number', $regulation->document_number ?? '') }}"
               placeholder="เช่น ว.1342, ว.185, ว.243 หรือ กค 0416.2/ว 1342">
        <span class="form-hint">สามารถใช้เลขหนังสือเดียวกันกับหลายยา/หลายข้อบ่งชี้ได้</span>
        @error('document_number') <span class="form-error">{{ $message }}</span> @enderror
    </div>

    <div class="form-field">
        <label class="form-label" for="related_drugs">ชื่อยาหลัก (แสดงในคอลัมน์ชื่อยา)</label>
        <input type="text" id="related_drugs" name="related_drugs" class="form-control"
               value="{{ old('related_drugs', $regulation->related_drugs ?? '') }}"
               placeholder="เช่น Trastuzumab, Palbociclib, Rituximab, Osimertinib">
        @error('related_drugs') <span class="form-error">{{ $message }}</span> @enderror
    </div>

    <div class="form-field">
        <label class="form-label" for="indication_code">รหัสข้อบ่งชี้ / โรค (Indication)</label>
        <input type="text" id="indication_code" name="indication_code" class="form-control"
               value="{{ old('indication_code', $regulation->indication_code ?? '') }}"
               placeholder="เช่น EBC-MBC, MBC, DLBCL, CML, MM, NSL, CRC, HCC, GIST">
        @error('indication_code') <span class="form-error">{{ $message }}</span> @enderror
    </div>

    <div class="form-field col-span-full">
        <label class="form-label" for="title">ชื่อเรื่อง / ชื่อรายการเอกสาร <span class="req">*</span></label>
        <input type="text" id="title" name="title" class="form-control" required
               value="{{ old('title', $regulation->title ?? '') }}"
               placeholder="เช่น Trastuzumab-EBC-MBC ว.1342 — แนวทางกำกับการเบิกจ่ายค่ายามะเร็งเต้านม HER2+">
        @error('title') <span class="form-error">{{ $message }}</span> @enderror
    </div>

    <div class="form-field">
        <label class="form-label" for="category">ประเภทเอกสาร <span class="req">*</span></label>
        <select id="category" name="category" class="form-control" required>
            @foreach (\App\Models\CgdRegulation::CATEGORIES as $cat)
                <option value="{{ $cat }}" @selected(old('category', $regulation->category ?? '') === $cat)>{{ $cat }}</option>
            @endforeach
        </select>
        @error('category') <span class="form-error">{{ $message }}</span> @enderror
    </div>

    <div class="form-field">
        <label class="form-label" for="cancer_type">กลุ่มโรคมะเร็ง (ภาษาไทย)</label>
        <select id="cancer_type" name="cancer_type" class="form-control">
            @foreach (\App\Models\CgdRegulation::CANCER_TYPES as $ct)
                <option value="{{ $ct }}" @selected(old('cancer_type', $regulation->cancer_type ?? 'ทุกชนิด/ทั่วไป') === $ct)>{{ $ct }}</option>
            @endforeach
        </select>
        @error('cancer_type') <span class="form-error">{{ $message }}</span> @enderror
    </div>

    <div class="form-field">
        <label class="form-label" for="issued_date">วันที่ออกหนังสือ</label>
        <input type="date" id="issued_date" name="issued_date" class="form-control"
               value="{{ old('issued_date', isset($regulation?->issued_date) ? $regulation->issued_date->format('Y-m-d') : '') }}">
        <span class="form-hint">ระบบจะแปลงแสดงผลเป็น พ.ศ. อัตโนมัติในตาราง</span>
        @error('issued_date') <span class="form-error">{{ $message }}</span> @enderror
    </div>

    <div class="form-field">
        <label class="form-label" for="effective_date">วันที่มีผลบังคับใช้</label>
        <input type="date" id="effective_date" name="effective_date" class="form-control"
               value="{{ old('effective_date', isset($regulation?->effective_date) ? $regulation->effective_date->format('Y-m-d') : '') }}">
        @error('effective_date') <span class="form-error">{{ $message }}</span> @enderror
    </div>

    <div class="form-field">
        <label class="form-label" for="status">สถานะการบังคับใช้ <span class="req">*</span></label>
        <select id="status" name="status" class="form-control" required>
            @foreach (\App\Models\CgdRegulation::STATUSES as $key => $label)
                <option value="{{ $key }}" @selected(old('status', $regulation->status ?? 'active') === $key)>{{ $label }}</option>
            @endforeach
        </select>
        @error('status') <span class="form-error">{{ $message }}</span> @enderror
    </div>

    <div class="form-field col-span-full">
        <label class="form-label" for="summary">สรุปสาระสำคัญ / เกณฑ์กำกับการเบิกจ่าย</label>
        <textarea id="summary" name="summary" rows="3" class="form-control"
                  placeholder="สรุปเงื่อนไขสำคัญ เช่น ผลตรวจ Biomarker ที่ต้องแนบ, เกณฑ์ประเมินตอบสนอง, อัตราเบิกจ่าย">{{ old('summary', $regulation->summary ?? '') }}</textarea>
        @error('summary') <span class="form-error">{{ $message }}</span> @enderror
    </div>

    <div class="form-field col-span-full">
        <label class="form-label" for="pdf_file">
            ไฟล์เอกสาร PDF @if (!$isEdit)<span class="req">*</span>@endif
        </label>
        <input type="file" id="pdf_file" name="pdf_file" accept="application/pdf,.pdf" class="form-control" {{ $isEdit ? '' : 'required' }}>
        @if ($isEdit)
            <span class="form-hint">ไฟล์ปัจจุบัน: <strong>{{ $regulation->original_filename }}</strong> ({{ $regulation->formatted_file_size }}) — เว้นว่างหากไม่ต้องการเปลี่ยนไฟล์</span>
        @else
            <span class="form-hint">รองรับเฉพาะไฟล์ .pdf ขนาดไม่เกิน 20 MB</span>
        @endif
        @error('pdf_file') <span class="form-error">{{ $message }}</span> @enderror
    </div>
</div>
