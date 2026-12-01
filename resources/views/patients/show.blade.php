@extends('layouts.app')

@section('title', 'Profile HN ' . $patient->hn . ' - ' . $patient->full_name)

@section('content')
    <div class="page-header">
        <div>
            <div style="display:flex; align-items:center; gap:8px; flex-wrap:wrap; margin-bottom:4px;">
                <span class="badge badge-teal tabular" style="font-size:13px;">HN {{ $patient->hn }}</span>
                @php
                    $statusBadge = match ($patient->treatment_status) {
                        'active' => 'badge-success',
                        'pending_approval' => 'badge-warning',
                        'completed' => 'badge-info',
                        'hold' => 'badge-neutral',
                        default => 'badge-danger',
                    };
                @endphp
                <span class="badge {{ $statusBadge }}">{{ $patient->status_label }}</span>
                @if ($patient->approval_alert === 'expired')
                    <span class="badge badge-danger">สิทธิอนุมัติหมดอายุแล้ว</span>
                @elseif ($patient->approval_alert === 'expiring_soon')
                    <span class="badge badge-warning">สิทธิอนุมัติเหลือ {{ $patient->approval_days_remaining }} วัน</span>
                @endif
            </div>
            <h1 class="page-title">{{ $patient->full_name }}</h1>
            <p class="page-subtitle">{{ $patient->primary_drug }} &middot; {{ $patient->cancer_diagnosis }} @if($patient->cancer_stage)({{ $patient->cancer_stage }})@endif</p>
        </div>
        <div class="page-actions no-print">
            <button type="button" onclick="window.print()" class="btn btn-info">พิมพ์สรุป Profile</button>
            @if (auth()->user()->canManageData())
                <a href="{{ route('patients.edit', $patient) }}" class="btn btn-primary">แก้ไขข้อมูลผู้ป่วย</a>
            @endif
            <a href="{{ route('patients.index') }}" class="btn btn-secondary">กลับหน้าทะเบียน</a>
        </div>
    </div>

    @if ($patient->allergy_history)
        <div class="alert alert-danger">
            <strong>แจ้งเตือนประวัติแพ้ยา / ข้อควรระวัง:</strong>
            <span>{{ $patient->allergy_history }}</span>
        </div>
    @endif

    <div class="grid-sidebar">
        <!-- Left Clinical Summary -->
        <div>
            <div class="card">
                <div class="card-header">
                    <h2 class="card-title">ข้อมูลผู้ป่วยและค่าทางคลินิก</h2>
                </div>
                <div class="card-body">
                    <dl class="dl-grid">
                        <div class="dl-item">
                            <dt>เลข HN</dt>
                            <dd class="tabular">{{ $patient->hn }}</dd>
                        </div>
                        <div class="dl-item">
                            <dt>เลข ปชช. 4 หลักท้าย</dt>
                            <dd class="tabular">{{ $patient->cid_last4 ? 'xxxx-xxxx-' . $patient->cid_last4 : '-' }}</dd>
                        </div>
                        <div class="dl-item">
                            <dt>เพศ / อายุ</dt>
                            <dd class="tabular">{{ $patient->gender_label }} @if($patient->age !== null)/ {{ $patient->age }} ปี@endif</dd>
                        </div>
                        <div class="dl-item">
                            <dt>วันเกิด</dt>
                            <dd class="tabular">{{ optional($patient->birth_date)->format('d/m/Y') ?: '-' }}</dd>
                        </div>
                        <div class="dl-item">
                            <dt>น้ำหนัก / ส่วนสูง</dt>
                            <dd class="tabular">
                                {{ $patient->weight_kg ? number_format($patient->weight_kg, 1) . ' kg' : '-' }} /
                                {{ $patient->height_cm ? number_format($patient->height_cm, 1) . ' cm' : '-' }}
                            </dd>
                        </div>
                        <div class="dl-item">
                            <dt>BSA (Mosteller)</dt>
                            <dd class="tabular" style="color:var(--primary-dark);">
                                {{ $patient->bsa !== null ? number_format($patient->bsa, 2) . ' m²' : '-' }}
                            </dd>
                        </div>
                        <div class="dl-item col-span-full">
                            <dt>เบอร์โทรศัพท์ติดต่อ</dt>
                            <dd class="tabular">{{ $patient->phone ?: '-' }}</dd>
                        </div>
                    </dl>
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <h2 class="card-title">สิทธิการรักษาและแผนการรักษา</h2>
                </div>
                <div class="card-body">
                    <dl class="dl-grid" style="grid-template-columns:1fr;">
                        <div class="dl-item">
                            <dt>สิทธิการรักษา</dt>
                            <dd>{{ $patient->rights_type }}</dd>
                        </div>
                        <div class="dl-item">
                            <dt>เลขที่อนุมัติ OCPA / PA</dt>
                            <dd class="tabular">{{ $patient->ocpa_pa_number ?: '-' }}</dd>
                        </div>
                        <div class="dl-item">
                            <dt>ระยะเวลาการอนุมัติ</dt>
                            <dd class="tabular">
                                {{ optional($patient->approval_start_date)->format('d/m/Y') ?: '-' }}
                                ถึง
                                {{ optional($patient->approval_expiry_date)->format('d/m/Y') ?: '-' }}
                            </dd>
                        </div>
                        <div class="dl-item">
                            <dt>การวินิจฉัย / ICD-10</dt>
                            <dd>{{ $patient->cancer_diagnosis }} @if($patient->icd10_code)<span class="tabular">({{ $patient->icd10_code }})</span>@endif</dd>
                        </div>
                        <div class="dl-item">
                            <dt>ยารักษามะเร็งมูลค่าสูงหลัก</dt>
                            <dd style="color:var(--primary-dark);">{{ $patient->primary_drug }}</dd>
                        </div>
                        <div class="dl-item">
                            <dt>สูตรยา (Regimen Protocol)</dt>
                            <dd>{{ $patient->regimen_protocol ?: '-' }}</dd>
                        </div>
                        <div class="dl-item">
                            <dt>แพทย์เจ้าของไข้</dt>
                            <dd>{{ $patient->attending_physician ?: '-' }}</dd>
                        </div>
                    </dl>

                    @if ($patient->clinical_notes)
                        <div style="margin-top:16px; padding-top:14px; border-top:1px solid var(--border);">
                            <div class="form-label" style="margin-bottom:6px;">บันทึกทางคลินิกเภสัชกร</div>
                            <p style="margin:0; white-space:pre-line; color:var(--text-secondary); font-size:14px;">{{ $patient->clinical_notes }}</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Right Medication Cycle Logs -->
        <div>
            @if (auth()->user()->canManageData())
            <div class="card no-print">
                <div class="card-header">
                    <h2 class="card-title">+ บันทึกการรับยารักษามะเร็งมูลค่าสูง (รายรอบ / Cycle)</h2>
                </div>
                <div class="card-body">
                    <form action="{{ route('patients.medications.store', $patient) }}" method="POST">
                        @csrf
                        <div class="form-grid-3">
                            <div class="form-field">
                                <label class="form-label" for="cycle_number">รอบที่ (Cycle) <span class="req">*</span></label>
                                <input type="text" id="cycle_number" name="cycle_number" class="form-control" required
                                       value="{{ old('cycle_number', 'Cycle ' . ($patient->medicationLogs->count() + 1)) }}"
                                       placeholder="เช่น Cycle 1">
                            </div>
                            <div class="form-field">
                                <label class="form-label" for="dispensed_date">วันที่รับยา/จ่ายยา <span class="req">*</span></label>
                                <input type="date" id="dispensed_date" name="dispensed_date" class="form-control" required
                                       value="{{ old('dispensed_date', now()->format('Y-m-d')) }}">
                            </div>
                            <div class="form-field">
                                <label class="form-label" for="drug_name">ชื่อยาที่จ่าย <span class="req">*</span></label>
                                <input type="text" id="drug_name" name="drug_name" class="form-control" required
                                       value="{{ old('drug_name', $patient->primary_drug) }}">
                            </div>
                            <div class="form-field">
                                <label class="form-label" for="dose">ขนาดยาและวิธีให้</label>
                                <input type="text" id="dose" name="dose" class="form-control"
                                       value="{{ old('dose') }}" placeholder="เช่น 440 mg IV, 80 mg PO OD">
                            </div>
                            <div class="form-field">
                                <label class="form-label" for="estimated_cost">มูลค่ายาโดยประมาณ (บาท)</label>
                                <input type="number" step="0.01" min="0" id="estimated_cost" name="estimated_cost" class="form-control tabular"
                                       value="{{ old('estimated_cost') }}" placeholder="เช่น 45000">
                            </div>
                            <div class="form-field">
                                <label class="form-label" for="approval_ref">เลขอ้างอิงอนุมัติรอบนี้</label>
                                <input type="text" id="approval_ref" name="approval_ref" class="form-control tabular"
                                       value="{{ old('approval_ref', $patient->ocpa_pa_number) }}">
                            </div>
                            <div class="form-field">
                                <label class="form-label" for="pharmacist_name">เภสัชกรผู้บันทึก</label>
                                <input type="text" id="pharmacist_name" name="pharmacist_name" class="form-control"
                                       value="{{ old('pharmacist_name', auth()->user()->name) }}" placeholder="เช่น ภญ.กนกวรรณ">
                            </div>
                            <div class="form-field" style="grid-column: span 2;">
                                <label class="form-label" for="adverse_events">อาการไม่พึงประสงค์ (ADR) / หมายเหตุทางคลินิก</label>
                                <input type="text" id="adverse_events" name="adverse_events" class="form-control"
                                       value="{{ old('adverse_events') }}" placeholder="เช่น ทนยาได้ดี ไม่มีอาการแพ้, ANC ปกติ">
                            </div>
                        </div>
                        <div style="margin-top:14px;">
                            <button type="submit" class="btn btn-primary">เพิ่มประวัติการรับยารอบนี้</button>
                        </div>
                    </form>
                </div>
            </div>
            @endif

            <div class="card">
                <div class="card-header">
                    <h2 class="card-title">ประวัติการได้รับยารายรอบ ({{ $patient->medicationLogs->count() }} รอบ)</h2>
                    <span class="badge badge-teal tabular">มูลค่าสะสม {{ number_format($totalCost, 2) }} บาท</span>
                </div>
                <div class="card-body card-body-flush">
                    @if ($patient->medicationLogs->isEmpty())
                        <div class="empty-state">
                            <h3>ยังไม่มีประวัติการรับยารายรอบ</h3>
                            <p>{{ auth()->user()->canManageData() ? 'ใช้แบบฟอร์มด้านบนเพื่อบันทึกรอบการจ่ายยาและติดตามอาการไม่พึงประสงค์' : 'ยังไม่มีบันทึกการจ่ายยาสำหรับผู้ป่วยรายนี้' }}</p>
                        </div>
                    @else
                        <div class="table-wrap">
                            <table class="data-table">
                                <thead>
                                    <tr>
                                        <th style="width:110px;">รอบ / วันที่</th>
                                        <th>ยาและขนาดที่ใช้</th>
                                        <th style="width:125px;">มูลค่า (บาท)</th>
                                        <th>ADR / เภสัชกร</th>
                                        @if (auth()->user()->canManageData())
                                            <th class="no-print" style="width:75px;">ลบ</th>
                                        @endif
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($patient->medicationLogs as $log)
                                        <tr>
                                            <td class="tabular">
                                                <div class="doc-ref">{{ $log->cycle_number }}</div>
                                                <div class="sub-text">{{ $log->dispensed_date->format('d/m/Y') }}</div>
                                            </td>
                                            <td>
                                                <div style="font-weight:700;">{{ $log->drug_name }}</div>
                                                @if ($log->dose)
                                                    <div class="sub-text">ขนาดยา: {{ $log->dose }}</div>
                                                @endif
                                                @if ($log->approval_ref)
                                                    <div class="sub-text tabular">อ้างอิง: {{ $log->approval_ref }}</div>
                                                @endif
                                            </td>
                                            <td class="tabular" style="font-weight:600;">
                                                {{ $log->estimated_cost !== null ? number_format($log->estimated_cost, 2) : '-' }}
                                            </td>
                                            <td>
                                                <div>{{ $log->adverse_events ?: '-' }}</div>
                                                @if ($log->pharmacist_name)
                                                    <div class="sub-text">ผู้บันทึก: {{ $log->pharmacist_name }}</div>
                                                @endif
                                            </td>
                                            @if (auth()->user()->canManageData())
                                                <td class="no-print">
                                                    <form action="{{ route('patients.medications.destroy', [$patient, $log]) }}" method="POST"
                                                          data-confirm="ยืนยันการลบบันทึก {{ $log->cycle_number }}?">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-danger btn-sm">ลบ</button>
                                                    </form>
                                                </td>
                                            @endif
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
