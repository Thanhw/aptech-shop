@extends('layouts.app')
@section('title', 'Báo cáo vi phạm')

@section('content')
    <div class="max-w-lg mx-auto">
        <div class="bg-white rounded-xl border border-gray-100 p-6">
            <h1 class="text-xl font-bold text-gray-800 mb-5">🚨 Báo cáo vi phạm</h1>
            
            <form action="{{ route('reports.store') }}" method="POST" class="space-y-4">
                @csrf
                <input type="hidden" name="reported_user_id" value="{{ request('reported_user_id') }}">
                <input type="hidden" name="product_id" value="{{ request('product_id') }}">
                
                <div>
                    <label class="block text-sm font-medium mb-1">Lý do báo cáo *</label>
                    <select name="reason" required class="w-full border rounded-lg px-3 py-2">
                        <option value="fraud">Lừa đảo</option>
                        <option value="spam">Spam</option>
                        <option value="inappropriate">Nội dung không phù hợp</option>
                        <option value="counterfeit">Hàng giả</option>
                        <option value="other">Khác</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Mô tả chi tiết</label>
                    <textarea name="description" rows="5" class="w-full border rounded-lg px-3 py-2" placeholder="Mô tả vấn đề..."></textarea>
                </div>
                <button type="submit" class="w-full bg-red-500 text-white py-2 rounded-lg font-semibold">Gửi báo cáo</button>
            </form>
        </div>
    </div>
@endsection