<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\SiteSetting;

class AuthorController extends Controller
{
    public function index()
    {
        $author = SiteSetting::getAuthorPage();

        $books = !empty($author['show_works'])
            ? Product::where('category', 'novel')
                ->published()
                ->whereNull('parent_id')
                ->orderBy('order_index')
                ->get()
            : collect();

        return view('author.index', compact('books', 'author'));
    }
}
