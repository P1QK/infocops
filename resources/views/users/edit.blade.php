@extends('layouts.app')

@section('title', 'แก้ไขผู้ใช้งาน - ' . $user->name)

@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">แก้ไขข้อมูลผู้ใช้งาน: {{ $user->name }}</h1>
            <p class="page-subtitle">ปรับระดับสิทธิ์ รีเซ็ตรหัสผ่าน หรือเปิด/ระงับการใช้งาน</p>
        </div>
        <div class="page-actions">
            <a href="{{ route('users.index') }}" class="btn btn-secondary">กลับหน้ารายชื่อผู้ใช้</a>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('users.update', $user) }}" method="POST">
                @csrf
                @method('PUT')
                @include('users._form')
                <div class="action-group" style="margin-top:22px; padding-top:16px; border-top:1px solid var(--border);">
                    <button type="submit" class="btn btn-primary">บันทึกการแก้ไข</button>
                    <a href="{{ route('users.index') }}" class="btn btn-secondary">ยกเลิก</a>
                </div>
            </form>
        </div>
    </div>
@endsection
