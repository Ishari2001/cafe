<?php
namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\AdminModel;

class Admins extends BaseController
{
    public function index()
    {
        $model = new AdminModel();
        $data['admins'] = $model->findAll();
        return view('admin/admin_form', $data);
    }

    public function save()
    {
        $model = new AdminModel();
        $data = [
            'name' => $this->request->getPost('name'),
            'email' => $this->request->getPost('email'),
            'password' => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
            'status' => $this->request->getPost('status')
        ];

        if($model->insert($data)){
            session()->setFlashdata('success','Admin added successfully');
        }else{
            session()->setFlashdata('error','Failed to add admin');
        }
        return redirect()->to(base_url('admin/admins'));
    }

    public function edit($id)
    {
        $model = new AdminModel();
        $data['admin'] = $model->find($id);
        $data['admins'] = $model->findAll();
        return view('admin/admin_form', $data);
    }

    public function update($id)
    {
        $model = new AdminModel();
        $admin = $model->find($id);

        $updateData = [
            'name' => $this->request->getPost('name'),
            'email' => $this->request->getPost('email'),
            'status' => $this->request->getPost('status')
        ];

        // Update password only if provided
        $password = $this->request->getPost('password');
        if(!empty($password)){
            $updateData['password'] = password_hash($password, PASSWORD_DEFAULT);
        }

        if($model->update($id, $updateData)){
            session()->setFlashdata('success','Admin updated successfully');
        }else{
            session()->setFlashdata('error','Failed to update admin');
        }

        return redirect()->to(base_url('admin/admins'));
    }

    public function delete($id)
    {
        $model = new AdminModel();
        if($model->delete($id)){
            session()->setFlashdata('success','Admin deleted successfully');
        }else{
            session()->setFlashdata('error','Failed to delete admin');
        }
        return redirect()->to(base_url('admin/admins'));
    }

/**
 * Change admin password by email
 */
public function changePasswordByEmail()
{
    $email       = $this->request->getPost('email');
    $newPassword = $this->request->getPost('new_password');

    $adminModel = new AdminModel();

    $admin = $adminModel->where('email', $email)->first();

    if (!$admin) {
        session()->setFlashdata('error', 'No admin found with this email.');
        return redirect()->back();
    }

    $adminModel->update($admin['id'], [
        'password' => password_hash($newPassword, PASSWORD_DEFAULT)
    ]);

    session()->setFlashdata('success', 'Password updated successfully.');
    return redirect()->back();
}

}
