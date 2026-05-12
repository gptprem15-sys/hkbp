<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class AnalyticsController extends Controller
{
    public function index()
    {
        $trafficData = [
            'labels' => ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'],
            'visitors' => [1200, 1900, 1600, 2100, 1800, 2400, 2200],
            'pageViews' => [3200, 4800, 4100, 5200, 4600, 6100, 5800],
        ];

        $deviceData = [
            'labels' => ['Desktop', 'Mobile', 'Tablet'],
            'values' => [58, 35, 7],
        ];

        $topPages = [
            ['page' => '/dashboard', 'views' => 12450, 'bounce' => '32%', 'duration' => '4m 12s'],
            ['page' => '/products', 'views' => 8920, 'bounce' => '41%', 'duration' => '3m 45s'],
            ['page' => '/pricing', 'views' => 6780, 'bounce' => '28%', 'duration' => '5m 20s'],
            ['page' => '/about', 'views' => 4560, 'bounce' => '52%', 'duration' => '2m 30s'],
            ['page' => '/contact', 'views' => 3210, 'bounce' => '38%', 'duration' => '3m 10s'],
        ];

        return view('dashboard.analytics', compact('trafficData', 'deviceData', 'topPages'));
    }
}
