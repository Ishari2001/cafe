<?php 
namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\SuperAdminModel;
use App\Models\SettingsModel;

class SuperAdmin extends BaseController
{
    protected $superAdminModel;
    protected $settingsModel;

    public function __construct()
    {
        $this->superAdminModel = new SuperAdminModel();
        $this->settingsModel = new SettingsModel();
        helper(['url', 'form', 'session']);
    }

    // Login page
    public function login()
    {
        return view('superadmin/login');
    }

    // Handle login POST
    public function loginPost()
    {
        $email = $this->request->getPost('email');
        $password = $this->request->getPost('password');

        $admin = $this->superAdminModel->where('email', $email)
                                       ->where('password', $password) // plain password check
                                       ->first();

        if (!$admin) {
            return redirect()->back()->with('error', 'Invalid email or password');
        }

        session()->set([
            'superadmin_id' => $admin['id'],
            'superadmin_email' => $admin['email'],
            'isSuperAdminLoggedIn' => true
        ]);

        return redirect()->to('superadmin/settings');
    }

    // Settings page
    public function settings()
    {
        if (!session()->get('isSuperAdminLoggedIn')) {
            return redirect()->to('superadmin/login');
        }

        $data['settings'] = $this->settingsModel->find(1);
        return view('superadmin/settings', $data);
    }

    // Logout
    public function logout()
    {
        session()->destroy();
        return redirect()->to('superadmin/login');
    }

    // Update settings
    public function update()
    {
        if (!session()->get('isSuperAdminLoggedIn')) {
            return redirect()->to('superadmin/login');
        }

        $validation = \Config\Services::validation();
        $validation->setRules([
            'site_name' => 'required|min_length[3]|max_length[255]',
            'logo' => 'is_image[logo]|max_size[logo,2048]|mime_in[logo,image/jpg,image/jpeg,image/png]',
            'processing_fee_low' => 'required|numeric|greater_than[0]|less_than[100]',
            'processing_fee_high' => 'required|numeric|greater_than[0]|less_than[100]'
        ]);

        if (!$this->validate($validation->getRules())) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = [
            'site_name' => $this->request->getPost('site_name'),
            'processing_fee_low' => $this->request->getPost('processing_fee_low'),
            'processing_fee_high' => $this->request->getPost('processing_fee_high')
        ];

        $file = $this->request->getFile('logo');
        if ($file && $file->isValid() && !$file->hasMoved()) {
            $newName = $file->getRandomName();
            $file->move(WRITEPATH . '../public/uploads/', $newName);
            $data['logo'] = $newName;
        }

        $this->settingsModel->update(1, $data);

        return redirect()->back()->with('success', 'System settings updated successfully!');
    }
}
