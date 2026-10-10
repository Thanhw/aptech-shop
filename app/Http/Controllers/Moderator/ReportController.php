<?php

namespace App\Http\Controllers\Moderator;

use App\Http\Controllers\Controller;
use App\Models\Report;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $query = Report::with(['reporter', 'reportedUser', 'product']);

        $status = $request->input('status', 'pending');   // ← THÊM

        if ($status === 'all') {
            // Không filter
        } elseif ($status) {
            $query->where('status', $status);
        } else {
            $query->whereIn('status', ['pending', 'reviewing']);
        }

        if ($request->filled('reason')) {
            $query->where('reason', $request->reason);
        }

        $reports = $query->latest()->paginate(20)->withQueryString();

        return view('moderator.reports.index', compact('reports', 'status'));   // ← THÊM $status
    }

    public function show(Report $report)
    {
        $report->load(['reporter', 'reportedUser', 'product.images', 'handledBy']);

        return view('moderator.reports.show', compact('report'));
    }

    public function update(Request $request, Report $report)
    {
        $request->validate([
            'status' => 'required|in:pending,reviewing,resolved,rejected',
            'admin_note' => 'nullable|string|max:1000',
        ]);

        $report->update([
            'status'     => $request->status,
            'handled_by' => in_array($request->status, ['resolved', 'rejected']) ? Auth::id() : $report->handled_by,
            'handled_at' => in_array($request->status, ['resolved', 'rejected']) ? now() : $report->handled_at,
            'admin_note' => $request->admin_note,
        ]);

        return back()->with('success', 'Cập nhật báo cáo thành công!');
    }

    public function markReviewing(Report $report)
    {
        $report->update([
            'status' => 'reviewing',
            'handled_by' => Auth::id(),
        ]);

        return back()->with('success', 'Đã đánh dấu đang xem xét!');
    }

    public function resolve(Report $report)
    {
        $report->update([
            'status' => 'resolved',
            'handled_by' => Auth::id(),
            'handled_at' => now(),
        ]);

        return back()->with('success', 'Đã xử lý báo cáo!');
    }

    public function reject(Report $report)
    {
        $report->update([
            'status' => 'rejected',
            'handled_by' => Auth::id(),
            'handled_at' => now(),
        ]);

        return back()->with('success', 'Đã từ chối báo cáo!');
    }
}
