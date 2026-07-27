@props(['datatable', 'id' => 'datatable'])

@php
    use App\Datatable\Datatable;

    /** @var Datatable $datatable */
    $columns = collect($datatable->getColumns())->filter->isVisible()->values();
    $records = $datatable->getRecords();
    $heading = $datatable->getHeading();
    $description = $datatable->getDescription();
    $headerActions = collect($datatable->getHeaderActions())->filter->isVisible()->values();
    $recordActions = collect($datatable->getRecordActions());
@endphp

<x-admin.card id="{{ $id }}" class="py-0! gap-0! has-data-[slot=empty]:py-(--card-spacing)!">
    @if ($heading || $description || $headerActions->isNotEmpty())
        <x-admin.card.header class="border-b pt-(--card-spacing)">
            @if ($heading)
                <x-admin.card.title>{{ $heading }}</x-admin.card.title>
            @endif
            @if ($description)
                <x-admin.card.description>{{ $description }}</x-admin.card.description>
            @endif

            @if ($headerActions->isNotEmpty())
                <x-admin.card.action>
                    <div class="flex items-center gap-2">
                        @foreach ($headerActions as $action)
                            @if ($action->getMethod() === 'GET')
                                <x-admin.button
                                    variant="{{ $action->getVariant() }}"
                                    :size="$action->isIconButton() ? 'icon-sm' : 'sm'"
                                    :href="$action->getUrl()"
                                    aria-label="{{ $action->getLabel() }}"
                                    x-target.push="main-content"
                                >
                                    @if ($action->getIcon())
                                        <x-dynamic-component :component="$action->getIcon()" data-icon="inline-start" />
                                    @endif
                                    @unless ($action->isIconButton())
                                        {{ $action->getLabel() }}
                                    @endunless
                                </x-admin.button>
                            @else
                                <form
                                    method="POST"
                                    action="{{ $action->getUrl() }}"
                                    x-target.push="main-content"
                                    @if ($action->isConfirmationRequired())
                                        @ajax:before="confirm('{{ addslashes($action->getConfirmationMessage()) }}') || $event.preventDefault()"
                                    @endif
                                >
                                    @csrf
                                    @method($action->getMethod())
                                    <x-admin.button
                                        type="submit"
                                        variant="{{ $action->getVariant() }}"
                                        :size="$action->isIconButton() ? 'icon-sm' : 'sm'"
                                        aria-label="{{ $action->getLabel() }}"
                                    >
                                        @if ($action->getIcon())
                                            <x-dynamic-component :component="$action->getIcon()" data-icon="inline-start" />
                                        @endif
                                        @unless ($action->isIconButton())
                                            {{ $action->getLabel() }}
                                        @endunless
                                    </x-admin.button>
                                </form>
                            @endif
                        @endforeach
                    </div>
                </x-admin.card.action>
            @endif
        </x-admin.card.header>
    @endif

    @if ($records->isEmpty())
        <x-admin.card.content>
            <x-admin.empty>
                <x-admin.empty.header>
                    <x-admin.empty.media variant="icon">
                        <x-dynamic-component :component="$datatable->getEmptyStateIcon()" />
                    </x-admin.empty.media>
                    <x-admin.empty.title>{{ $datatable->getEmptyStateHeading() }}</x-admin.empty.title>
                    @if ($datatable->getEmptyStateDescription())
                        <x-admin.empty.description>{{ $datatable->getEmptyStateDescription() }}</x-admin.empty.description>
                    @endif
                </x-admin.empty.header>
            </x-admin.empty>
        </x-admin.card.content>
    @else
        <x-admin.card.content class="p-0!">
            <x-admin.table>
                <x-admin.table.header>
                    <x-admin.table.row>
                        @foreach ($columns as $column)
                            <x-admin.table.head
                                class="first:pl-(--card-spacing)! last:pr-(--card-spacing)!"
                            >{{ $column->getLabel() }}</x-admin.table.head>
                        @endforeach

                            @if ($recordActions->isNotEmpty())
                            <x-admin.table.head class="text-right! last:pr-(--card-spacing)!">{{ __('common.actions') }}</x-admin.table.head>
                        @endif
                    </x-admin.table.row>
                </x-admin.table.header>

                <x-admin.table.body>
                    @foreach ($records as $row)
                        <x-admin.table.row>
                            @foreach ($columns as $column)
                                <x-admin.table.cell
                                    class="first:pl-(--card-spacing)! last:pr-(--card-spacing)!"
                                >
                                    @if ($column->isBadge())
                                        <x-admin.badge :variant="$column->getColor($row)">{{ $column->getState($row) }}</x-admin.badge>
                                    @else
                                        {{ $column->getState($row) }}
                                    @endif
                                </x-admin.table.cell>
                            @endforeach

                            @if ($recordActions->isNotEmpty())
                                <x-admin.table.cell class="last:pr-(--card-spacing)!">
                                    <div class="flex items-center justify-end gap-1">
                                        @foreach ($recordActions as $action)
                                            @continue(! $action->isVisible($row))

                                            @if ($action->getMethod() === 'GET')
                                                <x-admin.button
                                                    variant="{{ $action->getVariant() }}"
                                                    :size="$action->isIconButton() ? 'icon-sm' : 'sm'"
                                                    :href="$action->getUrl($row)"
                                                    aria-label="{{ $action->getLabel() }}"
                                                    x-target.push="main-content"
                                                >
                                                    @if ($action->getIcon())
                                                        <x-dynamic-component :component="$action->getIcon()" data-icon="inline-start" />
                                                    @endif
                                                    @unless ($action->isIconButton())
                                                        {{ $action->getLabel() }}
                                                    @endunless
                                                </x-admin.button>
                                            @else
                                                <form
                                                    method="POST"
                                                    action="{{ $action->getUrl($row) }}"
                                                    x-target.push="main-content"
                                                    @if ($action->isConfirmationRequired())
                                                        @ajax:before="confirm('{{ addslashes($action->getConfirmationMessage()) }}') || $event.preventDefault()"
                                                    @endif
                                                >
                                                    @csrf
                                                    @method($action->getMethod())
                                                    <x-admin.button
                                                        type="submit"
                                                        variant="{{ $action->getVariant() }}"
                                                        :size="$action->isIconButton() ? 'icon-sm' : 'sm'"
                                                        aria-label="{{ $action->getLabel() }}"
                                                    >
                                                        @if ($action->getIcon())
                                                            <x-dynamic-component :component="$action->getIcon()" data-icon="inline-start" />
                                                        @endif
                                                        @unless ($action->isIconButton())
                                                            {{ $action->getLabel() }}
                                                        @endunless
                                                    </x-admin.button>
                                                </form>
                                            @endif
                                        @endforeach
                                    </div>
                                </x-admin.table.cell>
                            @endif
                        </x-admin.table.row>
                    @endforeach
                </x-admin.table.body>
            </x-admin.table>
        </x-admin.card.content>
    @endif

        @if ($records->hasPages())
            <x-admin.card.footer class="border-t justify-center pb-(--card-spacing)">
                <x-admin.pagination>
                    <x-admin.pagination.content>
                        <x-admin.pagination.item>
                            <x-admin.pagination.previous
                                :href="$records->onFirstPage() ? null : $records->previousPageUrl()"
                                :disabled="$records->onFirstPage()"
                                x-target.push="{{ $id }}"
                            >{{ __('common.previous') }}</x-admin.pagination.previous>
                        </x-admin.pagination.item>

                        @foreach ($records->getUrlRange(1, $records->lastPage()) as $page => $url)
                            <x-admin.pagination.item>
                                <x-admin.pagination.link
                                    :href="$url"
                                    :is-active="$page === $records->currentPage()"
                                    x-target.push="{{ $id }}"
                                >{{ $page }}</x-admin.pagination.link>
                            </x-admin.pagination.item>
                        @endforeach

                        <x-admin.pagination.item>
                            <x-admin.pagination.next
                                :href="$records->hasMorePages() ? $records->nextPageUrl() : null"
                                :disabled="! $records->hasMorePages()"
                                x-target.push="{{ $id }}"
                            >{{ __('common.next') }}</x-admin.pagination.next>
                        </x-admin.pagination.item>
                    </x-admin.pagination.content>
                </x-admin.pagination>
            </x-admin.card.footer>
        @endif
</x-admin.card>
