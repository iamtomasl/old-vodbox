<?php

namespace App\Http\Controllers;

use App\Enums\VideoStatus;
use App\Models\Category;
use App\Models\Video;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $latestVideos = Video::query()
            ->where('status', VideoStatus::Ready)
            ->latest()
            ->limit(8)
            ->get();

        $mostViewedVideos = Video::query()
            ->where('status', VideoStatus::Ready)
            ->orderByDesc('views_count')
            ->limit(8)
            ->get();

        $categories = Category::query()
            ->whereHas('videos', fn ($query) => $query->where('status', VideoStatus::Ready))
            ->with(['videos' => function ($query) {
                $query->where('status', VideoStatus::Ready)->latest()->limit(6);
            }])
            ->get();

        return view('public.home', compact('latestVideos', 'mostViewedVideos', 'categories'));
    }
}
