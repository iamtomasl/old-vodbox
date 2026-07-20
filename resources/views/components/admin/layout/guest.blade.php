<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>{{ $title ?? config('app.name') }}</title>
        @vite(['resources/css/admin.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen flex items-center justify-center bg-muted p-6">
        <div class="w-full max-w-sm">
            {{ $slot }}
        </div>
    </body>
</html>
