@extends('layouts.app')

@section('title', 'แก้ไขเอกสาร ' . $regulation->document_number)

@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">แก้ไขเอกสารระเบียบ: {{ $regulation->document_number }}</h1>
            <p class="page-subtitle">ปรับปรุงข้อมูลอ้างอิงหรืออัปโหลดไฟล์ PDF ฉบับปรับปรุง</p>
        </div>
        <div class="page-actions">
            <a href="{{ route('regulations.show', $regulation) }}" class="btn btn-secondary">กลับหน้ารายละเอียด</a>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('regulations.update', $regulation) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                @include('regulations._form')
                <div class="action-group" style="margin-top:22px; padding-top:16px; border-top:1px solid var(--border);">
                    <button type="submit" class="btn btn-primary">บันทึกการแก้ไข</button>
                    <a href="{{ route('regulations.show', $regulation) }}" class="btn btn-secondary">ยกเลิก</a>
                </div>
            </form>
        </div>
    </div>
@endsection
