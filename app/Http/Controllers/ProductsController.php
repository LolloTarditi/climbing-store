<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;

class ProductsController extends Controller
{
    public function allProducts()
    {
        $viewData = [];
        $products = Product::all();
    }

    public function detailProduct($id)
    {
        $viewData = [];
        $product = Product::find($id);
        $viewData["product"] = $product;

    }
}