<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Report;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReportController extends Controller
{
    public function create(Request $request)
    {
        $type = $request->type;
        $id = $request->id;

        return view('reports.create', compact('type', 'id'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'reason' => 'required|in:fraud,spam,inappropriate,counterfeit,other',
            'description' => 'nullable|string',
            'reported_user_id' => 'nullable|exists:users,id',
            'product_id' => 'nullable|exists:products,id',
        ]);

        Report::create([
            'reporter_id' => Auth::id(),
            'reported_user_id' => $request->reported_user_id,
            'product_id' => $request->product_id,
            'reason' => $request->reason,
            'description' => $request->description,
            'status' => 'pending',
        ]);

        return back()->with('success', 'Báo cáo đã được gửi!');
    }
}