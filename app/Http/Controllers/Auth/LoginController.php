<?php
namespace App\Http\Controllers\Auth;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class LoginController extends Controller {
    public function show(){ return view('auth.login'); }
    public function login(Request $r){
        $r->validate(['email'=>'required|email','password'=>'required']);
        $user = User::where('email',$r->email)->first();
        if(!$user || !Hash::check($r->password, $user->password)) {
            return back()->withErrors(['msg'=>'Invalid credentials']);
        }
        auth()->login($user);
        return redirect()->back();
    }
    public function logout(Request $r){
        auth()->logout();
        return redirect('/');
    }
}
