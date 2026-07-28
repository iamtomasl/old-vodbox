<x-public.layout.app :title="$video->title">
    <div class="grid gap-8 lg:grid-cols-3">
        <div class="lg:col-span-2">
            <x-public.aspect-ratio ratio="16/9" class="overflow-hidden rounded-2xl bg-muted">
                <div class="flex h-full w-full items-center justify-center text-muted-foreground">
                    <x-lucide-film class="size-16" />
                </div>
            </x-public.aspect-ratio>

            <h1 class="mt-6 text-2xl font-semibold">{{ $video->title }}</h1>

            <div class="mt-2 flex items-center gap-3 text-sm text-muted-foreground">
                <a href="{{ route('public.categories.show', $video->category) }}" x-target.push="main-content">
                    <x-public.badge variant="secondary">{{ $video->category->name }}</x-public.badge>
                </a>
                <span>{{ trans_choice('public.views_count', $video->views_count, ['count' => $video->views_count]) }}</span>
            </div>

            @if ($video->description)
                <x-public.card class="mt-6">
                    <x-public.card.content>
                        <p class="whitespace-pre-line text-sm text-muted-foreground">{{ $video->description }}</p>
                    </x-public.card.content>
                </x-public.card>
            @endif

            @if ($video->people->isNotEmpty())
                <div class="mt-6">
                    <h2 class="mb-2 text-sm font-medium">{{ __('public.video.people') }}</h2>
                    <div class="flex flex-wrap gap-2">
                        @foreach ($video->people as $person)
                            <a href="{{ route('public.people.show', $person) }}" x-target.push="main-content">
                                <x-public.badge variant="outline">{{ $person->name }}</x-public.badge>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>

        <div>
            @if ($relatedVideos->isNotEmpty())
                <h2 class="mb-4 text-sm font-medium">{{ __('public.video.related') }}</h2>
                <div class="grid grid-cols-2 gap-4 lg:grid-cols-1">
                    @foreach ($relatedVideos as $related)
                        <x-public.video-card :video="$related" />
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</x-public.layout.app>
