<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\EnrollmentResource;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        Category::whereNotNull('name')->pluck('name');
        return response()->json(Category::all());
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $user = auth()->user()->role->value;
        if($user == 'admin'){
            $request->validate([
                'name' => 'required',
            ]);
            return response()->json([...$request->all(),'slug'=>fake()->slug],201);
        }return ('you cant create enrollment');
    }

    /**
     * Display the specified resource.
     */
    public function show(Category $category)
    {
        $user = auth()->user()->role->value;
        if($user != 'admin'){
            return Category::whereNotNull('name')->pluck('name');
        }return $category;
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Category $category)
    {
        $user = auth()->user()->role->value;
        if($user == 'admin'){
            $request->validate([
                'name' => 'required',
            ]);
            $category->update([...$request->all(),'slug'=>fake()->slug]);
            return response()->json($category);
        }return ('you cant create category');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Category $category)
    {
        $user = auth()->user()->role->value;
        if($user == 'admin'){
            $category->delete();
            return response()->json('category deleted');
        }return ('you cant delete category');
    }
}
