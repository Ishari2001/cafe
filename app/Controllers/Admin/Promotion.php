<?php
namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\PromotionModel;

class Promotion extends BaseController
{
    protected $promotionModel;

    public function __construct()
    {
        $this->promotionModel = new PromotionModel();
    }

    public function index()
    {
        $data['promotions'] = $this->promotionModel
            ->orderBy('id', 'DESC')
            ->findAll();

        return view('admin/promotion', $data);
    }

    public function save()
    {
        $file = $this->request->getFile('image');
        $imageName = null;

        if ($file && $file->isValid()) {
            $imageName = $file->getRandomName();
            $file->move(FCPATH . 'uploads/promotions', $imageName);
        }

        $this->promotionModel->insert([
            'title'            => $this->request->getPost('title'),
            'promo_code'       => strtoupper($this->request->getPost('promo_code')),
            'discount_percent' => $this->request->getPost('discount_percent'),
            'description'      => $this->request->getPost('description'),
            'image'            => $imageName,
            'start_date'       => $this->request->getPost('start_date'),
            'end_date'         => $this->request->getPost('end_date'),
            'is_active'        => $this->request->getPost('is_active')
        ]);

        return redirect()->to('/admin/promotion')
            ->with('success', 'Promotion added successfully');
    }

    public function update($id)
    {
        $data = [
            'title'            => $this->request->getPost('title'),
            'promo_code'       => strtoupper($this->request->getPost('promo_code')),
            'discount_percent' => $this->request->getPost('discount_percent'),
            'description'      => $this->request->getPost('description'),
            'start_date'       => $this->request->getPost('start_date'),
            'end_date'         => $this->request->getPost('end_date'),
            'is_active'        => $this->request->getPost('is_active')
        ];

        $file = $this->request->getFile('image');
        if ($file && $file->isValid()) {
            $imageName = $file->getRandomName();
            $file->move(FCPATH . 'uploads/promotions', $imageName);
            $data['image'] = $imageName;
        }

        $this->promotionModel->update($id, $data);

        return redirect()->to('/admin/promotion')
            ->with('success', 'Promotion updated successfully');
    }

    public function delete($id)
    {
        $this->promotionModel->delete($id);

        return redirect()->to('/admin/promotion')
            ->with('success', 'Promotion deleted successfully');
    }
}
