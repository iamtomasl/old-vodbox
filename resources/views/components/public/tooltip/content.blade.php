@props(['side' => 'top', 'offset' => 8, 'showWhen' => null])

@php
    $placement = match ($side) {
        'right' => 'right',
        'bottom' => 'bottom',
        'left' => 'left',
        default => 'top',
    };

    // Alpine's anchor plugin reads placement/offset as directive modifiers,
    // which have to be part of the literal attribute name — built here since
    // Blade can't interpolate into a directive name any other way.
    $anchorAttr = "x-anchor.{$placement}.offset.{$offset}";

    $arrowClasses = match ($side) {
        'right' => '-left-1 top-1/2 -translate-y-1/2',
        'bottom' => 'top-1 left-1/2 -translate-x-1/2',
        'left' => '-right-1 top-1/2 -translate-y-1/2',
        default => '-bottom-1 left-1/2 -translate-x-1/2',
    };

    $showCondition = $showWhen ? "({$showWhen}) && open" : 'open';
@endphp

<template x-teleport="body">
    <div
        data-slot="tooltip-content"
        role="tooltip"
        :id="$id('tooltip')"
        {{ $anchorAttr }}="$refs.trigger"
        x-show="{{ $showCondition }}"
        x-cloak
        x-transition:enter="transition ease-out duration-150"
        x-transition:enter-start="opacity-0 scale-95"
        x-transition:enter-end="opacity-100 scale-100"
        x-transition:leave="transition ease-in duration-100"
        x-transition:leave-start="opacity-100 scale-100"
        x-transition:leave-end="opacity-0 scale-95"
        {{ $attributes->merge(['class' => 'relative pointer-events-none z-50 inline-flex w-fit max-w-xs items-center gap-1.5 rounded-2xl bg-foreground px-3 py-1.5 text-xs whitespace-nowrap text-background']) }}
        >
        {{ $slot }}
        <span class="pointer-events-none absolute size-2.5 rotate-45 rounded-[2px] bg-foreground {{ $arrowClasses }}"></span>
    </div>
</template>
