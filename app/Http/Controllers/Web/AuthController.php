<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\divisi;
use App\Models\jabatan;
use App\Models\User;

use Hash;
use Validator;
use Auth;

class AuthController extends Controller
{
    public function register() 
    {
        $divisions = divisi::all(['id', 'nama']);
        $positions = jabatan::all(['id', 'nama']);

        return view('front.register', compact('divisions', 'positions'));
    }

    public function submitRegister(Request $request)
    {
        $validator = Validator::make($request->all(),[
            'name' => 'required|max:255',
            'divisi' => 'required',
            'jabatan' => 'required',
            'email' => 'required|email|unique:tb_user',
            'password' => 'required|confirmed',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        User::create([
            'nama' => htmlspecialchars(trim($request->name)),
            'id_divisi' => htmlspecialchars(trim($request->divisi)),
            'id_jabatan' => htmlspecialchars(trim($request->jabatan)),
            'email' => htmlspecialchars(trim($request->email)),
            'password' => Hash::make(htmlspecialchars(trim($request->password))),
            'status_persetujuan' => 0,
        ]);

        $request->session()->flash('success-register', 'Registrasi Berhasil! Mohon menunggu Pihak Admin untuk Login');

        return redirect('/');
    }

    public function submitLogin(Request $request)
    {
        $validator = Validator::make($request->all(),[
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $userNew = User::where('email', $request->email)->where('status_persetujuan', 0)->first();
        if ($userNew) {
            $request->session()->flash('success-register', 'Mohon Maaf, Anda belum mendapatkan Akses Login, Silahkan Hubungi Pihak Admin');

            return redirect('/');
        }

        if (Auth::attempt($request->only(['email', 'password']))) {
            Auth::logoutOtherDevices($request->password);

            $request->session()->regenerate();

            if (Auth::user()->role_web == 1 || Auth::user()->role_web == 4) {
                return redirect()->intended('/dashboard-admin');
            }
            
            return redirect()->intended('/dashboard');
        }

        return redirect()->back()->withErrors(['email' => 'The provided credentials do not match our records.']);
    }

    public function logout(Request $request)
    {
        Auth::logout();
    
        $request->session()->invalidate();
    
        $request->session()->regenerateToken();
    
        return redirect('/');
    }
}
