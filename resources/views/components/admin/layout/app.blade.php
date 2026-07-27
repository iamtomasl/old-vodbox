@php
    $sidebarCollapsed = request()->cookie('sidebar_state') === 'collapsed';
    $darkMode = request()->cookie('dark_mode') === 'dark';

    $otherLocale = app()->getLocale() === 'en' ? 'sk' : 'en';
    $otherLocaleLabel = $otherLocale === 'en' ? 'English' : 'Slovensky';
@endphp
<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" class="{{ $darkMode ? 'dark' : '' }}">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title id="page-title" x-sync>{{ $title ?? config('app.name') }}</title>
        <script>
            window.__sidebarCollapsed = @json($sidebarCollapsed);
            window.__darkMode = @json($darkMode);
        </script>
        @vite(['resources/css/admin.css', 'resources/js/app.js'])
    </head>
    <body class="flex min-h-svh w-full">
        <x-admin.sidebar>
            <x-admin.sidebar.header>
                <div class="flex items-center gap-2 px-2 py-1">
                    <span class="text-sm font-semibold">{{ config('app.name') }}</span>
                </div>
            </x-admin.sidebar.header>

            <x-admin.sidebar.content>
                <x-admin.sidebar.group>
                    <x-admin.sidebar.group.label>{{ __('admin.nav.platform') }}</x-admin.sidebar.group.label>
                    <x-admin.sidebar.group.content>
                        <x-admin.sidebar.menu>
                            <x-admin.sidebar.menu.item>
                                <x-admin.sidebar.menu.button
                                    :href="route('admin.dashboard')"
                                    tooltip="{{ __('admin.nav.dashboard') }}"
                                    x-target.push="main-content"
                                >
                                    <x-lucide-layout-dashboard />
                                    <span>{{ __('admin.nav.dashboard') }}</span>
                                </x-admin.sidebar.menu.button>
                            </x-admin.sidebar.menu.item>

                            <x-admin.sidebar.menu.item>
                                <x-admin.sidebar.menu.button
                                    :href="route('admin.videos.index')"
                                    match="/admin/videos"
                                    tooltip="{{ __('video.plural') }}"
                                    x-target.push="main-content"
                                >
                                    <x-lucide-video />
                                    <span>{{ __('video.plural') }}</span>
                                </x-admin.sidebar.menu.button>
                            </x-admin.sidebar.menu.item>

                            <x-admin.sidebar.menu.item>
                                <x-admin.sidebar.menu.button
                                    :href="route('admin.categories.index')"
                                    match="/admin/categories"
                                    tooltip="{{ __('category.plural') }}"
                                    x-target.push="main-content"
                                >
                                    <x-lucide-folder />
                                    <span>{{ __('category.plural') }}</span>
                                </x-admin.sidebar.menu.button>
                            </x-admin.sidebar.menu.item>

                            <x-admin.sidebar.menu.item>
                                <x-admin.sidebar.menu.button
                                    :href="route('admin.people.index')"
                                    match="/admin/people"
                                    tooltip="{{ __('person.plural') }}"
                                    x-target.push="main-content"
                                >
                                    <x-lucide-users />
                                    <span>{{ __('person.plural') }}</span>
                                </x-admin.sidebar.menu.button>
                            </x-admin.sidebar.menu.item>
                        </x-admin.sidebar.menu>
                    </x-admin.sidebar.group.content>
                </x-admin.sidebar.group>
            </x-admin.sidebar.content>

            <x-admin.sidebar.footer>
                <x-admin.sidebar.menu>
                    <x-admin.sidebar.menu.item>
                        <x-admin.sidebar.menu.button
                            type="button"
                            x-data
                            @click="$store.theme.toggle()"
                            tooltip="{{ __('common.toggle_theme') }}"
                        >
                            <template x-if="$store.theme.dark">
                                <x-lucide-sun />
                            </template>
                            <template x-if="! $store.theme.dark">
                                <x-lucide-moon />
                            </template>
                            <span>{{ __('common.toggle_theme') }}</span>
                        </x-admin.sidebar.menu.button>
                    </x-admin.sidebar.menu.item>

                    <x-admin.sidebar.menu.item>
                        <form method="POST" action="{{ route('locale.update', ['locale' => $otherLocale]) }}">
                            @csrf
                            <x-admin.sidebar.menu.button
                                type="submit"
                                tooltip="{{ $otherLocaleLabel }}"
                            >
                                <x-lucide-languages />
                                <span>{{ $otherLocaleLabel }}</span>
                            </x-admin.sidebar.menu.button>
                        </form>
                    </x-admin.sidebar.menu.item>

                    <x-admin.sidebar.menu.item>
                        <form method="POST" action="{{ route('admin.logout') }}">
                            @csrf
                            <x-admin.sidebar.menu.button
                                type="submit"
                                tooltip="{{ __('admin.auth.logout') }}"
                            >
                                <x-lucide-log-out />
                                <span>{{ __('admin.auth.logout') }}</span>
                            </x-admin.sidebar.menu.button>
                        </form>
                    </x-admin.sidebar.menu.item>
                </x-admin.sidebar.menu>
            </x-admin.sidebar.footer>

            <x-admin.sidebar.rail />
        </x-admin.sidebar>

        <div class="flex min-h-svh flex-1 flex-col">
            <header class="flex items-center border-b border-border px-4 py-2">
                <x-admin.sidebar.trigger />
            </header>

            <main id="main-content" class="flex-1 p-6">
                @if (session('success'))
                    <x-admin.alert class="mb-6">
                        <x-lucide-circle-check />
                        <x-admin.alert.description>{{ session('success') }}</x-admin.alert.description>
                    </x-admin.alert>
                @endif

                @if (session('error'))
                    <x-admin.alert variant="destructive" class="mb-6">
                        <x-lucide-circle-alert />
                        <x-admin.alert.description>{{ session('error') }}</x-admin.alert.description>
                    </x-admin.alert>
                @endif

                {{ $slot }}
            </main>
        </div>
    </body>
</html>
