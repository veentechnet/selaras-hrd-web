<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminDireksi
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
        if (Auth::user()->role_web == 1 || Auth::user()->role_web ==4) {
            return $next($request);
        }
        $request->session()->flash('failure-submit', 'Anda tidak mendapatkan Hak Akses untuk Halaman yang Dituju!');
        return redirect('/dashboard');
    }
}
