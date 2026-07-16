@props(['variant' => 'legend'])

<legend
    data-slot="field-legend"
    data-variant="{{ $variant }}"
    {{ $attributes->merge(['class' => 'mb-2 font-medium data-[variant=label]:text-xs/relaxed data-[variant=legend]:text-sm']) }}
>{{ $slot }}</legend>
