@props([
    'id' => null,
    'name' => null,
    'value' => '1',
    'checked' => false,
    'disabled' => false,
])

<span class="relative inline-flex size-4 shrink-0">
    <input
        type="checkbox"
        id="{{ $id }}"
        name="{{ $name }}"
        value="{{ $value }}"
        @checked($checked)
        @if ($disabled) disabled @endif
        {{ $attributes->merge(['class' => 'peer absolute inset-0 z-10 cursor-pointer opacity-0 disabled:cursor-not-allowed']) }}
    >

    <span
        data-slot="checkbox"
        aria-hidden="true"
        class="pointer-events-none absolute inset-0 rounded-[4px] border border-input transition-shadow group-has-disabled/field:opacity-50 peer-focus-visible:border-ring peer-focus-visible:ring-2 peer-focus-visible:ring-ring/30 peer-disabled:cursor-not-allowed peer-disabled:opacity-50 peer-aria-invalid:border-destructive peer-aria-invalid:ring-2 peer-aria-invalid:ring-destructive/20 dark:bg-input/30 dark:peer-aria-invalid:border-destructive/50 dark:peer-aria-invalid:ring-destructive/40 peer-checked:border-primary peer-checked:bg-primary dark:peer-checked:bg-primary"
    ></span>

    <span
        data-slot="checkbox-indicator"
        aria-hidden="true"
        class="pointer-events-none absolute inset-0 grid place-content-center text-primary-foreground opacity-0 transition-none peer-checked:opacity-100 [&>svg]:size-3.5"
    >
        <x-lucide-check class="size-3.5" />
    </span>
</span>
