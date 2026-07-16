@props(['errors'])

@empty($errors)
    <div
        role="alert"
        data-slot="field-error"
        {{ $attributes->merge(['class' => 'text-xs/relaxed font-normal text-destructive']) }}
    >{{ $slot }}</div>
@else
    <ul class="ml-4 flex list-disc flex-col gap-1">
        @foreach ($errors as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
@endempty
