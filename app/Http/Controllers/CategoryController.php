<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\CategoryRequest;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): \Inertia\Response
    {
        $categories = Auth::user()->categories()->withCount('contacts')->get();

        return inertia('categories/CategoriesIndex', ['categories' => $categories]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): \Inertia\Response
    {
        return inertia('categories/CategoriesCreate');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(CategoryRequest $request): RedirectResponse
    {
        Auth::user()->categories()->create($request->validated());
        Inertia::flash('success', 'Category created successfully');

        return redirect()->route('categories.index');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Category $category): \Inertia\Response
    {
        Gate::authorize('manageCategories', $category);

        return inertia('categories/CategoriesEdit', ['category' => $category]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(CategoryRequest $request, Category $category): RedirectResponse
    {
        Gate::authorize('manageCategories', $category);
        $category->update($request->validated());
        Inertia::flash('success', 'Category updated successfully');

        return redirect()->route('categories.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Category $category): RedirectResponse
    {
        Gate::authorize('manageCategories', $category);
        $category->delete();
        Inertia::flash('success', 'Category deleted successfully');

        return redirect()->route('categories.index');
    }
}
