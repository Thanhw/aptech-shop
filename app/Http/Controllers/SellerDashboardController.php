<?php

namespace App\Http\Controllers;

class SellerDashboardController extends Controller
{
    /**
     * Trang Tổng quan - Kênh người bán.
     * LƯU Ý: đây là giao diện demo, dữ liệu hiển thị là dữ liệu mẫu (không query DB thật).
     */
    public function index()
    {
        return view('seller.dashboard');
    }
}