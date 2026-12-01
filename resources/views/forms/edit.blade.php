@extends('layouts.app')

@section('title', 'แก้ไขแบบฟอร์ม - ' . $form->title)

@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">แก้ไขแบบฟอร์มดาวน์โหลด</h1>
            <p class="page-subtitle">{{ $form->title }}</p>
        </div>
        <div class="page-actions">
            <a href="{{ route('forms.index') }}" class="btn btn-secondary">กลับหน้ารายการ</a>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('forms.update', $form) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                @include('forms._form')
                <div class="action-group" style="margin-top:22px; padding-top:16px; border-top:1px solid var(--border);">
                    <button type="submit" class="btn btn-primary">บันทึกการแก้ไข</button>
                    <a href="{{ route('forms.index') }}" class="btn btn-secondary">ยกเลิก</a>
                </div>
            </form>
        </div>
    </div>
@endsection
