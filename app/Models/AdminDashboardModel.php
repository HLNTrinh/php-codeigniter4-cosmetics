<?php

namespace App\Models;

use CodeIgniter\Database\BaseConnection;

class AdminDashboardModel
{
    private BaseConnection $db;

    public function __construct(?BaseConnection $db = null)
    {
        $this->db = $db ?? db_connect();
    }

    public function getSummary(): array
    {
        $revenue = $this->db->table('payments')
            ->selectSum('Amount', 'total')
            ->where('PaymentStatus', 'paid')
            ->get()
            ->getRowArray();

        $orders = $this->db->table('orders')
            ->countAllResults();

        $products = $this->db->table('products')
            ->where('IsActive', 1)
            ->countAllResults();

        $pendingOrders = $this->db->table('orders o')
            ->join('order_status s', 's.StatusID = o.StatusID')
            ->where('s.StatusName', 'Chờ xác nhận')
            ->countAllResults();

        return [
            'revenue'       => (float) ($revenue['total'] ?? 0),
            'orders'        => $orders,
            'products'      => $products,
            'pendingOrders' => $pendingOrders,
        ];
    }

    public function getMonthlyRevenue(int $monthCount = 6): array
    {
        $firstMonth = (new \DateTimeImmutable('first day of this month'))->setTime(0, 0);
        $start      = $firstMonth->modify('-' . ($monthCount - 1) . ' months');
        $end        = $firstMonth->modify('+1 month');

        $rows = $this->db->query(
            "SELECT DATE_FORMAT(PaymentDate, '%Y-%m') AS month, SUM(Amount) AS revenue
             FROM payments
             WHERE PaymentStatus = 'paid' AND PaymentDate >= ? AND PaymentDate < ?
             GROUP BY DATE_FORMAT(PaymentDate, '%Y-%m')",
            [$start->format('Y-m-d H:i:s'), $end->format('Y-m-d H:i:s')]
        )->getResultArray();

        $revenueByMonth = [];
        foreach ($rows as $row) {
            $revenueByMonth[$row['month']] = (float) $row['revenue'];
        }

        $values   = [];
        $maxValue = max($revenueByMonth ?: [0]);

        for ($offset = 0; $offset < $monthCount; $offset++) {
            $month   = $start->modify('+' . $offset . ' months');
            $revenue = $revenueByMonth[$month->format('Y-m')] ?? 0;

            $values[] = [
                'label'   => 'T' . $month->format('n'),
                'revenue' => $revenue,
                'height'  => $revenue > 0 && $maxValue > 0
                    ? max(5, (int) round(($revenue / $maxValue) * 100))
                    : 0,
            ];
        }

        return $values;
    }

    public function getRecentOrders(int $limit = 6): array
    {
        return $this->db->table('orders o')
            ->select('o.OrderID, o.OrderDate, o.TotalAmount, s.StatusName, c.CustomerName')
            ->join('order_status s', 's.StatusID = o.StatusID', 'left')
            ->join('customers c', 'c.CustomerID = o.CustomerID', 'left')
            ->orderBy('o.OrderDate', 'DESC')
            ->orderBy('o.OrderID', 'DESC')
            ->limit($limit)
            ->get()
            ->getResultArray();
    }

    public function getTopProducts(int $limit = 5): array
    {
        return $this->db->table('orderdetail od')
            ->select('p.ProductName, SUM(od.Quantity) AS quantitySold')
            ->join('orders o', 'o.OrderID = od.OrderID')
            ->join('order_status s', 's.StatusID = o.StatusID', 'left')
            ->join('products p', 'p.ProductID = od.ProductID')
            ->where("COALESCE(s.StatusName, '') <> 'Đã hủy'", null, false)
            ->groupBy('p.ProductID, p.ProductName')
            ->orderBy('quantitySold', 'DESC')
            ->orderBy('p.ProductName', 'ASC')
            ->limit($limit)
            ->get()
            ->getResultArray();
    }
}
