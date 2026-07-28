<x-public.layout.app :title="__('category.plural')">
    <h1 class="mb-6 text-2xl font-semibold">{{ __('category.plural') }}</h1>

    @if ($categories->isEmpty())
        <p class="text-muted-foreground">{{ __('public.categories.empty') }}</p>
    @else
        <div class="grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-4">
            @foreach ($categories as $category)
                <a
                    href="{{ route('public.categories.show', $category) }}"
                    x-target.push="main-content"
                    class="rounded-2xl border border-border bg-card p-6 text-center transition-shadow hover:shadow-md"
                >
                    <span class="block font-medium">{{ $category->name }}</span>
                    <span class="mt-1 block text-sm text-muted-foreground">
                        {{ trans_choice('public.categories.video_count', $category->videos_count, ['count' => $category->videos_count]) }}
                    </span>
                </a>
            @endforeach
        </div>
    @endif
</x-public.layout.app>
