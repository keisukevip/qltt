<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserApproved
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = Auth::user();

        if ($user && $user->role === 'center' && $user->approval_status !== 'approved') {
            Auth::logout();

            return redirect()->route('login')
                ->withErrors(['email' => 'Tài khoản đang chờ duyệt. Vui lòng đợi Super Admin phê duyệt.']);
        }

        return $next($request);
    }
}
