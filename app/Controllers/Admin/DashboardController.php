<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\OrderModel;
use App\Models\ItemModel;
use App\Models\SettingsModel;

class DashboardController extends BaseController
{
   public function index()
{
    if (!session()->get('admin_logged_in')) {
        return redirect()->to(base_url('admin/login'));
    }

    $orderModel    = new OrderModel();
    $itemModel     = new ItemModel();
    $settingsModel = new SettingsModel();

    /* ================= SETTINGS ================= */
    $settings = $settingsModel->first() ?? [
        'site_name' => 'Cafe Aroma',
        'logo'      => ''
    ];

    /* ================= ORDERS ================= */
    $totalOrders = $orderModel->countAllResults();

    $statuses = [
        'Pending' => 0,
        'Confirm' => 0,
        'Cancel'  => 0
    ];

    $results = $orderModel
        ->select('status, COUNT(*) as count')
        ->groupBy('status')
        ->findAll();

    foreach ($results as $row) {
        if (isset($statuses[$row['status']])) {
            $statuses[$row['status']] = (int) $row['count'];
        }
    }

    /* ================= ITEMS ================= */
    $totalItems = $itemModel->countAllResults();

    /* ================= TODAY SALES ================= */
    $today = date('Y-m-d');

    $todaysSalesRow = $orderModel
        ->selectSum('total_amount')
        ->where('status', 'Confirm')
        ->where('DATE(created_at)', $today)
        ->first();

    $todaysSales = $todaysSalesRow['total_amount'] ?? 0;

    /* ================= VIEW ================= */
    return view('admin/dashboard', [
        'settings'         => $settings,
        'totalOrders'      => $totalOrders,
        'pendingOrders'    => $statuses['Pending'],
        'confirmedOrders'  => $statuses['Confirm'],
        'cancelledOrders'  => $statuses['Cancel'],
        'totalItems'       => $totalItems,
        'todaysSales'      => $todaysSales
    ]);
}

}
