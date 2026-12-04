<?php
namespace App\Http\Controllers;
use App\Models\User;
use App\Http\Requests\RegisterRequest;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
class RegisteredUserController extends Controller {
 public function create(){return view('auth.register');}
 public function store(RegisterRequest $request){$data=$request->validated();$user=User::create(['name'=>$data['name'],'email'=>$data['email'],'password'=>Hash::make($data['password'])]);event(new Registered($user));Auth::login($user);$request->session()->regenerate();return redirect()->route('home');}
}
