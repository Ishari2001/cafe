<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\OrderModel;
use App\Models\OrderItemModel;

class Orders extends BaseController
{
    public function index()
    {
        $orderModel     = new OrderModel();
        $orderItemModel = new OrderItemModel();

        $orders = $orderModel
            ->orderBy('created_at', 'DESC')
            ->findAll();

        foreach ($orders as &$order) {
            $order['items'] = $orderItemModel
                ->select('
                    order_items.quantity,
                    order_items.price,
                    items.name,
                    items.image
                ')
                ->join('items', 'items.id = order_items.item_id')
                ->where('order_items.order_id', $order['id'])
                ->findAll();
        }

        return view('admin/orders', [
            'orders' => $orders
        ]);
    }

    public function updateStatus($id)
    {
        $status = $this->request->getPost('status');

        (new OrderModel())->update($id, ['status' => $status]);

        return redirect()->back()->with('success', 'Order status updated');
    }
}
