<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $fillable = ['parent_id', 'name', 'slug'];

    public function parent()
    {
        return $this->belongsTo(Category::class, 'parent_id');
    }

    public function children()
    {
        return $this->hasMany(Category::class, 'parent_id');
    }

    public function products()
    {
        return $this->hasMany(Product::class);
    }

    /**
     * Tên icon SVG tương ứng theo tên danh mục (khớp từ khoá).
     * Dùng cùng với component <x-icon name="..." /> để hiển thị.
     */
    public function getIconKeyAttribute(): string
    {
        $map = [
            'điện thoại'      => 'phone',
            'phụ kiện'        => 'phone',
            'máy tính'        => 'laptop',
            'laptop'          => 'laptop',
            'văn phòng'       => 'laptop',
            'điện lạnh'       => 'laptop',
            'thời trang'      => 'bag',
            'giày'            => 'bag',
            'túi xách'        => 'bag',
            'trang sức'       => 'bag',
            'đồng hồ'         => 'bag',
            'mỹ phẩm'         => 'bag',
            'gia dụng'        => 'home',
            'đời sống'        => 'home',
            'nội thất'        => 'home',
            'cây cảnh'        => 'home',
            'bất động sản'    => 'home',
            'nhà'             => 'home',
        ];

        $name = mb_strtolower($this->name);

        foreach ($map as $keyword => $icon) {
            if (str_contains($name, $keyword)) {
                return $icon;
            }
        }

        return 'box';
    }
}