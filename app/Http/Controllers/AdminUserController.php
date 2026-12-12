<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class AdminUserController extends Controller
{
    public function index()
    {
        // User စာရင်းအားလုံးကို Database မှ ဆွဲထုတ်မည် (Pagination ထည့်လို့ရပါတယ်)
        $users = User::latest()->paginate(10);
        return view('admin.users.index', compact('users'));
    }
    public function updateRole(Request $request, User $user)
    {
        $user->update([
            'role' => $request->role
        ]);

        return redirect()->back()->with('success', 'User role updated successfully!');
    }
}
