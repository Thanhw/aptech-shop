<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

class DashboardController extends Controller
{
    /**
     * Trang Tổng quan Admin.
     * Giao diện demo: dữ liệu là dữ liệu mẫu, không query DB thật.
     */
    public function index()
    {
        return view('admin.dashboard');
    }
}