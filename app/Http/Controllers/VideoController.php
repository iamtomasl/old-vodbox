<?php

namespace App\Http\Controllers;

use App\Enums\VideoStatus;
use App\Models\Video;
use Illuminate\Http\Request;
use Illuminate\View\View;

class VideoController extends Controller
{
    public function show(Video $video): View
    {
        if ($video->status !== VideoStatus::Ready) {
            abort(404);
        }

        $video->load(['category', 'people']);

        $relatedVideos = Video::query()
            ->with('category')
            ->where('status', VideoStatus::Ready)
            ->where('category_id', $video->category_id)
            ->where('id', '!=', $video->id)
            ->latest()
            ->limit(6)
            ->get();

        return view('public.videos.show', compact('video', 'relatedVideos'));
    }
}
