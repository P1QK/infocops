@extends('layouts.app')

@section('title', 'Profile ผู้ป่วยยารักษามะเร็งมูลค่าสูง')

@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">ระบบจัดเก็บ Profile ผู้ป่วยที่ใช้ยารักษามะเร็งมูลค่าสูง</h1>
            <p class="page-subtitle">บันทึกข้อมูลโดยผู้ใช้งานเองโดยตรง (ไม่ต้องเชื่อมต่อ HosXP) พร้อมคำนวณค่า BSA, ติดตามวันหมดอายุ OCPA/PA และบันทึกการรับยารายรอบ</p>
        </div>
        <div class="page-actions">
            <a href="{{ route('patients.export-csv', request()->query()) }}" class="btn btn-secondary">ส่งออก CSV (Excel)</a>
            @if (auth()->user()->canManageData())
                <a href="{{ route('patients.create') }}" class="btn btn-primary">+ ลงทะเบียนผู้ป่วยใหม่</a>
            @endif
        </div>
    </div>

    <section class="kpi-grid">
        <div class="kpi-card">
            <span class="kpi-label">ผู้ป่วยทั้งหมดในทะเบียน</span>
            <span class="kpi-value tabular">{{ $summary['total'] }}</span>
            <span class="kpi-meta">บันทึกข้อมูลอิสระในหน่วยเภสัชฯ</span>
        </div>
        <div class="kpi-card kpi-blue">
            <span class="kpi-label">กำลังรับการรักษา</span>
            <span class="kpi-value tabular">{{ $summary['active'] }}</span>
            <span class="kpi-meta">รออนุมัติสิทธิ {{ $summary['pending'] }} ราย</span>
        </div>
        <div class="kpi-card kpi-amber">
            <span class="kpi-label">สิทธิใกล้หมดอายุ (ภายใน 30 วัน)</span>
            <span class="kpi-value tabular">{{ $summary['expiring_soon'] }}</span>
            <span class="kpi-meta">
                <a href="{{ route('patients.index', ['approval_alert' => 'expiring_soon']) }}">คลิกเพื่อกรองรายการ</a>
            </span>
        </div>
        <div class="kpi-card kpi-rose">
            <span class="kpi-label">สิทธิหมดอายุแล้ว</span>
            <span class="kpi-value tabular">{{ $summary['expired'] }}</span>
            <span class="kpi-meta">
                <a href="{{ route('patients.index', ['approval_alert' => 'expired']) }}">คลิกเพื่อตรวจสอบด่วน</a>
            </span>
        </div>
    </section>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('patients.index') }}" method="GET" class="filter-bar">
                <div class="filter-group" style="flex:2; min-width:240px;">
                    <label for="q">ค้นหาผู้ป่วย (HN / ชื่อ-นามสกุล / ชื่อยา / การวินิจฉัย / เลข OCPA-PA)</label>
                    <input type="text" id="q" name="q" value="{{ request('q') }}" class="form-control"
                           placeholder="เช่น 6901234, Trastuzumab, Osimertinib, OCPA-69...">
                </div>
                <div class="filter-group">
                    <label for="rights_type">สิทธิการรักษา</label>
                    <select id="rights_type" name="rights_type" class="form-control">
                        <option value="">ทุกสิทธิ</option>
                        @foreach (\App\Models\PatientProfile::RIGHTS_TYPES as $rt)
                            <option value="{{ $rt }}" @selected(request('rights_type') === $rt)>{{ $rt }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="filter-group" style="max-width:190px;">
                    <label for="treatment_status">สถานะการรักษา</label>
                    <select id="treatment_status" name="treatment_status" class="form-control">
                        <option value="">ทุกสถานะ</option>
                        @foreach (\App\Models\PatientProfile::TREATMENT_STATUSES as $key => $label)
                            <option value="{{ $key }}" @selected(request('treatment_status') === $key)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="filter-group" style="max-width:180px;">
                    <label for="approval_alert">แจ้งเตือนวันหมดอายุสิทธิ</label>
                    <select id="approval_alert" name="approval_alert" class="form-control">
                        <option value="">ทั้งหมด</option>
                        <option value="expiring_soon" @selected(request('approval_alert') === 'expiring_soon')>ใกล้หมดอายุ (&le; 30 วัน)</option>
                        <option value="expired" @selected(request('approval_alert') === 'expired')>หมดอายุแล้ว</option>
                    </select>
                </div>
                <div class="action-group">
                    <button type="submit" class="btn btn-primary">กรองข้อมูล</button>
                    @if (request()->hasAny(['q', 'rights_type', 'treatment_status', 'approval_alert']))
                        <a href="{{ route('patients.index') }}" class="btn btn-secondary">ล้างค่า</a>
                    @endif
                </div>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h2 class="card-title">รายชื่อผู้ป่วยยารักษามะเร็งมูลค่าสูง</h2>
            <span class="badge badge-teal tabular">พบ {{ $patients->total() }} ราย</span>
        </div>
        <div class="card-body card-body-flush">
            @if ($patients->isEmpty())
                <div class="empty-state">
                    <h3>ยังไม่มีข้อมูล Profile ผู้ป่วย</h3>
                    <p>ลองปรับคำค้นหาหรือตัวกรองสิทธิ์/สถานะการรักษา</p>
                    @if (auth()->user()->canManageData())
                        <a href="{{ route('patients.create') }}" class="btn btn-primary" style="margin-top:10px;">+ ลงทะเบียนผู้ป่วยรายแรก</a>
                    @endif
                </div>
            @else
                <div class="table-wrap">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th style="width:190px;">HN / ชื่อ-นามสกุล</th>
                                <th>การวินิจฉัย / ยามูลค่าสูงหลัก</th>
                                <th style="width:190px;">สิทธิการรักษา / เลข OCPA-PA</th>
                                <th style="width:140px;">วันหมดอายุสิทธิ</th>
                                <th style="width:130px;">สถานะ / รอบยา</th>
                                <th style="width:185px;">จัดการ</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($patients as $patient)
                                <tr>
                                    <td>
                                        <a href="{{ route('patients.show', $patient) }}" class="doc-ref tabular">HN {{ $patient->hn }}</a>
                                        <div style="font-weight:700; margin-top:2px;">
                                            <a href="{{ route('patients.show', $patient) }}" style="color:var(--text);">{{ $patient->full_name }}</a>
                                        </div>
                                        <div class="sub-text tabular">
                                            {{ $patient->gender_label }}
                                            @if ($patient->age !== null) &middot; {{ $patient->age }} ปี @endif
                                            @if ($patient->bsa !== null) &middot; BSA {{ number_format($patient->bsa, 2) }} m² @endif
                                        </div>
                                        @if ($patient->allergy_history)
                                            <span class="badge badge-danger" style="margin-top:4px;">มีประวัติแพ้ยา</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div style="font-weight:700; color:var(--primary-dark);">{{ $patient->primary_drug }}</div>
                                        <div style="font-size:13.5px;">{{ $patient->cancer_diagnosis }}
                                            @if ($patient->cancer_stage) <span class="badge badge-neutral">{{ $patient->cancer_stage }}</span> @endif
                                        </div>
                                        @if ($patient->regimen_protocol)
                                            <div class="sub-text">สูตรยา: {{ $patient->regimen_protocol }}</div>
                                        @endif
                                    </td>
                                    <td>
                                        <div style="font-weight:600; font-size:13px;">{{ $patient->rights_type }}</div>
                                        @if ($patient->ocpa_pa_number)
                                            <div class="sub-text tabular">เลขอนุมัติ: {{ $patient->ocpa_pa_number }}</div>
                                        @endif
                                    </td>
                                    <td class="tabular">
                                        @if ($patient->approval_expiry_date)
                                            <div>{{ $patient->approval_expiry_date->format('d/m/Y') }}</div>
                                            @if ($patient->approval_alert === 'expired')
                                                <span class="badge badge-danger">หมดอายุแล้ว</span>
                                            @elseif ($patient->approval_alert === 'expiring_soon')
                                                <span class="badge badge-warning">เหลือ {{ $patient->approval_days_remaining }} วัน</span>
                                            @else
                                                <span class="badge badge-success">ปกติ</span>
                                            @endif
                                        @else
                                            <span class="sub-text">-</span>
                                        @endif
                                    </td>
                                    <td>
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
                                        <div class="sub-text tabular" style="margin-top:4px;">บันทึกแล้ว {{ $patient->medication_logs_count }} รอบ</div>
                                    </td>
                                    <td>
                                        <div class="action-group">
                                            <a href="{{ route('patients.show', $patient) }}" class="btn btn-info btn-sm">ดู Profile</a>
                                            @if (auth()->user()->canManageData())
                                                <a href="{{ route('patients.edit', $patient) }}" class="btn btn-secondary btn-sm">แก้ไข</a>
                                                <form action="{{ route('patients.destroy', $patient) }}" method="POST"
                                                      data-confirm="ยืนยันการลบ Profile ผู้ป่วย HN {{ $patient->hn }} และประวัติการรับยาทั้งหมด?">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-danger btn-sm">ลบ</button>
                                                </form>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                @include('components.pagination', ['paginator' => $patients])
            @endif
        </div>
    </div>
@endsection
