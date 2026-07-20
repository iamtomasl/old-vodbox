<div
    data-slot="empty-description"
    {{ $attributes->merge(['class' => 'text-xs/relaxed text-muted-foreground [&>a]:underline [&>a]:underline-offset-4 [&>a:hover]:text-primary']) }}
>{{ $slot }}</div>
