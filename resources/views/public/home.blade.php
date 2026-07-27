<x-public.layout.app :title="config('app.name')">
    <div class="space-y-12">
        @if ($latestVideos->isNotEmpty())
            <section>
                <h2 class="mb-4 text-xl font-semibold">{{ __('public.home.latest') }}</h2>
                <div class="grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-4">
                    @foreach ($latestVideos as $video)
                        <x-public.video-card :video="$video" />
                    @endforeach
                </div>
            </section>
        @endif

        @if ($mostViewedVideos->isNotEmpty())
            <section>
                <h2 class="mb-4 text-xl font-semibold">{{ __('public.home.most_viewed') }}</h2>
                <div class="grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-4">
                    @foreach ($mostViewedVideos as $video)
                        <x-public.video-card :video="$video" />
                    @endforeach
                </div>
            </section>
        @endif

        @foreach ($categories as $category)
            <section>
                <div class="mb-4 flex items-center justify-between">
                    <h2 class="text-xl font-semibold">{{ $category->name }}</h2>
                    <a
                        href="{{ route('public.categories.show', $category) }}"
                        x-target.push="main-content"
                        class="text-sm text-muted-foreground hover:text-foreground"
                    >{{ __('public.home.see_all') }}</a>
                </div>
                <div class="grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-4">
                    @foreach ($category->videos as $video)
                        <x-public.video-card :video="$video" />
                    @endforeach
                </div>
            </section>
        @endforeach

        @if ($latestVideos->isEmpty() && $mostViewedVideos->isEmpty())
            <p class="text-center text-muted-foreground">{{ __('public.home.no_videos') }}</p>
        @endif
    </div>
</x-public.layout.app>
