<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\SellerOrder;
use App\Models\Shipment;
use Illuminate\Http\Request;

class ShipmentController extends Controller
{
    public function show(SellerOrder $sellerOrder)
    {
        // Kiểm tra quyền
        if ($sellerOrder->seller_id !== Auth::id()) {
            abort(403);
        }

        $shipment = Shipment::where('seller_order_id', $sellerOrder->id)->first();

        return view('shipments.show', compact('sellerOrder', 'shipment'));
    }

    public function create(SellerOrder $sellerOrder)
    {
        // Kiểm tra quyền
        if ($sellerOrder->seller_id !== Auth::id()) {
            abort(403);
        }

        return view('shipments.create', compact('sellerOrder'));
    }

    public function store(Request $request, SellerOrder $sellerOrder)
    {
        // Kiểm tra quyền
        if ($sellerOrder->seller_id !== Auth::id()) {
            abort(403);
        }

        $request->validate([
            'carrier' => 'nullable|string|max:100',
            'tracking_number' => 'nullable|string|max:255',
            'shipping_fee' => 'nullable|numeric|min:0',
        ]);

        Shipment::create([
            'seller_order_id' => $sellerOrder->id,
            'carrier' => $request->carrier,
            'tracking_number' => $request->tracking_number,
            'shipping_fee' => $request->shipping_fee ?? 0,
            'status' => 'pending',
        ]);

        // Cập nhật trạng thái seller order - Dùng 'preparing' thay vì 'processing'
        $sellerOrder->update(['status' => 'preparing']);

        return redirect()->route('seller.orders.show', $sellerOrder)
            ->with('success', 'Đã tạo thông tin vận chuyển!');
    }

    public function update(Request $request, Shipment $shipment)
    {
        // Kiểm tra quyền
        if ($shipment->sellerOrder->seller_id !== Auth::id()) {
            abort(403);
        }

        $request->validate([
            'status' => 'required|in:pending,picked_up,in_transit,delivered,failed,returned',
            'tracking_number' => 'nullable|string|max:255',
        ]);

        $data = [
            'status' => $request->status,
        ];

        if ($request->tracking_number) {
            $data['tracking_number'] = $request->tracking_number;
        }

        if ($request->status === 'picked_up') {
            $data['shipped_at'] = now();
            // Cập nhật seller order thành shipping
            $shipment->sellerOrder->update(['status' => 'shipping']);
        }

        if ($request->status === 'delivered') {
            $data['delivered_at'] = now();
            // Cập nhật seller order thành completed (không phải delivered)
            $shipment->sellerOrder->update(['status' => 'completed']);
        }

        $shipment->update($data);

        return back()->with('success', 'Cập nhật trạng thái vận chuyển thành công!');
    }
}