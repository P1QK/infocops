@extends('layouts.app')

@section('title', 'แนวทางกำกับการเบิกจ่ายและระเบียบกรมบัญชีกลาง (PDF)')

@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">ระเบียบกรมบัญชีกลางและแนวทางกำกับการเบิกจ่ายยา (OCPA)</h1>
            <p class="page-subtitle">จัดหมวดหมู่ตามกลุ่มสาขา (Breast / Hematology / Oncology) แสดงชื่อยา รหัสข้อบ่งชี้ เลขหนังสือ ว. และวันที่ประกาศ เพื่อเปิดดู PDF และดาวน์โหลดได้รวดเร็ว</p>
        </div>
        <div class="page-actions no-print">
            <button type="button" onclick="window.print()" class="btn btn-secondary">พิมพ์รายการหนังสือ</button>
            @if (auth()->user()->canManageData())
                <a href="{{ route('regulations.create') }}" class="btn btn-primary">+ เพิ่มเอกสารระเบียบ (PDF)</a>
            @endif
        </div>
    </div>

    <!-- Clinical Group Quick Filter Pills -->
    <div class="pill-bar no-print">
        <a href="{{ route('regulations.index', request()->except('clinical_group')) }}"
           class="pill {{ !request('clinical_group') ? 'active' : '' }}">
            ทุกกลุ่มสาขา ({{ $groupCounts->sum() }})
        </a>
        @foreach (\App\Models\CgdRegulation::CLINICAL_GROUPS as $groupKey => $groupLabel)
            <a href="{{ route('regulations.index', array_merge(request()->query(), ['clinical_group' => $groupKey])) }}"
               class="pill {{ request('clinical_group') === $groupKey ? 'active' : '' }}">
                {{ $groupLabel }} ({{ $groupCounts[$groupKey] ?? 0 }})
            </a>
        @endforeach
    </div>

    <!-- Search & Filter Bar -->
    <div class="card no-print">
        <div class="card-body">
            <form action="{{ route('regulations.index') }}" method="GET" class="filter-bar">
                @if (request('clinical_group'))
                    <input type="hidden" name="clinical_group" value="{{ request('clinical_group') }}">
                @endif
                <div class="filter-group" style="flex: 2.2; min-width: 240px;">
                    <label for="q">ค้นหา (ชื่อยา / รหัสโรค / เลขหนังสือ ว. / ชื่อเรื่อง)</label>
                    <input type="text" id="q" name="q" value="{{ request('q') }}" class="form-control"
                           placeholder="เช่น Trastuzumab, Osimertinib, DLBCL, NSL, ว.185, ว.1342, ว.243">
                </div>
                <div class="filter-group">
                    <label for="category">ประเภทเอกสาร</label>
                    <select id="category" name="category" class="form-control">
                        <option value="">ทุกประเภท</option>
                        @foreach (\App\Models\CgdRegulation::CATEGORIES as $cat)
                            <option value="{{ $cat }}" @selected(request('category') === $cat)>{{ $cat }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="filter-group" style="max-width: 170px;">
                    <label for="status">สถานะบังคับใช้</label>
                    <select id="status" name="status" class="form-control">
                        <option value="">ทุกสถานะ</option>
                        @foreach (\App\Models\CgdRegulation::STATUSES as $key => $label)
                            <option value="{{ $key }}" @selected(request('status') === $key)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="filter-group" style="max-width: 150px;">
                    <label for="year">ปี พ.ศ.</label>
                    <select id="year" name="year" class="form-control">
                        <option value="">ทุกปี</option>
                        @foreach ($availableYears as $y)
                            <option value="{{ $y }}" @selected((string) request('year') === (string) $y)>พ.ศ. {{ $y + 543 }} ({{ $y }})</option>
                        @endforeach
                    </select>
                </div>
                <div class="action-group">
                    <button type="submit" class="btn btn-primary">ค้นหา</button>
                    @if (request()->hasAny(['q', 'clinical_group', 'category', 'status', 'year']))
                        <a href="{{ route('regulations.index') }}" class="btn btn-secondary">ล้างค่า</a>
                    @endif
                </div>
            </form>
        </div>
    </div>

    @if ($groupedRegulations->isEmpty())
        <div class="card">
            <div class="empty-state">
                <h3>ไม่พบเอกสารระเบียบกรมบัญชีกลางที่ตรงตามเงื่อนไข</h3>
                <p>ลองปรับคำค้นหาหรือตรวจสอบตัวกรองกลุ่มสาขาอีกครั้ง</p>
                @if (auth()->user()->canManageData())
                    <a href="{{ route('regulations.create') }}" class="btn btn-primary" style="margin-top:10px;">+ เพิ่มเอกสารระเบียบ (PDF)</a>
                @endif
            </div>
        </div>
    @else
        <div style="display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:10px; margin-bottom:14px;">
            <span class="sub-text" style="margin:0;">พบเอกสารทั้งหมด <strong class="tabular">{{ $totalMatching }}</strong> รายการ จัดกลุ่มตามสาขาคลินิก</span>
            @if ($groupedRegulations->count() > 1)
                <div class="action-group no-print">
                    <span class="sub-text" style="margin:0;">ข้ามไปยังหมวด:</span>
                    @foreach ($groupedRegulations as $groupKey => $groupItems)
                        <a href="#group-{{ strtolower($groupKey) }}" class="btn btn-secondary btn-sm">
                            {{ $groupKey }} ({{ $groupItems->count() }})
                        </a>
                    @endforeach
                </div>
            @endif
        </div>

        @foreach ($groupedRegulations as $groupKey => $groupItems)
            @php
                $groupClass = 'group-card-' . strtolower($groupKey);
                $groupTitle = \App\Models\CgdRegulation::CLINICAL_GROUPS[$groupKey] ?? $groupKey;
            @endphp

            <section id="group-{{ strtolower($groupKey) }}" class="card {{ $groupClass }}">
                <div class="card-header">
                    <h2 class="card-title">{{ $groupTitle }}</h2>
                    <span class="badge badge-teal tabular">{{ $groupItems->count() }} รายการ</span>
                </div>
                <div class="card-body card-body-flush">
                    <div class="table-wrap">
                        <table class="data-table compact-table">
                            <thead>
                                <tr>
                                    <th style="width:48px; text-align:center;">#</th>
                                    <th>ชื่อยา / รายการแนวทางกำกับการเบิกจ่าย</th>
                                    <th style="width:140px;">ข้อบ่งชี้ / รหัสโรค</th>
                                    <th style="width:135px;">เลขหนังสือ (ว.)</th>
                                    <th style="width:115px;">ลงวันที่ (พ.ศ.)</th>
                                    <th style="width:125px;">สถานะ</th>
                                    <th class="no-print" style="width:{{ auth()->user()->canManageData() ? '230px' : '155px' }};">เอกสาร PDF</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($groupItems as $index => $reg)
                                    <tr>
                                        <td class="tabular" style="text-align:center; color:var(--text-muted); font-weight:600;">
                                            {{ $index + 1 }}
                                        </td>
                                        <td>
                                            <div style="font-weight:700; font-size:14.5px;">
                                                <a href="{{ route('regulations.show', $reg) }}" style="color:var(--text);">
                                                    {{ $reg->related_drugs ?: $reg->title }}
                                                </a>
                                            </div>
                                            @if ($reg->related_drugs && $reg->title !== $reg->related_drugs)
                                                <div class="sub-text">{{ $reg->title }}</div>
                                            @endif
                                        </td>
                                        <td>
                                            @if ($reg->indication_code)
                                                <span class="indication-code">{{ $reg->indication_code }}</span>
                                            @elseif ($reg->cancer_type)
                                                <span class="sub-text" style="margin:0;">{{ $reg->cancer_type }}</span>
                                            @else
                                                <span class="sub-text" style="margin:0;">-</span>
                                            @endif
                                        </td>
                                        <td>
                                            <a href="{{ route('regulations.show', $reg) }}" class="circular-pill tabular">
                                                {{ $reg->document_number }}
                                            </a>
                                        </td>
                                        <td class="tabular" style="font-weight:600; white-space:nowrap;">
                                            {{ $reg->issued_date_thai }}
                                        </td>
                                        <td>
                                            <span class="badge {{ $reg->status === 'active' ? 'badge-success' : ($reg->status === 'amended' ? 'badge-warning' : 'badge-neutral') }}">
                                                {{ $reg->status_label }}
                                            </span>
                                        </td>
                                        <td class="no-print">
                                            <div class="action-group">
                                                <a href="#" class="btn btn-info btn-sm"
                                                   data-pdf-preview="{{ route('regulations.view-pdf', $reg) }}"
                                                   data-pdf-title="{{ $reg->title }} ({{ $reg->document_number }})"
                                                   data-pdf-download="{{ route('regulations.download', $reg) }}">ดู PDF</a>
                                                <a href="{{ route('regulations.download', $reg) }}" class="btn btn-primary btn-sm">ดาวน์โหลด</a>
                                                @if (auth()->user()->canManageData())
                                                    <a href="{{ route('regulations.edit', $reg) }}" class="btn btn-secondary btn-sm">แก้ไข</a>
                                                    <form action="{{ route('regulations.destroy', $reg) }}" method="POST"
                                                          data-confirm="ยืนยันการลบเอกสาร '{{ $reg->title }}' ({{ $reg->document_number }})?">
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
                </div>
            </section>
        @endforeach
    @endif
@endsection
