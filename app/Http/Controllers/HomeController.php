<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;

class HomeController extends Controller{

    public function index(){
        $viewData = [];
        $viewData['title'] = 'My website';
        $viewData['subtitle'] = 'my e-commerce';
        $viewData['content'] = 'content';
        return view('home.index')->with('viewData',$viewData);
    }

}