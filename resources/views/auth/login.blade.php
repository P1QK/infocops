<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>เข้าสู่ระบบ | InfoCOPS ศูนย์ข้อมูลหน่วยเภสัชมะเร็งวิทยาคลินิก</title>
    <link rel="stylesheet" href="{{ asset('css/infocops.css') }}?v={{ filemtime(public_path('css/infocops.css')) }}">
</head>
<body>
    <div class="login-shell">
        <div class="login-grid">
            <!-- Login Form Card -->
            <div class="login-card">
                <div style="display:flex; align-items:center; gap:12px; margin-bottom:20px;">
                    <img src="{{ asset('images/hospital-logo.jpg') }}?v={{ filemtime(public_path('images/hospital-logo.jpg')) }}" alt="ตราโรงพยาบาลสวรรค์ประชารักษ์" class="brand-logo" style="width:68px; height:68px; border:1px solid var(--border);">
                    <div>
                        <div style="font-size:20px; font-weight:800; color:var(--text); line-height:1.2;">InfoCOPS</div>
                        <div style="font-size:13px; color:var(--text-secondary);">ศูนย์ข้อมูลข่าวสารหน่วยเภสัชมะเร็งวิทยาคลินิก &middot; รพ.สวรรค์ประชารักษ์</div>
                    </div>
                </div>

                <h1 style="margin:0 0 6px; font-size:20px;">เข้าสู่ระบบปฏิบัติงาน</h1>
                <p style="margin:0 0 18px; font-size:14px; color:var(--text-secondary);">
                    กรุณายืนยันตัวตนเพื่อเข้าถึงระเบียบกรมบัญชีกลาง Profile ผู้ป่วยยามูลค่าสูง และแบบฟอร์มขออนุมัติใช้ยา
                </p>

                @if (session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif

                @if ($errors->any())
                    <div class="alert alert-danger">{{ $errors->first() }}</div>
                @endif

                <form action="{{ route('login.submit') }}" method="POST" style="display:flex; flex-direction:column; gap:14px;">
                    @csrf
                    <div class="form-field">
                        <label class="form-label" for="login">ชื่อผู้ใช้ (Username) หรือ อีเมล</label>
                        <input type="text" id="login" name="login" class="form-control" required autofocus
                               value="{{ old('login') }}" placeholder="เช่น superadmin, admin, pharmacist, pharassist">
                    </div>

                    <div class="form-field">
                        <label class="form-label" for="password">รหัสผ่าน</label>
                        <input type="password" id="password" name="password" class="form-control" required
                               placeholder="กรอกรหัสผ่าน">
                    </div>

                    <label style="display:inline-flex; align-items:center; gap:8px; font-size:13.5px; color:var(--text-secondary); cursor:pointer;">
                        <input type="checkbox" name="remember" value="1" @checked(old('remember'))>
                        จดจำการเข้าสู่ระบบบนเครื่องนี้
                    </label>

                    <button type="submit" class="btn btn-primary" style="width:100%; padding:11px 16px; font-size:15px;">
                        เข้าสู่ระบบ
                    </button>
                </form>

                @if (app()->environment('local'))
                    <div style="margin-top:20px; padding-top:14px; border-top:1px solid var(--border);">
                        <div style="font-size:12.5px; font-weight:700; color:var(--text-secondary); margin-bottom:8px;">
                            บัญชีทดสอบสิทธิ์ทุกบทบาท (รหัสผ่าน: <code class="tabular">password123</code>)
                        </div>
                        <div style="display:grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap:6px;">
                            @foreach ([
                                ['u' => 'superadmin', 'label' => 'Superadmin', 'badge' => 'badge-purple'],
                                ['u' => 'admin', 'label' => 'Admin', 'badge' => 'badge-teal'],
                                ['u' => 'physician', 'label' => 'Physician / Doctor', 'badge' => 'badge-info'],
                                ['u' => 'committee1', 'label' => 'Physician / Committee', 'badge' => 'badge-warning'],
                                ['u' => 'committee2', 'label' => 'Pharmacist / Committee', 'badge' => 'badge-success'],
                                ['u' => 'pharassist', 'label' => 'Phar Assist', 'badge' => 'badge-neutral'],
                            ] as $demo)
                                <div class="demo-account-row">
                                    <div style="min-width:0;">
                                        <span class="badge {{ $demo['badge'] }}">{{ $demo['label'] }}</span>
                                        <div class="tabular" style="font-weight:700; font-size:12px; margin-top:2px;">{{ $demo['u'] }}</div>
                                    </div>
                                    <button type="button" class="btn btn-secondary btn-sm"
                                            onclick="document.getElementById('login').value='{{ $demo['u'] }}'; document.getElementById('password').value='password123';">
                                        กรอก
                                    </button>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>

            <!-- Role Permission Overview Card -->
            <div class="login-card" style="background:#fcfdfe; display:flex; flex-direction:column; justify-content:space-between;">
                <div>
                    <span class="badge badge-teal" style="margin-bottom:10px;">Role-Based Access Control</span>
                    <h2 style="margin:0 0 6px; font-size:18px;">ระดับสิทธิ์การใช้งานระบบ InfoCOPS</h2>
                    <p style="margin:0; font-size:13.5px; color:var(--text-secondary);">
                        ระบบแยกสิทธิ์การเข้าถึงข้อมูลอย่างชัดเจนเพื่อความปลอดภัยของข้อมูลผู้ป่วยและมาตรฐานงานเภสัชกรรม
                    </p>

                    <div class="role-card-list">
                        <div class="role-item">
                            <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:4px;">
                                <strong>1. Superadmin</strong>
                                <span class="badge badge-purple">สิทธิ์ทั้งหมด</span>
                            </div>
                            <div style="font-size:13px; color:var(--text-secondary);">
                                เข้าถึงและจัดการข้อมูลได้ทั้งหมด รวมถึงข้อมูลผู้ใช้งานระบบ (User Management)
                            </div>
                        </div>

                        <div class="role-item">
                            <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:4px;">
                                <strong>2. Admin</strong>
                                <span class="badge badge-teal">ทั้งหมด ยกเว้น Users</span>
                            </div>
                            <div style="font-size:13px; color:var(--text-secondary);">
                                เข้าถึงและจัดการข้อมูลระเบียบ ผู้ป่วย แบบฟอร์ม ทะเบียนยา และคำขอใช้ยาได้ทั้งหมด ยกเว้นข้อมูลผู้ใช้
                            </div>
                        </div>

                        <div class="role-item">
                            <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:4px;">
                                <strong>3. Physician / Doctor</strong>
                                <span class="badge badge-info">ดูข้อมูล + ขอใช้ยา</span>
                            </div>
                            <div style="font-size:13px; color:var(--text-secondary);">
                                เข้าดูข้อมูลทั้งหมด และยื่นคำขออนุมัติใช้ยารักษามะเร็งมูลค่าสูง (DUE) ได้
                            </div>
                        </div>

                        <div class="role-item">
                            <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:4px;">
                                <strong>4. Physician / Committee</strong>
                                <span class="badge badge-warning">ดู + ขอ + อนุมัติ (แพทย์)</span>
                            </div>
                            <div style="font-size:13px; color:var(--text-secondary);">
                                เข้าดูข้อมูลได้ ขออนุมัติใช้ยาได้ และลงมติอนุมัติการใช้ยาในฐานะกรรมการฝ่ายแพทย์ได้
                            </div>
                        </div>

                        <div class="role-item">
                            <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:4px;">
                                <strong>5. Pharmacist / Committee</strong>
                                <span class="badge badge-success">ดู + อนุมัติ (เภสัชกร)</span>
                            </div>
                            <div style="font-size:13px; color:var(--text-secondary);">
                                เข้าดูข้อมูลทั้งหมด ลงมติอนุมัติการขอใช้ยาในฐานะกรรมการฝ่ายเภสัชกร พิมพ์เอกสาร และบันทึกการส่งต่อได้
                            </div>
                        </div>

                        <div class="role-item">
                            <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:4px;">
                                <strong>6. Phar Assist</strong>
                                <span class="badge badge-neutral">ดูข้อมูลทั้งหมดเท่านั้น</span>
                            </div>
                            <div style="font-size:13px; color:var(--text-secondary);">
                                เข้าดูข้อมูล ค้นหา ดูไฟล์ PDF ดาวน์โหลดเอกสาร ส่งออก CSV และพิมพ์เอกสารได้ทั้งหมดเท่านั้น
                            </div>
                        </div>
                    </div>
                </div>

                <div class="sub-text" style="margin-top:16px; padding-top:12px; border-top:1px solid var(--border);">
                    หากลืมรหัสผ่านหรือต้องการขอเปิดบัญชีผู้ใช้งาน กรุณาติดต่อผู้ดูแลระบบสูงสุด (Superadmin) ของหน่วยเภสัชมะเร็งวิทยาคลินิก
                </div>
            </div>
        </div>
    </div>
</body>
</html>
