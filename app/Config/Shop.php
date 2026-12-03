<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

/**
 * Thông tin chung của cửa hàng, dùng ở header / footer.
 * Đổi tên, hotline, địa chỉ... tại đây là toàn bộ website đổi theo.
 */
class Shop extends BaseConfig
{
    public string $name    = 'Bloom Cosmetics';
    public string $slogan  = 'Chuỗi siêu thị mỹ phẩm chính hãng được yêu thích';
    public string $hotline = '1900 1234';
    public string $email   = 'cskh@bloomcosmetics.vn';
    public string $address = '123 Đường Mẫu, Phường 1, TP. Trà Vinh';
    public string $openHours = '8:00 - 22:00 (cả T7, CN)';

    /** Đơn hàng từ mức này được miễn phí vận chuyển (VNĐ) */
    public int $freeShipFrom = 99000;

    /** Thư mục ảnh sản phẩm, tính từ thư mục public/ */
    public string $productImageDir = 'uploads/products/';

    public string $facebook  = '#';
    public string $tiktok    = '#';
    public string $instagram = '#';
    public string $zalo      = '#';
    public string $messenger = '#';
}
