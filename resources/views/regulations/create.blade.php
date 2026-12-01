@extends('layouts.app')

@section('title', 'เพิ่มเอกสารระเบียบกรมบัญชีกลาง')

@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">เพิ่มเอกสารระเบียบกรมบัญชีกลาง (PDF)</h1>
            <p class="page-subtitle">บันทึกข้อมูลเลขที่หนังสือและแนบไฟล์ PDF เพื่อเปิดดูและดาวน์โหลดภายในหน่วยเภสัชฯ</p>
        </div>
        <div class="page-actions">
            <a href="{{ route('regulations.index') }}" class="btn btn-secondary">กลับหน้ารายการ</a>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('regulations.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                @include('regulations._form')
                <div class="action-group" style="margin-top:22px; padding-top:16px; border-top:1px solid var(--border);">
                    <button type="submit" class="btn btn-primary">บันทึกเอกสารระเบียบ</button>
                    <a href="{{ route('regulations.index') }}" class="btn btn-secondary">ยกเลิก</a>
                </div>
            </form>
        </div>
    </div>
@endsection
