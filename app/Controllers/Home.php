<?php
namespace App\Controllers;

use App\Models\BlogModel;

class Home extends BaseController
{
    public function index()
    {
        $blogModel = new BlogModel();
        $data['blogs'] = $blogModel->orderBy('id', 'DESC')->findAll();
        
        return view('frontend/home', $data);
    }
}
