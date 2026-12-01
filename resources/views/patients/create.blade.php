@extends('layouts.app')

@section('title', 'ลงทะเบียน Profile ผู้ป่วยยามะเร็งมูลค่าสูง')

@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">ลงทะเบียน Profile ผู้ป่วยยารักษามะเร็งมูลค่าสูง</h1>
            <p class="page-subtitle">กรอกข้อมูลผู้ป่วยและแผนการใช้ยามูลค่าสูงด้วยตนเอง เพื่อติดตามการรักษาและสิทธิอนุมัติ</p>
        </div>
        <div class="page-actions">
            <a href="{{ route('patients.index') }}" class="btn btn-secondary">กลับหน้าทะเบียนผู้ป่วย</a>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('patients.store') }}" method="POST">
                @csrf
                @include('patients._form')
                <div class="action-group" style="margin-top:22px; padding-top:16px; border-top:1px solid var(--border);">
                    <button type="submit" class="btn btn-primary">บันทึก Profile ผู้ป่วย</button>
                    <a href="{{ route('patients.index') }}" class="btn btn-secondary">ยกเลิก</a>
                </div>
            </form>
        </div>
    </div>
@endsection
