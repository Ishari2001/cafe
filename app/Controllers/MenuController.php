<?php
namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\ItemModel;
use App\Models\CategoryModel;
use App\Models\CartModel;
use CodeIgniter\Controller;
use App\Models\SettingsModel;
class MenuController extends BaseController
{
    /* =========================
       MENU PAGE
    ==========================*/
  public function index()
    {
        $itemModel     = new ItemModel();
        $categoryModel = new CategoryModel();
        $settingsModel = new SettingsModel(); // ADD THIS

        return view('cafe/menu', [
            'settings'   => $settingsModel->first(), // SUPER ADMIN SETTINGS
            'categories' => $categoryModel->orderBy('name','ASC')->findAll(),
            'items'      => $itemModel
                                ->select('items.*, categories.name AS category_name')
                                ->join('categories','categories.id = items.category_id','left')
                                ->where('items.available',1)
                                ->findAll()
        ]);
    }


    /* =========================
       ADD TO CART (AJAX)
    ==========================*/
   public function addToCart()
{
    $data = $this->request->getJSON(true);
    $itemId = $data['id'] ?? null;

    if (!$itemId) {
        return $this->response->setJSON(['status'=>'error']);
    }

    // 🔹 LOGGED USER → DATABASE
    if (session()->has('logged_in')) {

        $cartModel = new CartModel();
        $userId = session('user_id');

        $cart = $cartModel
            ->where('user_id', $userId)
            ->where('item_id', $itemId)
            ->first();

        if ($cart) {
            $cartModel->update($cart['id'], [
                'quantity' => $cart['quantity'] + 1
            ]);
        } else {
            $cartModel->insert([
                'user_id' => $userId,
                'item_id' => $itemId,
                'quantity' => 1
            ]);
        }

        $cartCount = $cartModel
            ->selectSum('quantity')
            ->where('user_id', $userId)
            ->first()['quantity'] ?? 0;

        session()->set('cart_count', $cartCount);
    }

    // 🔹 GUEST USER → SESSION
    else {
        $cart = session()->get('guest_cart') ?? [];

        $cart[$itemId] = ($cart[$itemId] ?? 0) + 1;

        session()->set('guest_cart', $cart);
        session()->set('cart_count', array_sum($cart));
    }

    return $this->response->setJSON([
        'status' => 'success',
        'cartCount' => session('cart_count')
    ]);
}

    /* =========================
       CART PAGE
    ==========================*/
      public function cart()
{
    $settingsModel = new SettingsModel();

    // 🔹 LOGGED USER
    if (session()->has('logged_in')) {

        $cartModel = new CartModel();
        $userId = session('user_id');

        $cartItems = $cartModel
            ->select('carts.id AS cart_id, carts.quantity, items.name, items.price, items.image')
            ->join('items', 'items.id = carts.item_id')
            ->where('carts.user_id', $userId)
            ->findAll();
    }

    // 🔹 GUEST USER
    else {
        $guestCart = session()->get('guest_cart') ?? [];
        $cartItems = [];

        if ($guestCart) {
            $itemModel = new ItemModel();

            foreach ($guestCart as $itemId => $qty) {
                $item = $itemModel->find($itemId);
                if ($item) {
                    $cartItems[] = [
                        'cart_id' => $itemId,
                        'name' => $item['name'],
                        'price' => $item['price'],
                        'image' => $item['image'],
                        'quantity' => $qty
                    ];
                }
            }
        }
    }

    return view('cafe/cart', [
        'settings'  => $settingsModel->first(),
        'cartItems' => $cartItems
    ]);
}



    /* =========================
       UPDATE QUANTITY (AJAX)
    ==========================*/
/* =========================
   UPDATE QUANTITY (AJAX)
=========================*/
public function updateQty()
{
    if (!$this->request->isAJAX()) return;

    $cartId = $this->request->getPost('cart_id');
    $action = $this->request->getPost('action');

    // Logged-in user
    if (session()->has('logged_in')) {
        $cartModel = new CartModel();
        $userId = session('user_id');
        $cartItem = $cartModel
            ->where('id', $cartId)
            ->where('user_id', $userId)
            ->first();

        if (!$cartItem) return $this->response->setJSON(['status'=>'error']);

        $qty = $cartItem['quantity'];
        if ($action === 'plus') $qty++;
        elseif ($action === 'minus') $qty--;

        if ($qty <= 0) {
            $cartModel->delete($cartId);
            $qty = 0;
            $itemTotal = 0;
        } else {
            $cartModel->update($cartId, ['quantity' => $qty]);
            $item = $cartModel
                ->select('items.price')
                ->join('items', 'items.id = carts.item_id')
                ->where('carts.id', $cartId)
                ->first();
            $itemTotal = $item['price'] * $qty;
        }

        $cartItems = $cartModel
            ->select('carts.quantity, items.price')
            ->join('items', 'items.id = carts.item_id')
            ->where('carts.user_id', $userId)
            ->findAll();

    } 
    // Guest user
    else {
        $guestCart = session()->get('guest_cart') ?? [];
        if (!isset($guestCart[$cartId])) return $this->response->setJSON(['status'=>'error']);

        $qty = $guestCart[$cartId];
        if ($action === 'plus') $qty++;
        elseif ($action === 'minus') $qty--;

        if ($qty <= 0) {
            unset($guestCart[$cartId]);
            $qty = 0;
            $itemTotal = 0;
        } else {
            $guestCart[$cartId] = $qty;
            $itemModel = new ItemModel();
            $item = $itemModel->find($cartId);
            $itemTotal = $item['price'] * $qty;
        }

        session()->set('guest_cart', $guestCart);

        // Build cart items for totals
        $cartItems = [];
        $itemModel = new ItemModel();
        foreach ($guestCart as $id => $quantity) {
            $item = $itemModel->find($id);
            if ($item) $cartItems[] = ['quantity'=>$quantity,'price'=>$item['price']];
        }
    }

    // Recalculate totals
    $grandTotal = 0;
    $cartCount = 0;
    foreach ($cartItems as $c) {
        $grandTotal += $c['price'] * $c['quantity'];
        $cartCount += $c['quantity'];
    }

    session()->set('cart_count', $cartCount);

    return $this->response->setJSON([
        'status'=>'success',
        'qty'=>$qty,
        'itemTotal'=>$itemTotal,
        'grandTotal'=>$grandTotal,
        'cartCount'=>$cartCount
    ]);
}

/* =========================
   REMOVE ITEM (AJAX)
=========================*/
public function removeItem()
{
    if (!$this->request->isAJAX()) return;

    $cartIdOrItemId = $this->request->getPost('cart_id');

    // 🔹 LOGGED USER
    if (session()->has('logged_in')) {
        $cartModel = new CartModel();
        $userId = session('user_id');

        $cartModel->where('id', $cartIdOrItemId)
                  ->where('user_id', $userId)
                  ->delete();

        $cartItems = $cartModel
            ->select('carts.quantity, items.price')
            ->join('items', 'items.id = carts.item_id')
            ->where('carts.user_id', $userId)
            ->findAll();

        $grandTotal = 0; $cartCount = 0;
        foreach ($cartItems as $c) {
            $grandTotal += $c['price'] * $c['quantity'];
            $cartCount  += $c['quantity'];
        }

        session()->set('cart_count', $cartCount);

        return $this->response->setJSON([
            'status' => 'success',
            'grandTotal' => $grandTotal,
            'cartCount' => $cartCount
        ]);
    }

    // 🔹 GUEST USER
    else {
        $guestCart = session('guest_cart') ?? [];
        $itemId = $cartIdOrItemId;

        if (isset($guestCart[$itemId])) unset($guestCart[$itemId]);

        session()->set('guest_cart', $guestCart);

        $grandTotal = 0; $cartCount = 0;
        $itemModel = new ItemModel();
        foreach ($guestCart as $id => $q) {
            $item = $itemModel->find($id);
            if ($item) {
                $grandTotal += $item['price'] * $q;
                $cartCount  += $q;
            }
        }

        session()->set('cart_count', $cartCount);

        return $this->response->setJSON([
            'status' => 'success',
            'grandTotal' => $grandTotal,
            'cartCount' => $cartCount
        ]);
    }
}

/* =========================
   SEARCH ITEMS (AJAX)
=========================*/
public function search()
{
    if (!$this->request->isAJAX()) {
        return;
    }

    $keyword = $this->request->getGet('q');

    $itemModel = new ItemModel();

    $items = $itemModel
        ->select('items.*, categories.name AS category_name')
        ->join('categories', 'categories.id = items.category_id', 'left')
        ->where('items.available', 1)
        ->groupStart() // Open parenthesis for OR conditions
            ->like('items.name', $keyword)
            ->orLike('categories.name', $keyword)
        ->groupEnd()   // Close parenthesis
        ->findAll();

    return $this->response->setJSON($items);
}

public function addPromoToCart()
{
    $itemId = $this->request->getPost('item_id');
    $cart = session()->get('cart') ?? [];

    if(isset($cart[$itemId])) {
        $cart[$itemId]['quantity'] += 1;
    } else {
        // Fetch item info from DB
        $item = $this->itemModel->find($itemId);
        if(!$item) {
            return $this->response->setJSON(['status' => 'error']);
        }
        $cart[$itemId] = [
            'name' => $item['name'],
            'price' => $item['price'],
            'quantity' => 1,
            'image' => $item['image']
        ];
    }

    session()->set('cart', $cart);

    // Return JSON response
    return $this->response->setJSON([
        'status' => 'success',
        'cartCount' => count($cart)
    ]);
}




}
