<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;   // ← WAJIB ADA!
use App\Models\Document;
use App\Models\Category;

class DashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');  // sekarang BERFUNGSI
    }

    public function index()
    {
        $totalDocuments = Document::count();
        $totalCategories = Category::count();

        $recent = Document::with('category')
            ->latest()
            ->limit(5)
            ->get();

        return view('dashboard', compact(
            'totalDocuments',
            'totalCategories',
            'recent'
        ));
    }
}
