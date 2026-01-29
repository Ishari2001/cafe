<?php
namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\CartModel;
use App\Models\OrderModel;
use App\Models\OrderItemModel;
use App\Models\UserModel;
use App\Models\PromotionModel;
use App\Models\SettingsModel;
use App\Models\HolidayModel;


class CheckoutController extends BaseController
{
    /* ================= SHOW CHECKOUT ================= */
    public function index()
    {
        if (!session()->has('logged_in')) {
            return redirect()->to('/login?redirect=checkout');
        }

        session()->remove('guest_cart');

        $settingsModel = new SettingsModel();
        $settings = $settingsModel->first();

        $userId = session('user_id');

        $userModel = new UserModel();
        $user = $userModel->find($userId);

        $cartModel = new CartModel();
        $cartItems = $cartModel
            ->select('carts.item_id, carts.quantity, items.name, items.price, items.image')
            ->join('items', 'items.id = carts.item_id')
            ->where('carts.user_id', $userId)
            ->findAll();

        
        if (empty($cartItems)) {
            return redirect()->to('/menu')->with('msg', 'Cart is empty');
        }
        // ✅ Fetch holidays and convert to YYYY-MM-DD
        $holidayModel = new HolidayModel();
        $holidaysRaw = $holidayModel->select('holiday_date , holiday_name')->findAll();
        $holidays = [];
foreach ($holidaysRaw as $h) {
    $holidays[$h['holiday_date']] = $h['holiday_name'];
}

        return view('cafe/checkout', [
            'settings' => $settings,
            'user' => $user,
            'cartItems' => $cartItems,
            'holidays' => $holidays
        ]);
    }

    /* ================= APPLY PROMO (AJAX) ================= */
    public function applyPromo()
    {
        $promoCode = strtoupper(trim($this->request->getPost('promo_code')));
        $subtotal  = (float) $this->request->getPost('subtotal');

        if (!$promoCode) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Promo code required'
            ]);
        }

        $promoModel = new PromotionModel();

        // Validate promo code
        $promo = $promoModel
            ->where('promo_code', $promoCode)
            ->where('is_active', 1)
            ->where('start_date <=', date('Y-m-d'))
            ->where('end_date >=', date('Y-m-d'))
            ->first();

        if (!$promo) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Invalid or expired promo code'
            ]);
        }

        $discountAmount = round($subtotal * ($promo['discount_percent'] / 100));

        return $this->response->setJSON([
            'status' => 'success',
            'discount_percent' => $promo['discount_percent'],
            'discount' => $discountAmount,
            'message' => 'Promo applied successfully'
        ]);
    }

    /* ================= PLACE ORDER ================= */
    public function placeOrder()
    {
        if (!session()->has('logged_in')) {
            return redirect()->to('/login');
        }

        $userId = session('user_id');
        $phone = trim($this->request->getPost('phone'));

if (!preg_match('/^[0-9]{10}$/', $phone)) {
    return redirect()->back()->with('msg', 'Enter valid 10 digit phone number');
}


        $cartModel = new CartModel();
        $orderModel = new OrderModel();
        $orderItemModel = new OrderItemModel();

        $cartItems = $cartModel
            ->select('carts.item_id, carts.quantity, items.price')
            ->join('items', 'items.id = carts.item_id')
            ->where('carts.user_id', $userId)
            ->findAll();

        if (empty($cartItems)) {
            return redirect()->to('/menu');
        }

        $subtotal = 0;
        foreach ($cartItems as $item) {
            $subtotal += $item['price'] * $item['quantity'];
        }

        // ================= VALIDATE PROMO AGAIN =================
        $promoCode = strtoupper(trim($this->request->getPost('promo_code')));
        $discountPercent = 0;
        $discountAmount = 0;

        if ($promoCode) {
            $promoModel = new PromotionModel();
            $promo = $promoModel
                ->where('promo_code', $promoCode)
                ->where('is_active', 1)
                ->where('start_date <=', date('Y-m-d'))
                ->where('end_date >=', date('Y-m-d'))
                ->first();

            if (!$promo) {
                return redirect()->back()->with('msg', 'Promo code expired or invalid');
            }

            $discountPercent = $promo['discount_percent'];
            $discountAmount = round($subtotal * ($discountPercent / 100));
        }

        // Calculate final amount
        $deliveryFee = 50;
        $tax = round($subtotal * 0.05);
        $finalAmount = ($subtotal + $deliveryFee + $tax) - $discountAmount;

        // ================= SAVE ORDER =================

        $deliveryDatetime = $this->request->getPost('delivery_datetime');
        if (!$deliveryDatetime) {
    return redirect()->back()->with('msg', 'Please select delivery date & time');
}

        $orderId = $orderModel->insert([
            'user_id' => $userId,
            'phone' => $phone,
            'address' => $this->request->getPost('address'),
            // ⭐ DELIVERY TIME
    'delivery_datetime' => date(
        'Y-m-d H:i:s',
        strtotime($deliveryDatetime)
    ),
            'promo_code' => $promoCode,
            'discount_percent' => $discountPercent,
            'discount_amount' => $discountAmount,
            'total_amount' => $subtotal,
            'final_amount' => $finalAmount,
            'status' => 'Pending'
        ], true);

        foreach ($cartItems as $item) {
            $orderItemModel->insert([
                'order_id' => $orderId,
                'item_id' => $item['item_id'],
                'quantity' => $item['quantity'],
                'price' => $item['price']
            ]);
        }

        // Clear cart
        $cartModel->where('user_id', $userId)->delete();
        session()->set('cart_count', 0);

        session()->setFlashdata('success', '🎉 Your order has been placed successfully!');
return redirect()->to('/profile/orders');

    }
}
