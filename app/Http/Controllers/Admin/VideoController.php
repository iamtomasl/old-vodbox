<?php

namespace App\Http\Controllers\Admin;

use App\Datatable\Action;
use App\Datatable\Datatable;
use App\Datatable\TextColumn;
use App\Enums\VideoStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Video\CreateRequest;
use App\Http\Requests\Admin\Video\DestroyRequest;
use App\Http\Requests\Admin\Video\EditRequest;
use App\Http\Requests\Admin\Video\IndexRequest;
use App\Http\Requests\Admin\Video\RetryRequest;
use App\Http\Requests\Admin\Video\StoreRequest;
use App\Http\Requests\Admin\Video\UpdateRequest;
use App\Jobs\TranscodeVideo;
use App\Models\Category;
use App\Models\Person;
use App\Models\Video;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class VideoController extends Controller
{
    public function index(IndexRequest $request): View
    {
        $datatable = Datatable::make()
            ->query(Video::query()->with('category'))
            ->columns([
                TextColumn::make('title'),
                TextColumn::make('category.name')->label(__('category.singular')),
                TextColumn::make('status')
                    ->label(__('video.status'))
                    ->badge()
                    ->color(fn ($state) => $state->color())
                    ->formatStateUsing(fn ($state) => $state->label()),
            ])
            ->headerActions([
                Action::make('create')
                    ->variant('primary')
                    ->label(__('common.create'))
                    ->icon('lucide-plus')
                    ->url(route('admin.videos.create')),
            ])
            ->recordActions([
                Action::make('retry')
                    ->label(__('video.retry'))
                    ->icon('lucide-rotate-cw')
                    ->iconButton()
                    ->method('POST')
                    ->visible(fn ($video) => $video->status === VideoStatus::Failed)
                    ->url(fn ($video) => route('admin.videos.retry', $video)),

                Action::make('edit')
                    ->label(__('common.edit'))
                    ->icon('lucide-pencil')
                    ->iconButton()
                    ->url(fn ($video) => route('admin.videos.edit', $video)),

                Action::make('delete')
                    ->label(__('common.delete'))
                    ->icon('lucide-trash-2')
                    ->iconButton()
                    ->variant('destructive')
                    ->method('DELETE')
                    ->url(fn ($video) => route('admin.videos.destroy', $video))
                    ->requiresConfirmation(__('video.confirm_delete')),
            ])
            ->heading(__('video.plural'))
            ->description(__('video.index_description'))
            ->emptyStateHeading(__('video.empty_heading'))
            ->emptyStateDescription(__('video.empty_description'))
            ->emptyStateIcon('lucide-film')
            ->perPage($request->integer('per_page', 10));

        return view('admin.videos.index', compact('datatable'));
    }

    public function create(CreateRequest $request): View
    {
        $categories = Category::orderBy('name')->get();
        $people = Person::orderBy('name')->get();

        return view('admin.videos.create', compact('categories', 'people'));
    }

    public function store(StoreRequest $request): RedirectResponse
    {
        try {
            $video = Video::create($request->safe()->only(['title', 'description', 'category_id']));

            $extension = $request->file('video')->extension();
            $path = $request->file('video')->storeAs((string) $video->id, "original.{$extension}", 'videos');

            $video->update(['source_path' => $path]);
            $video->people()->sync($request->validated('people', []));

            TranscodeVideo::dispatch($video);
        } catch (\Throwable $e) {
            report($e);

            return back()
                ->withInput()
                ->with('error', __('common.something_went_wrong'));
        }

        return redirect()
            ->route('admin.videos.index')
            ->with('success', __('video.created'));
    }

    public function edit(EditRequest $request, Video $video): View
    {
        $categories = Category::orderBy('name')->get();
        $people = Person::orderBy('name')->get();
        $selectedPeople = $video->people()->pluck('people.id')->all();

        return view('admin.videos.edit', compact('video', 'categories', 'people', 'selectedPeople'));
    }

    public function update(UpdateRequest $request, Video $video): RedirectResponse
    {
        try {
            $video->update($request->safe()->only(['title', 'description', 'category_id']));
            $video->people()->sync($request->validated('people', []));
        } catch (\Throwable $e) {
            report($e);

            return back()
                ->withInput()
                ->with('error', __('common.something_went_wrong'));
        }

        return redirect()
            ->route('admin.videos.index')
            ->with('success', __('video.updated'));
    }

    public function destroy(DestroyRequest $request, Video $video): RedirectResponse
    {
        try {
            Storage::disk('videos')->deleteDirectory((string) $video->id);
            $video->delete();
        } catch (\Throwable $e) {
            report($e);

            return back()->with('error', __('common.something_went_wrong'));
        }

        return redirect()
            ->route('admin.videos.index')
            ->with('success', __('video.deleted'));
    }

    public function retry(RetryRequest $request, Video $video): RedirectResponse
    {
        if ($video->status !== VideoStatus::Failed) {
            return back()->with('error', __('video.retry_not_allowed'));
        }

        try {
            TranscodeVideo::dispatch($video);
        } catch (\Throwable $e) {
            report($e);

            return back()->with('error', __('common.something_went_wrong'));
        }

        return back()->with('success', __('video.retry_dispatched'));
    }
}
