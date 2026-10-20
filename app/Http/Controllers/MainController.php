<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Slide;
use Illuminate\Http\Request;

class MainController extends Controller
{
    function home(){
        $slides = Slide::all();
        $products = Product::all();
        $featuredProducts = Product::where('is_featured',true)->limit(4)->get();

        return view('home',compact('slides','products','featuredProducts'));
    }
}
