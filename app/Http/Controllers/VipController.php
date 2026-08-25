<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;

class VipController extends Controller
{
    public function index()
    {
        $user = Auth::guard('api')->user();
        return view('vip.index', compact('user'));
    }
}