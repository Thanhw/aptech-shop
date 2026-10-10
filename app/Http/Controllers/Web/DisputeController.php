<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Dispute;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DisputeController extends Controller
{
    /**
     * Danh sách tranh chấp của user
     */
    public function index()
    {
        $disputes = Dispute::with(['order'])
            ->where('reporter_id', Auth::id())
            ->latest()
            ->paginate(20);

        return view('disputes.index', compact('disputes'));
    }

    /**
     * Form tạo tranh chấp cho đơn hàng
     */
    public function create(Order $order)
    {
        // Kiểm tra quyền
        if ($order->buyer_id !== Auth::id()) {
            abort(403, 'Bạn không có quyền tạo tranh chấp cho đơn hàng này!');
        }

        // Chỉ cho phép tạo tranh chấp khi đơn hàng đã hoàn thành hoặc đang giao
        if (!in_array($order->status, ['shipping', 'completed'])) {
            return back()->with('error', 'Chỉ có thể tạo tranh chấp cho đơn hàng đang giao hoặc đã hoàn thành!');
        }

        // Kiểm tra đã có tranh chấp chưa
        if ($order->disputes()->exists()) {
            return back()->with('error', 'Đơn hàng này đã có tranh chấp!');
        }

        return view('disputes.create', compact('order'));
    }

    /**
     * Lưu tranh chấp mới
     */
    public function store(Request $request, Order $order)
    {
        // Kiểm tra quyền
        if ($order->buyer_id !== Auth::id()) {
            abort(403, 'Bạn không có quyền tạo tranh chấp cho đơn hàng này!');
        }

        $request->validate([
            'type' => 'required|in:not_received,not_as_described,damaged,other',
            'description' => 'required|string|max:2000',
        ]);

        $dispute = Dispute::create([
            'order_id' => $order->id,
            'reporter_id' => Auth::id(),
            'type' => $request->type,
            'description' => $request->description,
            'status' => 'pending',
        ]);

        return redirect()->route('disputes.show', $dispute)
            ->with('success', 'Đã gửi yêu cầu tranh chấp! Chúng tôi sẽ xử lý trong vòng 24h.');
    }

    /**
     * Chi tiết tranh chấp
     */
    public function show(Dispute $dispute)
    {
        // Kiểm tra quyền - chỉ người tạo mới xem được
        if ($dispute->reporter_id !== Auth::id()) {
            abort(403, 'Bạn không có quyền xem tranh chấp này!');
        }

        $dispute->load(['order', 'reporter', 'resolvedBy']);

        return view('disputes.show', compact('dispute'));
    }

    /**
     * Hủy tranh chấp (chỉ khi pending)
     */
    public function cancel(Dispute $dispute)
    {
        // Kiểm tra quyền
        if ($dispute->reporter_id !== Auth::id()) {
            abort(403);
        }

        if ($dispute->status !== 'pending') {
            return back()->with('error', 'Không thể hủy tranh chấp ở trạng thái này!');
        }

        $dispute->update(['status' => 'rejected']);

        return redirect()->route('disputes.index')
            ->with('success', 'Đã hủy tranh chấp!');
    }
}