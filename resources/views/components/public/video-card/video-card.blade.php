@props(['video'])

<a
    href="{{ route('public.videos.show', $video) }}"
    x-target.push="main-content"
    class="group block"
>
    <x-public.card class="h-full! transition-shadow! group-hover:shadow-md!">
        <x-public.card.content class="p-0!">
            <x-public.aspect-ratio ratio="16/9" class="overflow-hidden! rounded-t-2xl! bg-muted!">
                <div class="flex h-full w-full items-center justify-center text-muted-foreground">
                    <x-lucide-film class="size-10" />
                </div>
            </x-public.aspect-ratio>
        </x-public.card.content>

        <x-public.card.header class="pt-4!">
            <x-public.card.title class="line-clamp-2!">{{ $video->title }}</x-public.card.title>
        </x-public.card.header>

        <x-public.card.footer class="flex! items-center! justify-between! gap-2! pt-0!">
            <x-public.badge variant="secondary">{{ $video->category->name }}</x-public.badge>
            <span class="text-xs text-muted-foreground">
                {{ trans_choice('public.views_count', $video->views_count, ['count' => $video->views_count]) }}
            </span>
        </x-public.card.footer>
    </x-public.card>
</a>
