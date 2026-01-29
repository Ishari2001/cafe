<?php

namespace App\Controllers;

use App\Models\CategoryModel;

class CategoryController extends BaseController
{
    protected $categoryModel;

    public function __construct()
    {
        $this->categoryModel = new CategoryModel();
    }

    // Fetch all categories and pass to the menu page
    public function index()
    {
        $data['categories'] = $this->categoryModel->findAll();
        echo view('cafe/menu', $data);
    }
}
