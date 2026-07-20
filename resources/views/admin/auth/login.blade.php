<x-admin.layout.guest :title="__('admin.auth.login_title')">
    <x-admin.card>
        <x-admin.card.header>
            <x-admin.card.title>{{ __('admin.auth.login_title') }}</x-admin.card.title>
        </x-admin.card.header>

        <x-admin.card.content>
            @if ($errors->any())
                <x-admin.alert variant="destructive" class="mb-4">
                    <x-lucide-circle-alert />
                    <x-admin.alert.description>{{ $errors->first() }}</x-admin.alert.description>
                </x-admin.alert>
            @endif

            <form method="POST" action="{{ route('admin.login.store', ['locale' => app()->getLocale()]) }}" class="space-y-4">
                @csrf

                <x-admin.field>
                    <x-admin.field.label for="email">{{ __('admin.auth.email') }}</x-admin.field.label>
                    <x-admin.input
                        type="email"
                        name="email"
                        id="email"
                        value="{{ old('email') }}"
                        autofocus
                        autocomplete="username"
                        required
                    />
                </x-admin.field>

                <x-admin.field>
                    <x-admin.field.label for="password">{{ __('admin.auth.password') }}</x-admin.field.label>
                    <x-admin.input
                        type="password"
                        name="password"
                        id="password"
                        autocomplete="current-password"
                        required
                    />
                </x-admin.field>

                <x-admin.field orientation="horizontal">
                    <x-admin.checkbox name="remember" id="remember"></x-admin.checkbox>
                    <x-admin.field.label for="remember">{{ __('admin.auth.remember_me') }}</x-admin.field.label>
                </x-admin.field>

                <x-admin.button type="submit" class="w-full!">
                    {{ __('admin.auth.submit') }}
                </x-admin.button>
            </form>
        </x-admin.card.content>
    </x-admin.card>
</x-admin.layout.guest>
