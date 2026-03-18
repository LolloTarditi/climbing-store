<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;

class CatalogController extends Controller{

   
    public function catalog(){
        $viewData = [];
        $viewData['title'] = 'My website';
        $viewData['subtitle'] = 'my e-commerce';
        $viewData['content'] = 'content';
        $viewData['products'] = Product::All();
        return view('Products.Catalog')->with('viewData',$viewData);
    }

    public function detailProduct($id){
        $viewData = [];
        $viewData['title'] = 'My website';
        $viewData['subtitle'] = 'my e-commerce';
        $viewData['content'] = 'content';
        $viewData['product'] = Product::findOrFail($id);
        return View('Products.ProductDetail')->with('viewData',$viewData);
    }

}