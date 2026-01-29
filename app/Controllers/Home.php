<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function index(): string
    {
        return view('welcome_message');
    }

    public function about(): string
    {
       return view('test_view');
    }

      public function user($id): string
    {
        return $id;
    }

    
}
