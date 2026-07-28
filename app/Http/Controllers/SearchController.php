<?php

namespace App\Http\Controllers;

use App\Models\Person;
use App\Models\Video;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\View\View;

class SearchController extends Controller
{
    public function __invoke(Request $request): View
    {
        $query = trim((string) $request->input('q', ''));

        if (empty($query)) {
            $empty = fn () => new LengthAwarePaginator([], 0, 12);

            return view('public.search', [
                'query' => $query,
                'videos' => $empty(),
                'people' => $empty(),
            ]);
        }

        $videos = Video::search($query)
            ->query(fn ($q) => $q->with('category'))
            ->paginate(12, 'video_page');

        $people = Person::search($query)->paginate(12, 'person_page');

        return view('public.search', compact('query', 'videos', 'people'));
    }
}
