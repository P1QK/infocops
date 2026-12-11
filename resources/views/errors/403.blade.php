@extends('layouts.app')

@section('title', 'ไม่มีสิทธิ์เข้าถึงหน้านี้ (403)')

@section('content')
    <div class="card" style="max-width:640px; margin:36px auto;">
        <div class="card-body" style="text-align:center; padding:40px 28px;">
            <span class="badge badge-danger" style="font-size:13px; margin-bottom:12px;">403 Forbidden</span>
            <h1 style="margin:0 0 8px; font-size:22px;">คุณไม่มีสิทธิ์ดำเนินการในส่วนนี้</h1>
            <p style="margin:0 0 18px; color:var(--text-secondary);">
                {{ $exception->getMessage() ?: 'บทบาทผู้ใช้งานของคุณไม่ได้รับอนุญาตให้เข้าถึงหน้านี้' }}
            </p>
            @auth
                <div style="margin-bottom:20px;">
                    <span class="badge {{ auth()->user()->role_badge_class }}">
                        สิทธิ์ปัจจุบัน: {{ auth()->user()->role_label }}
                    </span>
                </div>
            @endauth
            <div class="action-group" style="justify-content:center;">
                <a href="{{ route(auth()->check() ? auth()->user()->homeRouteName() : 'login') }}" class="btn btn-primary">
                    {{ auth()->check() && ! auth()->user()->canAccessAllMenus() ? 'กลับหน้าขออนุมัติใช้ยา (DUE)' : 'กลับหน้าหลัก' }}
                </a>
                <a href="javascript:history.back()" class="btn btn-secondary">ย้อนกลับ</a>
            </div>
        </div>
    </div>
@endsection
