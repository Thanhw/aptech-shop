<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\NotificationSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NotificationSettingController extends Controller
{
    public function index()
    {
        $settings = NotificationSetting::firstOrCreate(
            ['user_id' => Auth::id()],
            [
                'order_updates' => true,
                'promotions'    => true,
                'messages'      => true,
                'newsletter'    => false,
            ]
        );

        return view('notification-settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $settings = NotificationSetting::firstOrCreate(
            ['user_id' => Auth::id()],
            [
                'order_updates' => true,
                'promotions'    => true,
                'messages'      => true,
                'newsletter'    => false,
            ]
        );

        $settings->update([
            'order_updates' => $request->boolean('order_updates'),
            'promotions'    => $request->boolean('promotions'),
            'messages'      => $request->boolean('messages'),
            'newsletter'    => $request->boolean('newsletter'),
        ]);

        return back()->with('success', 'Cập nhật cài đặt thông báo thành công!');
    }
}