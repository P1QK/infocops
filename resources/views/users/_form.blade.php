@php
    $isEdit = isset($user);
@endphp

<div class="form-grid">
    <div class="form-field">
        <label class="form-label" for="name">ชื่อ-นามสกุล <span class="req">*</span></label>
        <input type="text" id="name" name="name" class="form-control" required
               value="{{ old('name', $user->name ?? '') }}" placeholder="เช่น ภญ.กนกวรรณ เภสัชมะเร็ง">
        @error('name') <span class="form-error">{{ $message }}</span> @enderror
    </div>

    <div class="form-field">
        <label class="form-label" for="position">ตำแหน่ง / หน่วยงาน</label>
        <input type="text" id="position" name="position" class="form-control"
               value="{{ old('position', $user->position ?? '') }}" placeholder="เช่น เภสัชกรชำนาญการ / อายุรแพทย์มะเร็งวิทยา">
        @error('position') <span class="form-error">{{ $message }}</span> @enderror
    </div>

    <div class="form-field">
        <label class="form-label" for="license_number">เลขที่ใบประกอบวิชาชีพ (เช่น ว. / ภ.)</label>
        <input type="text" id="license_number" name="license_number" class="form-control tabular"
               value="{{ old('license_number', $user->license_number ?? '') }}" placeholder="เช่น ว.34567 (เติมอัตโนมัติในใบขอใช้ยา)">
        @error('license_number') <span class="form-error">{{ $message }}</span> @enderror
    </div>

    <div class="form-field">
        <label class="form-label" for="specialty">สาขาความเชี่ยวชาญ (สำหรับแพทย์/กรรมการ)</label>
        <input type="text" id="specialty" name="specialty" class="form-control"
               value="{{ old('specialty', $user->specialty ?? '') }}" placeholder="เช่น อายุรแพทย์สาขา Oncology">
        @error('specialty') <span class="form-error">{{ $message }}</span> @enderror
    </div>

    <div class="form-field">
        <label class="form-label" for="username">ชื่อผู้ใช้ (Username) <span class="req">*</span></label>
        <input type="text" id="username" name="username" class="form-control tabular" required
               value="{{ old('username', $user->username ?? '') }}" placeholder="เช่น phar_oncology">
        <span class="form-hint">ภาษาอังกฤษ ตัวเลข ขีดกลาง (-) หรือขีดล่าง (_) ใช้สำหรับเข้าสู่ระบบ</span>
        @error('username') <span class="form-error">{{ $message }}</span> @enderror
    </div>

    <div class="form-field">
        <label class="form-label" for="email">อีเมล <span class="req">*</span></label>
        <input type="email" id="email" name="email" class="form-control" required
               value="{{ old('email', $user->email ?? '') }}" placeholder="name@infocops.local">
        @error('email') <span class="form-error">{{ $message }}</span> @enderror
    </div>

    <div class="form-field col-span-full">
        <label class="form-label" for="role">ระดับสิทธิ์การใช้งาน (Role) <span class="req">*</span></label>
        <select id="role" name="role" class="form-control" required>
            @foreach (\App\Models\User::ROLES as $key => $label)
                <option value="{{ $key }}" @selected(old('role', $user->role ?? \App\Models\User::ROLE_PHARMACIST) === $key)>
                    {{ $label }} — {{ \App\Models\User::ROLE_DESCRIPTIONS[$key] }}
                </option>
            @endforeach
        </select>
        @error('role') <span class="form-error">{{ $message }}</span> @enderror
    </div>

    <div class="form-field col-span-full">
        <label class="form-label" for="committee_type">ฝ่ายของคณะกรรมการ (ระบุเฉพาะเมื่อ Role เป็น Committee — กติกาอนุมัติ: แพทย์ 1 + เภสัชกร 1)</label>
        <select id="committee_type" name="committee_type" class="form-control">
            <option value="">-- ไม่ใช่คณะกรรมการ / ไม่ระบุ --</option>
            @foreach (\App\Models\User::COMMITTEE_TYPES as $ck => $cl)
                <option value="{{ $ck }}" @selected(old('committee_type', $user->committee_type ?? '') === $ck)>{{ $cl }}</option>
            @endforeach
        </select>
        @error('committee_type') <span class="form-error">{{ $message }}</span> @enderror
    </div>

    <div class="form-field">
        <label class="form-label" for="password">
            {{ $isEdit ? 'รหัสผ่านใหม่ (เว้นว่างหากไม่เปลี่ยน)' : 'รหัสผ่าน' }}
            @if (!$isEdit)<span class="req">*</span>@endif
        </label>
        <input type="password" id="password" name="password" class="form-control" {{ $isEdit ? '' : 'required' }}
               placeholder="อย่างน้อย 6 ตัวอักษร">
        @error('password') <span class="form-error">{{ $message }}</span> @enderror
    </div>

    <div class="form-field">
        <label class="form-label" for="password_confirmation">
            ยืนยันรหัสผ่าน @if (!$isEdit)<span class="req">*</span>@endif
        </label>
        <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" {{ $isEdit ? '' : 'required' }}
               placeholder="กรอกรหัสผ่านอีกครั้ง">
    </div>

    <div class="form-field col-span-full">
        <label style="display:inline-flex; align-items:center; gap:8px; cursor:pointer; font-weight:600; font-size:14px;">
            <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $user->is_active ?? true))>
            เปิดใช้งานบัญชีนี้ (หากนำออก ผู้ใช้จะไม่สามารถเข้าสู่ระบบได้)
        </label>
    </div>
</div>
