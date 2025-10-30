<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\NewsArticle;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Exception;

class NewsArticlesController extends Controller
{
    /**
     * Display all news articles.
     */
    public function index()
    {
        try {
            $articles = NewsArticle::with(['category', 'author'])
                ->latest()
                ->get()
                ->map(function ($article) {
                    $article->image_url = $article->image_url
                        ? asset('storage/news/' . $article->image_url)
                        : null;
                    return $article;
                });

            return response()->json($articles, 200);
        } catch (Exception $e) {
            return response()->json([
                'message' => 'Failed to fetch articles',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Store a new article.
     */
    public function store(Request $request)
    {
        try {
            // ✅ Will automatically throw ValidationException if invalid
            $validated = $request->validate([
                'title'        => 'required|string|max:255',
                'content'      => 'required|string',
                'category_id'  => 'required|exists:news_categories,id',
                'author_id'    => 'required|exists:users,id',
                'status'       => 'nullable|in:draft,published,archived',
                'published_at' => 'nullable|date',
                'image'        => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            ]);

            $imageName = null;

            if ($request->hasFile('image')) {
                $imageName = Str::random(10) . '.' . $request->file('image')->getClientOriginalExtension();
                $request->file('image')->storeAs('news', $imageName, 'public');
            }

            $article = NewsArticle::create([
                'title'        => $validated['title'],
                'slug'         => Str::slug($validated['title']),
                'content'      => $validated['content'],
                'image_url'    => $imageName,
                'category_id'  => $validated['category_id'],
                'author_id'    => $validated['author_id'],
                'status'       => $validated['status'] ?? 'draft',
                'published_at' => $validated['published_at'] ?? null,
            ]);

            return response()->json([
                'message' => 'Article created successfully',
                'data' => $article
            ], 201);

        } catch (ValidationException $e) {
            // ✅ Return validation errors as JSON
            return response()->json([
                'message' => 'Validation failed',
                'errors' => $e->errors(),
            ], 422);

        } catch (Exception $e) {
            return response()->json([
                'message' => 'Failed to create article',
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ], 500);
        }
    }

    /**
     * Display a single article.
     */
    public function show($id)
    {
        try {
            $article = NewsArticle::with(['category', 'author'])->find($id);

            if (!$article) {
                return response()->json(['message' => 'Article not found'], 404);
            }

            $article->image_url = $article->image_url ? asset('storage/news/' . $article->image_url) : null;

            return response()->json($article, 200);
        } catch (Exception $e) {
            return response()->json(['message' => 'Failed to fetch article', 'error' => $e->getMessage()], 500);
        }
    }

    /**
     * Update an existing article.
     */
    public function update(Request $request, $id)
    {
        try {
            $article = NewsArticle::find($id);

            if (!$article) {
                return response()->json(['message' => 'Article not found'], 404);
            }

            $validator = Validator::make($request->all(), [
                'title'        => 'sometimes|required|string|max:255',
                'content'      => 'sometimes|required|string',
                'category_id'  => 'sometimes|required|exists:news_categories,id',
                'author_id'    => 'sometimes|required|exists:users,id',
                'status'       => 'sometimes|required|in:draft,published,archived',
                'published_at' => 'nullable|date',
                'image'        => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            ]);

            if ($validator->fails()) {
                return response()->json(['errors' => $validator->errors()], 422);
            }

            // Handle new image upload
            if ($request->hasFile('image')) {
                if ($article->image_url && Storage::exists('public/news/' . $article->image_url)) {
                    Storage::delete('public/news/' . $article->image_url);
                }

                $filename = time() . '_' . Str::random(8) . '.' . $request->file('image')->getClientOriginalExtension();
                $request->file('image')->storeAs('public/news', $filename);
                $article->image_url = $filename;
            }

            $article->update([
                'title'        => $request->title ?? $article->title,
                'slug'         => $request->title ? Str::slug($request->title) : $article->slug,
                'content'      => $request->content ?? $article->content,
                'category_id'  => $request->category_id ?? $article->category_id,
                'author_id'    => $request->author_id ?? $article->author_id,
                'status'       => $request->status ?? $article->status,
                'published_at' => $request->published_at ?? $article->published_at,
            ]);

            return response()->json([
                'message' => 'Article updated successfully',
                'data' => $article
            ], 200);
        } catch (Exception $e) {
            return response()->json(['message' => 'Failed to update article', 'error' => $e->getMessage()], 500);
        }
    }

    /**
     * Delete an article.
     */
    public function destroy($id)
    {
        try {
            $article = NewsArticle::find($id);

            if (!$article) {
                return response()->json(['message' => 'Article not found'], 404);
            }

            if ($article->image_url && Storage::exists('public/news/' . $article->image_url)) {
                Storage::delete('public/news/' . $article->image_url);
            }

            $article->delete();

            return response()->json(['message' => 'Article deleted successfully'], 200);
        } catch (Exception $e) {
            return response()->json(['message' => 'Failed to delete article', 'error' => $e->getMessage()], 500);
        }
    }
}
