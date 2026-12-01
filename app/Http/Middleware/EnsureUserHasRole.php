<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserHasRole
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if (! $user) {
            return redirect()->route('login');
        }

        if (! $user->is_active) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')
                ->withErrors(['login' => 'บัญชีผู้ใช้งานนี้ถูกระงับการใช้งาน กรุณาติดต่อ Superadmin']);
        }

        if (! empty($roles) && ! $user->hasAnyRole($roles)) {
            abort(403, 'คุณไม่มีสิทธิ์ดำเนินการในส่วนนี้ตามบทบาทผู้ใช้งาน ('.$user->role_short_label.')');
        }

        return $next($request);
    }
}
