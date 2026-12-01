@extends('layouts.app')

@section('title', 'ศูนย์เอกสารและแบบฟอร์มสำหรับดาวน์โหลด')

@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">ศูนย์เอกสารและแบบฟอร์มสำหรับดาวน์โหลด</h1>
            <p class="page-subtitle">รวมใบขออนุมัติใช้ยารักษามะเร็ง สปสช., แบบฟอร์มระบบ OCPA กรมบัญชีกลาง, บัญชี จ(2) และเอกสารหน่วยเภสัชฯ</p>
        </div>
        <div class="page-actions">
            @if (auth()->user()->canManageData())
                <a href="{{ route('forms.create') }}" class="btn btn-primary">+ อัปโหลดแบบฟอร์มใหม่</a>
            @endif
        </div>
    </div>

    <!-- Quick Agency Filter Pills -->
    <div class="pill-bar">
        <a href="{{ route('forms.index', request()->except(['agency', 'page'])) }}"
           class="pill {{ !request('agency') ? 'active' : '' }}">
            ทุกหน่วยงาน ({{ $agencyCounts->sum() }})
        </a>
        @foreach (\App\Models\DownloadableForm::AGENCIES as $ag)
            <a href="{{ route('forms.index', array_merge(request()->except('page'), ['agency' => $ag])) }}"
               class="pill {{ request('agency') === $ag ? 'active' : '' }}">
                {{ $ag }} ({{ $agencyCounts[$ag] ?? 0 }})
            </a>
        @endforeach
    </div>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('forms.index') }}" method="GET" class="filter-bar">
                @if (request('agency'))
                    <input type="hidden" name="agency" value="{{ request('agency') }}">
                @endif
                <div class="filter-group" style="flex:2; min-width:240px;">
                    <label for="q">ค้นหาแบบฟอร์ม (ชื่อเอกสาร / รหัสแบบฟอร์ม / กลุ่มยา)</label>
                    <input type="text" id="q" name="q" value="{{ request('q') }}" class="form-control"
                           placeholder="เช่น ใบขออนุมัติ สปสช., OCPA, Trastuzumab, PA, จ(2)">
                </div>
                <div class="filter-group">
                    <label for="category">ประเภทเอกสาร</label>
                    <select id="category" name="category" class="form-control">
                        <option value="">ทุกประเภทเอกสาร</option>
                        @foreach (\App\Models\DownloadableForm::CATEGORIES as $cat)
                            <option value="{{ $cat }}" @selected(request('category') === $cat)>{{ $cat }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="action-group">
                    <button type="submit" class="btn btn-primary">ค้นหา</button>
                    @if (request()->hasAny(['q', 'agency', 'category']))
                        <a href="{{ route('forms.index') }}" class="btn btn-secondary">ล้างค่า</a>
                    @endif
                </div>
            </form>
        </div>
    </div>

    @if ($forms->isEmpty())
        <div class="card">
            <div class="empty-state">
                <h3>ไม่พบเอกสารหรือแบบฟอร์มที่ค้นหา</h3>
                <p>ลองเลือกหน่วยงานอื่นหรือตรวจสอบคำค้นหาอีกครั้ง</p>
                @if (auth()->user()->canManageData())
                    <a href="{{ route('forms.create') }}" class="btn btn-primary" style="margin-top:10px;">+ อัปโหลดแบบฟอร์ม</a>
                @endif
            </div>
        </div>
    @else
        <div class="grid-3" style="margin-bottom:20px;">
            @foreach ($forms as $form)
                <div class="form-card {{ $form->is_featured ? 'featured' : '' }}">
                    <div>
                        <div style="display:flex; align-items:center; justify-content:space-between; gap:8px; margin-bottom:10px;">
                            <div style="display:flex; align-items:center; gap:6px; flex-wrap:wrap;">
                                <span class="badge badge-teal">{{ $form->agency }}</span>
                                @if ($form->is_featured)
                                    <span class="badge badge-warning">ใช้บ่อย</span>
                                @endif
                            </div>
                            <span class="file-ext-pill ext-{{ $form->file_extension }}">{{ strtoupper($form->file_extension) }}</span>
                        </div>

                        <h3 style="margin:0 0 6px; font-size:15.5px; line-height:1.4;">
                            @if ($form->form_code)
                                <span class="tabular" style="color:var(--primary-dark);">[{{ $form->form_code }}]</span>
                            @endif
                            {{ $form->title }}
                        </h3>

                        <div class="sub-text" style="margin-bottom:6px;">
                            <strong>ประเภท:</strong> {{ $form->category }}
                            @if ($form->version)
                                &middot; <strong>เวอร์ชัน:</strong> {{ $form->version }}
                            @endif
                        </div>

                        @if ($form->drug_group)
                            <div class="sub-text" style="margin-bottom:6px;"><strong>กลุ่มยา/โรค:</strong> {{ $form->drug_group }}</div>
                        @endif

                        @if ($form->description)
                            <p style="margin:6px 0 0; font-size:13.5px; color:var(--text-secondary);">
                                {{ \Illuminate\Support\Str::limit($form->description, 140) }}
                            </p>
                        @endif
                    </div>

                    <div style="padding-top:12px; border-top:1px solid var(--border); display:flex; flex-direction:column; gap:10px;">
                        <div class="sub-text tabular" style="display:flex; justify-content:space-between;">
                            <span>ขนาด {{ $form->formatted_file_size }}</span>
                            <span>ดาวน์โหลดแล้ว {{ number_format($form->download_count) }} ครั้ง</span>
                        </div>

                        <div class="action-group" style="justify-content:space-between;">
                            <div class="action-group">
                                @if ($form->is_pdf)
                                    <a href="#" class="btn btn-info btn-sm"
                                       data-pdf-preview="{{ route('forms.view-pdf', $form) }}"
                                       data-pdf-title="{{ $form->title }}"
                                       data-pdf-download="{{ route('forms.download', $form) }}">ดูตัวอย่าง</a>
                                @endif
                                <a href="{{ route('forms.download', $form) }}" class="btn btn-primary btn-sm">ดาวน์โหลด</a>
                            </div>
                            @if (auth()->user()->canManageData())
                                <div class="action-group">
                                    <a href="{{ route('forms.edit', $form) }}" class="btn btn-secondary btn-sm">แก้ไข</a>
                                    <form action="{{ route('forms.destroy', $form) }}" method="POST"
                                          data-confirm="ยืนยันการลบแบบฟอร์ม '{{ $form->title }}'?">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">ลบ</button>
                                    </form>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        @if ($forms->hasPages())
            <div class="card">
                @include('components.pagination', ['paginator' => $forms])
            </div>
        @endif
    @endif
@endsection
