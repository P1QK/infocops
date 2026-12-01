@extends('layouts.app')

@section('title', 'หน้าหลักศูนย์ข้อมูลหน่วยเภสัชมะเร็งวิทยาคลินิก')

@section('content')
    <section class="hero-banner">
        <h1>ศูนย์ข้อมูลข่าวสารหน่วยเภสัชมะเร็งวิทยาคลินิก (InfoCOPS)</h1>
        <p>รวมเอกสารระเบียบกรมบัญชีกลาง (อ้างอิงเลขหนังสือ PDF), ทะเบียน Profile ผู้ป่วยที่ใช้ยารักษามะเร็งมูลค่าสูง (บันทึกข้อมูลอิสระไม่พึ่งพา HosXP) และศูนย์ดาวน์โหลดแบบฟอร์ม สปสช. / OCPA ครบในจุดเดียว</p>

        <form action="{{ route('dashboard') }}" method="GET" class="hero-search">
            <input
                type="text"
                name="q"
                value="{{ $query }}"
                placeholder="ค้นหาด่วน: เลขหนังสือ กค 0416.2/ว..., ชื่อยา (Trastuzumab, Osimertinib), HN ผู้ป่วย, แบบฟอร์ม สปสช./OCPA..."
            >
            <button type="submit" class="btn btn-white">ค้นหาทั้งระบบ</button>
            @if ($query !== '')
                <a href="{{ route('dashboard') }}" class="btn btn-secondary">ล้างคำค้น</a>
            @endif
        </form>
    </section>

    @if ($searchResults !== null)
        <div class="card">
            <div class="card-header">
                <h2 class="card-title">ผลการค้นหาทั้งระบบสำหรับ "{{ $query }}"</h2>
                <span class="badge badge-teal">
                    พบ {{ $searchResults['regulations']->count() + $searchResults['patients']->count() + $searchResults['forms']->count() }} รายการ
                </span>
            </div>
            <div class="card-body">
                <div class="grid-3">
                    <div>
                        <h3 style="margin:0 0 10px; font-size:15px;">1. ระเบียบกรมบัญชีกลาง ({{ $searchResults['regulations']->count() }})</h3>
                        @forelse ($searchResults['regulations'] as $reg)
                            <div style="padding:10px 0; border-bottom:1px solid var(--border);">
                                <div class="doc-ref">{{ $reg->document_number }}</div>
                                <div style="font-size:13.5px; margin:2px 0 6px;">
                                    <a href="{{ route('regulations.show', $reg) }}">{{ $reg->title }}</a>
                                </div>
                                <div class="action-group">
                                    <a href="#" class="btn btn-info btn-sm"
                                       data-pdf-preview="{{ route('regulations.view-pdf', $reg) }}"
                                       data-pdf-title="{{ $reg->document_number }} - {{ $reg->title }}"
                                       data-pdf-download="{{ route('regulations.download', $reg) }}">ดู PDF</a>
                                    <a href="{{ route('regulations.download', $reg) }}" class="btn btn-secondary btn-sm">ดาวน์โหลด</a>
                                </div>
                            </div>
                        @empty
                            <p class="sub-text">ไม่พบเอกสารระเบียบที่ตรงกัน</p>
                        @endforelse
                    </div>

                    <div>
                        <h3 style="margin:0 0 10px; font-size:15px;">2. ผู้ป่วยยามูลค่าสูง ({{ $searchResults['patients']->count() }})</h3>
                        @forelse ($searchResults['patients'] as $pt)
                            <div style="padding:10px 0; border-bottom:1px solid var(--border);">
                                <div class="doc-ref tabular">HN {{ $pt->hn }} &middot; {{ $pt->full_name }}</div>
                                <div class="sub-text">{{ $pt->primary_drug }} | {{ $pt->cancer_diagnosis }}</div>
                                <div style="margin-top:6px;">
                                    <a href="{{ route('patients.show', $pt) }}" class="btn btn-secondary btn-sm">เปิด Profile</a>
                                </div>
                            </div>
                        @empty
                            <p class="sub-text">ไม่พบผู้ป่วยที่ตรงกัน</p>
                        @endforelse
                    </div>

                    <div>
                        <h3 style="margin:0 0 10px; font-size:15px;">3. แบบฟอร์มดาวน์โหลด ({{ $searchResults['forms']->count() }})</h3>
                        @forelse ($searchResults['forms'] as $fm)
                            <div style="padding:10px 0; border-bottom:1px solid var(--border);">
                                <div style="font-weight:700; font-size:13.5px;">{{ $fm->title }}</div>
                                <div class="sub-text">{{ $fm->agency }} @if($fm->form_code)&middot; {{ $fm->form_code }}@endif</div>
                                <div class="action-group" style="margin-top:6px;">
                                    @if ($fm->is_pdf)
                                        <a href="#" class="btn btn-info btn-sm"
                                           data-pdf-preview="{{ route('forms.view-pdf', $fm) }}"
                                           data-pdf-title="{{ $fm->title }}"
                                           data-pdf-download="{{ route('forms.download', $fm) }}">ดูตัวอย่าง</a>
                                    @endif
                                    <a href="{{ route('forms.download', $fm) }}" class="btn btn-primary btn-sm">ดาวน์โหลด</a>
                                </div>
                            </div>
                        @empty
                            <p class="sub-text">ไม่พบแบบฟอร์มที่ตรงกัน</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    @endif

    <section class="kpi-grid">
        <div class="kpi-card">
            <span class="kpi-label">ระเบียบกรมบัญชีกลาง (PDF)</span>
            <span class="kpi-value tabular">{{ $stats['regulations_total'] }}</span>
            <span class="kpi-meta">บังคับใช้ปัจจุบัน {{ $stats['regulations_active'] }} ฉบับ</span>
        </div>
        <div class="kpi-card kpi-blue">
            <span class="kpi-label">ผู้ป่วยยามะเร็งมูลค่าสูง</span>
            <span class="kpi-value tabular">{{ $stats['patients_total'] }}</span>
            <span class="kpi-meta">กำลังรับการรักษา {{ $stats['patients_active'] }} ราย</span>
        </div>
        <div class="kpi-card {{ $stats['approvals_attention'] > 0 ? 'kpi-amber' : '' }}">
            <span class="kpi-label">สิทธิอนุมัติ OCPA/PA ใกล้หมดอายุ</span>
            <span class="kpi-value tabular">{{ $stats['approvals_attention'] }}</span>
            <span class="kpi-meta">ภายใน 30 วัน หรือหมดอายุแล้ว</span>
        </div>
        <div class="kpi-card kpi-indigo">
            <span class="kpi-label">แบบฟอร์มพร้อมดาวน์โหลด</span>
            <span class="kpi-value tabular">{{ $stats['forms_total'] }}</span>
            <span class="kpi-meta">ดาวน์โหลดสะสม {{ number_format($stats['total_downloads']) }} ครั้ง</span>
        </div>
    </section>

    <div class="grid-2">
        <!-- Recent CGD Regulations -->
        <div class="card">
            <div class="card-header">
                <h2 class="card-title">ระเบียบกรมบัญชีกลางล่าสุด</h2>
                <div class="action-group">
                    @if (auth()->user()->canManageData())
                        <a href="{{ route('regulations.create') }}" class="btn btn-primary btn-sm">+ เพิ่มระเบียบ</a>
                    @endif
                    <a href="{{ route('regulations.index') }}" class="btn btn-secondary btn-sm">ดูทั้งหมด</a>
                </div>
            </div>
            <div class="card-body card-body-flush">
                @if ($recentRegulations->isEmpty())
                    <div class="empty-state">
                        <h3>ยังไม่มีเอกสารระเบียบ</h3>
                        <p>เริ่มต้นอัปโหลดไฟล์ PDF ระเบียบกรมบัญชีกลาง</p>
                    </div>
                @else
                    <div class="table-wrap">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>เลขหนังสือ / เรื่อง</th>
                                    <th style="width:140px;">ดำเนินการ</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($recentRegulations as $reg)
                                    <tr>
                                        <td>
                                            <div style="display:flex; align-items:center; gap:8px; flex-wrap:wrap;">
                                                <span class="doc-ref tabular">{{ $reg->document_number }}</span>
                                                <span class="badge {{ $reg->status === 'active' ? 'badge-success' : ($reg->status === 'amended' ? 'badge-warning' : 'badge-neutral') }}">
                                                    {{ $reg->status_label }}
                                                </span>
                                            </div>
                                            <div style="margin-top:3px; font-weight:600;">
                                                <a href="{{ route('regulations.show', $reg) }}" style="color:var(--text);">{{ $reg->title }}</a>
                                            </div>
                                            <div class="sub-text">
                                                {{ $reg->category }}
                                                @if ($reg->issued_date)
                                                    &middot; ลงวันที่ {{ $reg->issued_date->format('d/m/Y') }}
                                                @endif
                                            </div>
                                        </td>
                                        <td>
                                            <div class="action-group">
                                                <a href="#" class="btn btn-info btn-sm"
                                                   data-pdf-preview="{{ route('regulations.view-pdf', $reg) }}"
                                                   data-pdf-title="{{ $reg->document_number }} - {{ $reg->title }}"
                                                   data-pdf-download="{{ route('regulations.download', $reg) }}">ดู PDF</a>
                                                <a href="{{ route('regulations.download', $reg) }}" class="btn btn-secondary btn-sm">โหลด</a>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>

        <!-- Attention-needed Patients -->
        <div class="card">
            <div class="card-header">
                <h2 class="card-title">ผู้ป่วยที่ต้องติดตามสิทธิอนุมัติ (OCPA/PA)</h2>
                <div class="action-group">
                    @if (auth()->user()->canManageData())
                        <a href="{{ route('patients.create') }}" class="btn btn-primary btn-sm">+ เพิ่มผู้ป่วย</a>
                    @endif
                    <a href="{{ route('patients.index') }}" class="btn btn-secondary btn-sm">ทะเบียนผู้ป่วย</a>
                </div>
            </div>
            <div class="card-body card-body-flush">
                @if ($attentionPatients->isEmpty())
                    <div class="empty-state">
                        <h3>ไม่มีสิทธิอนุมัติที่ใกล้หมดอายุ</h3>
                        <p>ผู้ป่วยที่กำลังรับการรักษาทุกรายมีวันหมดอายุสิทธิมากกว่า 30 วัน</p>
                    </div>
                @else
                    <div class="table-wrap">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>ผู้ป่วย / ยามูลค่าสูง</th>
                                    <th>วันหมดอายุอนุมัติ</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($attentionPatients as $pt)
                                    <tr>
                                        <td>
                                            <div style="font-weight:700;">
                                                <a href="{{ route('patients.show', $pt) }}">HN {{ $pt->hn }} &middot; {{ $pt->full_name }}</a>
                                            </div>
                                            <div class="sub-text">{{ $pt->primary_drug }} &middot; {{ $pt->rights_type }}</div>
                                        </td>
                                        <td class="tabular">
                                            <div>{{ optional($pt->approval_expiry_date)->format('d/m/Y') }}</div>
                                            @if ($pt->approval_alert === 'expired')
                                                <span class="badge badge-danger">หมดอายุแล้ว</span>
                                            @else
                                                <span class="badge badge-warning">เหลือ {{ $pt->approval_days_remaining }} วัน</span>
                                            @endif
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

    <!-- Featured Downloadable Forms -->
    <div class="card">
        <div class="card-header">
            <h2 class="card-title">แบบฟอร์มขออนุมัติใช้ยารักษามะเร็งที่ใช้บ่อย (สปสช. / OCPA / จ(2))</h2>
            <div class="action-group">
                @if (auth()->user()->canManageData())
                    <a href="{{ route('forms.create') }}" class="btn btn-primary btn-sm">+ อัปโหลดแบบฟอร์ม</a>
                @endif
                <a href="{{ route('forms.index') }}" class="btn btn-secondary btn-sm">ดูเอกสารทั้งหมด</a>
            </div>
        </div>
        <div class="card-body">
            @if ($featuredForms->isEmpty())
                <div class="empty-state">
                    <h3>ยังไม่มีแบบฟอร์มสำหรับดาวน์โหลด</h3>
                    <p>เพิ่มใบขออนุมัติใช้ยา สปสช., OCPA หรือแบบฟอร์มของหน่วยเภสัชฯ</p>
                </div>
            @else
                <div class="grid-3">
                    @foreach ($featuredForms as $form)
                        <div class="form-card {{ $form->is_featured ? 'featured' : '' }}">
                            <div>
                                <div style="display:flex; align-items:center; justify-content:space-between; gap:8px; margin-bottom:8px;">
                                    <span class="badge badge-teal">{{ $form->agency }}</span>
                                    <span class="file-ext-pill ext-{{ $form->file_extension }}">{{ strtoupper($form->file_extension) }}</span>
                                </div>
                                <div style="font-weight:700; font-size:15px; line-height:1.4; margin-bottom:4px;">
                                    @if ($form->form_code)
                                        <span class="tabular" style="color:var(--primary-dark);">[{{ $form->form_code }}]</span>
                                    @endif
                                    {{ $form->title }}
                                </div>
                                <div class="sub-text">{{ $form->category }} @if($form->version) &middot; {{ $form->version }} @endif</div>
                            </div>
                            <div style="display:flex; align-items:center; justify-content:space-between; gap:8px; padding-top:10px; border-top:1px solid var(--border);">
                                <span class="sub-text tabular">{{ $form->formatted_file_size }} &middot; โหลด {{ $form->download_count }}</span>
                                <div class="action-group">
                                    @if ($form->is_pdf)
                                        <a href="#" class="btn btn-info btn-sm"
                                           data-pdf-preview="{{ route('forms.view-pdf', $form) }}"
                                           data-pdf-title="{{ $form->title }}"
                                           data-pdf-download="{{ route('forms.download', $form) }}">ดู PDF</a>
                                    @endif
                                    <a href="{{ route('forms.download', $form) }}" class="btn btn-primary btn-sm">ดาวน์โหลด</a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
@endsection
