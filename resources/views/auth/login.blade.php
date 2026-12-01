<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>เข้าสู่ระบบ | InfoCOPS ศูนย์ข้อมูลหน่วยเภสัชมะเร็งวิทยาคลินิก</title>
    <link rel="stylesheet" href="{{ asset('css/infocops.css') }}">
</head>
<body>
    <div class="login-shell">
        <div class="login-grid">
            <!-- Login Form Card -->
            <div class="login-card">
                <div style="display:flex; align-items:center; gap:12px; margin-bottom:20px;">
                    <div class="brand-mark" style="background:var(--primary); color:#fff; border:none;">Rx</div>
                    <div>
                        <div style="font-size:20px; font-weight:800; color:var(--text); line-height:1.2;">InfoCOPS</div>
                        <div style="font-size:13px; color:var(--text-secondary);">ศูนย์ข้อมูลข่าวสารหน่วยเภสัชมะเร็งวิทยาคลินิก</div>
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
                                ['u' => 'physician', 'label' => 'Physician', 'badge' => 'badge-info'],
                                ['u' => 'committee1', 'label' => 'กรรมการแพทย์', 'badge' => 'badge-warning'],
                                ['u' => 'committee2', 'label' => 'กรรมการเภสัช', 'badge' => 'badge-warning'],
                                ['u' => 'executive', 'label' => 'Executive', 'badge' => 'badge-danger'],
                                ['u' => 'pharmacist', 'label' => 'Pharmacist', 'badge' => 'badge-success'],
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
                                <span class="badge badge-purple">สิทธิ์สูงสุด</span>
                            </div>
                            <div style="font-size:13px; color:var(--text-secondary);">
                                จัดการบัญชีผู้ใช้งาน (User Management) และเข้าถึง/แก้ไขข้อมูลทุกโมดูลในระบบได้ทั้งหมด
                            </div>
                        </div>

                        <div class="role-item">
                            <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:4px;">
                                <strong>2. Admin</strong>
                                <span class="badge badge-teal">CRUD ข้อมูลทั้งหมด</span>
                            </div>
                            <div style="font-size:13px; color:var(--text-secondary);">
                                เพิ่ม แก้ไข ลบ เอกสารระเบียบกรมบัญชีกลาง, Profile ผู้ป่วยยามูลค่าสูง และแบบฟอร์มดาวน์โหลดได้ทั้งหมด ยกเว้นข้อมูลผู้ใช้
                            </div>
                        </div>

                        <div class="role-item">
                            <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:4px;">
                                <strong>3. Pharmacist &amp; Phar Assist</strong>
                                <span class="badge badge-info">ดู / ดาวน์โหลด / พิมพ์</span>
                            </div>
                            <div style="font-size:13px; color:var(--text-secondary);">
                                ค้นหาและเปิดดูข้อมูลทั้งหมด ดูไฟล์ PDF ออนไลน์ ดาวน์โหลดเอกสาร/แบบฟอร์ม ส่งออก CSV และพิมพ์สรุป Profile ได้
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
