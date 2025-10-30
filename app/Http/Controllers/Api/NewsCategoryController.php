<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\NewsCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Exception;

class NewsCategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        try {
            $categories = NewsCategory::all()->map(function ($category) {
                // Add full image URL if image exists
                $category->image_url = $category->image 
                    ? asset('storage/categories/' . $category->image)
                    : null;
                return $category;
            });

            return response()->json($categories);
        } catch (\Throwable $e) {
            return response()->json([
                'message' => 'Failed to fetch categories.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'name' => 'required|string|max:255|unique:news_categories,name',
                'description' => 'nullable|string|max:1000',
                'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            ]);

            $imageName = null;
            if ($request->hasFile('image')) {
                // Store only the filename
                $imageName = Str::random(10) . '.' . $request->file('image')->getClientOriginalExtension();
                $request->file('image')->storeAs('categories', $imageName, 'public');
            }

            $category = NewsCategory::create([
                'name' => $validated['name'],
                'description' => $validated['description'] ?? null,
                'image' => $imageName,
            ]);

            return response()->json([
                'message' => 'Category created successfully.',
                'category' => $category
            ], 201);
        } catch (ValidationException $ve) {
            return response()->json([
                'message' => 'Validation failed.',
                'errors' => $ve->errors()
            ], 422);
        } catch (\Throwable $e) {
            return response()->json([
                'message' => 'Failed to create category.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        try {
            $category = NewsCategory::find($id);

            if (!$category) {
                return response()->json(['message' => 'Category not found.'], 404);
            }

            $category->image_url = $category->image 
                ? asset('storage/categories/' . $category->image)
                : null;

            return response()->json($category, 200);
        } catch (\Throwable $e) {
            return response()->json([
                'message' => 'Failed to fetch category.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, NewsCategory $newsCategory)
    {
        try {
            $validated = $request->validate([
                'name' => 'sometimes|string|max:255|unique:news_categories,name,' . $newsCategory->id,
                'description' => 'sometimes|nullable|string|max:1000',
                'image' => 'sometimes|nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            ]);

            // ✅ Check if image is uploaded
            if ($request->hasFile('image')) {
                $imageName = \Illuminate\Support\Str::random(10) . '.' . $request->file('image')->getClientOriginalExtension();
                $request->file('image')->storeAs('categories', $imageName, 'public');
                $newsCategory->image = $imageName;
            }
            // return $request->hasFile('image');

            // ✅ Only update provided fields
            $newsCategory->update([
                'name' => $validated['name'] ?? $newsCategory->name,
                'description' => $validated['description'] ?? $newsCategory->description,
                'image' => $newsCategory->image,
            ]);

            return response()->json([
                'message' => 'Category updated successfully.',
                'category' => $newsCategory
            ]);
        } catch (ValidationException $ve) {
            return response()->json([
                'message' => 'Validation failed.',
                'errors' => $ve->errors()
            ], 422);
        } catch (\Throwable $e) {
            return response()->json([
                'message' => 'Failed to update category.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(NewsCategory $newsCategory)
    {
        try {
            $newsCategory->delete();

            return response()->json(['message' => 'Category deleted successfully.']);
        } catch (\Throwable $e) {
            return response()->json([
                'message' => 'Failed to delete category.',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
