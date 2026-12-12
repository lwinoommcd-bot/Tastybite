<?php

namespace App\Http\Controllers;

use App\Models\User;
use Hash;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{

    // Login Form 
    public function showLogin()
    {
        return view('auth.login');
    }
    public function showRegister()
    {
        return view('auth.register');
    }

    // Register 
    public function register(Request $request)
    {
        //Validation 
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'phone' => 'required|string|max:20|unique:users',
            'password' => 'required|string|min:4',
            'avatar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $avatarPath = null;

        //public/uploads/avatars
        if ($request->hasFile('avatar')) {
            $file = $request->file('avatar');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/avatars'), $filename);
            $avatarPath = 'uploads/avatars/' . $filename;
        }

        //User 
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'password' => Hash::make($request->password),
            'avatar' => $avatarPath,
            'role' => 'customer',   // Default 
        ]);

        // 4. Login 
        Auth::login($user);

        return redirect()->route('login')->with('success', 'Account created successfully!');
    }


    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            $user = Auth::user();

            // Role အလိုက် နေရာခွဲ၍ ပို့ပေးခြင်း
            if ($user->role === 'admin') {
                return redirect()->intended('/admin/orders')->with('success', 'Admin Dashboard သို့ ကြိုဆိုပါတယ်!');
            } else {
                return redirect()->intended('/menu')->with('success', 'Login အောင်မြင်ပါသည်။');
            }
        }

        return back()->withErrors([
            'email' => 'ထည့်သွင်းထားသော အချက်အလက်များ မှားယွင်းနေပါသည်။',
        ])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        // 1. Auth မှ ထွက်ရန်
        Auth::logout();

        // 2. Session ကို ဖျက်ဆီးပြီး Token အသစ်လဲလှယ်ရန် (လုံခြုံရေးအတွက်)
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        // 3. Login မျက်နှာပြင်ဆီသို့ ပြန်ပို့ရန်
        return redirect('/login')->with('success', 'အောင်မြင်စွာ ထွက်ခွာလိုက်ပါပြီ။');
    }
}
