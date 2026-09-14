<?php

namespace Tests\Feature;

use Tests\TestCase;

class ProductSellerDashboardViewTest extends TestCase
{
    public function test_seller_product_management_view_contains_ecommerce_sections()
    {
        $viewPath = base_path('resources/views/products/my.blade.php');
        $view = file_get_contents($viewPath);

        $this->assertStringContainsString('Tìm kiếm nhanh', $view);
        $this->assertStringContainsString('Bộ lọc nhanh', $view);
        $this->assertStringContainsString('Đồng bộ kho hàng', $view);
        $this->assertStringContainsString('Tạo tin mới', $view);
    }
}
