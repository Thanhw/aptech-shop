<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\SearchHistory;
use Illuminate\Support\Facades\Auth;

class SearchHistoryController extends Controller
{
    public function index()
    {
        $histories = SearchHistory::where('user_id', Auth::id())
            ->latest()
            ->take(20)
            ->get();

        return view('search-histories.index', compact('histories'));
    }

    public function clear()
    {
        SearchHistory::where('user_id', Auth::id())->delete();

        return back()->with('success', 'Đã xóa lịch sử tìm kiếm!');
    }

    public static function save($keyword)
    {
        if (!Auth::check() || empty($keyword)) {
            return;
        }

        SearchHistory::create([
            'user_id' => Auth::id(),
            'keyword' => $keyword,
        ]);
    }
}