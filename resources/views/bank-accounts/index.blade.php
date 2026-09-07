@extends('layouts.app')
@section('title', 'Tài khoản ngân hàng')

@section('content')
    <div class="max-w-3xl mx-auto">
        <div class="flex items-center justify-between mb-5">
            <h1 class="text-xl font-bold text-gray-800">🏦 Tài khoản ngân hàng</h1>
            <a href="{{ route('bank-accounts.create') }}" class="bg-orange-500 text-white px-4 py-2 rounded-lg text-sm font-semibold">
                + Thêm tài khoản
            </a>
        </div>

        @if($bankAccounts->isEmpty())
            <div class="bg-white rounded-xl border border-gray-100 py-16 text-center text-gray-500">
                Chưa liên kết tài khoản ngân hàng nào.
            </div>
        @else
            <div class="space-y-3">
                @foreach($bankAccounts as $bank)
                    <div class="bg-white rounded-xl border border-gray-100 p-5">
                        <div class="flex items-start justify-between">
                            <div>
                                <div class="font-semibold">{{ $bank->bank_name }}</div>
                                <div class="text-sm text-gray-500 mt-1">{{ $bank->account_holder }}</div>
                                <div class="text-sm text-gray-500">{{ $bank->account_number }}</div>
                                @if($bank->branch_name)
                                    <div class="text-xs text-gray-400 mt-1">{{ $bank->branch_name }}</div>
                                @endif
                            </div>
                            @if($bank->is_default)
                                <span class="text-xs bg-orange-100 text-orange-600 px-2 py-1 rounded-full">Mặc định</span>
                            @endif
                        </div>
                        <div class="flex gap-2 mt-3">
                            <a href="{{ route('bank-accounts.edit', $bank) }}" class="text-sm text-blue-600">Sửa</a>
                            @if(!$bank->is_default)
                                <form action="{{ route('bank-accounts.default', $bank) }}" method="POST">
                                    @csrf @method('PATCH')
                                    <button type="submit" class="text-sm text-green-600">Đặt mặc định</button>
                                </form>
                            @endif
                            <form action="{{ route('bank-accounts.destroy', $bank) }}" method="POST">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-sm text-red-500" onclick="return confirm('Xóa tài khoản này?')">Xóa</button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
@endsection