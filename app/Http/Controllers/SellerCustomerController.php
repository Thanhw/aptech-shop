<?php

namespace App\Http\Controllers;

class SellerCustomerController extends Controller
{
    /**
     * Trang Chăm sóc khách hàng - Kênh người bán.
     * Giao diện demo: dữ liệu là dữ liệu mẫu, không query DB thật.
     */
    public function index()
    {
        return view('seller.customers');
    }
}