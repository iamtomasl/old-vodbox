@php
    $darkMode = request()->cookie('dark_mode') === 'dark';
    $otherLocale = app()->getLocale() === 'en' ? 'sk' : 'en';
    $otherLocaleLabel = $otherLocale === 'en' ? 'English' : 'Slovensky';
@endphp
<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" class="{{ $darkMode ? 'dark' : '' }}">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title id="page-title" x-sync>{{ $title ?? config('app.name') }}</title>
        <script>
            window.__darkMode = @json($darkMode);
        </script>
        @vite(['resources/css/public.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-svh bg-background text-foreground">
        <header class="sticky top-0 z-40 border-b border-border bg-background/95 backdrop-blur">
            <div class="mx-auto flex max-w-6xl items-center gap-6 px-6 py-3">
                <a
                    href="{{ route('public.home') }}"
                    class="text-lg font-semibold"
                    x-target.push="main-content"
                >{{ config('app.name') }}</a>

                <a
                    href="{{ route('public.categories.index') }}"
                    x-data
                    :class="$store.nav.currentPath.startsWith('/categories') ? 'text-foreground font-medium' : 'text-muted-foreground hover:text-foreground'"
                    class="text-sm"
                    x-target.push="main-content"
                >{{ __('public.nav.categories') }}</a>

                <form method="GET" action="{{ route('public.search') }}" class="ml-auto w-full max-w-sm">
                    <x-public.input
                        type="search"
                        name="q"
                        placeholder="{{ __('public.nav.search_placeholder') }}"
                        value="{{ request('q') }}"
                    />
                </form>

                <x-public.button
                    type="button"
                    variant="ghost"
                    size="icon-sm"
                    x-data
                    @click="$store.theme.toggle()"
                    aria-label="{{ __('common.toggle_theme') }}"
                >
                    <template x-if="$store.theme.dark">
                        <x-lucide-sun />
                    </template>
                    <template x-if="! $store.theme.dark">
                        <x-lucide-moon />
                    </template>
                </x-public.button>

                <form method="POST" action="{{ route('locale.update', ['locale' => $otherLocale]) }}">
                    @csrf
                    <x-public.button type="submit" variant="ghost" size="sm">
                        {{ $otherLocaleLabel }}
                    </x-public.button>
                </form>
            </div>
        </header>

        <main id="main-content" class="mx-auto max-w-6xl px-6 py-8">
            @if (session('success'))
                <div class="mb-6 rounded-2xl border border-border bg-card px-4 py-3 text-sm">
                    {{ session('success') }}
                </div>
            @endif

            {{ $slot }}
        </main>

        <footer class="mt-16 border-t border-border">
            <div class="mx-auto max-w-6xl px-6 py-8 text-sm text-muted-foreground">
                &copy; {{ date('Y') }} {{ config('app.name') }}
            </div>
        </footer>
    </body>
</html>
