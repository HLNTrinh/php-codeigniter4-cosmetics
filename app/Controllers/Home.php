<?php

namespace App\Controllers;

use App\Libraries\DemoCatalog;
use App\Models\BrandModel;
use App\Models\CategoryModel;
use App\Models\ProductModel;
use App\Models\PromotionModel;
use CodeIgniter\Database\Exceptions\DatabaseException;

/** Trang chủ  ->  app/Views/index.php */
class Home extends BaseController
{
    public function index(): string
    {
        try {
            $products = new ProductModel();

            $data = [
                'bestSellers' => $products->getBestSellers(12),
                'newArrivals' => $products->getNewArrivals(12),
                'suggestions' => $products->getSuggestions(18),
                'categories'  => (new CategoryModel())->getWithProductCount(),
                'brands'      => (new BrandModel())->getActive(12),
                'vouchers'    => (new PromotionModel())->getActive(4),
            ];
        } catch (DatabaseException | \mysqli_sql_exception $e) {

            if (ENVIRONMENT === 'production') {
                throw $e;
            }

            log_message('error', 'Trang chủ: không đọc được CSDL, dùng dữ liệu mẫu. {msg}', ['msg' => $e->getMessage()]);
            $data = DemoCatalog::home() + ['isDemo' => true];
        }

        return $this->render('index', $data);
    }
}
