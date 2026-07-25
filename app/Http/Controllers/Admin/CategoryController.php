<?php

namespace App\Http\Controllers\Admin;

use App\Datatable\Action;
use App\Datatable\Datatable;
use App\Datatable\TextColumn;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Category\CreateRequest;
use App\Http\Requests\Admin\Category\DestroyRequest;
use App\Http\Requests\Admin\Category\EditRequest;
use App\Http\Requests\Admin\Category\IndexRequest;
use App\Http\Requests\Admin\Category\StoreRequest;
use App\Http\Requests\Admin\Category\UpdateRequest;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function index(IndexRequest $request): View
    {
        $datatable = Datatable::make()
            ->query(Category::query())
            ->columns([
                TextColumn::make('name'),
                TextColumn::make('slug'),
            ])
            ->headerActions([
                Action::make('create')
                    ->variant('primary')
                    ->label(__('common.create'))
                    ->icon('lucide-plus')
                    ->url(route('admin.categories.create', ['locale' => app()->getLocale()])),
            ])
            ->recordActions([
                Action::make('edit')
                    ->label(__('common.edit'))
                    ->icon('lucide-pencil')
                    ->iconButton()
                    ->url(fn ($category) => route('admin.categories.edit', ['locale' => app()->getLocale(), 'category' => $category])),

                Action::make('delete')
                    ->label(__('common.delete'))
                    ->icon('lucide-trash-2')
                    ->iconButton()
                    ->variant('destructive')
                    ->method('DELETE')
                    ->url(fn ($category) => route('admin.categories.destroy', ['locale' => app()->getLocale(), 'category' => $category]))
                    ->requiresConfirmation(__('category.confirm_delete')),
            ])
            ->heading(__('category.plural'))
            ->description(__('category.index_description'))
            ->emptyStateHeading(__('category.empty_heading'))
            ->emptyStateDescription(__('category.empty_description'))
            ->emptyStateIcon('lucide-folder-open')
            ->perPage($request->integer('per_page', 10));

        return view('admin.categories.index', compact('datatable'));
    }

    public function create(CreateRequest $request, string $locale): View
    {
        return view('admin.categories.create');
    }

    public function store(StoreRequest $request, string $locale): RedirectResponse
    {
        Category::create($request->validated());

        return redirect()
            ->route('admin.categories.index', ['locale' => $locale])
            ->with('success', __('category.created'));
    }

    public function edit(EditRequest $request, string $locale, Category $category): View
    {
        return view('admin.categories.edit', compact('category'));
    }

    public function update(UpdateRequest $request, string $locale, Category $category): RedirectResponse
    {
        $category->update($request->validated());

        return redirect()
            ->route('admin.categories.index', ['locale' => $locale])
            ->with('success', __('category.updated'));
    }

    public function destroy(DestroyRequest $request, string $locale, Category $category): RedirectResponse
    {
        $category->delete();

        return redirect()
            ->route('admin.categories.index', ['locale' => $locale])
            ->with('success', __('category.deleted'));
    }
}
