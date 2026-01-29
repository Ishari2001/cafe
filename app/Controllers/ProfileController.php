<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\OrderModel;
use App\Models\OrderItemModel;

class ProfileController extends BaseController
{
  public function orders()
{
    $userId = session()->get('user_id');

    if (!$userId) {
        return redirect()->to('/login');
    }

    $orderModel = new OrderModel();
    $orderItemModel = new OrderItemModel();

    $ordersRaw = $orderModel
        ->where('user_id', $userId)
        ->orderBy('id', 'DESC')
        ->findAll();

    $orders = [];

    foreach ($ordersRaw as $order) {
        // Include 'image' from items table
        $items = $orderItemModel
            ->select('order_items.*, items.name AS item_name, items.image')
            ->join('items', 'items.id = order_items.item_id', 'left')
            ->where('order_items.order_id', $order['id'])
            ->findAll();

        $order['items'] = $items;
        $orders[] = $order;
    }

    return view('orders/my_orders', [
        'orders' => $orders
    ]);
}

}
