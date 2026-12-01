@php
    $isEdit = isset($drugRequest);
    $drugMap = $drugs->mapWithKeys(fn ($d) => [
        $d->id => [
            'id' => $d->id,
            'code' => $d->drug_code,
            'generic_name' => $d->generic_name,
            'trade_name' => $d->trade_name ?? '',
            'name' => $d->display_name,
            'clinical_group' => $d->clinical_group,
            'is_w34_listed' => (bool) $d->is_w34_listed,
            'is_blank_template' => (bool) $d->is_blank_template,
            'w34_note' => $d->w34_note ?? '',
            'strength_options' => $d->strength_option_list,
            'estimated_monthly_cost' => $d->estimated_monthly_cost,
            'max_approval_months' => $d->max_approval_months,
            'indication_header' => $d->indication_header ?? '',
            'indication_criteria' => $d->indication_criteria ?? [],
            'default_cpg_ref' => $d->default_cpg_ref ?? '',
        ],
    ]);
    $selectedDrugId = (string) old('high_cost_drug_id', $drugRequest->high_cost_drug_id ?? '');
    $selectedDrugInitialLabel = '';
    if ($selectedDrugId !== '' && isset($drugMap[$selectedDrugId])) {
        $dInit = $drugMap[$selectedDrugId];
        $selectedDrugInitialLabel = $dInit['is_blank_template']
            ? (old('custom_drug_name', $drugRequest->custom_drug_name ?? '') ?: $dInit['name'])
            : $dInit['name'];
    }

    $patientMap = $patients->mapWithKeys(fn ($p) => [
        $p->id => [
            'hn' => $p->hn,
            'name' => $p->full_name,
            'gender' => $p->gender,
            'weight_kg' => $p->weight_kg,
            'height_cm' => $p->height_cm,
            'cancer_diagnosis' => $p->cancer_diagnosis,
            'cancer_stage' => $p->cancer_stage,
        ],
    ]);

    $existingChecked = old('checked_indications', $isEdit ? ($drugRequest->checked_indications ?? []) : []);
    $oldDueRows = old('due_histories');
    if ($oldDueRows === null) {
        if ($isEdit && $drugRequest->dueHistories->isNotEmpty()) {
            $oldDueRows = $drugRequest->dueHistories->map(fn ($h) => [
                'line_of_therapy' => $h->line_of_therapy,
                'previous_drug_regimen' => $h->previous_drug_regimen,
                'duration_or_cycles' => $h->duration_or_cycles,
                'treatment_response' => $h->treatment_response,
                'reason_for_discontinuation' => $h->reason_for_discontinuation,
                'adverse_events_notes' => $h->adverse_events_notes,
            ])->toArray();
        } else {
            $oldDueRows = [[
                'line_of_therapy' => 1,
                'previous_drug_regimen' => '',
                'duration_or_cycles' => '',
                'treatment_response' => '',
                'reason_for_discontinuation' => '',
                'adverse_events_notes' => '',
            ]];
        }
    }
@endphp

<div class="alert alert-info">
    <strong>เงื่อนไขระบบขออนุมัติใช้ยารักษามะเร็งมูลค่าสูง (Non-OCPA):</strong>
    <span>ระบบจะคำนวณเงื่อนไขการชำระเงินอัตโนมัติจากสิทธิและบัญชี ว.34 (สิทธิเบิกได้ + อยู่ใน ว.34 = ชำระไปเบิกคืน | สิทธิเบิกได้ + นอก ว.34 = จ่ายตรง | สปสช./ประกันสังคม = ชำระเงินเองทุกกรณี)</span>
</div>

<h3 class="form-section-title">1. ข้อมูลผู้ป่วยและสิทธิการรักษา (Non-OCPA)</h3>
<div class="form-grid-3">
    <div class="form-field col-span-full">
        <label class="form-label" for="patient_profile_id">ดึงข้อมูลจากทะเบียน Profile ผู้ป่วยเดิม (ไม่บังคับ — หรือกรอกใหม่เองด้านล่าง)</label>
        <select id="patient_profile_id" name="patient_profile_id" class="form-control">
            <option value="">-- กรอกข้อมูลผู้ป่วยเอง (Manual) --</option>
            @foreach ($patients as $p)
                <option value="{{ $p->id }}" @selected((string) old('patient_profile_id', $drugRequest->patient_profile_id ?? '') === (string) $p->id)>
                    HN {{ $p->hn }} — {{ $p->full_name }} ({{ $p->cancer_diagnosis }})
                </option>
            @endforeach
        </select>
    </div>

    <div class="form-field">
        <label class="form-label" for="hn">เลข HN <span class="req">*</span></label>
        <input type="text" id="hn" name="hn" class="form-control tabular" required
               value="{{ old('hn', $drugRequest->hn ?? '') }}" placeholder="เช่น 69001425">
        @error('hn') <span class="form-error">{{ $message }}</span> @enderror
    </div>

    <div class="form-field">
        <label class="form-label" for="patient_name">ชื่อ-นามสกุล ผู้ป่วย <span class="req">*</span></label>
        <input type="text" id="patient_name" name="patient_name" class="form-control" required
               value="{{ old('patient_name', $drugRequest->patient_name ?? '') }}" placeholder="เช่น นายสมชาย รักษาดี">
        @error('patient_name') <span class="form-error">{{ $message }}</span> @enderror
    </div>

    <div class="form-field">
        <label class="form-label" for="gender">เพศ</label>
        <select id="gender" name="gender" class="form-control">
            <option value="">-- เลือก --</option>
            <option value="male" @selected(old('gender', $drugRequest->gender ?? '') === 'male')>ชาย</option>
            <option value="female" @selected(old('gender', $drugRequest->gender ?? '') === 'female')>หญิง</option>
            <option value="other" @selected(old('gender', $drugRequest->gender ?? '') === 'other')>อื่นๆ</option>
        </select>
    </div>

    <div class="form-field">
        <label class="form-label" for="weight_kg">BW น้ำหนัก (kg)</label>
        <input type="number" step="0.1" min="1" max="400" id="weight_kg" name="weight_kg" class="form-control tabular"
               value="{{ old('weight_kg', $drugRequest->weight_kg ?? '') }}" placeholder="เช่น 58.0">
    </div>

    <div class="form-field">
        <label class="form-label" for="height_cm">Ht ส่วนสูง (cm)</label>
        <input type="number" step="0.1" min="30" max="260" id="height_cm" name="height_cm" class="form-control tabular"
               value="{{ old('height_cm', $drugRequest->height_cm ?? '') }}" placeholder="เช่น 162.0">
    </div>

    <div class="form-field">
        <label class="form-label">BSA อัตโนมัติ (Mosteller)</label>
        <div class="bsa-box">
            <span class="sub-text" style="margin:0;">BSA</span>
            <span id="liveBsaValue" class="bsa-value tabular">— m²</span>
        </div>
    </div>

    <div class="form-field col-span-full">
        <label class="form-label" for="rights_type">สิทธิการรักษาผู้ป่วย (ไม่ได้ใช้สิทธิ OCPA) <span class="req">*</span></label>
        <select id="rights_type" name="rights_type" class="form-control" required>
            @foreach (\App\Models\DrugApprovalRequest::ALL_RIGHTS as $rt)
                <option value="{{ $rt }}" @selected(old('rights_type', $drugRequest->rights_type ?? '') === $rt)>{{ $rt }}</option>
            @endforeach
        </select>
        @error('rights_type') <span class="form-error">{{ $message }}</span> @enderror
    </div>
</div>

<h3 class="form-section-title">2. เลือกยารักษามะเร็งมูลค่าสูงที่ต้องการขออนุมัติ และข้อบ่งชี้ (ใบกำกับการใช้ยา)</h3>
<div class="form-grid">
    <div class="form-field col-span-full">
        <label class="form-label" for="drugSearchInput">
            ค้นหา / เลือกยาที่ต้องการขออนุมัติ (พิมพ์ชื่อยาเพื่อค้นหาแบบ Incremental Search หรือพิมพ์ชื่อยาใหม่) <span class="req">*</span>
        </label>
        <input type="hidden" id="high_cost_drug_id" name="high_cost_drug_id" value="{{ $selectedDrugId }}" required>
        <div class="combobox-wrap" id="drugCombobox">
            <div class="combobox-input-group">
                <input
                    type="text"
                    id="drugSearchInput"
                    class="form-control combobox-input"
                    value="{{ $selectedDrugInitialLabel }}"
                    placeholder="พิมพ์ชื่อสามัญ ชื่อการค้า รหัสยา หรือ 'ว.34' เช่น Osimertinib, Tagrisso, Keytruda, Trastuzumab..."
                    autocomplete="off"
                    role="combobox"
                    aria-expanded="false"
                    aria-controls="drugComboboxMenu"
                >
                <div class="combobox-controls">
                    <button type="button" id="drugClearBtn" class="combobox-btn" title="ล้างค่า" style="{{ $selectedDrugId ? '' : 'display:none;' }}">&times;</button>
                    <button type="button" id="drugToggleBtn" class="combobox-btn" title="เปิดรายการยาทั้งหมด">&#9662;</button>
                </div>
            </div>
            <div id="drugComboboxMenu" class="combobox-menu" role="listbox"></div>
        </div>
        <span class="form-hint">คลิกหรือพิมพ์เพื่อกรองรายการยาทั้ง {{ $drugs->count() }} รายการแบบทันที หากพิมพ์ชื่อยาที่ไม่มีในรายการสามารถกดเลือก "ใช้ใบเปล่าสำหรับยาใหม่" ได้ทันที</span>
        @error('high_cost_drug_id') <span class="form-error">{{ $message }}</span> @enderror
    </div>

    <!-- Custom / New Drug Fields (matches ขอใช้ยาเฉพาะรายสำหรับการรักษาโรคมะเร็ง.docx) -->
    <div id="customDrugBox" class="col-span-full" style="display:none; background:#fffbeb; border:1.5px solid #f59e0b; border-radius:10px; padding:14px;">
        <div class="form-grid">
            <div class="form-field">
                <label class="form-label" for="custom_drug_name">ยาที่ขอใช้ (ชื่อยาใหม่ที่ไม่มีในรายการ) <span class="req">*</span></label>
                <input type="text" id="custom_drug_name" name="custom_drug_name" class="form-control"
                       value="{{ old('custom_drug_name', $drugRequest->custom_drug_name ?? '') }}"
                       placeholder="เช่น Sacituzumab govitecan (Trodelvy®)">
                @error('custom_drug_name') <span class="form-error">{{ $message }}</span> @enderror
            </div>
            <div class="form-field">
                <label class="form-label">ยากลุ่ม (ตามใบขอใช้ยาเฉพาะราย)</label>
                <div class="action-group" style="padding-top:4px;">
                    @foreach (\App\Models\DrugApprovalRequest::CUSTOM_DRUG_GROUPS as $grp)
                        <label style="display:inline-flex; align-items:center; gap:5px; padding:4px 10px; background:#fff; border:1px solid var(--border-strong); border-radius:7px; cursor:pointer; font-size:13px; font-weight:600;">
                            <input type="radio" name="custom_drug_group" value="{{ $grp }}"
                                   @checked(old('custom_drug_group', $drugRequest->custom_drug_group ?? '') === $grp)>
                            {{ $grp }}
                        </label>
                    @endforeach
                </div>
            </div>
            <div class="form-field col-span-full">
                <label class="form-label" for="custom_fda_indication">ข้อบ่งชี้ตามที่ได้รับขึ้นทะเบียนอาหารและยา (อย.)</label>
                <textarea id="custom_fda_indication" name="custom_fda_indication" rows="2" class="form-control"
                          placeholder="ระบุข้อบ่งชี้ของยาใหม่ที่ขึ้นทะเบียนกับ อย.">{{ old('custom_fda_indication', $drugRequest->custom_fda_indication ?? '') }}</textarea>
            </div>
            <div class="form-field col-span-full">
                <label style="display:inline-flex; align-items:center; gap:8px; cursor:pointer; font-weight:600; font-size:14px;">
                    <input type="checkbox" id="custom_drug_w34" name="custom_drug_w34" value="1"
                           @checked(old('custom_drug_w34', $drugRequest->is_w34_snapshot ?? false))>
                    ยานี้อยู่ในบัญชี ว.34 (หากติ๊ก: สิทธิเบิกได้ต้องชำระเงินไปเบิกคืน | หากไม่ติ๊ก: เบิกผ่านระบบจ่ายตรง)
                </label>
            </div>
        </div>
    </div>

    <!-- Live Reimbursement Auto-Classification Banner -->
    <div class="col-span-full">
        <div id="paymentRuleBanner" class="alert alert-warning" style="margin-bottom:0;">
            <div>
                <strong>ผลการประเมินเงื่อนไขการชำระเงิน (Non-OCPA):</strong>
                <div id="paymentRuleText" style="margin-top:4px; font-weight:700; font-size:15px;">
                    กรุณาเลือกสิทธิการรักษาและรายการยาเพื่อคำนวณเงื่อนไขการเบิกจ่าย
                </div>
                <div id="paymentRuleNote" class="sub-text" style="margin-top:2px;"></div>
            </div>
        </div>
    </div>

    <div class="form-field">
        <label class="form-label" for="cancer_diagnosis">การวินิจฉัยโรคมะเร็ง <span class="req">*</span></label>
        <input type="text" id="cancer_diagnosis" name="cancer_diagnosis" class="form-control" required
               value="{{ old('cancer_diagnosis', $drugRequest->cancer_diagnosis ?? '') }}"
               placeholder="เช่น Advance stage Non-small cell lung cancer (EGFR T790M+)">
        @error('cancer_diagnosis') <span class="form-error">{{ $message }}</span> @enderror
    </div>

    <div class="form-field">
        <label class="form-label" for="cancer_stage">ระยะของโรค (Stage)</label>
        <select id="cancer_stage" name="cancer_stage" class="form-control">
            <option value="">-- เลือกระยะ --</option>
            @foreach (\App\Models\PatientProfile::CANCER_STAGES as $st)
                <option value="{{ $st }}" @selected(old('cancer_stage', $drugRequest->cancer_stage ?? '') === $st)>{{ $st }}</option>
            @endforeach
        </select>
    </div>

    <!-- Dynamic Drug-Specific Indication Checklist -->
    <div class="form-field col-span-full" id="indicationCriteriaBox" style="background:#fcfdfe; border:1px solid var(--border); border-radius:10px; padding:14px;">
        <div class="form-label" id="indicationHeaderText" style="margin-bottom:8px;">ข้อบ่งชี้ตามเกณฑ์กำกับการใช้ยา (ติ๊กเลือกให้ตรงกับความเป็นจริง)</div>
        <div id="indicationCriteriaList" style="display:flex; flex-direction:column; gap:8px;">
            <span class="sub-text">เลือกรายการยาด้านบนเพื่อแสดง Checklist ข้อบ่งชี้เฉพาะยา</span>
        </div>
    </div>

    <div class="form-field col-span-full">
        <label class="form-label" for="other_indication">ข้อบ่งชี้อื่น (กรณีไม่ตรงเงื่อนไขการเบิกจ่าย โปรดระบุ)</label>
        <textarea id="other_indication" name="other_indication" rows="2" class="form-control"
                  placeholder="ระบุหากเป็นการสั่งใช้นอกข้อบ่งชี้หรือมีเงื่อนไขทางคลินิกเฉพาะ">{{ old('other_indication', $drugRequest->other_indication ?? '') }}</textarea>
    </div>

    <div class="form-field">
        <label class="form-label" for="requested_dose">ขนาดยาที่ขออนุมัติ</label>
        <input type="text" id="requested_dose" name="requested_dose" class="form-control"
               value="{{ old('requested_dose', $drugRequest->requested_dose ?? '') }}" placeholder="เช่น 80 mg/day หรือ 200 mg IV q3w">
        <div id="strengthQuickPills" class="action-group" style="margin-top:6px;"></div>
    </div>

    <div class="form-field">
        <label class="form-label" for="planned_start_date">จะเริ่มใช้ยาวันที่</label>
        <input type="date" id="planned_start_date" name="planned_start_date" class="form-control"
               value="{{ old('planned_start_date', isset($drugRequest?->planned_start_date) ? $drugRequest->planned_start_date->format('Y-m-d') : now()->format('Y-m-d')) }}">
    </div>

    <div class="form-grid-3 col-span-full">
        <div class="form-field">
            <label class="form-label" for="monthly_cost">ราคายาต่อเดือน/รอบ (บาท)</label>
            <input type="number" step="0.01" min="0" id="monthly_cost" name="monthly_cost" class="form-control tabular"
                   value="{{ old('monthly_cost', $drugRequest->monthly_cost ?? '') }}" placeholder="เช่น 135000">
        </div>
        <div class="form-field">
            <label class="form-label" for="requested_months">ระยะเวลาที่ขออนุมัติ (เดือน/รอบ) <span class="req">*</span></label>
            <input type="number" min="1" max="24" id="requested_months" name="requested_months" class="form-control tabular" required
                   value="{{ old('requested_months', $drugRequest->requested_months ?? 6) }}">
            <span class="form-hint" id="maxMonthsHint">ระยะเวลาอนุมัติครั้งละไม่เกิน 6 เดือน</span>
        </div>
        <div class="form-field">
            <label class="form-label">ประมาณการมูลค่ารวม</label>
            <div class="bsa-box">
                <span class="sub-text" style="margin:0;">รวมทั้งสิ้น</span>
                <span id="liveTotalCost" class="bsa-value tabular" style="font-size:18px;">0 บาท</span>
            </div>
        </div>
    </div>
</div>

<h3 class="form-section-title">3. ข้อมูลการขอต่ออายุ เหตุผลยานอกบัญชียาหลัก (A–F) และประวัติการใช้ยาที่ผ่านมา (DUE)</h3>
<div class="form-grid">
    <div class="form-field">
        <label class="form-label" for="request_type">ประเภทการขออนุมัติ <span class="req">*</span></label>
        <select id="request_type" name="request_type" class="form-control" required>
            <option value="initial" @selected(old('request_type', $drugRequest->request_type ?? 'initial') === 'initial')>ขอใช้ยาครั้งแรก (Initial Request)</option>
            <option value="renewal" @selected(old('request_type', $drugRequest->request_type ?? '') === 'renewal')>ขอต่ออายุตั้งแต่ครั้งที่สอง (Renewal)</option>
        </select>
    </div>

    <div class="form-field" id="renewalResponseField">
        <label class="form-label">กรณีขอต่ออายุ: ผลการรักษา (การตอบสนอง)</label>
        <div class="action-group" style="padding-top:6px;">
            @foreach (\App\Models\DrugApprovalRequest::RENEWAL_RESPONSES as $resp)
                <label style="display:inline-flex; align-items:center; gap:5px; padding:5px 12px; border:1px solid var(--border-strong); border-radius:8px; cursor:pointer; font-weight:700;">
                    <input type="radio" name="renewal_response" value="{{ $resp }}"
                           @checked(old('renewal_response', $drugRequest->renewal_response ?? '') === $resp)>
                    {{ $resp }}
                </label>
            @endforeach
        </div>
    </div>

    <div class="form-field col-span-full">
        <label class="form-label" for="ned_reason">เหตุผลของการใช้ยานอกบัญชียาหลักแห่งชาติ (NED Reason A–F)</label>
        <select id="ned_reason" name="ned_reason" class="form-control">
            <option value="">-- เลือกเหตุผล A / B / C / D / E / F --</option>
            @foreach (\App\Models\DrugApprovalRequest::NED_REASONS as $code => $desc)
                <option value="{{ $code }}" @selected(old('ned_reason', $drugRequest->ned_reason ?? '') === $code)>{{ $desc }}</option>
            @endforeach
        </select>
    </div>

    <div class="form-field col-span-full">
        <label class="form-label" for="cpg_protocol_reference">แนวทางเวชปฏิบัติ (CPG) หรือ Protocol อ้างอิง (สำหรับคณะกรรมการตรวจสอบ)</label>
        <input type="text" id="cpg_protocol_reference" name="cpg_protocol_reference" class="form-control"
               value="{{ old('cpg_protocol_reference', $drugRequest->cpg_protocol_reference ?? '') }}"
               placeholder="เช่น NCCN Guidelines NSCLC v2026 / Thai Society of Clinical Oncology CPG">
    </div>
</div>

<!-- Dynamic Prior Therapy DUE Table -->
<div style="margin-top:16px; border:1px solid var(--border); border-radius:10px; overflow:hidden;">
    <div class="card-header" style="padding:12px 14px;">
        <div>
            <strong style="font-size:14.5px;">ข้อมูลการใช้ยาที่ผ่านมา เพื่อทำ DUE (Drug Use Evaluation) <span class="req">*</span></strong>
            <div class="sub-text">บังคับระบุทุกครั้ง หากผู้ป่วยไม่เคยได้รับยารักษามะเร็งมาก่อนให้กดปุ่ม "ไม่เคยได้รับยาเดิม (1st-line)"</div>
        </div>
        <div class="action-group">
            <button type="button" id="btnNoPriorTherapy" class="btn btn-secondary btn-sm">ไม่เคยได้รับยาเดิม (1st-line)</button>
            <button type="button" id="btnAddDueRow" class="btn btn-info btn-sm">+ เพิ่มแถวประวัติยาเดิม</button>
        </div>
    </div>
    <div class="table-wrap">
        <table class="data-table compact-table" id="dueHistoryTable">
            <thead>
                <tr>
                    <th style="width:72px;">Line</th>
                    <th>ชื่อยา / สูตรยาที่เคยได้รับ <span class="req">*</span></th>
                    <th style="width:140px;">ระยะเวลา / รอบ</th>
                    <th style="width:145px;">ผลการตอบสนอง</th>
                    <th style="width:190px;">เหตุผลที่หยุด/เปลี่ยนยา</th>
                    <th style="width:170px;">อาการไม่พึงประสงค์ / หมายเหตุ</th>
                    <th style="width:55px;">ลบ</th>
                </tr>
            </thead>
            <tbody id="dueHistoryBody">
                @foreach ($oldDueRows as $i => $row)
                    <tr class="due-row">
                        <td>
                            <input type="number" min="1" max="10" name="due_histories[{{ $i }}][line_of_therapy]"
                                   class="form-control tabular" value="{{ $row['line_of_therapy'] ?? ($i + 1) }}">
                        </td>
                        <td>
                            <input type="text" name="due_histories[{{ $i }}][previous_drug_regimen]" required
                                   class="form-control" value="{{ $row['previous_drug_regimen'] ?? '' }}"
                                   placeholder="เช่น Gefitinib 250 mg OD หรือ Carboplatin + Paclitaxel">
                        </td>
                        <td>
                            <input type="text" name="due_histories[{{ $i }}][duration_or_cycles]"
                                   class="form-control" value="{{ $row['duration_or_cycles'] ?? '' }}"
                                   placeholder="เช่น 10 เดือน / 6 cycles">
                        </td>
                        <td>
                            <input type="text" name="due_histories[{{ $i }}][treatment_response]"
                                   class="form-control" value="{{ $row['treatment_response'] ?? '' }}"
                                   placeholder="PR / SD / PD">
                        </td>
                        <td>
                            <input type="text" name="due_histories[{{ $i }}][reason_for_discontinuation]"
                                   class="form-control" value="{{ $row['reason_for_discontinuation'] ?? '' }}"
                                   placeholder="เช่น Disease progression (T790M+)">
                        </td>
                        <td>
                            <input type="text" name="due_histories[{{ $i }}][adverse_events_notes]"
                                   class="form-control" value="{{ $row['adverse_events_notes'] ?? '' }}"
                                   placeholder="เช่น ผื่น Grade 1 / ไม่มี">
                        </td>
                        <td>
                            <button type="button" class="btn btn-danger btn-sm btn-remove-due-row">&times;</button>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<div class="form-grid" style="margin-top:16px;">
    <div class="form-field col-span-full">
        <label class="form-label" for="clinical_justification">เหตุผลความจำเป็นทางคลินิก / ผล Lab / Biomarker / CT Scan</label>
        <textarea id="clinical_justification" name="clinical_justification" rows="3" class="form-control"
                  placeholder="สรุปผลพยาธิวิทยา Biomarker (เช่น EGFR T790M positive, PD-L1 TPS, HER2 IHC) และ ECOG performance status">{{ old('clinical_justification', $drugRequest->clinical_justification ?? '') }}</textarea>
    </div>

    <div class="form-field col-span-full">
        <label class="form-label" for="attachment_file">แนบเอกสารประกอบการพิจารณา (Pathology / Lab / CT — PDF ไม่เกิน 20 MB)</label>
        <input type="file" id="attachment_file" name="attachment_file" accept="application/pdf,.pdf" class="form-control">
        @if ($isEdit && $drugRequest->attachment_original_name)
            <span class="form-hint">ไฟล์แนบปัจจุบัน: <strong>{{ $drugRequest->attachment_original_name }}</strong></span>
        @endif
    </div>
</div>

<h3 class="form-section-title">4. ข้อมูลแพทย์ผู้สั่งใช้ยาและการส่งต่อคณะกรรมการ</h3>
<div class="form-grid-3">
    <div class="form-field">
        <label class="form-label" for="physician_name">ชื่อแพทย์ผู้สั่งใช้ยา <span class="req">*</span></label>
        <input type="text" id="physician_name" name="physician_name" class="form-control" required
               value="{{ old('physician_name', $drugRequest->physician_name ?? auth()->user()->name) }}">
    </div>

    <div class="form-field">
        <label class="form-label" for="physician_license_no">เลขที่ใบประกอบวิชาชีพ (ว.)</label>
        <input type="text" id="physician_license_no" name="physician_license_no" class="form-control tabular"
               value="{{ old('physician_license_no', $drugRequest->physician_license_no ?? auth()->user()->license_number) }}"
               placeholder="เช่น ว.34567">
    </div>

    <div class="form-field">
        <label class="form-label" for="physician_specialty">สาขาความเชี่ยวชาญ</label>
        <input type="text" id="physician_specialty" name="physician_specialty" class="form-control"
               value="{{ old('physician_specialty', $drugRequest->physician_specialty ?? auth()->user()->specialty ?? 'อายุรแพทย์สาขา Oncology') }}">
    </div>

    <div class="form-field">
        <label class="form-label" for="requested_date">วันที่ยื่นคำขอ <span class="req">*</span></label>
        <input type="date" id="requested_date" name="requested_date" class="form-control" required
               value="{{ old('requested_date', isset($drugRequest?->requested_date) ? $drugRequest->requested_date->format('Y-m-d') : now()->format('Y-m-d')) }}">
    </div>

    <div class="form-field">
        <label class="form-label">เกณฑ์การเห็นชอบของคณะกรรมการ</label>
        <div class="bsa-box" style="padding:9px 12px;">
            <span style="font-size:13.5px; font-weight:700; color:var(--primary-dark);">
                แพทย์ 1 ท่าน + เภสัชกร 1 ท่าน (ครบ 2 ท่านจึงพิมพ์ใบได้)
            </span>
        </div>
        <input type="hidden" name="required_committee_approvals" value="2">
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const drugMap = @json($drugMap);
    const patientMap = @json($patientMap);
    const reimbursableRights = @json(\App\Models\DrugApprovalRequest::RIGHTS_REIMBURSABLE);
    const existingChecked = @json($existingChecked);

    const patientSelect = document.getElementById('patient_profile_id');
    const rightsSelect = document.getElementById('rights_type');
    const drugSelect = document.getElementById('high_cost_drug_id'); // hidden input holding selected drug ID
    const drugSearchInput = document.getElementById('drugSearchInput');
    const drugComboboxMenu = document.getElementById('drugComboboxMenu');
    const drugClearBtn = document.getElementById('drugClearBtn');
    const drugToggleBtn = document.getElementById('drugToggleBtn');
    const drugComboboxWrap = document.getElementById('drugCombobox');
    const drugList = Object.values(drugMap);
    const blankDrug = drugList.find((d) => d.is_blank_template) || null;
    const regularDrugs = drugList
        .filter((d) => !d.is_blank_template)
        .sort((a, b) => a.generic_name.localeCompare(b.generic_name));
    let activeOptionIndex = -1;
    let currentOptions = [];
    const banner = document.getElementById('paymentRuleBanner');
    const ruleText = document.getElementById('paymentRuleText');
    const ruleNote = document.getElementById('paymentRuleNote');
    const headerEl = document.getElementById('indicationHeaderText');
    const criteriaListEl = document.getElementById('indicationCriteriaList');
    const strengthPillsEl = document.getElementById('strengthQuickPills');
    const doseInput = document.getElementById('requested_dose');
    const monthlyInput = document.getElementById('monthly_cost');
    const monthsInput = document.getElementById('requested_months');
    const maxMonthsHint = document.getElementById('maxMonthsHint');
    const cpgInput = document.getElementById('cpg_protocol_reference');
    const totalCostEl = document.getElementById('liveTotalCost');
    const requestTypeSelect = document.getElementById('request_type');
    const renewalField = document.getElementById('renewalResponseField');
    const customDrugBox = document.getElementById('customDrugBox');
    const customDrugNameInput = document.getElementById('custom_drug_name');
    const customDrugW34Checkbox = document.getElementById('custom_drug_w34');

    // Quick-fill from existing patient profile
    if (patientSelect) {
        patientSelect.addEventListener('change', () => {
            const p = patientMap[patientSelect.value];
            if (!p) return;
            document.getElementById('hn').value = p.hn || '';
            document.getElementById('patient_name').value = p.name || '';
            if (p.gender) document.getElementById('gender').value = p.gender;
            if (p.weight_kg) document.getElementById('weight_kg').value = p.weight_kg;
            if (p.height_cm) document.getElementById('height_cm').value = p.height_cm;
            if (p.cancer_diagnosis) document.getElementById('cancer_diagnosis').value = p.cancer_diagnosis;
            if (p.cancer_stage) document.getElementById('cancer_stage').value = p.cancer_stage;
            document.getElementById('weight_kg').dispatchEvent(new Event('input'));
        });
    }

    function updateTotalCost() {
        const m = parseFloat(monthlyInput.value) || 0;
        const n = parseInt(monthsInput.value, 10) || 0;
        totalCostEl.textContent = (m * n).toLocaleString('th-TH', { maximumFractionDigits: 2 }) + ' บาท';
    }

    function updatePaymentBanner() {
        const rights = rightsSelect.value;
        const drug = drugMap[drugSelect.value];
        if (!drug) {
            banner.className = 'alert alert-warning';
            ruleText.textContent = 'กรุณาเลือกรายการยาเพื่อคำนวณเงื่อนไขการชำระเงิน (ว.34 / จ่ายตรง / ชำระเอง)';
            ruleNote.textContent = '';
            return;
        }
        const isW34 = drug.is_blank_template ? customDrugW34Checkbox.checked : drug.is_w34_listed;
        if (reimbursableRights.includes(rights)) {
            if (isW34) {
                banner.className = 'alert alert-warning';
                ruleText.textContent = 'สิทธิเบิกได้ (อยู่ในรายการ ว.34) → ชำระเงินไปเบิกคืน (ตาม ว.34)';
                ruleNote.textContent = drug.w34_note || 'ยานี้อยู่ในบัญชี ว.34 ผู้ป่วยสำรองจ่ายแล้วนำไปเบิกคืนต้นสังกัด';
            } else {
                banner.className = 'alert alert-success';
                ruleText.textContent = 'สิทธิเบิกได้ (ไม่มีในรายการ ว.34) → เบิกผ่านระบบจ่ายตรง';
                ruleNote.textContent = drug.w34_note || 'ยานี้ไม่อยู่ในรายการ ว.34 สามารถเบิกผ่านระบบจ่ายตรงได้เมื่อได้รับอนุมัติ';
            }
        } else {
            banner.className = 'alert alert-danger';
            ruleText.textContent = 'สิทธิ สปสช. / ประกันสังคม / อื่นๆ → ผู้ป่วยชำระเงินเองทุกกรณี';
            ruleNote.textContent = 'ตามเงื่อนไขของโรงพยาบาล กรณีผู้ป่วยสิทธิ สปสช. หรือประกันสังคมนอกโครงการ ให้ชำระเงินเองทุกกรณี';
        }
    }

    function renderDrugDetails(autoFillDefaults) {
        const drug = drugMap[drugSelect.value];
        if (customDrugBox) {
            const showCustom = !!(drug && drug.is_blank_template);
            customDrugBox.style.display = showCustom ? 'block' : 'none';
            if (customDrugNameInput) customDrugNameInput.required = showCustom;
        }
        updatePaymentBanner();
        if (!drug) {
            criteriaListEl.innerHTML = '<span class="sub-text">เลือกรายการยาด้านบนเพื่อแสดง Checklist ข้อบ่งชี้เฉพาะยา</span>';
            strengthPillsEl.innerHTML = '';
            return;
        }

        headerEl.textContent = drug.indication_header || 'ข้อบ่งชี้ตามเกณฑ์กำกับการใช้ยา (ติ๊กเลือกให้ตรงกับความเป็นจริง)';
        maxMonthsHint.textContent = 'ระยะเวลาอนุมัติครั้งละไม่เกิน ' + drug.max_approval_months + ' เดือน';

        if (autoFillDefaults) {
            if (drug.estimated_monthly_cost) monthlyInput.value = drug.estimated_monthly_cost;
            if (!cpgInput.value && drug.default_cpg_ref) cpgInput.value = drug.default_cpg_ref;
            if (drug.strength_options.length > 0 && !doseInput.value) doseInput.value = drug.strength_options[0];
            updateTotalCost();
        }

        // Render strength quick pills
        strengthPillsEl.innerHTML = '';
        drug.strength_options.forEach((opt) => {
            const btn = document.createElement('button');
            btn.type = 'button';
            btn.className = 'btn btn-secondary btn-sm';
            btn.textContent = opt;
            btn.addEventListener('click', () => { doseInput.value = opt; });
            strengthPillsEl.appendChild(btn);
        });

        // Render indication criteria checkboxes
        criteriaListEl.innerHTML = '';
        if (drug.indication_criteria.length === 0) {
            criteriaListEl.innerHTML = '<span class="sub-text">ยานี้ยังไม่มีรายการ Checklist ข้อบ่งชี้กำหนดไว้ สามารถระบุในช่องข้อบ่งชี้อื่นได้</span>';
        } else {
            drug.indication_criteria.forEach((criterion) => {
                const label = document.createElement('label');
                label.style.cssText = 'display:flex; align-items:flex-start; gap:8px; cursor:pointer; font-size:14px;';
                const cb = document.createElement('input');
                cb.type = 'checkbox';
                cb.name = 'checked_indications[]';
                cb.value = criterion;
                cb.style.marginTop = '4px';
                if (existingChecked.includes(criterion)) cb.checked = true;
                const span = document.createElement('span');
                span.textContent = criterion;
                label.appendChild(cb);
                label.appendChild(span);
                criteriaListEl.appendChild(label);
            });
        }
    }

    function toggleRenewalField() {
        renewalField.style.opacity = requestTypeSelect.value === 'renewal' ? '1' : '0.45';
    }

    rightsSelect.addEventListener('change', updatePaymentBanner);
    if (customDrugW34Checkbox) customDrugW34Checkbox.addEventListener('change', updatePaymentBanner);
    drugSelect.addEventListener('change', () => renderDrugDetails(true));
    monthlyInput.addEventListener('input', updateTotalCost);
    monthsInput.addEventListener('input', updateTotalCost);
    requestTypeSelect.addEventListener('change', toggleRenewalField);

    // Incremental Search Combobox Logic
    function escapeHtml(str) {
        return String(str || '').replace(/[&<>"']/g, (m) => ({
            '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;'
        }[m]));
    }

    function highlightMatch(text, query) {
        const safe = escapeHtml(text);
        if (!query) return safe;
        const escapedQ = query.replace(/[.*+?^${}()|[\]\\]/g, '\\$&');
        return safe.replace(new RegExp('(' + escapedQ + ')', 'ig'), '<mark>$1</mark>');
    }

    function selectDrugOption(opt) {
        drugSelect.value = String(opt.drug.id);
        if (opt.customText) {
            drugSearchInput.value = opt.customText;
            if (customDrugNameInput) customDrugNameInput.value = opt.customText;
        } else if (opt.drug.is_blank_template) {
            drugSearchInput.value = opt.drug.name;
        } else {
            drugSearchInput.value = opt.drug.name;
        }
        if (drugClearBtn) drugClearBtn.style.display = 'inline-flex';
        closeDrugMenu();
        renderDrugDetails(true);
        if (opt.drug.is_blank_template && customDrugNameInput) {
            customDrugNameInput.focus();
        }
    }

    function renderDrugMenu(queryText) {
        const q = (queryText || '').trim();
        const ql = q.toLowerCase();

        const matched = q === ''
            ? regularDrugs
            : regularDrugs.filter((d) => {
                const hay = [
                    d.generic_name,
                    d.trade_name,
                    d.code,
                    d.clinical_group,
                    d.is_w34_listed ? 'ว.34 w34 ชำระไปเบิกคืน' : 'นอก ว.34 จ่ายตรง',
                ].join(' ').toLowerCase();
                return hay.includes(ql);
            });

        currentOptions = matched.map((d) => ({ drug: d, customText: null }));

        if (blankDrug) {
            if (q !== '') {
                currentOptions.push({ drug: blankDrug, customText: q });
            } else {
                currentOptions.unshift({ drug: blankDrug, customText: null });
            }
        }

        drugComboboxMenu.innerHTML = '';
        activeOptionIndex = currentOptions.length > 0 ? 0 : -1;

        if (matched.length === 0 && q !== '') {
            const emptyHint = document.createElement('div');
            emptyHint.style.cssText = 'padding:8px 12px; font-size:12.5px; color:var(--text-muted); border-bottom:1px solid #f1f5f9;';
            emptyHint.textContent = 'ไม่พบชื่อยา "' + q + '" ในทะเบียน 70 รายการ — เลือกรายการด้านล่างเพื่อใช้ใบเปล่าสำหรับยาใหม่ได้ทันที';
            drugComboboxMenu.appendChild(emptyHint);
        }

        currentOptions.forEach((opt, idx) => {
            const div = document.createElement('div');
            div.className = 'combobox-option' + (opt.drug.is_blank_template ? ' blank-option' : '') + (idx === activeOptionIndex ? ' active' : '');
            div.setAttribute('role', 'option');
            div.dataset.idx = String(idx);

            if (opt.drug.is_blank_template) {
                const labelText = opt.customText
                    ? `+ ใช้ใบเปล่าสำหรับยาใหม่: "${escapeHtml(opt.customText)}"`
                    : `★ ${escapeHtml(opt.drug.name)} (แพทย์ระบุชื่อยาเอง)`;
                div.innerHTML = `
                    <div>
                        <div style="font-weight:700; color:#92400e;">${labelText}</div>
                        <div class="sub-text" style="margin:0;">กรอกชื่อยา กลุ่มยา และข้อบ่งชี้ อย. เอง (ใบขอใช้ยาเฉพาะราย)</div>
                    </div>
                    <span class="badge badge-warning">ใบเปล่า</span>
                `;
            } else {
                const badge = opt.drug.is_w34_listed
                    ? '<span class="badge badge-warning">ว.34 เบิกคืน</span>'
                    : '<span class="badge badge-success">นอก ว.34 จ่ายตรง</span>';
                div.innerHTML = `
                    <div>
                        <div style="font-weight:700;">${highlightMatch(opt.drug.name, q)}</div>
                        <div class="sub-text tabular" style="margin:0;">${highlightMatch(opt.drug.code, q)} &middot; ${escapeHtml(opt.drug.clinical_group)}</div>
                    </div>
                    ${badge}
                `;
            }

            div.addEventListener('mousedown', (e) => {
                e.preventDefault();
                selectDrugOption(opt);
            });
            drugComboboxMenu.appendChild(div);
        });

        drugComboboxMenu.classList.add('open');
        drugSearchInput.setAttribute('aria-expanded', 'true');
    }

    function closeDrugMenu() {
        drugComboboxMenu.classList.remove('open');
        drugSearchInput.setAttribute('aria-expanded', 'false');
    }

    function updateActiveHighlight() {
        const els = drugComboboxMenu.querySelectorAll('.combobox-option');
        els.forEach((el, idx) => {
            el.classList.toggle('active', idx === activeOptionIndex);
            if (idx === activeOptionIndex) {
                el.scrollIntoView({ block: 'nearest' });
            }
        });
    }

    drugSearchInput.addEventListener('focus', () => {
        renderDrugMenu(drugSelect.value ? '' : drugSearchInput.value);
    });

    drugSearchInput.addEventListener('input', () => {
        // If user edits text away from previously selected drug, clear hidden ID until picked (or auto-bind blank on Enter)
        drugSelect.value = '';
        if (drugClearBtn) drugClearBtn.style.display = drugSearchInput.value ? 'inline-flex' : 'none';
        renderDrugMenu(drugSearchInput.value);
    });

    drugSearchInput.addEventListener('keydown', (e) => {
        if (!drugComboboxMenu.classList.contains('open')) {
            if (e.key === 'ArrowDown' || e.key === 'Enter') {
                e.preventDefault();
                renderDrugMenu(drugSearchInput.value);
            }
            return;
        }
        if (e.key === 'ArrowDown') {
            e.preventDefault();
            if (currentOptions.length > 0) {
                activeOptionIndex = (activeOptionIndex + 1) % currentOptions.length;
                updateActiveHighlight();
            }
        } else if (e.key === 'ArrowUp') {
            e.preventDefault();
            if (currentOptions.length > 0) {
                activeOptionIndex = (activeOptionIndex - 1 + currentOptions.length) % currentOptions.length;
                updateActiveHighlight();
            }
        } else if (e.key === 'Enter') {
            e.preventDefault();
            if (activeOptionIndex >= 0 && currentOptions[activeOptionIndex]) {
                selectDrugOption(currentOptions[activeOptionIndex]);
            }
        } else if (e.key === 'Escape') {
            closeDrugMenu();
        }
    });

    if (drugToggleBtn) {
        drugToggleBtn.addEventListener('click', () => {
            if (drugComboboxMenu.classList.contains('open')) {
                closeDrugMenu();
            } else {
                drugSearchInput.focus();
                renderDrugMenu('');
            }
        });
    }

    if (drugClearBtn) {
        drugClearBtn.addEventListener('click', () => {
            drugSelect.value = '';
            drugSearchInput.value = '';
            drugClearBtn.style.display = 'none';
            renderDrugDetails(false);
            drugSearchInput.focus();
            renderDrugMenu('');
        });
    }

    document.addEventListener('click', (e) => {
        if (drugComboboxWrap && !drugComboboxWrap.contains(e.target)) {
            closeDrugMenu();
            // If physician typed a custom drug name and clicked away without clicking an option, auto-bind Blank Template!
            const typed = drugSearchInput.value.trim();
            if (!drugSelect.value && typed !== '' && blankDrug) {
                const exact = regularDrugs.find((d) =>
                    d.name.toLowerCase() === typed.toLowerCase() ||
                    d.generic_name.toLowerCase() === typed.toLowerCase()
                );
                if (exact) {
                    selectDrugOption({ drug: exact, customText: null });
                } else {
                    selectDrugOption({ drug: blankDrug, customText: typed });
                }
            }
        }
    });

    renderDrugDetails(false);
    updateTotalCost();
    toggleRenewalField();

    // Dynamic DUE Prior Therapy Rows
    const tbody = document.getElementById('dueHistoryBody');
    let rowIdx = tbody.querySelectorAll('.due-row').length;

    function addDueRow(preset = {}) {
        const idx = rowIdx++;
        const tr = document.createElement('tr');
        tr.className = 'due-row';
        tr.innerHTML = `
            <td><input type="number" min="1" max="10" name="due_histories[${idx}][line_of_therapy]" class="form-control tabular" value="${preset.line || (tbody.querySelectorAll('.due-row').length + 1)}"></td>
            <td><input type="text" name="due_histories[${idx}][previous_drug_regimen]" required class="form-control" value="${preset.regimen || ''}" placeholder="เช่น Gefitinib 250 mg OD"></td>
            <td><input type="text" name="due_histories[${idx}][duration_or_cycles]" class="form-control" value="${preset.duration || ''}" placeholder="เช่น 6 cycles"></td>
            <td><input type="text" name="due_histories[${idx}][treatment_response]" class="form-control" value="${preset.response || ''}" placeholder="PR / SD / PD"></td>
            <td><input type="text" name="due_histories[${idx}][reason_for_discontinuation]" class="form-control" value="${preset.reason || ''}" placeholder="เช่น Disease progression"></td>
            <td><input type="text" name="due_histories[${idx}][adverse_events_notes]" class="form-control" value="${preset.adr || ''}" placeholder="อาการข้างเคียง/หมายเหตุ"></td>
            <td><button type="button" class="btn btn-danger btn-sm btn-remove-due-row">&times;</button></td>
        `;
        tbody.appendChild(tr);
    }

    document.getElementById('btnAddDueRow').addEventListener('click', () => addDueRow());

    document.getElementById('btnNoPriorTherapy').addEventListener('click', () => {
        const firstInput = tbody.querySelector('input[name$="[previous_drug_regimen]"]');
        if (firstInput && !firstInput.value.trim()) {
            firstInput.value = 'ไม่เคยได้รับยารักษามะเร็งมาก่อน (1st-line therapy)';
            const dur = tbody.querySelector('input[name$="[duration_or_cycles]"]');
            if (dur) dur.value = '-';
        } else {
            addDueRow({ line: 1, regimen: 'ไม่เคยได้รับยารักษามะเร็งมาก่อน (1st-line therapy)', duration: '-' });
        }
    });

    tbody.addEventListener('click', (e) => {
        if (e.target.classList.contains('btn-remove-due-row')) {
            if (tbody.querySelectorAll('.due-row').length <= 1) {
                alert('ต้องมีข้อมูลประวัติการใช้ยา (DUE) อย่างน้อย 1 แถว');
                return;
            }
            e.target.closest('tr').remove();
        }
    });
});
</script>
