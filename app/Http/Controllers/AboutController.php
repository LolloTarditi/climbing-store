<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AboutController extends Controller{

    public function about(){
        $viewData = [];
        $viewData['title'] = 'About';
        $viewData['subtitle'] = 'About this website';
        $viewData['description'] = 'description...';
        $viewData['content'] = 'content';
        return view('About.About')->with('viewData',$viewData);
    }

}