<?php

namespace App\Http\Controllers;

use App\Enums\VideoStatus;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function index(): View
    {
        $categories = Category::query()
            ->withCount(['videos' => fn ($query) => $query->where('status', VideoStatus::Ready)])
            ->orderBy('name')
            ->get();

        return view('public.categories.index', compact('categories'));
    }

    public function show(Category $category): View
    {
        $videos = $category->videos()
            ->where('status', VideoStatus::Ready)
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('public.categories.show', compact('category', 'videos'));
    }
}
