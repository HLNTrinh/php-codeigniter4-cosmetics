<?php

/**
 * Các hàm tiện ích dùng chung cho giao diện cửa hàng.
 * Được nạp sẵn trong BaseController ($helpers = ['url', 'shop']).
 */

if (! function_exists('format_vnd')) {
    /** 250000 => "250.000đ" */
    function format_vnd($amount): string
    {
        return number_format((float) $amount, 0, ',', '.') . 'đ';
    }
}

if (! function_exists('product_image_url')) {
    /**
     * Trả về URL ảnh sản phẩm. Nếu chưa có file trong public/uploads/products
     * thì dùng ảnh mặc định để không bị vỡ hình.
     */
    function product_image_url(?string $file): string
    {
        $dir = config('Shop')->productImageDir;

        if ($file !== null && $file !== '' && is_file(FCPATH . $dir . $file)) {
            return base_url($dir . $file);
        }

        return base_url('assets/img/no-image.svg');
    }
}

if (! function_exists('product_url')) {
    function product_url(int|string $productId): string
    {
        return site_url('product-detail/' . $productId);
    }
}

if (! function_exists('category_icon')) {
    /** Chọn icon Font Awesome theo tên danh mục */
    function category_icon(string $name): string
    {
        $name = mb_strtolower($name);
        $map  = [
            'chống nắng' => 'fa-sun',
            'trang điểm' => 'fa-wand-magic-sparkles',
            'makeup'     => 'fa-wand-magic-sparkles',
            'tóc'        => 'fa-spray-can-sparkles',
            'cơ thể'     => 'fa-pump-soap',
            'body'       => 'fa-pump-soap',
            'nước hoa'   => 'fa-bottle-droplet',
            'phụ kiện'   => 'fa-brush',
            'da'         => 'fa-spa',
        ];

        foreach ($map as $keyword => $icon) {
            if (str_contains($name, $keyword)) {
                return $icon;
            }
        }

        return 'fa-heart';
    }
}

if (! function_exists('voucher_label')) {
    /** Hiển thị mức giảm của mã khuyến mãi: "Giảm 10%" hoặc "Giảm 50K" */
    function voucher_label(array $promo): string
    {
        $value = (float) $promo['DiscountValue'];

        if ($promo['DiscountType'] === 'percentage') {
            return 'Giảm ' . rtrim(rtrim(number_format($value, 2, '.', ''), '0'), '.') . '%';
        }

        return $value >= 1000
            ? 'Giảm ' . number_format($value / 1000, 0, ',', '.') . 'K'
            : 'Giảm ' . format_vnd($value);
    }
}
