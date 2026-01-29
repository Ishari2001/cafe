<?php
namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\UserModel;
use App\Models\OrderModel;
use App\Models\OrderItemModel;

class UsersController extends BaseController
{
    // Display all users
    public function index()
    {
        $userModel = new UserModel();
        $users = $userModel->orderBy('name', 'ASC')->findAll();

        return view('admin/users', ['users' => $users]);
    }

    // Display single user profile + orders
    public function profile($userId)
    {
        $userModel = new UserModel();
        $orderModel = new OrderModel();
        $orderItemModel = new OrderItemModel();

        $user = $userModel->find($userId);
        if(!$user){
            return redirect()->back()->with('msg', 'User not found');
        }

        // Fetch all orders for this user
        $ordersRaw = $orderModel->where('user_id', $userId)->orderBy('id', 'DESC')->findAll();
        $orders = [];

        foreach($ordersRaw as $order){
            $items = $orderItemModel
                ->select('order_items.*, items.name AS item_name')
                ->join('items', 'items.id = order_items.item_id', 'left')
                ->where('order_id', $order['id'])
                ->findAll();

            $order['items'] = $items;
            $orders[] = $order;
        }

        return view('admin/user_profile', [
            'user' => $user,
            'orders' => $orders
        ]);
    }
}
