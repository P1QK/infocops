@extends('layouts.app')

@section('title', 'คำขอใช้ยา ' . $drugRequest->request_number)

@section('content')
    <div class="page-header">
        <div>
            <div style="display:flex; align-items:center; gap:8px; flex-wrap:wrap; margin-bottom:4px;">
                <span class="circular-pill tabular">{{ $drugRequest->request_number }}</span>
                <span class="badge {{ $drugRequest->status_badge_class }}">{{ $drugRequest->status_label }}</span>
                <span class="badge {{ $drugRequest->payment_badge_class }}">{{ $drugRequest->payment_label }}</span>
            </div>
            <h1 class="page-title">{{ $drugRequest->requested_drug_display_name }} — HN {{ $drugRequest->hn }} ({{ $drugRequest->patient_name }})</h1>
            <p class="page-subtitle">{{ $drugRequest->cancer_diagnosis }} @if($drugRequest->cancer_stage)({{ $drugRequest->cancer_stage }})@endif &middot; ยื่นโดย {{ $drugRequest->physician_name }}</p>
        </div>
        <div class="page-actions no-print">
            @if ($drugRequest->isPrintableForProcurementAndExecutive())
                <a href="{{ route('drug-requests.print', [$drugRequest, 'type' => 'original']) }}" target="_blank" class="btn btn-primary">พิมพ์ใบจริง (เสนอผู้บริหาร)</a>
                <a href="{{ route('drug-requests.print', [$drugRequest, 'type' => 'copy']) }}" target="_blank" class="btn btn-info">พิมพ์สำเนา (ฝ่ายจัดซื้อ)</a>
            @else
                <span class="badge badge-warning" style="padding:7px 12px;">ล็อกการพิมพ์: รอกรรมการเห็นชอบครบ แพทย์ 1 + เภสัชกร 1</span>
            @endif
            @if ($canEdit)
                <a href="{{ route('drug-requests.edit', $drugRequest) }}" class="btn btn-secondary">แก้ไขคำขอ</a>
            @endif
            <a href="{{ route('drug-requests.index') }}" class="btn btn-secondary">กลับหน้ารายการ</a>
        </div>
    </div>

    @if ($drugRequest->status === \App\Models\DrugApprovalRequest::STATUS_REVISION_REQUESTED)
        <div class="alert alert-danger">
            <strong>คณะกรรมการส่งกลับให้แก้ไขข้อมูล:</strong>
            <span>กรุณาตรวจสอบความเห็นคณะกรรมการด้านล่าง จากนั้นกด "แก้ไขคำขอ" เพื่อปรับปรุงและส่งตรวจสอบใหม่</span>
        </div>
    @endif

    <div class="grid-sidebar">
        <!-- Left Column: Workflow & Action Panels -->
        <div>
            <!-- Step Progress Card -->
            <div class="card">
                <div class="card-header">
                    <h2 class="card-title">สถานะการอนุมัติ (รอบตรวจที่ {{ $drugRequest->review_round }})</h2>
                </div>
                <div class="card-body">
                    <div style="display:flex; flex-direction:column; gap:10px; font-size:13.5px;">
                        <div class="role-item">
                            <strong>1. แพทย์ยื่นคำขอ + DUE</strong>
                            <div class="sub-text">{{ $drugRequest->physician_name }} ({{ $drugRequest->physician_license_no ?: '-' }}) &middot; {{ $drugRequest->formatThaiDate($drugRequest->requested_date) }}</div>
                        </div>
                        <div class="role-item">
                            <div style="display:flex; justify-content:space-between; align-items:center;">
                                <strong>2. คณะกรรมการตรวจสอบ (แพทย์ 1 + เภสัชกร 1)</strong>
                                <span class="badge badge-info tabular">{{ $drugRequest->current_approval_count }} / 2 ท่าน</span>
                            </div>
                            <div style="display:flex; gap:6px; flex-wrap:wrap; margin-top:6px;">
                                <span class="badge {{ $drugRequest->has_physician_approval ? 'badge-success' : 'badge-warning' }}">
                                    กรรมการฝ่ายแพทย์: {{ $drugRequest->has_physician_approval ? 'เห็นชอบแล้ว ✓' : 'รอพิจารณา' }}
                                </span>
                                <span class="badge {{ $drugRequest->has_pharmacist_approval ? 'badge-success' : 'badge-warning' }}">
                                    กรรมการฝ่ายเภสัชกร: {{ $drugRequest->has_pharmacist_approval ? 'เห็นชอบแล้ว ✓' : 'รอพิจารณา' }}
                                </span>
                            </div>
                        </div>
                        <div class="role-item">
                            <strong>3. ผู้บริหารอนุมัติออนไลน์</strong>
                            @if ($drugRequest->executive_decided_at)
                                <div class="sub-text">{{ $drugRequest->executive?->name }} &middot; {{ $drugRequest->executive_decided_at->format('d/m/Y H:i') }}</div>
                                <div style="margin-top:4px; font-weight:600; color:var(--primary-dark);">
                                    {{ \App\Models\DrugApprovalRequest::EXECUTIVE_DECISIONS[$drugRequest->executive_decision_type] ?? '-' }}
                                </div>
                                @if ($drugRequest->executive_comment)
                                    <div class="sub-text">หมายเหตุ: {{ $drugRequest->executive_comment }}</div>
                                @endif
                            @else
                                <div class="sub-text">รอการพิจารณาจากผู้บริหาร</div>
                            @endif
                        </div>
                        <div class="role-item">
                            <strong>4. เภสัชกรส่งต่อจัดซื้อ &amp; ลงนามจริง</strong>
                            <div class="sub-text">
                                สำเนาฝ่ายจัดซื้อ:
                                @if ($drugRequest->sent_to_procurement_at)
                                    <strong style="color:var(--success);">ส่งแล้ว ({{ $drugRequest->sent_to_procurement_at->format('d/m/Y H:i') }})</strong>
                                @else
                                    ยังไม่บันทึกส่ง
                                @endif
                            </div>
                            <div class="sub-text">
                                ใบจริงผู้บริหารลงนาม:
                                @if ($drugRequest->wet_signature_completed_at)
                                    <strong style="color:var(--success);">ลงนามแล้ว ({{ $drugRequest->wet_signature_completed_at->format('d/m/Y H:i') }})</strong>
                                @else
                                    รอลงนามลายลักษณ์อักษร
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Committee Review Form (Committee / Superadmin only) -->
            @if (auth()->user()->canReviewDrugRequest() && $drugRequest->status === \App\Models\DrugApprovalRequest::STATUS_PENDING_COMMITTEE && !$hasReviewedCurrentRound)
                <div class="card" style="border-top:4px solid #d97706;">
                    <div class="card-header">
                        <h2 class="card-title">บันทึกผลการตรวจสอบของคณะกรรมการ</h2>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('drug-requests.committee-review', $drugRequest) }}" method="POST" style="display:flex; flex-direction:column; gap:12px;">
                            @csrf
                            @if (auth()->user()->committee_type)
                                <div class="alert alert-info" style="margin:0; padding:8px 12px;">
                                    <span>ลงมติในฐานะ: <strong>{{ auth()->user()->committee_type_label }}</strong></span>
                                </div>
                            @else
                                <div class="form-field">
                                    <label class="form-label" for="reviewer_committee_type">ลงมติในฐานะฝ่ายกรรมการ <span class="req">*</span></label>
                                    <select id="reviewer_committee_type" name="reviewer_committee_type" class="form-control" required>
                                        @foreach (\App\Models\User::COMMITTEE_TYPES as $ck => $cl)
                                            <option value="{{ $ck }}">{{ $cl }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            @endif
                            <label style="display:flex; gap:8px; align-items:flex-start; cursor:pointer; font-size:13.5px;">
                                <input type="checkbox" name="is_data_complete" value="1" @checked(old('is_data_complete')) style="margin-top:3px;">
                                <span>ตรวจสอบแล้ว: ข้อมูลผู้ป่วยและประวัติการใช้ยาที่ผ่านมา (DUE) <strong>ครบถ้วน ถูกต้อง</strong></span>
                            </label>
                            <label style="display:flex; gap:8px; align-items:flex-start; cursor:pointer; font-size:13.5px;">
                                <input type="checkbox" name="is_cpg_compliant" value="1" @checked(old('is_cpg_compliant')) style="margin-top:3px;">
                                <span>ตรวจสอบแล้ว: การสั่งใช้ยาเป็นไปตามแนวทาง <strong>CPG หรือ Protocol</strong></span>
                            </label>
                            <div class="form-field">
                                <label class="form-label" for="decision">ผลการพิจารณา <span class="req">*</span></label>
                                <select id="decision" name="decision" class="form-control" required>
                                    @foreach (\App\Models\DrugRequestCommitteeReview::DECISIONS as $k => $v)
                                        <option value="{{ $k }}" @selected(old('decision') === $k)>{{ $v }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-field">
                                <label class="form-label" for="comment">ความเห็นเพิ่มเติมของกรรมการ</label>
                                <textarea id="comment" name="comment" rows="3" class="form-control"
                                          placeholder="ระบุข้อสังเกต (บังคับกรอกกรณีส่งกลับแก้ไขหรือไม่อนุมัติ)">{{ old('comment') }}</textarea>
                            </div>
                            <button type="submit" class="btn btn-primary">ยืนยันลงมติคณะกรรมการ</button>
                        </form>
                    </div>
                </div>
            @endif

            <!-- Executive Online Approval Form (Executive / Superadmin only) -->
            @if (auth()->user()->canExecutiveApprove() && in_array($drugRequest->status, [\App\Models\DrugApprovalRequest::STATUS_COMMITTEE_APPROVED, \App\Models\DrugApprovalRequest::STATUS_EXECUTIVE_APPROVED], true))
                <div class="card" style="border-top:4px solid #0f766e;">
                    <div class="card-header">
                        <h2 class="card-title">ผู้บริหารพิจารณาอนุมัติใช้ยาออนไลน์</h2>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('drug-requests.executive-decision', $drugRequest) }}" method="POST" style="display:flex; flex-direction:column; gap:12px;">
                            @csrf
                            <div class="form-field">
                                <label class="form-label">ผลการขออนุมัติใช้ยา (ตรงตามใบกำกับการใช้ยา) <span class="req">*</span></label>
                                @foreach (\App\Models\DrugApprovalRequest::EXECUTIVE_DECISIONS as $k => $v)
                                    <label style="display:flex; gap:8px; align-items:flex-start; cursor:pointer; font-size:13.5px; margin-bottom:6px;">
                                        <input type="radio" name="executive_decision_type" value="{{ $k }}" required
                                               @checked(old('executive_decision_type', $drugRequest->executive_decision_type) === $k) style="margin-top:4px;">
                                        <span>{{ $v }}</span>
                                    </label>
                                @endforeach
                            </div>
                            <div class="form-field">
                                <label class="form-label" for="executive_comment">หมายเหตุ / เงื่อนไขเพิ่มเติมของผู้บริหาร</label>
                                <textarea id="executive_comment" name="executive_comment" rows="2" class="form-control"
                                          placeholder="ระบุรายละเอียดเพิ่มเติม (หากเลือก อื่นๆ หรือ ไม่อนุมัติ)">{{ old('executive_comment', $drugRequest->executive_comment) }}</textarea>
                            </div>
                            <button type="submit" class="btn btn-primary">บันทึกผลการอนุมัติออนไลน์</button>
                        </form>
                    </div>
                </div>
            @endif

            <!-- Pharmacist Print & Dispatch Panel -->
            @if (auth()->user()->canDispatchDrugRequest() && $drugRequest->isPrintableForProcurementAndExecutive())
                <div class="card" style="border-top:4px solid #0369a1;">
                    <div class="card-header">
                        <h2 class="card-title">เภสัชกร: พิมพ์เอกสาร &amp; บันทึกการส่งต่อ</h2>
                    </div>
                    <div class="card-body" style="display:flex; flex-direction:column; gap:10px;">
                        <a href="{{ route('drug-requests.print', [$drugRequest, 'type' => 'copy']) }}" target="_blank" class="btn btn-info" style="width:100%;">
                            1. พิมพ์สำเนา (ส่งฝ่ายจัดซื้อ)
                        </a>
                        <a href="{{ route('drug-requests.print', [$drugRequest, 'type' => 'original']) }}" target="_blank" class="btn btn-primary" style="width:100%;">
                            2. พิมพ์ใบจริง (เสนอผู้บริหารลงนาม)
                        </a>

                        @if (!$drugRequest->sent_to_procurement_at)
                            <form action="{{ route('drug-requests.dispatch', $drugRequest) }}" method="POST">
                                @csrf
                                <input type="hidden" name="action" value="procurement">
                                <button type="submit" class="btn btn-secondary" style="width:100%;">บันทึกว่าส่งสำเนาให้ฝ่ายจัดซื้อแล้ว</button>
                            </form>
                        @endif

                        @if (!$drugRequest->wet_signature_completed_at)
                            <form action="{{ route('drug-requests.dispatch', $drugRequest) }}" method="POST">
                                @csrf
                                <input type="hidden" name="action" value="wet_signature">
                                <button type="submit" class="btn btn-secondary" style="width:100%;">บันทึกว่ารับใบจริงผู้บริหารลงนามแล้ว</button>
                            </form>
                        @endif
                    </div>
                </div>
            @endif
        </div>

        <!-- Right Column: Full Clinical & DUE Details -->
        <div>
            <div class="card">
                <div class="card-header">
                    <h2 class="card-title">รายละเอียดใบกำกับการใช้ยา (Non-OCPA)</h2>
                    @if ($drugRequest->attachment_path)
                        <a href="#" class="btn btn-info btn-sm"
                           data-pdf-preview="{{ route('drug-requests.attachment', $drugRequest) }}"
                           data-pdf-title="เอกสารประกอบ {{ $drugRequest->request_number }}"
                           data-pdf-download="{{ route('drug-requests.attachment', $drugRequest) }}">ดูไฟล์แนบ PDF</a>
                    @endif
                </div>
                <div class="card-body">
                    <dl class="dl-grid">
                        <div class="dl-item">
                            <dt>ผู้ป่วย / HN</dt>
                            <dd class="tabular">HN {{ $drugRequest->hn }} — {{ $drugRequest->patient_name }}</dd>
                        </div>
                        <div class="dl-item">
                            <dt>BW / Ht / BSA</dt>
                            <dd class="tabular">
                                {{ $drugRequest->weight_kg ?: '-' }} kg / {{ $drugRequest->height_cm ?: '-' }} cm /
                                <strong>BSA {{ $drugRequest->bsa !== null ? number_format($drugRequest->bsa, 2) . ' m²' : '-' }}</strong>
                            </dd>
                        </div>
                        <div class="dl-item">
                            <dt>สิทธิการรักษา (Non-OCPA)</dt>
                            <dd>{{ $drugRequest->rights_type }}</dd>
                        </div>
                        <div class="dl-item">
                            <dt>เงื่อนไขการชำระเงิน (คำนวณอัตโนมัติ)</dt>
                            <dd><span class="badge {{ $drugRequest->payment_badge_class }}">{{ $drugRequest->payment_label }}</span></dd>
                        </div>
                        <div class="dl-item">
                            <dt>ยาที่ขออนุมัติ (รหัส {{ $drugRequest->drug?->drug_code }})</dt>
                            <dd style="color:var(--primary-dark);">
                                {{ $drugRequest->requested_drug_display_name }}
                                @if ($drugRequest->custom_drug_group)
                                    <span class="badge badge-info" style="margin-left:6px;">{{ $drugRequest->custom_drug_group }}</span>
                                @endif
                            </dd>
                        </div>
                        <div class="dl-item">
                            <dt>ขนาดยา / เริ่มใช้ยาวันที่</dt>
                            <dd class="tabular">{{ $drugRequest->requested_dose ?: '-' }} &middot; เริ่ม {{ $drugRequest->formatThaiDate($drugRequest->planned_start_date) }}</dd>
                        </div>
                        <div class="dl-item">
                            <dt>ราคายาต่อเดือน x จำนวนเดือน</dt>
                            <dd class="tabular">
                                {{ number_format((float) $drugRequest->monthly_cost, 2) }} บาท &times; {{ $drugRequest->requested_months }} เดือน
                                = <strong>{{ number_format((float) $drugRequest->estimated_total_cost, 2) }} บาท</strong>
                            </dd>
                        </div>
                        <div class="dl-item">
                            <dt>ประเภทคำขอ / เหตุผล NED</dt>
                            <dd>
                                {{ $drugRequest->request_type === 'renewal' ? 'ขอต่ออายุ (ตอบสนอง: ' . ($drugRequest->renewal_response ?: '-') . ')' : 'ขอใช้ยาครั้งแรก' }}
                                &middot; NED: <strong>{{ $drugRequest->ned_reason ?: '-' }}</strong>
                            </dd>
                        </div>
                        <div class="dl-item col-span-full">
                            <dt>แนวทาง CPG / Protocol อ้างอิง</dt>
                            <dd>{{ $drugRequest->cpg_protocol_reference ?: '-' }}</dd>
                        </div>
                    </dl>

                    @if ($drugRequest->custom_fda_indication)
                        <div style="margin-top:14px; padding-top:12px; border-top:1px solid var(--border);">
                            <div class="form-label">ข้อบ่งชี้ตามที่ได้รับขึ้นทะเบียนอาหารและยา (ใบเปล่า — ยาใหม่):</div>
                            <p style="margin:4px 0 0; white-space:pre-line;">{{ $drugRequest->custom_fda_indication }}</p>
                        </div>
                    @endif

                    @if (!empty($drugRequest->checked_indications))
                        <div style="margin-top:16px; padding-top:14px; border-top:1px solid var(--border);">
                            <div class="form-label" style="margin-bottom:6px;">ข้อบ่งชี้ที่แพทย์ยืนยัน:</div>
                            <ul style="margin:0; padding-left:20px; font-size:14px;">
                                @foreach ($drugRequest->checked_indications as $ci)
                                    <li>{{ $ci }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    @if ($drugRequest->other_indication)
                        <div style="margin-top:12px;">
                            <div class="form-label">ข้อบ่งชี้อื่น (นอกเงื่อนไขการเบิกจ่าย):</div>
                            <p style="margin:4px 0 0; color:var(--danger);">{{ $drugRequest->other_indication }}</p>
                        </div>
                    @endif

                    @if ($drugRequest->clinical_justification)
                        <div style="margin-top:12px;">
                            <div class="form-label">เหตุผลทางคลินิก / ผลตรวจประกอบ:</div>
                            <p style="margin:4px 0 0; white-space:pre-line; color:var(--text-secondary);">{{ $drugRequest->clinical_justification }}</p>
                        </div>
                    @endif
                </div>
            </div>

            <!-- DUE Prior Therapy History -->
            <div class="card">
                <div class="card-header">
                    <h2 class="card-title">ประวัติการใช้ยาที่ผ่านมา (DUE — Drug Use Evaluation)</h2>
                    <span class="badge badge-teal tabular">{{ $drugRequest->dueHistories->count() }} รายการ</span>
                </div>
                <div class="card-body card-body-flush">
                    <div class="table-wrap">
                        <table class="data-table compact-table">
                            <thead>
                                <tr>
                                    <th style="width:65px;">Line</th>
                                    <th>ยา / สูตรยาที่เคยได้รับ</th>
                                    <th>ระยะเวลา / รอบ</th>
                                    <th>การตอบสนอง</th>
                                    <th>เหตุผลหยุด/เปลี่ยนยา</th>
                                    <th>ADR / หมายเหตุ</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($drugRequest->dueHistories as $h)
                                    <tr>
                                        <td class="tabular" style="font-weight:700;">L{{ $h->line_of_therapy }}</td>
                                        <td style="font-weight:600;">{{ $h->previous_drug_regimen }}</td>
                                        <td>{{ $h->duration_or_cycles ?: '-' }}</td>
                                        <td>{{ $h->treatment_response ?: '-' }}</td>
                                        <td>{{ $h->reason_for_discontinuation ?: '-' }}</td>
                                        <td>{{ $h->adverse_events_notes ?: '-' }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Committee Reviews Log -->
            <div class="card">
                <div class="card-header">
                    <h2 class="card-title">บันทึกการตรวจสอบของคณะกรรมการ (2–3 ราย)</h2>
                    <span class="badge badge-info tabular">รอบที่ {{ $drugRequest->review_round }}: อนุมัติ {{ $drugRequest->current_approval_count }} / {{ $drugRequest->required_committee_approvals }} ราย</span>
                </div>
                <div class="card-body card-body-flush">
                    @if ($drugRequest->committeeReviews->isEmpty())
                        <div class="empty-state" style="padding:26px;">
                            <p style="margin:0;">ยังไม่มีกรรมการลงมติตรวจสอบคำขอนี้</p>
                        </div>
                    @else
                        <div class="table-wrap">
                            <table class="data-table compact-table">
                                <thead>
                                    <tr>
                                        <th>กรรมการผู้ตรวจ</th>
                                        <th>รอบ</th>
                                        <th>ตรวจความครบถ้วน / CPG</th>
                                        <th>มติ</th>
                                        <th>ความเห็น / เวลา</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($drugRequest->committeeReviews as $rev)
                                        <tr>
                                            <td>
                                                <strong>{{ $rev->reviewer?->name }}</strong>
                                                <div><span class="badge badge-teal">{{ $rev->committee_type_label }}</span></div>
                                                <div class="sub-text">{{ $rev->reviewer?->specialty ?: $rev->reviewer?->position }}</div>
                                            </td>
                                            <td class="tabular">รอบ {{ $rev->review_round }}</td>
                                            <td>
                                                <div>DUE ครบถ้วน: <strong>{{ $rev->is_data_complete ? '✓ ผ่าน' : '✗ ไม่ผ่าน' }}</strong></div>
                                                <div>ตาม CPG/Protocol: <strong>{{ $rev->is_cpg_compliant ? '✓ ผ่าน' : '✗ ไม่ผ่าน' }}</strong></div>
                                            </td>
                                            <td>
                                                <span class="badge {{ $rev->decision === 'approved' ? 'badge-success' : ($rev->decision === 'revision_requested' ? 'badge-warning' : 'badge-danger') }}">
                                                    {{ $rev->decision === 'approved' ? 'อนุมัติ' : ($rev->decision === 'revision_requested' ? 'ส่งกลับแก้ไข' : 'ไม่อนุมัติ') }}
                                                </span>
                                            </td>
                                            <td>
                                                <div>{{ $rev->comment ?: '-' }}</div>
                                                <div class="sub-text tabular">{{ $rev->reviewed_at->format('d/m/Y H:i') }}</div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
