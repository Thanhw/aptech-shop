<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    /**
     * Lấy chính xác user đang đăng nhập từ JWT lưu trong cookie.
     */
    private function currentUser()
    {
        try {
            $token = request()->cookie('access_token');

            if (!$token) {
                return null;
            }

            $guard = Auth::guard('api');

            // Gán JWT lấy từ cookie vào guard
            $guard->setToken($token);

            // Lấy user từ JWT
            return $guard->user();
        } catch (\Throwable $e) {
            return null;
        }
    }

    /**
     * Trang chủ.
     * Ai cũng xem được sản phẩm đang active.
     */
    public function index(Request $request)
{
    $query = Product::with(['category', 'images'])
        ->where('status', 'active');

    // Lọc danh mục
    if ($request->filled('category_id')) {
        $query->where(
            'category_id',
            $request->category_id
        );
    }

    // Tìm kiếm sản phẩm
    if ($request->filled('keyword')) {
        $keyword = trim($request->keyword);

        $query->where(function ($q) use ($keyword) {
            $q->where('title', 'like', '%' . $keyword . '%')
              ->orWhere('description', 'like', '%' . $keyword . '%')
              ->orWhereHas('category', function ($categoryQuery) use ($keyword) {
                  $categoryQuery->where(
                      'name',
                      'like',
                      '%' . $keyword . '%'
                  );
              });
        });
    }

    // Lọc tỉnh/thành
    if ($request->filled('city')) {
        $query->where(
            'city',
            $request->city
        );
    }

    // VIP/boosted lên trước, sau đó sản phẩm mới
    $products = $query
        ->orderByDesc('is_boosted')
        ->orderByDesc('created_at')
        ->paginate(12)
        ->withQueryString();

    $categories = Category::orderBy('name')->get();

    $provinces = $this->provinces();

    return view(
        'home',
        compact(
            'products',
            'categories',
            'provinces'
        )
    );
}

    /**
     * Chi tiết sản phẩm.
     */
    public function show($id)
    {
        $product = Product::with([
            'category',
            'images',
            'seller:id,name,phone,avatar'
        ])->findOrFail($id);

        // Tăng lượt xem
        $product->increment('views');

        return view(
            'products.show',
            compact('product')
        );
    }

    /**
     * QUẢN LÝ SẢN PHẨM CỦA TÔI.
     */
    public function myProducts(Request $request)
    {
        // Lấy user từ JWT cookie
        $user = $this->currentUser();

        // Nếu chưa đăng nhập
        if (!$user) {
            return redirect()
                ->route('login')
                ->with(
                    'error',
                    'Vui lòng đăng nhập lại.'
                );
        }

        /*
         * Lấy sản phẩm thuộc đúng user đang đăng nhập.
         *
         * Hiện tại tài khoản hung có id = 2
         * và các sản phẩm của bạn cũng có user_id = 2.
         */
        $query = Product::where(
            'user_id',
            $user->id
        )->with([
            'category',
            'images'
        ]);

        // Lọc trạng thái
        if ($request->filled('status')) {
            $query->where(
                'status',
                $request->status
            );
        }

        // Danh sách sản phẩm
        $products = $query
            ->orderByDesc('created_at')
            ->get();

        /*
         * Lấy toàn bộ sản phẩm của user
         * để tính thống kê.
         */
        $allProducts = Product::where(
            'user_id',
            $user->id
        )->get();

        $stats = [
            'total' => $allProducts->count(),

            'active' => $allProducts
                ->where('status', 'active')
                ->count(),

            'pending' => $allProducts
                ->where('status', 'pending')
                ->count(),

            'sold' => $allProducts
                ->where('status', 'sold')
                ->count(),

            'hidden' => $allProducts
                ->where('status', 'hidden')
                ->count(),
        ];

        return view(
            'products.my',
            compact(
                'products',
                'stats'
            )
        );
    }

    /**
     * Form đăng sản phẩm mới.
     */
    public function create()
    {
        $user = $this->currentUser();

        if (!$user) {
            return redirect()
                ->route('login')
                ->with(
                    'error',
                    'Vui lòng đăng nhập lại.'
                );
        }

        $categories = Category::orderBy('name')
            ->get();

        $provinces = $this->provinces();

        return view(
            'products.create',
            compact(
                'categories',
                'provinces'
            )
        );
    }

    /**
     * Lưu sản phẩm mới.
     */
    public function store(Request $request)
    {
        $user = $this->currentUser();

        if (!$user) {
            return redirect()
                ->route('login')
                ->with(
                    'error',
                    'Vui lòng đăng nhập lại.'
                );
        }

        $data = $request->validate([
            'category_id' => [
                'required',
                'exists:categories,id'
            ],

            'title' => [
                'required',
                'string',
                'max:255'
            ],

            'description' => [
                'nullable',
                'string',
                'max:255'
            ],

            'price' => [
                'nullable',
                'numeric'
            ],

            'discount_percent' => [
                'nullable',
                'integer',
                'min:1',
                'max:90'
            ],

            'rent_price_per_day' => [
                'nullable',
                'numeric'
            ],

            'listing_type' => [
                'required',
                'in:sale,rent'
            ],

            'condition' => [
                'nullable',
                'string',
                'max:255'
            ],

            'city' => [
                'nullable',
                'string',
                'max:100'
            ],
        ]);

        Product::create([
            'user_id' => $user->id,

            'category_id' => $data['category_id'],

            'title' => $data['title'],

            'slug' => Str::slug($data['title'])
                . '-'
                . Str::random(6),

            'description' =>
            $data['description'] ?? null,

            'price' =>
            $data['price'] ?? null,

            'discount_percent' =>
            $data['listing_type'] === 'sale'
                ? ($data['discount_percent'] ?? null)
                : null,

            'rent_price_per_day' =>
            $data['rent_price_per_day'] ?? null,

            'listing_type' =>
            $data['listing_type'],

            'condition' =>
            $data['condition'] ?? null,

            'city' =>
            $data['city'] ?? null,

            // Sản phẩm mới chờ admin duyệt
            'status' => 'pending',
        ]);

        return redirect()
            ->route('products.my')
            ->with(
                'success',
                'Đăng sản phẩm thành công! Đang chờ duyệt.'
            );
    }

    /**
     * Form sửa sản phẩm.
     */
    public function edit($id)
    {
        $product = Product::findOrFail($id);

        // Chỉ chủ sản phẩm được sửa
        $this->authorizeOwner($product);

        $categories = Category::orderBy('name')
            ->get();

        $provinces = $this->provinces();

        return view(
            'products.edit',
            compact(
                'product',
                'categories',
                'provinces'
            )
        );
    }

    /**
     * Cập nhật sản phẩm.
     */
    public function update(
        Request $request,
        $id
    ) {
        $product = Product::findOrFail($id);

        // Kiểm tra chủ sở hữu
        $this->authorizeOwner($product);

        $data = $request->validate([
            'category_id' => [
                'required',
                'exists:categories,id'
            ],

            'title' => [
                'required',
                'string',
                'max:255'
            ],

            'description' => [
                'nullable',
                'string',
                'max:255'
            ],

            'price' => [
                'nullable',
                'numeric'
            ],

            'discount_percent' => [
                'nullable',
                'integer',
                'min:1',
                'max:90'
            ],

            'rent_price_per_day' => [
                'nullable',
                'numeric'
            ],

            'listing_type' => [
                'required',
                'in:sale,rent'
            ],

            'condition' => [
                'nullable',
                'string',
                'max:255'
            ],

            'city' => [
                'nullable',
                'string',
                'max:100'
            ],
        ]);

        // Tạo slug mới
        $data['slug'] =
            Str::slug($data['title'])
            . '-'
            . Str::random(6);

        // Chỉ áp dụng giảm giá cho sản phẩm bán
        $data['discount_percent'] =
            $data['listing_type'] === 'sale'
            ? ($data['discount_percent'] ?? null)
            : null;

        $product->update($data);

        return redirect()
            ->route('products.my')
            ->with(
                'success',
                'Cập nhật sản phẩm thành công!'
            );
    }

    /**
     * Xóa sản phẩm.
     */
    public function destroy($id)
    {
        $product = Product::findOrFail($id);

        // Chỉ chủ sản phẩm được xóa
        $this->authorizeOwner($product);

        $product->delete();

        return redirect()
            ->route('products.my')
            ->with(
                'success',
                'Đã xóa sản phẩm!'
            );
    }

    /**
     * Kiểm tra quyền sở hữu sản phẩm.
     */
    protected function authorizeOwner(
        Product $product
    ) {
        $user = $this->currentUser();

        if (!$user) {
            abort(
                401,
                'Bạn chưa đăng nhập.'
            );
        }

        if (
            (int) $product->user_id
            !==
            (int) $user->id
        ) {
            abort(
                403,
                'Bạn không có quyền thao tác trên sản phẩm này.'
            );
        }
    }

    /**
     * Danh sách tỉnh/thành.
     */
    private function provinces(): array
    {
        return [
            'An Giang',
            'Bắc Ninh',
            'Cao Bằng',
            'Cà Mau',
            'Gia Lai',
            'Hà Tĩnh',
            'Hưng Yên',
            'Khánh Hòa',
            'Lai Châu',
            'Lào Cai',
            'Lâm Đồng',
            'Lạng Sơn',
            'Nghệ An',
            'Ninh Bình',
            'Phú Thọ',
            'Quảng Ngãi',
            'Quảng Ninh',
            'Quảng Trị',
            'Sơn La',
            'Thanh Hóa',
            'Cần Thơ',
            'Huế',
            'Hà Nội',
            'Hải Phòng',
            'Hồ Chí Minh',
            'Đà Nẵng',
            'Thái Nguyên',
            'Tuyên Quang',
            'Tây Ninh',
            'Vĩnh Long',
            'Điện Biên',
            'Đắk Lắk',
            'Đồng Nai',
            'Đồng Tháp',
        ];
    }
}
