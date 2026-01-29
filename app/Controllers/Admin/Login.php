<?php
namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\AdminModel;

class Login extends BaseController
{
    public function index()
    {
        return view('admin/login');
    }

    public function authenticate()
    {
        $session = session();
        $email = $this->request->getPost('email');
        $password = $this->request->getPost('password');

        $adminModel = new AdminModel();
        $admin = $adminModel->where('email', $email)
                            ->where('status', 1) // Only active admins
                            ->first();

        if($admin && password_verify($password, $admin['password'])) {
            $session->set([
                'admin_logged_in' => true,
                'admin_id' => $admin['id'],
                'admin_name' => $admin['name'],
                'admin_email' => $admin['email']
            ]);
            return redirect()->to(base_url('admin/dashboard'));
        } else {
            $session->setFlashdata('error', 'Invalid email or password, or account inactive');
            return redirect()->to(base_url('admin/login'));
        }
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to(base_url('admin/login'));
    }
}
