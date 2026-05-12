<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalUsers = User::count();
        $newUsersThisMonth = User::whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->count();

        $stats = [
            [
                'title' => 'Total Users',
                'value' => number_format($totalUsers),
                'change' => '+12%',
                'trend' => 'up',
                'icon' => 'users',
            ],
            [
                'title' => 'Revenue',
                'value' => '$48,250',
                'change' => '+8.2%',
                'trend' => 'up',
                'icon' => 'dollar',
            ],
            [
                'title' => 'Orders',
                'value' => '1,245',
                'change' => '+3.1%',
                'trend' => 'up',
                'icon' => 'cart',
            ],
            [
                'title' => 'Conversion',
                'value' => '3.24%',
                'change' => '-0.4%',
                'trend' => 'down',
                'icon' => 'chart',
            ],
        ];

        $recentActivities = [
            ['user' => 'John Doe', 'action' => 'Created new order #1234', 'time' => '2 min ago', 'avatar' => 'JD'],
            ['user' => 'Jane Smith', 'action' => 'Updated profile settings', 'time' => '15 min ago', 'avatar' => 'JS'],
            ['user' => 'Mike Johnson', 'action' => 'Submitted payment', 'time' => '1 hour ago', 'avatar' => 'MJ'],
            ['user' => 'Sarah Wilson', 'action' => 'Registered new account', 'time' => '2 hours ago', 'avatar' => 'SW'],
            ['user' => 'Tom Brown', 'action' => 'Deleted order #1189', 'time' => '3 hours ago', 'avatar' => 'TB'],
        ];

        // Monthly revenue data for Chart.js
        $revenueData = [
            'labels' => ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
            'revenue' => [12500, 19200, 15800, 24100, 22300, 28900, 31200, 27800, 35400, 32100, 38700, 48250],
            'orders' => [320, 480, 410, 590, 550, 720, 780, 690, 880, 810, 960, 1245],
        ];

        return view('dashboard.index', compact('stats', 'recentActivities', 'revenueData'));
    }
}
