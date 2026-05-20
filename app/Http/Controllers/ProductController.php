<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class ProductController extends Controller
{
    public function home(): View
    {
        return view('home');
    }

    public function index(): View
    {
        return view('products.index');
    }

    public function show(string $slug): View
    {
        return view('products.show', [
            'slug' => $slug,
        ]);
    }
}
