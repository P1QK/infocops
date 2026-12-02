@extends('layouts.app')

@section('title', 'จัดการผู้ใช้งานและสิทธิ์ระบบ')

@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">จัดการผู้ใช้งานและกำหนดสิทธิ์ (User Management)</h1>
            <p class="page-subtitle">เฉพาะ Superadmin เท่านั้นที่เข้าถึงและจัดการบัญชีผู้ใช้ในระบบได้</p>
        </div>
        <div class="page-actions">
            <a href="{{ route('users.create') }}" class="btn btn-primary">+ เพิ่มผู้ใช้งานใหม่</a>
        </div>
    </div>

    <section class="kpi-grid">
        <div class="kpi-card kpi-indigo">
            <span class="kpi-label">Superadmin / Admin</span>
            <span class="kpi-value tabular">{{ ($roleCounts[\App\Models\User::ROLE_SUPERADMIN] ?? 0) + ($roleCounts[\App\Models\User::ROLE_ADMIN] ?? 0) }}</span>
            <span class="kpi-meta">Superadmin {{ $roleCounts[\App\Models\User::ROLE_SUPERADMIN] ?? 0 }} &middot; Admin {{ $roleCounts[\App\Models\User::ROLE_ADMIN] ?? 0 }}</span>
        </div>
        <div class="kpi-card kpi-blue">
            <span class="kpi-label">Physician / Doctor</span>
            <span class="kpi-value tabular">{{ $roleCounts[\App\Models\User::ROLE_PHYSICIAN] ?? 0 }}</span>
            <span class="kpi-meta">ดูข้อมูลและขออนุมัติใช้ยาได้</span>
        </div>
        <div class="kpi-card kpi-amber">
            <span class="kpi-label">Physician / Committee</span>
            <span class="kpi-value tabular">{{ $roleCounts[\App\Models\User::ROLE_PHYSICIAN_COMMITTEE] ?? 0 }}</span>
            <span class="kpi-meta">ดูข้อมูล ขอใช้ยา และอนุมัติฝ่ายแพทย์</span>
        </div>
        <div class="kpi-card">
            <span class="kpi-label">Pharmacist / Committee &amp; Phar Assist</span>
            <span class="kpi-value tabular">{{ ($roleCounts[\App\Models\User::ROLE_PHARMACIST_COMMITTEE] ?? 0) + ($roleCounts[\App\Models\User::ROLE_PHAR_ASSIST] ?? 0) }}</span>
            <span class="kpi-meta">กรรมการเภสัชฯ {{ $roleCounts[\App\Models\User::ROLE_PHARMACIST_COMMITTEE] ?? 0 }} &middot; Phar Assist {{ $roleCounts[\App\Models\User::ROLE_PHAR_ASSIST] ?? 0 }}</span>
        </div>
    </section>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('users.index') }}" method="GET" class="filter-bar">
                <div class="filter-group" style="flex:2; min-width:220px;">
                    <label for="q">ค้นหา (ชื่อ-นามสกุล / Username / อีเมล / ตำแหน่ง)</label>
                    <input type="text" id="q" name="q" value="{{ request('q') }}" class="form-control"
                           placeholder="ค้นหาผู้ใช้งาน...">
                </div>
                <div class="filter-group">
                    <label for="role">ระดับสิทธิ์ (Role)</label>
                    <select id="role" name="role" class="form-control">
                        <option value="">ทุกบทบาท</option>
                        @foreach (\App\Models\User::ROLES as $key => $label)
                            <option value="{{ $key }}" @selected(request('role') === $key)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="filter-group" style="max-width:160px;">
                    <label for="status">สถานะบัญชี</label>
                    <select id="status" name="status" class="form-control">
                        <option value="">ทั้งหมด</option>
                        <option value="active" @selected(request('status') === 'active')>เปิดใช้งาน</option>
                        <option value="inactive" @selected(request('status') === 'inactive')>ระงับการใช้งาน</option>
                    </select>
                </div>
                <div class="action-group">
                    <button type="submit" class="btn btn-primary">กรองข้อมูล</button>
                    @if (request()->hasAny(['q', 'role', 'status']))
                        <a href="{{ route('users.index') }}" class="btn btn-secondary">ล้างค่า</a>
                    @endif
                </div>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h2 class="card-title">รายชื่อผู้ใช้งานทั้งหมด</h2>
            <span class="badge badge-teal tabular">{{ $users->total() }} บัญชี</span>
        </div>
        <div class="card-body card-body-flush">
            <div class="table-wrap">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>ชื่อ-นามสกุล / ตำแหน่ง</th>
                            <th>Username / อีเมล</th>
                            <th>ระดับสิทธิ์ (Role)</th>
                            <th style="width:120px;">สถานะ</th>
                            <th style="width:165px;">จัดการ</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($users as $u)
                            <tr>
                                <td>
                                    <div style="font-weight:700;">
                                        {{ $u->name }}
                                        @if (auth()->id() === $u->id)
                                            <span class="badge badge-success" style="margin-left:4px;">บัญชีของคุณ</span>
                                        @endif
                                    </div>
                                    <div class="sub-text">{{ $u->position ?: '-' }}</div>
                                </td>
                                <td>
                                    <div class="doc-ref tabular">{{ $u->username ?: '-' }}</div>
                                    <div class="sub-text">{{ $u->email }}</div>
                                </td>
                                <td>
                                    <span class="badge {{ $u->role_badge_class }}">{{ $u->role_label }}</span>
                                    <div class="sub-text">{{ \App\Models\User::ROLE_DESCRIPTIONS[$u->role] ?? '' }}</div>
                                </td>
                                <td>
                                    @if ($u->is_active)
                                        <span class="badge badge-success">เปิดใช้งาน</span>
                                    @else
                                        <span class="badge badge-danger">ระงับใช้งาน</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="action-group">
                                        <a href="{{ route('users.edit', $u) }}" class="btn btn-secondary btn-sm">แก้ไข</a>
                                        @if (auth()->id() !== $u->id)
                                            <form action="{{ route('users.destroy', $u) }}" method="POST"
                                                  data-confirm="ยืนยันการลบบัญชีผู้ใช้งาน '{{ $u->name }}'?">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm">ลบ</button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @include('components.pagination', ['paginator' => $users])
        </div>
    </div>
@endsection
