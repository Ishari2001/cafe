<?php  

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\ItemModel;
use App\Models\CategoryModel;
use App\Models\PromotionModel;
use App\Models\SettingsModel;

class CafeController extends BaseController
{
    /**
     * Home page
     */
    public function index()
    {
        $categoryModel  = new CategoryModel();
        $itemModel      = new ItemModel();
        $promotionModel = new PromotionModel();
        $settingsModel  = new SettingsModel();

        // Fetch settings safely
        $settings = $settingsModel->first();
        if (!$settings) {
            $settings = [
                'site_name' => 'Café Aroma',
                'logo'      => ''
            ];
        }

        // Fetch categories
        $categories = $categoryModel->orderBy('name','ASC')->findAll();

        // Fetch items
        $items = $itemModel
                    ->select('items.*, categories.name AS category_name')
                    ->join('categories','categories.id = items.category_id','left')
                    ->where('items.available',1)
                    ->findAll();

        // Fetch active promotions
        $promotions = $promotionModel
                        ->where('is_active',1)
                        ->orderBy('start_date','DESC')
                        ->findAll();

        return view('cafe/home', [
            'settings'   => $settings,
            'categories' => $categories,
            'items'      => $items,
            'promotions' => $promotions
        ]);
    }

    /**
     * Menu page
     */
    public function menu()
    {
        $itemModel     = new ItemModel();
        $categoryModel = new CategoryModel();
        $settingsModel = new SettingsModel();

        // Fetch settings safely
        $settings = $settingsModel->first();
        if (!$settings) {
            $settings = [
                'site_name' => 'Café Aroma',
                'logo'      => ''
            ];
        }

        // Fetch categories
        $categories = $categoryModel->orderBy('name','ASC')->findAll();

        // Fetch items
        $items = $itemModel
                    ->select('items.*, categories.name AS category_name')
                    ->join('categories','categories.id = items.category_id','left')
                    ->where('items.available',1)
                    ->findAll();

        return view('cafe/menu', [
            'settings'   => $settings,
            'categories' => $categories,
            'items'      => $items
        ]);
    }
}
