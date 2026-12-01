@extends('layouts.app')

@section('title', 'แก้ไข Profile HN ' . $patient->hn)

@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">แก้ไข Profile ผู้ป่วย: HN {{ $patient->hn }} ({{ $patient->full_name }})</h1>
            <p class="page-subtitle">ปรับปรุงข้อมูลการรักษา สิทธิ OCPA/PA น้ำหนัก/ส่วนสูง หรือบันทึกทางคลินิก</p>
        </div>
        <div class="page-actions">
            <a href="{{ route('patients.show', $patient) }}" class="btn btn-secondary">กลับหน้า Profile</a>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('patients.update', $patient) }}" method="POST">
                @csrf
                @method('PUT')
                @include('patients._form')
                <div class="action-group" style="margin-top:22px; padding-top:16px; border-top:1px solid var(--border);">
                    <button type="submit" class="btn btn-primary">บันทึกการแก้ไข</button>
                    <a href="{{ route('patients.show', $patient) }}" class="btn btn-secondary">ยกเลิก</a>
                </div>
            </form>
        </div>
    </div>
@endsection
