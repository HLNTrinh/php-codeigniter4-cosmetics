<?php

namespace App\Controllers;

use App\Libraries\DemoCatalog;
use App\Models\ProductModel;
use CodeIgniter\Database\Exceptions\DatabaseException;
use CodeIgniter\HTTP\RedirectResponse;
use CodeIgniter\HTTP\ResponseInterface;

/** Giỏ hàng (cart.php) */
class Cart extends BaseController
{
    public function index(): string
    {
        $items = $this->getItems();

        return $this->render('cart', [
            'title'   => 'Giỏ hàng',
            'heading' => 'Giỏ hàng của bạn',
            'items'   => $items,
            'total'   => array_sum(array_map(
                static fn(array $item): float => (float) $item['Price'] * (int) $item['qty'],
                $items
            )),
            'cartCount' => array_sum(array_column($items, 'qty')),
        ]);
    }

    public function add(): ResponseInterface
    {
        $productId = (int) $this->request->getPost('productId');
        $qty       = max(1, (int) $this->request->getPost('qty'));
        $product   = $this->findProduct($productId);

        if ($product === null || (int) $product['StockQuantity'] < 1) {
            return $this->response->setJSON(['success' => false, 'message' => 'Sản phẩm không tồn tại hoặc đã hết hàng'])->setStatusCode(404);
        }

        $cart = session()->get('cart') ?? [];
        $cart[$productId] = min(
            (int) $product['StockQuantity'],
            (int) ($cart[$productId] ?? 0) + $qty
        );
        session()->set('cart', $cart);

        return $this->cartResponse('Đã thêm sản phẩm vào giỏ hàng');
    }

    public function update(): ResponseInterface
    {
        $productId = (int) $this->request->getPost('productId');
        $qty       = (int) $this->request->getPost('qty');
        $cart      = session()->get('cart') ?? [];

        if (! isset($cart[$productId])) {
            return $this->response->setJSON(['success' => false, 'message' => 'Sản phẩm không có trong giỏ'])->setStatusCode(404);
        }

        $product = $this->findProduct($productId);
        $stock   = $product ? (int) $product['StockQuantity'] : 0;
        if ($qty < 1 || $stock < 1) {
            unset($cart[$productId]);
        } else {
            $cart[$productId] = min($qty, $stock);
        }
        session()->set('cart', $cart);

        return $this->cartResponse('Đã cập nhật giỏ hàng');
    }

    public function remove(): ResponseInterface
    {
        $productId = (int) $this->request->getPost('productId');
        $cart      = session()->get('cart') ?? [];
        unset($cart[$productId]);
        session()->set('cart', $cart);

        return $this->cartResponse('Đã xóa sản phẩm khỏi giỏ hàng');
    }

    public function clear(): ResponseInterface
    {
        session()->remove('cart');
        session()->remove('buyNow');

        return $this->cartResponse('Đã xóa toàn bộ giỏ hàng');
    }

    public function buyNow(): RedirectResponse
    {
        $productId = (int) $this->request->getPost('productId');
        $qty       = max(1, (int) $this->request->getPost('qty'));
        $product   = $this->findProduct($productId);

        if ($product === null || (int) $product['StockQuantity'] < 1) {
            return redirect()->back()->with('error', 'Sản phẩm không tồn tại hoặc đã hết hàng');
        }

        $cart = session()->get('cart') ?? [];
        $cart[$productId] = min((int) $product['StockQuantity'], $qty);
        session()->set('cart', $cart);
        session()->set('buyNow', true);
        session()->set('returnTo', site_url('checkout'));

        if (! session()->has('user')) {
            return redirect()->to(site_url('login'));
        }

        return redirect()->to(site_url('checkout'));
    }

    private function getItems(): array
    {
        $cart  = session()->get('cart') ?? [];
        $items = [];

        foreach ($cart as $productId => $qty) {
            $product = $this->findProduct((int) $productId);
            if ($product === null) {
                continue;
            }
            $items[] = array_merge($product, ['qty' => min((int) $qty, (int) $product['StockQuantity'])]);
        }

        return $items;
    }

    private function findProduct(int $productId): ?array
    {
        if ($productId < 1) {
            return null;
        }

        try {
            $product = (new ProductModel())->findDetail($productId);
            if ($product !== null) {
                return $product;
            }
        } catch (DatabaseException|\mysqli_sql_exception $e) {
            // Fallback to demo catalog when the local database is unavailable.
        }

        foreach (DemoCatalog::home()['bestSellers'] as $product) {
            if ((int) $product['ProductID'] === $productId) {
                return array_merge($product, [
                    'Description'   => '',
                    'CategoryID'    => null,
                    'BrandID'       => null,
                    'SupplierName'  => '',
                    'BrandCountry'  => '',
                ]);
            }
        }

        return null;
    }

    private function cartResponse(string $message): ResponseInterface
    {
        $items = $this->getItems();
        return $this->response->setJSON([
            'success' => true,
            'message' => $message,
            'count'   => array_sum(array_column($items, 'qty')),
            'total'   => array_sum(array_map(
                static fn(array $item): float => (float) $item['Price'] * (int) $item['qty'],
                $items
            )),
        ]);
    }
}

