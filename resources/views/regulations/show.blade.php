@extends('layouts.app')

@section('title', $regulation->document_number . ' - ' . $regulation->title)

@section('content')
    <div class="page-header">
        <div>
            <div style="display:flex; align-items:center; gap:8px; flex-wrap:wrap; margin-bottom:4px;">
                <span class="circular-pill tabular">{{ $regulation->document_number }}</span>
                <span class="badge badge-info">{{ $regulation->clinical_group_label }}</span>
                @if ($regulation->indication_code)
                    <span class="indication-code">{{ $regulation->indication_code }}</span>
                @endif
                <span class="badge {{ $regulation->status === 'active' ? 'badge-success' : ($regulation->status === 'amended' ? 'badge-warning' : 'badge-neutral') }}">
                    {{ $regulation->status_label }}
                </span>
            </div>
            <h1 class="page-title">{{ $regulation->related_drugs ? $regulation->related_drugs . ($regulation->indication_code ? ' — ' . $regulation->indication_code : '') : $regulation->title }}</h1>
            <p class="page-subtitle">{{ $regulation->title }} &middot; {{ $regulation->category }}</p>
        </div>
        <div class="page-actions no-print">
            <a href="{{ route('regulations.view-pdf', $regulation) }}" target="_blank" rel="noopener" class="btn btn-info">เปิด PDF แท็บใหม่</a>
            <a href="{{ route('regulations.download', $regulation) }}" class="btn btn-primary">ดาวน์โหลด PDF ({{ $regulation->formatted_file_size }})</a>
            <button type="button" onclick="window.print()" class="btn btn-secondary">พิมพ์สรุป</button>
            @if (auth()->user()->canManageData())
                <a href="{{ route('regulations.edit', $regulation) }}" class="btn btn-secondary">แก้ไข</a>
            @endif
            <a href="{{ route('regulations.index') }}" class="btn btn-secondary">กลับหน้ารายการ</a>
        </div>
    </div>

    <div class="grid-sidebar">
        <div class="card">
            <div class="card-header">
                <h2 class="card-title">ข้อมูลอ้างอิงเอกสาร</h2>
            </div>
            <div class="card-body">
                <dl class="dl-grid" style="grid-template-columns:1fr;">
                    <div class="dl-item">
                        <dt>เลขที่หนังสือ</dt>
                        <dd class="tabular">{{ $regulation->document_number }}</dd>
                    </div>
                    <div class="dl-item">
                        <dt>กลุ่มสาขาคลินิก</dt>
                        <dd>{{ $regulation->clinical_group_label }}</dd>
                    </div>
                    <div class="dl-item">
                        <dt>รหัสข้อบ่งชี้ / กลุ่มโรค</dt>
                        <dd>{{ $regulation->indication_code ?: '-' }} @if($regulation->cancer_type) ({{ $regulation->cancer_type }}) @endif</dd>
                    </div>
                    <div class="dl-item">
                        <dt>หมวดหมู่</dt>
                        <dd>{{ $regulation->category }}</dd>
                    </div>
                    <div class="dl-item">
                        <dt>วันที่ออกหนังสือ (พ.ศ.)</dt>
                        <dd class="tabular">{{ $regulation->issued_date_thai }}</dd>
                    </div>
                    <div class="dl-item">
                        <dt>วันที่มีผลบังคับใช้ (พ.ศ.)</dt>
                        <dd class="tabular">{{ $regulation->effective_date_thai }}</dd>
                    </div>
                    <div class="dl-item">
                        <dt>ยาที่เกี่ยวข้อง</dt>
                        <dd>{{ $regulation->related_drugs ?: '-' }}</dd>
                    </div>
                    <div class="dl-item">
                        <dt>ไฟล์ต้นฉบับ / สถิติการใช้งาน</dt>
                        <dd class="tabular" style="font-weight:500;">
                            {{ $regulation->original_filename }} ({{ $regulation->formatted_file_size }})<br>
                            <span class="sub-text">เปิดดู {{ $regulation->view_count }} ครั้ง &middot; ดาวน์โหลด {{ $regulation->download_count }} ครั้ง</span>
                        </dd>
                    </div>
                </dl>

                @if ($regulation->summary)
                    <div style="margin-top:16px; padding-top:14px; border-top:1px solid var(--border);">
                        <div class="form-label" style="margin-bottom:6px;">สรุปสาระสำคัญ</div>
                        <p style="margin:0; white-space:pre-line; color:var(--text-secondary); font-size:14px;">{{ $regulation->summary }}</p>
                    </div>
                @endif

                @if (auth()->user()->canManageData())
                    <div class="no-print" style="margin-top:18px; padding-top:14px; border-top:1px solid var(--border);">
                        <form action="{{ route('regulations.destroy', $regulation) }}" method="POST"
                              data-confirm="ยืนยันการลบเอกสารเลขที่ {{ $regulation->document_number }}?">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm">ลบเอกสารฉบับนี้</button>
                        </form>
                    </div>
                @endif
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h2 class="card-title">ตัวอย่างเอกสาร PDF ออนไลน์</h2>
                <a href="{{ route('regulations.download', $regulation) }}" class="btn btn-primary btn-sm">ดาวน์โหลดไฟล์</a>
            </div>
            <div class="card-body">
                <iframe class="pdf-frame" src="{{ route('regulations.view-pdf', $regulation) }}" title="{{ $regulation->document_number }}"></iframe>
            </div>
        </div>
    </div>
@endsection
