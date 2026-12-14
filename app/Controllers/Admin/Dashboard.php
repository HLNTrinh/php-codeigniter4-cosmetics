<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\AdminDashboardModel;

class Dashboard extends BaseController
{
    public function index(): string
    {
        $dashboard = new AdminDashboardModel();

        return view('admin/dashboard', [
            'title'          => 'Dashboard quản trị - ' . config('Shop')->name,
            'stats'          => $dashboard->getSummary(),
            'monthlyRevenue' => $dashboard->getMonthlyRevenue(),
            'recentOrders'   => $dashboard->getRecentOrders(),
            'topProducts'    => $dashboard->getTopProducts(),
        ]);
    }
}
