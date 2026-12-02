@extends('layouts.app')

@section('title', 'ทะเบียนยารักษามะเร็งมูลค่าสูง (Non-OCPA & บัญชี ว.34)')

@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">ทะเบียนรายการยารักษามะเร็งมูลค่าสูง (Non-OCPA &amp; บัญชี ว.34)</h1>
            <p class="page-subtitle">กำหนดรายชื่อยา ขนาดยา ราคายาต่อเดือน ธงรายการตาม ว.34 และ Checklist ข้อบ่งชี้ เพื่อให้แพทย์เลือกในใบขออนุมัติใช้ยาออนไลน์</p>
        </div>
        <div class="page-actions">
            <a href="{{ route('drug-requests.index') }}" class="btn btn-secondary">กลับหน้าคำขอใช้ยา (DUE)</a>
            @if (auth()->user()->canManageData())
                <a href="{{ route('high-cost-drugs.create') }}" class="btn btn-primary">+ เพิ่มรายการยามูลค่าสูง</a>
            @endif
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('high-cost-drugs.index') }}" method="GET" class="filter-bar">
                <div class="filter-group" style="flex:2; min-width:220px;">
                    <label for="q">ค้นหา (รหัสยา / ชื่อสามัญ / ชื่อการค้า)</label>
                    <input type="text" id="q" name="q" value="{{ request('q') }}" class="form-control"
                           placeholder="เช่น Osimertinib, Tagrisso, Pembrolizumab, Trastuzumab">
                </div>
                <div class="filter-group">
                    <label for="clinical_group">กลุ่มสาขา</label>
                    <select id="clinical_group" name="clinical_group" class="form-control">
                        <option value="">ทุกกลุ่ม</option>
                        @foreach (\App\Models\CgdRegulation::CLINICAL_GROUPS as $k => $v)
                            <option value="{{ $k }}" @selected(request('clinical_group') === $k)>{{ $v }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="filter-group" style="max-width:210px;">
                    <label for="w34">เงื่อนไขบัญชี ว.34 (สิทธิเบิกได้)</label>
                    <select id="w34" name="w34" class="form-control">
                        <option value="">ทั้งหมด</option>
                        <option value="1" @selected(request('w34') === '1')>อยู่ใน ว.34 (ชำระไปเบิกคืน)</option>
                        <option value="0" @selected(request('w34') === '0')>ไม่มีใน ว.34 (เบิกจ่ายตรง)</option>
                    </select>
                </div>
                <div class="filter-group" style="max-width:165px;">
                    <label for="per_page">แสดงต่อหน้า</label>
                    <select id="per_page" name="per_page" class="form-control" onchange="this.form.submit()">
                        @foreach ($perPageOptions as $optKey => $optLabel)
                            <option value="{{ $optKey }}" @selected((string) $perPage === (string) $optKey)>{{ $optLabel }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="action-group">
                    <button type="submit" class="btn btn-primary">กรองข้อมูล</button>
                    @if (request()->hasAny(['q', 'clinical_group', 'w34']))
                        <a href="{{ route('high-cost-drugs.index', ['per_page' => $perPage]) }}" class="btn btn-secondary">ล้างค่า</a>
                    @endif
                </div>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h2 class="card-title">รายการยารักษามะเร็งมูลค่าสูงทั้งหมด</h2>
            <span class="badge badge-teal tabular">{{ $drugs->total() }} รายการ</span>
        </div>
        <div class="card-body card-body-flush">
            <div class="table-wrap">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th style="width:120px;">รหัสแบบฟอร์ม</th>
                            <th>ชื่อยา / ขนาดยา / เกณฑ์ CPG</th>
                            <th style="width:190px;">เงื่อนไข ว.34 (สิทธิเบิกได้)</th>
                            <th style="width:140px;">ราคาประมาณ/เดือน</th>
                            <th style="width:110px;">สถานะ</th>
                            @if (auth()->user()->canManageData())
                                <th style="width:155px;">จัดการ</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($drugs as $drug)
                            <tr>
                                <td class="tabular">
                                    <div class="doc-ref">{{ $drug->drug_code }}</div>
                                    <div class="sub-text">{{ $drug->clinical_group }}</div>
                                </td>
                                <td>
                                    <div style="font-weight:700;">{{ $drug->display_name }}</div>
                                    @if ($drug->strength_options)
                                        <div class="sub-text">ขนาดยา: {{ $drug->strength_options }}</div>
                                    @endif
                                    <div class="sub-text">
                                        ข้อบ่งชี้ Checklist: {{ count($drug->indication_criteria ?? []) }} ข้อ
                                        &middot; อนุมัติสูงสุด {{ $drug->max_approval_months }} เดือน
                                        @if ($drug->default_cpg_ref) &middot; {{ $drug->default_cpg_ref }} @endif
                                    </div>
                                </td>
                                <td>
                                    @if ($drug->is_w34_listed)
                                        <span class="badge badge-warning">อยู่ใน ว.34 &rarr; ชำระไปเบิกคืน</span>
                                    @else
                                        <span class="badge badge-success">ไม่อยู่ใน ว.34 &rarr; จ่ายตรง</span>
                                    @endif
                                    @if ($drug->w34_note)
                                        <div class="sub-text">{{ $drug->w34_note }}</div>
                                    @endif
                                </td>
                                <td class="tabular" style="font-weight:700;">
                                    {{ $drug->estimated_monthly_cost ? number_format($drug->estimated_monthly_cost, 2) . ' บ.' : '-' }}
                                </td>
                                <td>
                                    <span class="badge {{ $drug->is_active ? 'badge-success' : 'badge-neutral' }}">
                                        {{ $drug->is_active ? 'ใช้งาน' : 'ปิดใช้งาน' }}
                                    </span>
                                    <div class="sub-text tabular">คำขอ {{ $drug->requests_count }}</div>
                                </td>
                                @if (auth()->user()->canManageData())
                                    <td>
                                        <div class="action-group">
                                            <a href="{{ route('high-cost-drugs.edit', $drug) }}" class="btn btn-secondary btn-sm">แก้ไข</a>
                                            <form action="{{ route('high-cost-drugs.destroy', $drug) }}" method="POST"
                                                  data-confirm="ยืนยันการลบรายการยา '{{ $drug->display_name }}'?">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm">ลบ</button>
                                            </form>
                                        </div>
                                    </td>
                                @endif
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="empty-state">ยังไม่มีรายการยามูลค่าสูงในทะเบียน</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @include('components.pagination', ['paginator' => $drugs])
        </div>
    </div>
@endsection
