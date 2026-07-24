@props(['side' => 'right', 'showCloseButton' => true])

@php
    $positionClasses = match ($side) {
        'top' => 'inset-x-0 top-0 h-auto border-b',
        'bottom' => 'inset-x-0 bottom-0 h-auto border-t',
        'left' => 'inset-y-0 left-0 h-full w-3/4 border-r sm:max-w-sm',
        default => 'inset-y-0 right-0 h-full w-3/4 border-l sm:max-w-sm',
    };

    // Base UI's real transition only nudges the panel 2.5rem (Tailwind's
    // spacing-10) while fading, not a full off-screen slide — matching
    // that exactly rather than assuming a bigger slide distance.
    $enterStartTransform = match ($side) {
        'top' => '-translate-y-10',
        'bottom' => 'translate-y-10',
        'left' => '-translate-x-10',
        default => 'translate-x-10',
    };
@endphp

<template x-teleport="body">
    <div x-show="open" x-cloak>
        <div
            data-slot="sheet-overlay"
            @click="open = false"
            x-show="open"
            x-transition:enter="transition-opacity duration-150"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100"
            x-transition:leave="transition-opacity duration-150"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            class="fixed inset-0 z-50 bg-black/80"
        ></div>

        <div
            data-slot="sheet-content"
            role="dialog"
            aria-modal="true"
            :aria-labelledby="$id('sheet-title')"
            :aria-describedby="$id('sheet-description')"
            x-trap="open"
            @keydown.escape.window="open = false"
            x-show="open"
            x-transition:enter="transition duration-200 ease-in-out"
            x-transition:enter-start="opacity-0 {{ $enterStartTransform }}"
            x-transition:enter-end="opacity-100 translate-x-0 translate-y-0"
            x-transition:leave="transition duration-200 ease-in-out"
            x-transition:leave-start="opacity-100 translate-x-0 translate-y-0"
            x-transition:leave-end="opacity-0 {{ $enterStartTransform }}"
            {{ $attributes->merge(['class' => "fixed z-50 flex flex-col bg-popover bg-clip-padding text-xs/relaxed text-popover-foreground shadow-lg {$positionClasses}"]) }}
        >
            {{ $slot }}

            @if ($showCloseButton)
                <x-admin.button
                    data-slot="sheet-close"
                    variant="ghost"
                    size="icon-sm"
                    type="button"
                    class="absolute top-4 right-4"
                    @click="open = false"
                >
                    <x-lucide-x />
                    <span class="sr-only">{{ __('common.close') }}</span>
                </x-admin.button>
            @endif
        </div>
    </div>
</template>
