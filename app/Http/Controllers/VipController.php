<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Carbon;

class VipController extends Controller
{
    /**
     * Lấy user đang đăng nhập
     */
    private function getUser()
    {
        $user = request()->user();

        if (!$user) {
            $user = Auth::guard('api')->user();
        }

        return $user;
    }

    /**
     * Trang danh sách các gói VIP
     */
    public function index()
    {
        $user = $this->getUser();

        if (!$user) {
            return redirect()
                ->route('login')
                ->with(
                    'error',
                    'Phiên đăng nhập đã hết hạn. Vui lòng đăng nhập lại.'
                );
        }

        $packages = [
            'tuần' => [
                'name' => 'Tuần',
                'price' => 49000,
                'days' => 7,
            ],

            'tháng' => [
                'name' => 'Tháng',
                'price' => 149000,
                'days' => 30,
            ],

            'quý' => [
                'name' => 'Quý',
                'price' => 349000,
                'days' => 90,
            ],
        ];

        /*
         * CHỈ GÓI THÁNG mới có dùng thử.
         */
        $canTrial = $user->vip_trial_used_at === null;

        return view(
            'vip.index',
            compact(
                'user',
                'packages',
                'canTrial'
            )
        );
    }

    /**
     * Khi bấm "Đăng ký ngay"
     */
    public function subscribe(Request $request)
    {
        $user = $this->getUser();

        if (!$user) {
            return redirect()
                ->route('login')
                ->with(
                    'error',
                    'Phiên đăng nhập đã hết hạn. Vui lòng đăng nhập lại.'
                );
        }

        /*
         * Không cho đăng ký khi đang có VIP
         */
        if ($user->hasActiveVip()) {
            return redirect()
                ->route('vip.index')
                ->with(
                    'error',
                    'Bạn đang sử dụng VIP.'
                );
        }

        $packages = [
            'tuần' => [
                'name' => 'Tuần',
                'price' => 49000,
                'days' => 7,
            ],

            'tháng' => [
                'name' => 'Tháng',
                'price' => 149000,
                'days' => 30,
            ],

            'quý' => [
                'name' => 'Quý',
                'price' => 349000,
                'days' => 90,
            ],
        ];

        $packageName = $request->package;

        if (!isset($packages[$packageName])) {
            return redirect()
                ->route('vip.index')
                ->with(
                    'error',
                    'Gói VIP không hợp lệ.'
                );
        }

        $package = $packages[$packageName];

        /*
         * ==========================================
         * CHỈ GÓI THÁNG ĐƯỢC DÙNG THỬ
         * ==========================================
         */
        if (
            $packageName === 'tháng'
            && $user->vip_trial_used_at === null
        ) {
            $package['original_price'] = $package['price'];

            // Giảm 100%
            $package['discount'] = $package['price'];

            // Tổng = 0đ
            $package['final_price'] = 0;

            // Đây là trial
            $package['trial'] = true;

            // Trial chỉ 7 ngày
            $package['days'] = 7;
        } else {

            /*
             * Gói tuần, quý
             * hoặc gói tháng đã dùng trial
             * => giá gốc
             */
            $package['original_price'] = $package['price'];

            $package['discount'] = 0;

            $package['final_price'] = $package['price'];

            $package['trial'] = false;
        }

        return view(
            'vip.payment',
            compact(
                'user',
                'package'
            )
        );
    }

    /**
     * Xử lý thanh toán DEMO
     */
    public function processPayment(Request $request)
    {
        $user = $this->getUser();

        if (!$user) {
            return redirect()
                ->route('login')
                ->with(
                    'error',
                    'Phiên đăng nhập đã hết hạn. Vui lòng đăng nhập lại.'
                );
        }

        /*
         * Không cho mua khi đang có VIP
         */
        if ($user->hasActiveVip()) {
            return redirect()
                ->route('vip.index')
                ->with(
                    'error',
                    'Bạn đang sử dụng VIP.'
                );
        }

        /*
         * Validate thông tin thẻ
         *
         * Kể cả trial 0đ vẫn phải nhập thẻ.
         */
        $request->validate([
            'package' => 'required|in:tuần,tháng,quý',

            'card_number' => [
                'required',
                'regex:/^[0-9\s]{12,19}$/',
            ],

            'expiry' => [
                'required',
                'regex:/^(0[1-9]|1[0-2])\/[0-9]{2}$/',
            ],

            'cvv' => [
                'required',
                'digits:3',
            ],
        ], [
            'card_number.required' =>
                'Vui lòng nhập số thẻ.',

            'card_number.regex' =>
                'Số thẻ không hợp lệ.',

            'expiry.required' =>
                'Vui lòng nhập ngày hết hạn.',

            'expiry.regex' =>
                'Ngày hết hạn phải có dạng MM/YY.',

            'cvv.required' =>
                'Vui lòng nhập mã bảo mật.',

            'cvv.digits' =>
                'Mã bảo mật phải gồm 3 số.',
        ]);

        $packages = [
            'tuần' => [
                'price' => 49000,
                'days' => 7,
            ],

            'tháng' => [
                'price' => 149000,
                'days' => 30,
            ],

            'quý' => [
                'price' => 349000,
                'days' => 90,
            ],
        ];

        $packageName = $request->package;

        if (!isset($packages[$packageName])) {
            return redirect()
                ->route('vip.index')
                ->with(
                    'error',
                    'Gói VIP không hợp lệ.'
                );
        }

        $package = $packages[$packageName];

        /*
         * ==========================================
         * CHỈ GÓI THÁNG ĐƯỢC TRIAL
         * ==========================================
         */
        if (
            $packageName === 'tháng'
            && $user->vip_trial_used_at === null
        ) {
            /*
             * Đánh dấu đã sử dụng trial
             */
            $user->vip_trial_used_at = Carbon::now();

            /*
             * Kích hoạt VIP miễn phí 7 ngày
             */
            $user->is_vip = true;

            $user->vip_expires_at =
                Carbon::now()->addDays(7);

            $user->save();

            return redirect()
                ->route('vip.index')
                ->with(
                    'success',
                    'Thanh toán thành công! Bạn được giảm 100% gói VIP tháng và sử dụng miễn phí 7 ngày.'
                );
        }

        /*
         * ==========================================
         * GÓI TUẦN / QUÝ
         *
         * HOẶC
         *
         * GÓI THÁNG ĐÃ DÙNG TRIAL
         * ==========================================
         */

        $user->is_vip = true;

        $user->vip_expires_at =
            Carbon::now()->addDays(
                $package['days']
            );

        $user->save();

        return redirect()
            ->route('vip.index')
            ->with(
                'success',
                'Thanh toán thành công! Bạn đã được kích hoạt VIP '
                . $package['days']
                . ' ngày với giá '
                . number_format($package['price'])
                . 'đ.'
            );
    }

    /**
     * Route trial cũ
     *
     * Không sử dụng nữa.
     */
    public function trial()
    {
        return redirect()
            ->route('vip.index');
    }
}