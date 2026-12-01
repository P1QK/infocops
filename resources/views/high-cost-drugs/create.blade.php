@extends('layouts.app')

@section('title', 'เพิ่มรายการยามะเร็งมูลค่าสูง')

@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">เพิ่มรายการยารักษามะเร็งมูลค่าสูง (Non-OCPA)</h1>
            <p class="page-subtitle">กำหนดรายละเอียดยา เงื่อนไข ว.34 และข้อบ่งชี้สำหรับให้แพทย์เลือกในใบขอใช้ยา</p>
        </div>
        <div class="page-actions">
            <a href="{{ route('high-cost-drugs.index') }}" class="btn btn-secondary">กลับหน้ารายการยา</a>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('high-cost-drugs.store') }}" method="POST">
                @csrf
                @include('high-cost-drugs._form')
                <div class="action-group" style="margin-top:22px; padding-top:16px; border-top:1px solid var(--border);">
                    <button type="submit" class="btn btn-primary">บันทึกรายการยา</button>
                    <a href="{{ route('high-cost-drugs.index') }}" class="btn btn-secondary">ยกเลิก</a>
                </div>
            </form>
        </div>
    </div>
@endsection
