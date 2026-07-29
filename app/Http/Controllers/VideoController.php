<?php

namespace App\Http\Controllers;

use App\Enums\VideoStatus;
use App\Models\Video;
use Illuminate\Http\JsonResponse;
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

    public function recordView(Request $request, Video $video): JsonResponse
    {
        if ($video->status !== VideoStatus::Ready) {
            abort(404);
        }

        $viewed = $request->session()->get('viewed_videos', []);

        if (!in_array($video->id, $viewed, true)) {
            Video::where('id', $video->id)->increment('views_count');

            $viewed[] = $video->id;
            $request->session()->put('viewed_videos', $viewed);
        }

        return response()->json(['success' => 'ok']);
    }
}
