<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\User;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    // Dashboard 
    public function dashboard()
    {
       // 1. Total Users 
    $totalUsers = User::count();

    // 2. Orders 
    $totalOrders = Order::count();

    // 3. Revenue 
    $totalRevenue = Order::sum('total_amount'); 

    // 4. Pending Orders 
    $pendingOrders = Order::where('status', 'pending')->count();

    // 5. Recent Records 
    $recentOrders = Order::with('user')->latest()->take(5)->get();

    return view('admin.dashboard', compact(
        'totalUsers', 
        'totalOrders', 
        'totalRevenue', 
        'pendingOrders', 
        'recentOrders'
    ));
    }
}
