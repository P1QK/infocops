@php
    $isEdit = isset($form);
@endphp

<div class="form-grid">
    <div class="form-field">
        <label class="form-label" for="form_code">รหัสแบบฟอร์ม</label>
        <input type="text" id="form_code" name="form_code" class="form-control"
               value="{{ old('form_code', $form->form_code ?? '') }}"
               placeholder="เช่น NHSO-CA-01, OCPA-REQ-02">
        @error('form_code') <span class="form-error">{{ $message }}</span> @enderror
    </div>

    <div class="form-field">
        <label class="form-label" for="version">เวอร์ชัน / ปี พ.ศ.</label>
        <input type="text" id="version" name="version" class="form-control"
               value="{{ old('version', $form->version ?? '') }}"
               placeholder="เช่น v2.0 (พ.ศ. 2569)">
        @error('version') <span class="form-error">{{ $message }}</span> @enderror
    </div>

    <div class="form-field col-span-full">
        <label class="form-label" for="title">ชื่อเอกสาร / แบบฟอร์ม <span class="req">*</span></label>
        <input type="text" id="title" name="title" class="form-control" required
               value="{{ old('title', $form->title ?? '') }}"
               placeholder="เช่น ใบขออนุมัติใช้ยารักษามะเร็งในระบบ OCPA กรมบัญชีกลาง">
        @error('title') <span class="form-error">{{ $message }}</span> @enderror
    </div>

    <div class="form-field">
        <label class="form-label" for="agency">หน่วยงาน / สิทธิ <span class="req">*</span></label>
        <select id="agency" name="agency" class="form-control" required>
            @foreach (\App\Models\DownloadableForm::AGENCIES as $ag)
                <option value="{{ $ag }}" @selected(old('agency', $form->agency ?? '') === $ag)>{{ $ag }}</option>
            @endforeach
        </select>
        @error('agency') <span class="form-error">{{ $message }}</span> @enderror
    </div>

    <div class="form-field">
        <label class="form-label" for="category">ประเภทเอกสาร <span class="req">*</span></label>
        <select id="category" name="category" class="form-control" required>
            @foreach (\App\Models\DownloadableForm::CATEGORIES as $cat)
                <option value="{{ $cat }}" @selected(old('category', $form->category ?? '') === $cat)>{{ $cat }}</option>
            @endforeach
        </select>
        @error('category') <span class="form-error">{{ $message }}</span> @enderror
    </div>

    <div class="form-field col-span-full">
        <label class="form-label" for="drug_group">กลุ่มยา / โรคมะเร็งที่เกี่ยวข้อง</label>
        <input type="text" id="drug_group" name="drug_group" class="form-control"
               value="{{ old('drug_group', $form->drug_group ?? '') }}"
               placeholder="เช่น Trastuzumab (HER2+ Breast Cancer), EGFR-TKI (NSCLC), ยาบัญชี จ(2) ทุกกลุ่ม">
        @error('drug_group') <span class="form-error">{{ $message }}</span> @enderror
    </div>

    <div class="form-field col-span-full">
        <label class="form-label" for="description">คำอธิบาย / เอกสารแนบที่ต้องใช้ประกอบ</label>
        <textarea id="description" name="description" rows="3" class="form-control"
                  placeholder="ระบุขั้นตอนการกรอกหรือเอกสารที่ต้องแนบ เช่น ผล Pathology, ผล IHC/FISH, CT scan">{{ old('description', $form->description ?? '') }}</textarea>
        @error('description') <span class="form-error">{{ $message }}</span> @enderror
    </div>

    <div class="form-field col-span-full">
        <label class="form-label" for="form_file">
            ไฟล์แบบฟอร์ม (PDF / Word / Excel) @if (!$isEdit)<span class="req">*</span>@endif
        </label>
        <input type="file" id="form_file" name="form_file" accept=".pdf,.doc,.docx,.xls,.xlsx" class="form-control" {{ $isEdit ? '' : 'required' }}>
        @if ($isEdit)
            <span class="form-hint">ไฟล์ปัจจุบัน: <strong>{{ $form->original_filename }}</strong> ({{ $form->formatted_file_size }}) — เว้นว่างหากไม่ต้องการเปลี่ยนไฟล์</span>
        @else
            <span class="form-hint">รองรับไฟล์ .pdf, .doc, .docx, .xls, .xlsx ขนาดไม่เกิน 20 MB</span>
        @endif
        @error('form_file') <span class="form-error">{{ $message }}</span> @enderror
    </div>

    <div class="form-field col-span-full">
        <label style="display:inline-flex; align-items:center; gap:8px; cursor:pointer; font-weight:600; font-size:14px;">
            <input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $form->is_featured ?? false))>
            ปักหมุดเป็นแบบฟอร์มที่ใช้บ่อย (แสดงเด่นบนหน้าแรกและด้านบนสุด)
        </label>
    </div>
</div>
