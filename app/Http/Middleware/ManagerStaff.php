<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ManagerStaff
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next)
    {
        if (Auth::user()->role_web == 2 || Auth::user()->role_web ==3) {
            return $next($request);
        }
        $request->session()->flash('failure-submit', 'Anda tidak mendapatkan Hak Akses untuk Halaman yang Dituju!');
        return redirect('/dashboard-admin');
    }
}
