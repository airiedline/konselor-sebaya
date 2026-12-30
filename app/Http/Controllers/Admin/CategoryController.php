<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ReportCategory;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = ReportCategory::orderBy('name')->get();
        return view('admin.categories', compact('categories'));
    }

    public function store(Request $request)
    {
        $data = $request->validate(['name' => 'required|string|max:100', 'description' => 'nullable|string|max:255']);
        ReportCategory::create($data);
        return back()->with('success', 'Kategori ditambahkan.');
    }

    public function update(Request $request, ReportCategory $category)
    {
        $data = $request->validate([
            'name' => 'required|string|max:100',
            'description' => 'nullable|string|max:255',
            'is_active' => 'required|boolean',
        ]);
        $category->update($data);
        return back()->with('success', 'Kategori diperbarui.');
    }
}