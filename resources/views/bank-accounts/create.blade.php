@extends('layouts.app')
@section('title', 'Thêm tài khoản ngân hàng')

@section('content')
    <div class="max-w-lg mx-auto">
        <div class="bg-white rounded-xl border border-gray-100 p-6">
            <h1 class="text-xl font-bold text-gray-800 mb-5">Thêm tài khoản ngân hàng</h1>
            
            <form action="{{ route('bank-accounts.store') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-sm font-medium mb-1">Tên ngân hàng *</label>
                    <input type="text" name="bank_name" required class="w-full border rounded-lg px-3 py-2">
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Chủ tài khoản *</label>
                    <input type="text" name="account_holder" required class="w-full border rounded-lg px-3 py-2">
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Số tài khoản *</label>
                    <input type="text" name="account_number" required class="w-full border rounded-lg px-3 py-2">
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Chi nhánh</label>
                    <input type="text" name="branch_name" class="w-full border rounded-lg px-3 py-2">
                </div>
                <label class="flex items-center gap-2">
                    <input type="checkbox" name="is_default" value="1" class="accent-orange-500">
                    <span class="text-sm">Đặt làm tài khoản mặc định</span>
                </label>
                <button type="submit" class="w-full bg-orange-500 text-white py-2 rounded-lg font-semibold">Thêm tài khoản</button>
            </form>
        </div>
    </div>
@endsection