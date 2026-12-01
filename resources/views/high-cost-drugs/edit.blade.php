@extends('layouts.app')

@section('title', 'แก้ไขรายการยา - ' . $drug->display_name)

@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">แก้ไขรายการยา: {{ $drug->display_name }}</h1>
            <p class="page-subtitle">รหัส {{ $drug->drug_code }}</p>
        </div>
        <div class="page-actions">
            <a href="{{ route('high-cost-drugs.index') }}" class="btn btn-secondary">กลับหน้ารายการยา</a>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('high-cost-drugs.update', $drug) }}" method="POST">
                @csrf
                @method('PUT')
                @include('high-cost-drugs._form')
                <div class="action-group" style="margin-top:22px; padding-top:16px; border-top:1px solid var(--border);">
                    <button type="submit" class="btn btn-primary">บันทึกการแก้ไข</button>
                    <a href="{{ route('high-cost-drugs.index') }}" class="btn btn-secondary">ยกเลิก</a>
                </div>
            </form>
        </div>
    </div>
@endsection
