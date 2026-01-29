<?php
namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\OrderModel;
use App\Models\OrderItemModel;
use App\Models\ItemModel;
use App\Models\UserModel;

class SalesController extends BaseController
{
    protected $orderModel;
    protected $orderItemModel;
    protected $itemModel;
    protected $userModel;

    public function __construct()
    {
        $this->orderModel     = new OrderModel();
        $this->orderItemModel = new OrderItemModel();
        $this->itemModel      = new ItemModel();
        $this->userModel      = new UserModel();
    }

    public function index()
    {
        $today = date('Y-m-d');
        $startOfWeek = date('Y-m-d', strtotime('monday this week'));
        $endOfWeek   = date('Y-m-d', strtotime('sunday this week'));

        // -----------------------
        // Daily Sales
        // -----------------------
        $dailySalesData = $this->orderModel
            ->select('SUM(total_amount) as total')
            ->where('status', 'Confirm')
            ->where('DATE(created_at)', $today)
            ->first();
        $dailySales = $dailySalesData['total'] ?? 0;

        // -----------------------
        // Weekly Revenue
        // -----------------------
        $weeklyRevenueData = $this->orderModel
            ->select('SUM(total_amount) as total')
            ->where('status', 'Confirm')
            ->where('DATE(created_at) >=', $startOfWeek)
            ->where('DATE(created_at) <=', $endOfWeek)
            ->first();
        $weeklyRevenue = $weeklyRevenueData['total'] ?? 0;

        // -----------------------
        // Top-selling Items (ALL ORDERS)
        // -----------------------
        $topSelling = $this->orderItemModel
            ->select('items.id, items.name AS item_name, items.image, SUM(order_items.quantity) AS total_sold')
            ->join('items', 'items.id = order_items.item_id')
            ->join('orders', 'orders.id = order_items.order_id')
            ->where('orders.status', 'Confirm')
            ->groupBy('items.id')
            ->orderBy('total_sold', 'DESC') // MOST → LEAST sold
            ->limit(10) // optional, top 10 items
            ->findAll();

        // -----------------------
        // Top Customers
        // -----------------------
        $topCustomers = $this->orderModel
            ->select('users.name, users.email, orders.phone, COUNT(orders.id) as total_orders, SUM(orders.total_amount) as total_spent')
            ->join('users', 'users.id = orders.user_id', 'left')
            ->where('orders.status', 'Confirm')
            ->groupBy('orders.user_id')
            ->orderBy('total_orders', 'DESC')
            ->limit(5)
            ->findAll();

        return view('admin/sales', [
            'dailySales'    => $dailySales,
            'weeklyRevenue' => $weeklyRevenue,
            'topSelling'    => $topSelling,
            'topCustomers'  => $topCustomers
        ]);
    }

    // -----------------------
    // DAILY SALES MODAL DATA
    // -----------------------
    public function dailySalesDetails()
{
    $today = date('Y-m-d');

    $data = $this->orderItemModel
        ->select('items.name as item_name, items.price, SUM(order_items.quantity) as quantity')
        ->join('orders', 'orders.id = order_items.order_id')
        ->join('items', 'items.id = order_items.item_id')
        ->where('orders.status', 'Confirm')
        ->where('DATE(orders.created_at)', $today)
        ->groupBy('order_items.item_id') // ✅ group by item to avoid duplicates
        ->orderBy('quantity', 'DESC')    // optional: most sold items first
        ->findAll();

    return $this->response->setJSON($data);
}

    // -----------------------
    // WEEKLY SALES MODAL DATA
    // -----------------------
   public function weeklySalesDetails()
{
    $startOfWeek = date('Y-m-d', strtotime('monday this week'));
    $endOfWeek   = date('Y-m-d', strtotime('sunday this week'));

    $data = $this->orderItemModel
        ->select('items.name as item_name, items.price, SUM(order_items.quantity) as quantity')
        ->join('orders', 'orders.id = order_items.order_id')
        ->join('items', 'items.id = order_items.item_id')
        ->where('orders.status', 'Confirm')
        ->where('DATE(orders.created_at) >=', $startOfWeek)
        ->where('DATE(orders.created_at) <=', $endOfWeek)
        ->groupBy('order_items.item_id')  // ✅ group by item
        ->orderBy('quantity', 'DESC')     // optional: most sold first
        ->findAll();

    return $this->response->setJSON($data);
}


 public function topSellingDetails()
{
    // Fetch all items sold, grouped by item, ordered by total quantity sold descending
    $data = $this->orderItemModel
        ->select('items.name as item_name, items.image, SUM(order_items.quantity) as total_sold, order_items.price')
        ->join('orders', 'orders.id = order_items.order_id')
        ->join('items', 'items.id = order_items.item_id')
        ->where('orders.status', 'Confirm')
        ->groupBy('order_items.item_id')
        ->orderBy('total_sold', 'DESC')  // ✅ order by most sold
        ->findAll(); // no limit

    return $this->response->setJSON($data);
}




}
