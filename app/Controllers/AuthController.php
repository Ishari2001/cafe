<?php
namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\UserModel;
use App\Models\CartModel;

class AuthController extends BaseController
{
    /* =========================
       LOGIN PAGE
    ==========================*/
    public function login()
    {
        helper('form');

        // Load super admin settings
        $settingsModel = new \App\Models\SettingsModel();
        $settings = $settingsModel->first();

        return view('auth/login', ['settings' => $settings]);
    }

    /* =========================
       LOGIN POST
    ==========================*/
    public function loginPost()
    {
        $session = session();
        $userModel = new UserModel();
        $cartModel = new CartModel();

        $phone    = $this->request->getPost('phone'); // <- changed
        $password = $this->request->getPost('password');
        $redirect = $this->request->getPost('redirect');

        $user = $userModel->where('phone', $phone)->first(); // <- changed

        if(!$user || !password_verify($password, $user['password'])){
            return redirect()->back()->with('error','Invalid login');
        }

        // LOGIN SESSION
        $session->set([
            'user_id'   => $user['id'],
            'user_name' => $user['name'],
            'logged_in' => true
        ]);

        /* ================= MERGE GUEST CART ================= */
        $guestCart = session('guest_cart');

        if(!empty($guestCart)){
            foreach($guestCart as $itemId => $qty){
                $existing = $cartModel
                    ->where('user_id', $user['id'])
                    ->where('item_id', $itemId)
                    ->first();

                if($existing){
                    $cartModel->update($existing['id'], [
                        'quantity' => $existing['quantity'] + $qty
                    ]);
                } else {
                    $cartModel->insert([
                        'user_id' => $user['id'],
                        'item_id' => $itemId,
                        'quantity' => $qty
                    ]);
                }
            }

            // clear guest cart AFTER merge
            session()->remove('guest_cart');
        }

        // UPDATE CART COUNT (SUM quantities)
        $count = $cartModel
            ->selectSum('quantity')
            ->where('user_id', $user['id'])
            ->first()['quantity'] ?? 0;

        session()->set('cart_count', $count);

        /* ================= REDIRECT ================= */
        if($redirect === 'checkout'){
            return redirect()->to(base_url('menu/checkout'));
        }

        return redirect()->to(base_url('menu'));
    }

    /* =========================
       LOGOUT
    ==========================*/
    public function logout()
    {
        session()->remove([
            'user_id',
            'user_name',
            'logged_in',
            'cart_count'
        ]);

        return redirect()->to('/menu');
    }

    /* =========================
       REGISTER
    ==========================*/
    public function register()
    {
        helper('form');
        return view('auth/register');
    }

    public function registerPost()
{
    $userModel = new UserModel();
    $phone = $this->request->getPost('phone');

    // Check if phone already exists
    $existing = $userModel->where('phone', $phone)->first();
    if($existing){
        return redirect()->back()
            ->withInput()
            ->with('error', 'This phone number is already registered.');
    }

    // Insert new user
    $userModel->insert([
        'name'     => $this->request->getPost('name'),
        'phone'    => $phone,
        'password' => password_hash(
            $this->request->getPost('password'),
            PASSWORD_DEFAULT
        )
    ]);

    return redirect()->to('/login')
        ->with('success', 'Account created, please login.');
}

}
