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
     * Icon emoji tương ứng theo tên danh mục (khớp từ khoá, không phân biệt hoa/thường).
     * Dùng cho chip danh mục ở trang chủ / sidebar.
     */
    public function getIconAttribute(): string
    {
        $map = [
            'điện thoại'      => '📱',
            'phụ kiện'        => '🎧',
            'máy tính'        => '💻',
            'laptop'          => '💻',
            'gia dụng'        => '🧺',
            'đời sống'        => '🧺',
            'thể thao'        => '⚽',
            'du lịch'         => '🧳',
            'thời trang nam'  => '👔',
            'thời trang nữ'   => '👗',
            'thời trang'      => '👕',
            'nội thất'        => '🛋️',
            'cây cảnh'        => '🪴',
            'văn phòng'       => '🖨️',
            'sở thích'        => '🎸',
            'mẹ và bé'        => '🍼',
            'thực phẩm'       => '🍎',
            'điện lạnh'       => '❄️',
            'thú cưng'        => '🐶',
            'xe cộ'           => '🚗',
            'bất động sản'    => '🏠',
            'sách'            => '📚',
            'đồng hồ'         => '⌚',
            'trang sức'       => '💍',
            'túi xách'        => '👜',
            'giày'            => '👟',
            'nhạc cụ'         => '🎸',
            'đồ chơi'         => '🧸',
            'mỹ phẩm'         => '💄',
        ];

        $name = mb_strtolower($this->name);

        foreach ($map as $keyword => $icon) {
            if (str_contains($name, $keyword)) {
                return $icon;
            }
        }

        return '📦';
    }
}