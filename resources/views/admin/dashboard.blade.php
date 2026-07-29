<x-admin.layout.app :title="__('admin.nav.dashboard')">
    <div class="grid gap-4 sm:grid-cols-3">
        <x-admin.card>
            <x-admin.card.header class="border-b pt-(--card-spacing)">
                <x-admin.card.title>{{ __('video.plural') }}</x-admin.card.title>
            </x-admin.card.header>
            <x-admin.card.content>
                <p class="text-2xl font-semibold">{{ $stats['videos'] }}</p>
            </x-admin.card.content>
        </x-admin.card>

        <x-admin.card>
            <x-admin.card.header class="border-b pt-(--card-spacing)">
                <x-admin.card.title>{{ __('category.plural') }}</x-admin.card.title>
            </x-admin.card.header>
            <x-admin.card.content>
                <p class="text-2xl font-semibold">{{ $stats['categories'] }}</p>
            </x-admin.card.content>
        </x-admin.card>

        <x-admin.card>
            <x-admin.card.header class="border-b pt-(--card-spacing)">
                <x-admin.card.title>{{ __('person.plural') }}</x-admin.card.title>
            </x-admin.card.header>
            <x-admin.card.content>
                <p class="text-2xl font-semibold">{{ $stats['people'] }}</p>
            </x-admin.card.content>
        </x-admin.card>
    </div>

    <x-admin.card class="mt-6">
        <x-admin.card.header class="border-b pt-(--card-spacing)">
            <x-admin.card.title>{{ __('admin.dashboard.most_viewed') }}</x-admin.card.title>
        </x-admin.card.header>
        <x-admin.card.content class="p-0!">
            @if ($mostViewed->isEmpty())
                <p class="p-4 text-sm text-muted-foreground">{{ __('admin.dashboard.no_videos') }}</p>
            @else
                <x-admin.table>
                    <x-admin.table.header>
                        <x-admin.table.row>
                            <x-admin.table.head class="first:pl-(--card-spacing)!">{{ __('video.title_field') }}</x-admin.table.head>
                            <x-admin.table.head class="text-right! last:pr-(--card-spacing)!">{{ __('video.status') }}</x-admin.table.head>
                        </x-admin.table.row>
                    </x-admin.table.header>
                    <x-admin.table.body>
                        @foreach ($mostViewed as $video)
                            <x-admin.table.row>
                                <x-admin.table.cell class="first:pl-(--card-spacing)!">{{ $video->title }}</x-admin.table.cell>
                                <x-admin.table.cell class="text-right! last:pr-(--card-spacing)!">
                                    {{ trans_choice('public.views_count', $video->views_count, ['count' => $video->views_count]) }}
                                </x-admin.table.cell>
                            </x-admin.table.row>
                        @endforeach
                    </x-admin.table.body>
                </x-admin.table>
            @endif
        </x-admin.card.content>
    </x-admin.card>
</x-admin.layout.app>
