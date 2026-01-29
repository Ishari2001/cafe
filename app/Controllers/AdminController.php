<?php

namespace App\Controllers;

class AdminController extends BaseController
{
    public function dashboard()
    {
        return view('admin/dashboard');
    }

    // public function menu()
    // {
    //     return view('admin/menu');
    // }

   
   
    public function reports()
    {
        return view('admin/sales');
    }
}
