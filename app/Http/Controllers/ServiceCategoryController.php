<?php

namespace App\Http\Controllers;

use App\Models\ServiceCategory;
use Illuminate\Http\Request;

class ServiceCategoryController extends Controller
{
    public function index()
    {
        $categories = ServiceCategory::latest()->paginate(10);
        return view('categories.index', compact('categories'));
    }

    public function create()
    {
        return view('categories.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:services_categories,name',
            'description' => 'nullable|string',
        ]);

        ServiceCategory::create($request->all());

        return redirect()->route('categories.index')
            ->with('success', 'Category created!');
    }

    public function edit(ServiceCategory $category)
    {
        return view('categories.edit', compact('category'));
    }

    public function update(Request $request, ServiceCategory $category)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:services_categories,name,' . $category->id,
            'description' => 'nullable|string',
        ]);

        $category->update($request->all());

        return redirect()->route('categories.index')
            ->with('success', 'Category updated!');
    }

    public function destroy(ServiceCategory $category)
    {
        if ($category->services()->count() > 0) {
            return back()->withErrors(['name' => 'Cannot delete: category has services.']);
        }

        $category->delete();
        return back()->with('success', 'Category deleted!');
    }

    public function show(ServiceCategory $category)
    {
        $category->load('services');
        return view('categories.show', compact('category'));
    }
}