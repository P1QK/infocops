<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        $query = User::query();

        if ($search = trim((string) $request->input('q', ''))) {
            $like = '%'.$search.'%';
            $query->where(function ($q) use ($like) {
                $q->where('name', 'like', $like)
                    ->orWhere('username', 'like', $like)
                    ->orWhere('email', 'like', $like)
                    ->orWhere('position', 'like', $like);
            });
        }

        if ($role = $request->input('role')) {
            $query->where('role', $role);
        }

        if ($request->filled('status')) {
            $query->where('is_active', $request->input('status') === 'active');
        }

        $users = $query
            ->orderByRaw("CASE role WHEN 'superadmin' THEN 1 WHEN 'admin' THEN 2 WHEN 'physician_committee' THEN 3 WHEN 'pharmacist_committee' THEN 4 WHEN 'physician' THEN 5 WHEN 'phar_assist' THEN 6 ELSE 7 END")
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        $roleCounts = User::selectRaw('role, count(*) as total')
            ->groupBy('role')
            ->pluck('total', 'role');

        return view('users.index', compact('users', 'roleCounts'));
    }

    public function create(): View
    {
        return view('users.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'username' => ['required', 'string', 'max:60', 'alpha_dash', 'unique:users,username'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email'],
            'role' => ['required', Rule::in(array_keys(User::ROLES))],
            'position' => ['nullable', 'string', 'max:120'],
            'license_number' => ['nullable', 'string', 'max:50'],
            'specialty' => ['nullable', 'string', 'max:120'],
            'committee_type' => ['nullable', Rule::in(array_keys(User::COMMITTEE_TYPES))],
            'is_active' => ['nullable', 'boolean'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ], [
            'name.required' => 'กรุณาระบุชื่อ-นามสกุลผู้ใช้งาน',
            'username.required' => 'กรุณาระบุชื่อผู้ใช้ (Username)',
            'username.alpha_dash' => 'ชื่อผู้ใช้ต้องเป็นตัวอักษรภาษาอังกฤษ ตัวเลข ขีดกลาง หรือขีดล่างเท่านั้น',
            'username.unique' => 'ชื่อผู้ใช้นี้มีอยู่ในระบบแล้ว',
            'email.required' => 'กรุณาระบุอีเมล',
            'email.unique' => 'อีเมลนี้มีอยู่ในระบบแล้ว',
            'password.required' => 'กรุณากำหนดรหัสผ่าน',
            'password.min' => 'รหัสผ่านต้องมีความยาวอย่างน้อย 6 ตัวอักษร',
            'password.confirmed' => 'ยืนยันรหัสผ่านไม่ตรงกัน',
        ]);

        $committeeType = match ($validated['role']) {
            User::ROLE_PHYSICIAN_COMMITTEE => User::COMMITTEE_PHYSICIAN,
            User::ROLE_PHARMACIST_COMMITTEE => User::COMMITTEE_PHARMACIST,
            default => null,
        };

        User::create([
            'name' => $validated['name'],
            'username' => $validated['username'],
            'email' => $validated['email'],
            'role' => $validated['role'],
            'position' => $validated['position'] ?? null,
            'license_number' => $validated['license_number'] ?? null,
            'specialty' => $validated['specialty'] ?? null,
            'committee_type' => $committeeType,
            'is_active' => $request->boolean('is_active', true),
            'password' => $validated['password'],
        ]);

        return redirect()
            ->route('users.index')
            ->with('success', 'สร้างบัญชีผู้ใช้งาน "'.$validated['name'].'" เรียบร้อยแล้ว');
    }

    public function edit(User $user): View
    {
        return view('users.edit', compact('user'));
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'username' => ['required', 'string', 'max:60', 'alpha_dash', Rule::unique('users', 'username')->ignore($user->id)],
            'email' => ['required', 'email', 'max:150', Rule::unique('users', 'email')->ignore($user->id)],
            'role' => ['required', Rule::in(array_keys(User::ROLES))],
            'position' => ['nullable', 'string', 'max:120'],
            'license_number' => ['nullable', 'string', 'max:50'],
            'specialty' => ['nullable', 'string', 'max:120'],
            'committee_type' => ['nullable', Rule::in(array_keys(User::COMMITTEE_TYPES))],
            'is_active' => ['nullable', 'boolean'],
            'password' => ['nullable', 'string', 'min:6', 'confirmed'],
        ], [
            'name.required' => 'กรุณาระบุชื่อ-นามสกุลผู้ใช้งาน',
            'username.unique' => 'ชื่อผู้ใช้นี้ซ้ำกับผู้ใช้อื่น',
            'email.unique' => 'อีเมลนี้ซ้ำกับผู้ใช้อื่น',
            'password.min' => 'รหัสผ่านใหม่ต้องมีความยาวอย่างน้อย 6 ตัวอักษร',
            'password.confirmed' => 'ยืนยันรหัสผ่านไม่ตรงกัน',
        ]);

        $isActive = $request->boolean('is_active');
        $isSelf = $request->user()->id === $user->id;

        if ($isSelf && ($validated['role'] !== User::ROLE_SUPERADMIN || ! $isActive)) {
            return back()
                ->withInput()
                ->with('error', 'ไม่สามารถลดสิทธิ์หรือปิดการใช้งานบัญชี Superadmin ที่กำลังใช้งานอยู่ได้');
        }

        if ($user->isSuperadmin() && ($validated['role'] !== User::ROLE_SUPERADMIN || ! $isActive)) {
            $otherActiveSuperadmins = User::where('role', User::ROLE_SUPERADMIN)
                ->where('is_active', true)
                ->where('id', '!=', $user->id)
                ->count();

            if ($otherActiveSuperadmins === 0) {
                return back()
                    ->withInput()
                    ->with('error', 'ต้องมีบัญชี Superadmin ที่ใช้งานได้อย่างน้อย 1 บัญชีในระบบ');
            }
        }

        $committeeType = match ($validated['role']) {
            User::ROLE_PHYSICIAN_COMMITTEE => User::COMMITTEE_PHYSICIAN,
            User::ROLE_PHARMACIST_COMMITTEE => User::COMMITTEE_PHARMACIST,
            default => null,
        };

        $data = [
            'name' => $validated['name'],
            'username' => $validated['username'],
            'email' => $validated['email'],
            'role' => $validated['role'],
            'position' => $validated['position'] ?? null,
            'license_number' => $validated['license_number'] ?? null,
            'specialty' => $validated['specialty'] ?? null,
            'committee_type' => $committeeType,
            'is_active' => $isActive,
        ];

        if (! empty($validated['password'])) {
            $data['password'] = $validated['password'];
        }

        $user->update($data);

        return redirect()
            ->route('users.index')
            ->with('success', 'อัปเดตข้อมูลผู้ใช้งาน "'.$user->name.'" เรียบร้อยแล้ว');
    }

    public function destroy(Request $request, User $user): RedirectResponse
    {
        if ($request->user()->id === $user->id) {
            return redirect()
                ->route('users.index')
                ->with('error', 'ไม่สามารถลบบัญชีที่กำลังเข้าสู่ระบบอยู่ได้');
        }

        if ($user->isSuperadmin()) {
            $otherSuperadmins = User::where('role', User::ROLE_SUPERADMIN)
                ->where('id', '!=', $user->id)
                ->count();

            if ($otherSuperadmins === 0) {
                return redirect()
                    ->route('users.index')
                    ->with('error', 'ไม่สามารถลบ Superadmin บัญชีสุดท้ายออกจากระบบได้');
            }
        }

        $name = $user->name;
        $user->delete();

        return redirect()
            ->route('users.index')
            ->with('success', 'ลบผู้ใช้งาน "'.$name.'" เรียบร้อยแล้ว');
    }
}
