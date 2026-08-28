<?php

namespace App\Http\Controllers;

class SellerWalletController extends Controller
{
    /**
     * Trang Ví thanh toán - Kênh người bán.
     * Giao diện demo: dữ liệu là dữ liệu mẫu, không query DB thật.
     */
    public function index()
    {
        return view('seller.wallet');
    }
}