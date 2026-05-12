<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index()
    {
        // Dummy order data
        $orders = collect([
            ['id' => '#ORD-7291', 'customer' => 'John Doe', 'product' => 'Premium Plan', 'amount' => '$299.00', 'status' => 'completed', 'date' => '2026-05-12'],
            ['id' => '#ORD-7290', 'customer' => 'Jane Smith', 'product' => 'Business Plan', 'amount' => '$199.00', 'status' => 'processing', 'date' => '2026-05-11'],
            ['id' => '#ORD-7289', 'customer' => 'Mike Johnson', 'product' => 'Starter Plan', 'amount' => '$49.00', 'status' => 'completed', 'date' => '2026-05-11'],
            ['id' => '#ORD-7288', 'customer' => 'Sarah Wilson', 'product' => 'Premium Plan', 'amount' => '$299.00', 'status' => 'pending', 'date' => '2026-05-10'],
            ['id' => '#ORD-7287', 'customer' => 'Tom Brown', 'product' => 'Business Plan', 'amount' => '$199.00', 'status' => 'cancelled', 'date' => '2026-05-10'],
            ['id' => '#ORD-7286', 'customer' => 'Emily Davis', 'product' => 'Premium Plan', 'amount' => '$299.00', 'status' => 'completed', 'date' => '2026-05-09'],
            ['id' => '#ORD-7285', 'customer' => 'Chris Lee', 'product' => 'Starter Plan', 'amount' => '$49.00', 'status' => 'processing', 'date' => '2026-05-09'],
            ['id' => '#ORD-7284', 'customer' => 'Anna Martinez', 'product' => 'Business Plan', 'amount' => '$199.00', 'status' => 'completed', 'date' => '2026-05-08'],
        ]);

        return view('dashboard.orders', compact('orders'));
    }
}
