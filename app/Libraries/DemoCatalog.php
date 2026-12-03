<?php

namespace App\Libraries;

/**
 * Dữ liệu mẫu (giống database/seed.sql) để trang chủ vẫn hiển thị được
 * khi chưa kết nối được CSDL. Chỉ dùng ở môi trường development.
 */
class DemoCatalog
{
    public static function home(): array
    {
        $products = self::products();

        $bestSellers = $products;
        usort($bestSellers, static fn ($a, $b) => [$b['SoldQty'], $b['AvgRating']] <=> [$a['SoldQty'], $a['AvgRating']]);

        $newArrivals = array_reverse($products);

        $suggestions = $products;
        shuffle($suggestions);

        return [
            'bestSellers' => $bestSellers,
            'newArrivals' => $newArrivals,
            'suggestions' => $suggestions,
            'categories'  => [
                ['CategoryID' => 1, 'CategoryName' => 'Chăm sóc da', 'ProductCount' => 4],
                ['CategoryID' => 2, 'CategoryName' => 'Trang điểm', 'ProductCount' => 2],
                ['CategoryID' => 3, 'CategoryName' => 'Chăm sóc tóc', 'ProductCount' => 1],
                ['CategoryID' => 4, 'CategoryName' => 'Chăm sóc cơ thể', 'ProductCount' => 0],
                ['CategoryID' => 5, 'CategoryName' => 'Chống nắng', 'ProductCount' => 1],
            ],
            'brands' => [
                ['BrandID' => 1, 'BrandName' => 'CeraVe', 'Logo' => null, 'Country' => 'Mỹ'],
                ['BrandID' => 5, 'BrandName' => 'Innisfree', 'Logo' => null, 'Country' => 'Hàn Quốc'],
                ['BrandID' => 2, 'BrandName' => 'La Roche-Posay', 'Logo' => null, 'Country' => 'Pháp'],
                ['BrandID' => 4, 'BrandName' => 'L’Oreal', 'Logo' => null, 'Country' => 'Pháp'],
                ['BrandID' => 3, 'BrandName' => 'Maybelline', 'Logo' => null, 'Country' => 'Mỹ'],
            ],
            'vouchers' => [
                ['PromotionCode' => 'WELCOME10', 'PromotionName' => 'Giảm giá khách hàng mới', 'DiscountType' => 'percentage', 'DiscountValue' => 10, 'EndDate' => '2026-12-31 23:59:59'],
                ['PromotionCode' => 'BEAUTY50000', 'PromotionName' => 'Giảm 50.000 đồng', 'DiscountType' => 'fixed', 'DiscountValue' => 50000, 'EndDate' => '2026-12-31 23:59:59'],
                ['PromotionCode' => 'SALE20', 'PromotionName' => 'Khuyến mãi mỹ phẩm cuối năm', 'DiscountType' => 'percentage', 'DiscountValue' => 20, 'EndDate' => '2026-12-31 23:59:59'],
            ],
        ];
    }

    private static function products(): array
    {
        $rows = [
            // ID, tên, thương hiệu, danh mục, giá, tồn kho, ảnh, đã bán, điểm TB, số đánh giá
            [1, 'Sữa rửa mặt CeraVe', 'CeraVe', 'Chăm sóc da', 250000, 100, 'cerave-cleanser-1.jpg', 1, 5.0, 1],
            [2, 'Kem chống nắng La Roche-Posay', 'La Roche-Posay', 'Chống nắng', 450000, 80, 'laroche-sunscreen.jpg', 2, 4.0, 1],
            [3, 'Son môi Maybelline', 'Maybelline', 'Trang điểm', 220000, 120, 'maybelline-lipstick.jpg', 1, 5.0, 1],
            [4, 'Dầu gội L’Oreal', 'L’Oreal', 'Chăm sóc tóc', 180000, 90, 'loreal-shampoo.jpg', 0, null, 0],
            [5, 'Toner Innisfree', 'Innisfree', 'Chăm sóc da', 320000, 70, 'innisfree-toner.jpg', 1, 5.0, 1],
            [6, 'Kem dưỡng ẩm CeraVe', 'CeraVe', 'Chăm sóc da', 380000, 60, 'cerave-moisturizer.jpg', 1, 4.0, 1],
            [7, 'Phấn phủ Maybelline', 'Maybelline', 'Trang điểm', 290000, 50, 'maybelline-powder.jpg', 0, null, 0],
            [8, 'Kem dưỡng da Innisfree', 'Innisfree', 'Chăm sóc da', 350000, 45, 'innisfree-cream.jpg', 0, null, 0],
        ];

        return array_map(static fn ($r) => [
            'ProductID'     => $r[0],
            'ProductName'   => $r[1],
            'BrandName'     => $r[2],
            'CategoryName'  => $r[3],
            'Price'         => $r[4],
            'StockQuantity' => $r[5],
            'ImageFile'     => $r[6],
            'SoldQty'       => $r[7],
            'AvgRating'     => $r[8],
            'ReviewCount'   => $r[9],
        ], $rows);
    }
}
