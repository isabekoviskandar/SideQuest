<?php

namespace App\Services;

use App\Http\Requests\CreateCategoryRequest;
use App\Http\Requests\UpdateCategoryRequest;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class CategoryService
{
    public function index(Request $request)
    {
        $categories = Category::query()
            ->when(
                $request->status,
                fn ($q, $status) => $q->where('status', $status),
            )
            ->latest()
            ->paginate(20);

        return response()->json([
            'categories' => $categories,
        ]);
    }

    public function show($id)
    {
        $category = Category::findOrFail($id);

        return response()->json([
            'category' => $category,
        ]);
    }

    public function store(CreateCategoryRequest $request)
    {
        $data = $request->validated();
        $data['slug'] = $data['slug'] ?? $this->uniqueSlug($data['name_en']);

        if ($request->hasFile('cover_image')) {
            $data['cover_image'] = $request
                ->file('cover_image')
                ->store('categories', 'public');
        }

        $category = Category::create($data);

        return response()->json([
            'category' => $category,
        ], 201);
    }

    public function update(UpdateCategoryRequest $request, $id)
    {
        $data = $request->validated();

        $category = Category::findOrFail($id);

        if ($request->hasFile('cover_image')) {
            if ($category->cover_image) {
                Storage::disk('public')->delete($category->cover_image);
            }
            $data['cover_image'] = $request
                ->file('cover_image')
                ->store('categories', 'public');
        }

        $category->update($data);

        return response()->json([
            'category' => $category,
        ]);
    }

    public function destroy($id)
    {
        $category = Category::findOrFail($id);

        if ($category->cover_image) {
            Storage::disk('public')->delete($category->cover_image);
        }

        $category->delete();

        return response()->noContent();
    }

    private function uniqueSlug(string $name): string
    {
        $slug = Str::slug($name);
        $original = $slug;
        $i = 2;

        while (Category::where('slug', $slug)->exists()) {
            $slug = "{$original}-{$i}";
            $i++;
        }

        return $slug;
    }
}
