<?php

namespace App\Http\Controllers;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index() { return view('admin.categories', ['categories' => Category::withCount('events')->get()]); }
    public function store(Request $r)
    {
        Category::create($r->validate(['name' => 'required|max:100|unique:categories']));
        return back()->with('ok', 'Catégorie ajoutée.');
    }
    public function update(Request $r, Category $category)
    {
        $category->update($r->validate(['name' => 'required|max:100|unique:categories,name,'.$category->id]));
        return back()->with('ok', 'Catégorie modifiée.');
    }
    public function destroy(Category $category)
    {
        if ($category->events()->exists()) return back()->withErrors('Cette catégorie contient des événements.');
        $category->delete();
        return back()->with('ok', 'Catégorie supprimée.');
    }
}
