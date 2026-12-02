<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'ศูนย์ข้อมูลข่าวสารหน่วยเภสัชมะเร็งวิทยาคลินิก') | InfoCOPS</title>
    <link rel="stylesheet" href="{{ asset('css/infocops.css') }}?v={{ filemtime(public_path('css/infocops.css')) }}">
</head>
<body>
    <header class="topbar">
        <div class="topbar-inner">
            <a href="{{ route('dashboard') }}" class="brand">
                <img src="{{ asset('images/hospital-logo.jpg') }}?v={{ filemtime(public_path('images/hospital-logo.jpg')) }}" alt="ตราโรงพยาบาลสวรรค์ประชารักษ์" class="brand-logo">
                <div>
                    <div class="brand-title">InfoCOPS</div>
                    <div class="brand-sub">ศูนย์ข้อมูลหน่วยเภสัชมะเร็งวิทยาคลินิก &middot; รพ.สวรรค์ประชารักษ์</div>
                </div>
            </a>

            <nav class="nav-links" aria-label="เมนูหลัก">
                @auth
                    <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                        หน้าหลัก
                    </a>
                    <a href="{{ route('regulations.index') }}" class="nav-link {{ request()->routeIs('regulations.*') ? 'active' : '' }}">
                        ระเบียบกรมบัญชีกลาง
                    </a>
                    <a href="{{ route('patients.index') }}" class="nav-link {{ request()->routeIs('patients.*') ? 'active' : '' }}">
                        Profile ผู้ป่วยยามูลค่าสูง
                    </a>
                    <a href="{{ route('forms.index') }}" class="nav-link {{ request()->routeIs('forms.*') ? 'active' : '' }}">
                        เอกสารดาวน์โหลด
                    </a>
                    <a href="{{ route('drug-requests.index') }}" class="nav-link {{ request()->routeIs('drug-requests.*') || request()->routeIs('high-cost-drugs.*') ? 'active' : '' }}">
                        ขออนุมัติใช้ยา (DUE)
                    </a>
                    @if (auth()->user()->canManageUsers())
                        <a href="{{ route('users.index') }}" class="nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}">
                            จัดการผู้ใช้งาน
                        </a>
                    @endif

                    <div class="user-menu">
                        <div class="user-chip">
                            <span class="user-chip-name">{{ auth()->user()->name }}</span>
                            <span class="user-chip-role">{{ auth()->user()->role_short_label }}</span>
                        </div>
                        <form action="{{ route('logout') }}" method="POST" style="margin:0;">
                            @csrf
                            <button type="submit" class="btn btn-logout">ออกจากระบบ</button>
                        </form>
                    </div>
                @endauth
            </nav>
        </div>
    </header>

    <main class="container">
        @if (session('success'))
            <div class="alert alert-success" role="status">
                <strong>สำเร็จ:</strong>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger" role="alert">
                <strong>ข้อผิดพลาด:</strong>
                <span>{{ session('error') }}</span>
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger" role="alert">
                <div>
                    <strong>กรุณาตรวจสอบข้อมูลที่กรอก:</strong>
                    <ul style="margin: 6px 0 0 18px; padding: 0;">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="footer">
        InfoCOPS — ศูนย์ข้อมูลข่าวสารหน่วยเภสัชมะเร็งวิทยาคลินิก (Clinical Oncology Pharmacy Information Center) <br>
        Copyright &copy;<?php echo(Date("Y")); ?> Steriled Products Pharmacy Service,SPR Hospital.All right reserved. 
    </footer>

    <!-- Inline PDF Preview Modal -->
    <div id="pdfPreviewModal" class="modal-backdrop" role="dialog" aria-modal="true" aria-labelledby="pdfModalTitle">
        <div class="modal-dialog">
            <div class="modal-header">
                <h3 id="pdfModalTitle" class="modal-title">ดูเอกสาร PDF</h3>
                <div class="action-group">
                    <a id="pdfModalOpenTab" href="#" target="_blank" rel="noopener" class="btn btn-secondary btn-sm">เปิดแท็บใหม่</a>
                    <a id="pdfModalDownload" href="#" class="btn btn-primary btn-sm">ดาวน์โหลด PDF</a>
                    <button id="pdfModalClose" type="button" class="btn btn-danger btn-sm">ปิด</button>
                </div>
            </div>
            <div class="modal-body">
                <iframe id="pdfModalFrame" title="PDF Preview" src="about:blank"></iframe>
            </div>
        </div>
    </div>

    <script src="{{ asset('js/infocops.js') }}"></script>
</body>
</html>
