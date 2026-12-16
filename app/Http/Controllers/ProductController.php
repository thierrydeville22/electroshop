<?php

namespace App\Http\Controllers;

use App\Models\Chip;
use App\Models\Product;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index():View
    {
       $categories = Chip::all();

       $products = User::all();

       return view('pages.shop.product', compact('categories', 'products'));
     }

    public function show()
    {

  }


}
