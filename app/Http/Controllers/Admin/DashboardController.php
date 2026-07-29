<?php

namespace App\Http\Controllers\Admin;

use App\Enums\VideoStatus;
use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Person;
use App\Models\Video;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'videos' => Video::count(),
            'categories' => Category::count(),
            'people' => Person::count(),
        ];

        $mostViewed = Video::query()
            ->where('status', VideoStatus::Ready)
            ->orderByDesc('views_count')
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact('stats', 'mostViewed'));
    }
}
