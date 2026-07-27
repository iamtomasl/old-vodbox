<?php

namespace App\Http\Controllers\Admin;

use App\Datatable\Action;
use App\Datatable\Datatable;
use App\Datatable\TextColumn;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Person\CreateRequest;
use App\Http\Requests\Admin\Person\DestroyRequest;
use App\Http\Requests\Admin\Person\EditRequest;
use App\Http\Requests\Admin\Person\IndexRequest;
use App\Http\Requests\Admin\Person\StoreRequest;
use App\Http\Requests\Admin\Person\UpdateRequest;
use App\Models\Person;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class PersonController extends Controller
{
    public function index(IndexRequest $request): View
    {
        $datatable = Datatable::make()
            ->query(Person::query())
            ->columns([
                TextColumn::make('name'),
                TextColumn::make('slug'),
            ])
            ->headerActions([
                Action::make('create')
                    ->variant('primary')
                    ->label(__('common.create'))
                    ->icon('lucide-plus')
                    ->url(route('admin.people.create')),
            ])
            ->recordActions([
                Action::make('edit')
                    ->label(__('common.edit'))
                    ->icon('lucide-pencil')
                    ->iconButton()
                    ->url(fn ($person) => route('admin.people.edit', $person)),

                Action::make('delete')
                    ->label(__('common.delete'))
                    ->icon('lucide-trash-2')
                    ->iconButton()
                    ->variant('destructive')
                    ->method('DELETE')
                    ->url(fn ($person) => route('admin.people.destroy', $person))
                    ->requiresConfirmation(__('person.confirm_delete')),
            ])
            ->heading(__('person.plural'))
            ->description(__('person.index_description'))
            ->emptyStateHeading(__('person.empty_heading'))
            ->emptyStateDescription(__('person.empty_description'))
            ->emptyStateIcon('lucide-user-round')
            ->perPage($request->integer('per_page', 10));

        return view('admin.people.index', compact('datatable'));
    }

    public function create(CreateRequest $request): View
    {
        return view('admin.people.create');
    }

    public function store(StoreRequest $request): RedirectResponse
    {
        try {
            Person::create($request->validated());
        } catch (\Throwable $e) {
            report($e);

            return back()
                ->withInput()
                ->with('error', __('common.something_went_wrong'));
        }

        return redirect()
            ->route('admin.people.index')
            ->with('success', __('person.created'));
    }

    public function edit(EditRequest $request, Person $person): View
    {
        return view('admin.people.edit', compact('person'));
    }

    public function update(UpdateRequest $request, Person $person): RedirectResponse
    {
        try {
            $person->update($request->validated());
        } catch (\Throwable $e) {
            report($e);

            return back()
                ->withInput()
                ->with('error', __('common.something_went_wrong'));
        }

        return redirect()
            ->route('admin.people.index')
            ->with('success', __('person.updated'));
    }

    public function destroy(DestroyRequest $request, Person $person): RedirectResponse
    {
        try {
            $person->delete();
        } catch (\Throwable $e) {
            report($e);

            return back()->with('error', __('common.something_went_wrong'));
        }

        return redirect()
            ->route('admin.people.index')
            ->with('success', __('person.deleted'));
    }
}
