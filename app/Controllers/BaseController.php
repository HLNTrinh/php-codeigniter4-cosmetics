<?php

namespace App\Controllers;

use App\Libraries\DemoCatalog;
use App\Models\BrandModel;
use App\Models\CategoryModel;
use CodeIgniter\Controller;
use CodeIgniter\Database\Exceptions\DatabaseException;
use CodeIgniter\HTTP\CLIRequest;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

/**
 * BaseController provides a convenient place for loading components
 * and performing functions that are needed by all your controllers.
 *
 * Extend this class in any new controllers:
 * ```
 *     class Home extends BaseController
 * ```
 *
 * For security, be sure to declare any new methods as protected or private.
 */
abstract class BaseController extends Controller
{
    /**
     * Be sure to declare properties for any property fetch you initialized.
     * The creation of dynamic property is deprecated in PHP 8.2.
     */

    // protected $session;

    /**
     * @param CLIRequest|IncomingRequest $request
     *
     * @return void
     */
    public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
    {
        // Load here all helpers you want to be available in your controllers that extend BaseController.
        // Caution: Do not put the this below the parent::initController() call below.
        $this->helpers = ['url', 'shop'];

        // Caution: Do not edit this line.
        parent::initController($request, $response, $logger);

        // Preload any models, libraries, etc, here.
        // $this->session = service('session');
    }

    /**
     * Hiển thị 1 trang dùng layout chung (header + menu + footer).
     * Tự nạp danh mục và thương hiệu cho menu nên controller nào cũng gọi được:
     *     return $this->render('cart', ['title' => 'Giỏ hàng']);
     */
    protected function render(string $view, array $data = []): string
    {
        $shop = config('Shop');

        if (! isset($data['categories'], $data['brands'])) {
            try {
                $data['categories'] ??= (new CategoryModel())->getWithProductCount();
                $data['brands']     ??= (new BrandModel())->getActive(12);
            } catch (DatabaseException|\mysqli_sql_exception $e) {
                if (ENVIRONMENT === 'production') {
                    throw $e;
                }
                $demo               = DemoCatalog::home();
                $data['categories'] ??= $demo['categories'];
                $data['brands']     ??= $demo['brands'];
                $data['isDemo']     = true;
            }
        }

        $data['title'] = isset($data['title'])
            ? $data['title'] . ' | ' . $shop->name
            : $shop->name . ' - ' . $shop->slogan;
        $cart = session()->get('cart') ?? [];
        $data['cartCount'] ??= array_sum(array_map('intval', $cart));

        return view($view, $data);
    }
}
