<?php

namespace App\Http\Controllers;

use App\Models\Product; // ใช้ Product ตามที่เราวางระบบไว้
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    public function index()
    {
        $products = Product::all();
        return view('products.index', compact('products'));
    }
}