<?php
namespace App\Http\Controllers;
use App\Http\Requests\LoginRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
class AuthenticatedSessionController extends Controller {
 public function store(LoginRequest $request){if(Auth::attempt($request->validated())){$request->session()->regenerate();return redirect()->intended(route('home'));}return back()->withErrors(['email'=>'The provided credentials do not match our records.'])->onlyInput('email');}
 public function destroy(Request $request){Auth::guard('web')->logout();$request->session()->invalidate();$request->session()->regenerateToken();return redirect()->route('home');}
}
