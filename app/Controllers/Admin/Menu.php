<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\CategoryModel;
use App\Models\ItemModel;

class Menu extends BaseController
{
    public function index()
    {
        $categoryModel = new CategoryModel();
        $itemModel     = new ItemModel();

        $search = $this->request->getGet('search');

        $items = $itemModel
            ->select('items.*, categories.name as category_name')
            ->join('categories', 'categories.id = items.category_id', 'left');

        if ($search) {
            $items->like('items.name', $search);
        }

        $data = [
            'categories' => $categoryModel->findAll(),
            'items'      => $items->findAll(),
            'search'     => $search
        ];

        return view('admin/menu', $data);
    }

    // ---------- CATEGORY ----------
    public function saveCategory()
    {
        (new CategoryModel())->insert([
            'name'        => $this->request->getPost('name'),
            'description' => $this->request->getPost('description')
        ]);

        return redirect()->back()->with('success', 'Category added');
    }

    public function updateCategory($id)
    {
        (new CategoryModel())->update($id, [
            'name'        => $this->request->getPost('name'),
            'description' => $this->request->getPost('description')
        ]);

        return redirect()->back()->with('success', 'Category updated');
    }

    public function deleteCategory($id)
    {
        (new CategoryModel())->delete($id);
        return redirect()->back()->with('success', 'Category deleted');
    }

    // ---------- ITEMS ----------
    public function saveItem()
    {
        $itemModel = new ItemModel();
        $file = $this->request->getFile('image');

        $imageName = null;
        if ($file && $file->isValid()) {
            $imageName = $file->getRandomName();
            $file->move(FCPATH.'uploads', $imageName);
        }

        $itemModel->insert([
            'name'        => $this->request->getPost('name'),
            'category_id' => $this->request->getPost('category_id'),
            'price'       => $this->request->getPost('price'),
            'description' => $this->request->getPost('description'),
            'available'   => $this->request->getPost('available'),
            'image'       => $imageName
        ]);

        return redirect()->back()->with('success', 'Item added');
    }

    public function updateItem($id)
    {
        $itemModel = new ItemModel();
        $file = $this->request->getFile('image');

        $data = [
            'name'        => $this->request->getPost('name'),
            'category_id' => $this->request->getPost('category_id'),
            'price'       => $this->request->getPost('price'),
            'description' => $this->request->getPost('description'),
            'available'   => $this->request->getPost('available')
        ];

        if ($file && $file->isValid()) {
            $imageName = $file->getRandomName();
            $file->move(FCPATH.'uploads', $imageName);
            $data['image'] = $imageName;
        }

        $itemModel->update($id, $data);

        return redirect()->back()->with('success', 'Item updated');
    }

    public function deleteItem($id)
    {
        (new ItemModel())->delete($id);
        return redirect()->back()->with('success', 'Item deleted');
    }
}
