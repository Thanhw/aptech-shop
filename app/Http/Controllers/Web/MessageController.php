<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Conversation;
use App\Models\Message;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MessageController extends Controller
{
    public function index()
    {
        $conversations = Conversation::with(['buyer', 'seller', 'product'])
            ->withCount(['messages as unread_count' => function ($query) {
                $query->where('sender_id', '!=', Auth::id())
                    ->where('is_read', false);
            }])
            ->where(function ($query) {
                $query->where('buyer_id', Auth::id())
                    ->orWhere('seller_id', Auth::id());
            })
            ->latest()
            ->get();

        return view('messages.index', compact('conversations'));
    }

    public function show(Conversation $conversation)
    {
        // Kiểm tra quyền xem conversation
        if ($conversation->buyer_id !== Auth::id() && $conversation->seller_id !== Auth::id()) {
            abort(403, 'Bạn không có quyền xem cuộc trò chuyện này!');
        }

        $conversation->load(['buyer', 'seller', 'product']);

        $messages = Message::where('conversation_id', $conversation->id)
            ->orderBy('created_at', 'asc')
            ->get();

        // Đánh dấu đã đọc
        Message::where('conversation_id', $conversation->id)
            ->where('sender_id', '!=', Auth::id())
            ->where('is_read', false)
            ->update(['is_read' => true, 'read_at' => now()]);

        return view('messages.show', compact('conversation', 'messages'));
    }

    public function store(Request $request, Conversation $conversation)
    {
        // Kiểm tra quyền
        if ($conversation->buyer_id !== Auth::id() && $conversation->seller_id !== Auth::id()) {
            abort(403, 'Bạn không có quyền gửi tin nhắn!');
        }

        $request->validate([
            'content' => 'required|string|max:5000',
            'attachment' => 'nullable|file|max:5120',
        ]);

        $data = [
            'conversation_id' => $conversation->id,
            'sender_id' => Auth::id(),
            'content' => $request->content,
        ];

        if ($request->hasFile('attachment')) {
            $data['attachment_path'] = $request->file('attachment')->store('messages', 'public');
        }

        Message::create($data);

        return back()->with('success', 'Tin nhắn đã được gửi!');
    }

    public function startConversation(Request $request, Product $product)
    {
        // Kiểm tra không chat với chính mình
        if ($product->seller_id === Auth::id()) {
            return back()->with('error', 'Đây là sản phẩm của bạn!');
        }

        $conversation = Conversation::firstOrCreate([
            'buyer_id' => Auth::id(),
            'seller_id' => $product->seller_id,
            'product_id' => $product->id,
        ], [
            'status' => 'active'
        ]);

        return redirect()->route('messages.show', $conversation)
            ->with('success', 'Bắt đầu cuộc trò chuyện!');
    }
}
