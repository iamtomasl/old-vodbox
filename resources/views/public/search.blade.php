<x-public.layout.app :title="__('public.search.title', ['query' => $query])">
    <h1 class="mb-6 text-2xl font-semibold">
        {{ $query !== '' ? __('public.search.results_for', ['query' => $query]) : __('common.search') }}
    </h1>

    @if ($query === '')
        <p class="text-muted-foreground">{{ __('public.search.empty_query') }}</p>
    @else
        <section class="mb-12">
            <h2 class="mb-4 text-xl font-semibold">{{ __('public.search.videos') }}</h2>

            @if ($videos->isEmpty())
                <p class="text-muted-foreground">{{ __('public.search.no_videos') }}</p>
            @else
                <div class="grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-4">
                    @foreach ($videos as $video)
                        <x-public.video-card :video="$video" />
                    @endforeach
                </div>

                @if ($videos->hasPages())
                    <x-public.pagination class="mt-8">
                        <x-public.pagination.content>
                            <x-public.pagination.item>
                                <x-public.pagination.previous
                                    :href="$videos->onFirstPage() ? null : $videos->previousPageUrl()"
                                    :disabled="$videos->onFirstPage()"
                                    x-target.push="main-content"
                                >{{ __('common.previous') }}</x-public.pagination.previous>
                            </x-public.pagination.item>

                            @foreach ($videos->getUrlRange(1, $videos->lastPage()) as $page => $url)
                                <x-public.pagination.item>
                                    <x-public.pagination.link
                                        :href="$url"
                                        :is-active="$page === $videos->currentPage()"
                                        x-target.push="main-content"
                                    >{{ $page }}</x-public.pagination.link>
                                </x-public.pagination.item>
                            @endforeach

                            <x-public.pagination.item>
                                <x-public.pagination.next
                                    :href="$videos->hasMorePages() ? $videos->nextPageUrl() : null"
                                    :disabled="! $videos->hasMorePages()"
                                    x-target.push="main-content"
                                >{{ __('common.next') }}</x-public.pagination.next>
                            </x-public.pagination.item>
                        </x-public.pagination.content>
                    </x-public.pagination>
                @endif
            @endif
        </section>

        <section>
            <h2 class="mb-4 text-xl font-semibold">{{ __('public.search.people') }}</h2>

            @if ($people->isEmpty())
                <p class="text-muted-foreground">{{ __('public.search.no_people') }}</p>
            @else
                <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($people as $person)
                        <a href="{{ route('public.people.show', $person) }}" x-target.push="main-content">
                            <x-public.card class="h-full transition-shadow hover:shadow-md">
                                <x-public.card.content>
                                    <p class="font-medium">{{ $person->name }}</p>
                                    @if ($person->bio)
                                        <p class="mt-1 text-sm text-muted-foreground">
                                            {{ \Illuminate\Support\Str::limit($person->bio, 100) }}
                                        </p>
                                    @endif
                                </x-public.card.content>
                            </x-public.card>
                        </a>
                    @endforeach
                </div>

                @if ($people->hasPages())
                    <x-public.pagination class="mt-8">
                        <x-public.pagination.content>
                            <x-public.pagination.item>
                                <x-public.pagination.previous
                                    :href="$people->onFirstPage() ? null : $people->previousPageUrl()"
                                    :disabled="$people->onFirstPage()"
                                    x-target.push="main-content"
                                >{{ __('common.previous') }}</x-public.pagination.previous>
                            </x-public.pagination.item>

                            @foreach ($people->getUrlRange(1, $people->lastPage()) as $page => $url)
                                <x-public.pagination.item>
                                    <x-public.pagination.link
                                        :href="$url"
                                        :is-active="$page === $people->currentPage()"
                                        x-target.push="main-content"
                                    >{{ $page }}</x-public.pagination.link>
                                </x-public.pagination.item>
                            @endforeach

                            <x-public.pagination.item>
                                <x-public.pagination.next
                                    :href="$people->hasMorePages() ? $people->nextPageUrl() : null"
                                    :disabled="! $people->hasMorePages()"
                                    x-target.push="main-content"
                                >{{ __('common.next') }}</x-public.pagination.next>
                            </x-public.pagination.item>
                        </x-public.pagination.content>
                    </x-public.pagination>
                @endif
            @endif
        </section>
    @endif
</x-public.layout.app>
