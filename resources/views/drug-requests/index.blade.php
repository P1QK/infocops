@extends('layouts.app')

@section('title', 'ระบบขออนุมัติใช้ยารักษามะเร็งมูลค่าสูง (Non-OCPA & DUE)')

@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">ระบบขออนุมัติใช้ยารักษามะเร็งมูลค่าสูง (Non-OCPA) &amp; DUE</h1>
            <p class="page-subtitle">แพทย์ส่งใบขอใช้ยาและประวัติยาเดิม (DUE) ออนไลน์ &rarr; คณะกรรมการ (2-3 ราย) ตรวจ CPG/Protocol &rarr; ผู้บริหารอนุมัติออนไลน์ &rarr; เภสัชกรพิมพ์สำเนาส่งจัดซื้อและใบจริงเสนอผู้บริหารลงนาม</p>
        </div>
        <div class="page-actions">
            <a href="{{ route('high-cost-drugs.index') }}" class="btn btn-secondary">ทะเบียนยา (ว.34)</a>
            <a href="{{ route('drug-requests.export-due-csv', request()->query()) }}" class="btn btn-secondary">ส่งออกรายงาน DUE (CSV)</a>
            @if (auth()->user()->canSubmitDrugRequest())
                <a href="{{ route('drug-requests.create') }}" class="btn btn-primary">+ แพทย์ยื่นคำขอใช้ยาใหม่</a>
            @endif
        </div>
    </div>

    <section class="kpi-grid">
        <div class="kpi-card kpi-amber">
            <span class="kpi-label">รอคณะกรรมการตรวจสอบ</span>
            <span class="kpi-value tabular">{{ $stats['pending_committee'] }}</span>
            <span class="kpi-meta">
                @if (auth()->user()->canReviewDrugRequest())
                    <a href="{{ route('drug-requests.index', ['scope' => 'my_review']) }}">รอคุณลงมติ {{ $myPendingReviewsCount }} รายการ</a>
                @else
                    อยู่ระหว่างตรวจสอบ DUE &amp; CPG
                @endif
            </span>
        </div>
        <div class="kpi-card kpi-blue">
            <span class="kpi-label">ผ่านกรรมการแล้ว (รอผู้บริหาร/พิมพ์)</span>
            <span class="kpi-value tabular">{{ $stats['committee_approved'] }}</span>
            <span class="kpi-meta">พร้อมพิมพ์สำเนาจัดซื้อและเสนอผู้บริหาร</span>
        </div>
        <div class="kpi-card">
            <span class="kpi-label">ผู้บริหารอนุมัติแล้ว / เสร็จสมบูรณ์</span>
            <span class="kpi-value tabular">{{ $stats['executive_approved'] }}</span>
            <span class="kpi-meta">ส่งกลับแก้ไข {{ $stats['revision_requested'] }} รายการ</span>
        </div>
        <div class="kpi-card kpi-indigo">
            <span class="kpi-label">มูลค่ารวมคำขอที่ผ่านอนุมัติ</span>
            <span class="kpi-value tabular" style="font-size:24px;">{{ number_format($stats['approved_total_cost'], 0) }}</span>
            <span class="kpi-meta">บาท (ประมาณการตามรอบที่อนุมัติ)</span>
        </div>
    </section>

    <!-- Role-Smart Quick Scope Pills -->
    <div class="pill-bar">
        <a href="{{ route('drug-requests.index') }}" class="pill {{ !request()->hasAny(['scope', 'status']) ? 'active' : '' }}">
            คำขอทั้งหมด
        </a>
        @if (auth()->user()->canReviewDrugRequest())
            <a href="{{ route('drug-requests.index', ['scope' => 'my_review']) }}"
               class="pill {{ request('scope') === 'my_review' ? 'active' : '' }}">
                คิวรอฉันตรวจ ({{ $myPendingReviewsCount }})
            </a>
        @endif
        @if (auth()->user()->canSubmitDrugRequest())
            <a href="{{ route('drug-requests.index', ['scope' => 'mine']) }}"
               class="pill {{ request('scope') === 'mine' ? 'active' : '' }}">
                คำขอที่ฉันยื่น
            </a>
        @endif
        <a href="{{ route('drug-requests.index', ['status' => \App\Models\DrugApprovalRequest::STATUS_COMMITTEE_APPROVED]) }}"
           class="pill {{ request('status') === \App\Models\DrugApprovalRequest::STATUS_COMMITTEE_APPROVED ? 'active' : '' }}">
            ผ่านกรรมการแล้ว (รอผู้บริหาร/พิมพ์)
        </a>
        <a href="{{ route('drug-requests.index', ['status' => \App\Models\DrugApprovalRequest::STATUS_EXECUTIVE_APPROVED]) }}"
           class="pill {{ request('status') === \App\Models\DrugApprovalRequest::STATUS_EXECUTIVE_APPROVED ? 'active' : '' }}">
            ผู้บริหารอนุมัติออนไลน์แล้ว
        </a>
        <a href="{{ route('drug-requests.index', ['status' => \App\Models\DrugApprovalRequest::STATUS_COMPLETED]) }}"
           class="pill {{ request('status') === \App\Models\DrugApprovalRequest::STATUS_COMPLETED ? 'active' : '' }}">
            ลงนามสมบูรณ์แล้ว
        </a>
    </div>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('drug-requests.index') }}" method="GET" class="filter-bar">
                <div class="filter-group" style="flex:2; min-width:220px;">
                    <label for="q">ค้นหา (เลขที่คำขอ / HN / ชื่อผู้ป่วย / ชื่อยา / แพทย์)</label>
                    <input type="text" id="q" name="q" value="{{ request('q') }}" class="form-control"
                           placeholder="เช่น DUE-2569-, HN, Osimertinib, ชื่อแพทย์">
                </div>
                <div class="filter-group">
                    <label for="payment_classification">เงื่อนไขการชำระเงิน (Non-OCPA)</label>
                    <select id="payment_classification" name="payment_classification" class="form-control">
                        <option value="">ทุกเงื่อนไข</option>
                        @foreach (\App\Models\DrugApprovalRequest::PAYMENT_LABELS as $k => $v)
                            <option value="{{ $k }}" @selected(request('payment_classification') === $k)>{{ $v }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="filter-group">
                    <label for="status">สถานะคำขอ</label>
                    <select id="status" name="status" class="form-control">
                        <option value="">ทุกสถานะ</option>
                        @foreach (\App\Models\DrugApprovalRequest::STATUSES as $k => $v)
                            <option value="{{ $k }}" @selected(request('status') === $k)>{{ $v }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="action-group">
                    <button type="submit" class="btn btn-primary">กรองข้อมูล</button>
                    @if (request()->hasAny(['q', 'status', 'payment_classification', 'scope']))
                        <a href="{{ route('drug-requests.index') }}" class="btn btn-secondary">ล้างค่า</a>
                    @endif
                </div>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h2 class="card-title">รายการคำขออนุมัติใช้ยามะเร็งมูลค่าสูง (Non-OCPA)</h2>
            <span class="badge badge-teal tabular">ทั้งหมด {{ $requests->total() }} รายการ</span>
        </div>
        <div class="card-body card-body-flush">
            @if ($requests->isEmpty())
                <div class="empty-state">
                    <h3>ยังไม่มีรายการคำขอใช้ยาตามเงื่อนไขที่เลือก</h3>
                    <p>แพทย์สามารถกด "+ แพทย์ยื่นคำขอใช้ยาใหม่" เพื่อส่งคำขอและบันทึกข้อมูล DUE ออนไลน์ได้ทันที</p>
                </div>
            @else
                <div class="table-wrap">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th style="width:140px;">เลขที่คำขอ / วันที่</th>
                                <th>ผู้ป่วย / สิทธิ &amp; เงื่อนไขชำระเงิน</th>
                                <th>ยาที่ขออนุมัติ / มูลค่าประมาณ</th>
                                <th style="width:165px;">แพทย์ / กรรมการ</th>
                                <th style="width:165px;">สถานะคำขอ</th>
                                <th style="width:190px;">ดำเนินการ / พิมพ์</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($requests as $req)
                                <tr>
                                    <td class="tabular">
                                        <a href="{{ route('drug-requests.show', $req) }}" class="doc-ref">{{ $req->request_number }}</a>
                                        <div class="sub-text">{{ $req->formatThaiDate($req->requested_date) }}</div>
                                        <span class="badge badge-neutral" style="margin-top:4px;">
                                            {{ $req->request_type === 'renewal' ? 'ต่ออายุ (' . ($req->renewal_response ?: '-') . ')' : 'ขอครั้งแรก' }}
                                        </span>
                                    </td>
                                    <td>
                                        <div style="font-weight:700;">HN {{ $req->hn }} &middot; {{ $req->patient_name }}</div>
                                        <div class="sub-text">{{ $req->rights_type }}</div>
                                        <span class="badge {{ $req->payment_badge_class }}" style="margin-top:4px;">
                                            {{ $req->payment_label }}
                                        </span>
                                    </td>
                                    <td>
                                        <div style="font-weight:700; color:var(--primary-dark);">{{ $req->requested_drug_display_name }}</div>
                                        <div class="sub-text">{{ $req->cancer_diagnosis }}</div>
                                        <div class="sub-text tabular">
                                            {{ $req->requested_dose ?: '-' }} &middot; {{ $req->requested_months }} เดือน
                                            @if ($req->estimated_total_cost)
                                                &middot; <strong>{{ number_format($req->estimated_total_cost, 0) }} บ.</strong>
                                            @endif
                                        </div>
                                    </td>
                                    <td>
                                        <div style="font-weight:600; font-size:13.5px;">{{ $req->physician_name }}</div>
                                        <div style="display:flex; gap:4px; flex-wrap:wrap; margin-top:4px;">
                                            <span class="badge {{ $req->has_physician_approval ? 'badge-success' : 'badge-neutral' }}">
                                                แพทย์ {{ $req->has_physician_approval ? '✓' : '0/1' }}
                                            </span>
                                            <span class="badge {{ $req->has_pharmacist_approval ? 'badge-success' : 'badge-neutral' }}">
                                                เภสัชกร {{ $req->has_pharmacist_approval ? '✓' : '0/1' }}
                                            </span>
                                        </div>
                                        @if ($req->sent_to_procurement_at)
                                            <span class="badge badge-teal" style="margin-top:3px;">ส่งจัดซื้อแล้ว</span>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="badge {{ $req->status_badge_class }}">{{ $req->status_label }}</span>
                                    </td>
                                    <td>
                                        <div class="action-group">
                                            <a href="{{ route('drug-requests.show', $req) }}" class="btn btn-primary btn-sm">เปิดดู / ดำเนินการ</a>
                                            @if ($req->isPrintableForProcurementAndExecutive())
                                                <a href="{{ route('drug-requests.print', [$req, 'type' => 'original']) }}" target="_blank" class="btn btn-info btn-sm">พิมพ์ใบจริง</a>
                                                <a href="{{ route('drug-requests.print', [$req, 'type' => 'copy']) }}" target="_blank" class="btn btn-secondary btn-sm">สำเนาจัดซื้อ</a>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @include('components.pagination', ['paginator' => $requests])
            @endif
        </div>
    </div>
@endsection
