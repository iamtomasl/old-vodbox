<x-public.layout.app :title="$category->name">
    <h1 class="mb-6 text-2xl font-semibold">{{ $category->name }}</h1>

    @if ($videos->isEmpty())
        <p class="text-muted-foreground">{{ __('public.categories.no_videos') }}</p>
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
</x-public.layout.app>
