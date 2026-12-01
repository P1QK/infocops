@extends('layouts.app')

@section('title', 'อัปโหลดแบบฟอร์มดาวน์โหลดใหม่')

@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">อัปโหลดแบบฟอร์ม / เอกสารสำหรับดาวน์โหลด</h1>
            <p class="page-subtitle">รองรับใบขออนุมัติใช้ยา สปสช., แบบฟอร์ม OCPA, ยาบัญชี จ(2) และเอกสารปฏิบัติงานหน่วยเภสัชฯ</p>
        </div>
        <div class="page-actions">
            <a href="{{ route('forms.index') }}" class="btn btn-secondary">กลับหน้ารายการ</a>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('forms.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                @include('forms._form')
                <div class="action-group" style="margin-top:22px; padding-top:16px; border-top:1px solid var(--border);">
                    <button type="submit" class="btn btn-primary">บันทึกแบบฟอร์ม</button>
                    <a href="{{ route('forms.index') }}" class="btn btn-secondary">ยกเลิก</a>
                </div>
            </form>
        </div>
    </div>
@endsection
