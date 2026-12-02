<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
class AuthController extends Controller {
 public function show(){return view('auth.login');}
 public function login(Request $r){$data=$r->validate(['username'=>'required','password'=>'required']); if(Auth::attempt($data,$r->boolean('remember'))){$r->session()->regenerate(); return redirect()->intended(route('dashboard'));} return back()->withErrors(['username'=>'Username atau password tidak sesuai.'])->onlyInput('username');}
 public function logout(Request $r){Auth::logout();$r->session()->invalidate();$r->session()->regenerateToken();return redirect()->route('login');}
}
