@extends('layouts.app')

@section('title', 'ยื่นคำขออนุมัติใช้ยารักษามะเร็งมูลค่าสูง (Non-OCPA & DUE)')

@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">แบบฟอร์มขออนุมัติใช้ยารักษามะเร็งมูลค่าสูง (Non-OCPA) &amp; DUE</h1>
            <p class="page-subtitle">กรอกข้อมูลผู้ป่วย เลือกยา ระบุประวัติการใช้ยาที่ผ่านมาเพื่อทำ DUE และส่งให้คณะกรรมการตรวจสอบออนไลน์</p>
        </div>
        <div class="page-actions">
            <a href="{{ route('drug-requests.index') }}" class="btn btn-secondary">กลับหน้ารายการคำขอ</a>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('drug-requests.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                @include('drug-requests._form')
                <div class="action-group" style="margin-top:22px; padding-top:16px; border-top:1px solid var(--border);">
                    <button type="submit" class="btn btn-primary">ส่งคำขออนุมัติใช้ยาให้คณะกรรมการตรวจสอบ</button>
                    <a href="{{ route('drug-requests.index') }}" class="btn btn-secondary">ยกเลิก</a>
                </div>
            </form>
        </div>
    </div>
@endsection
