<x-admin.layout.app :title="__('category.edit_title')">
    <x-admin.card class="max-w-xl">
        <x-admin.card.header class="border-b pt-(--card-spacing)">
            <x-admin.card.title>{{ __('category.edit_title') }}</x-admin.card.title>
        </x-admin.card.header>

        <x-admin.card.content>
            <form
                method="POST"
                action="{{ route('admin.categories.update', ['locale' => app()->getLocale(), 'category' => $category]) }}"
                x-target.push="main-content"
                class="space-y-4"
            >
                @csrf
                @method('PUT')

                <x-admin.field
                    data-invalid="{{ $errors->has('name') ? 'true' : null }}"
                >
                    <x-admin.field.label for="name">{{ __('category.name') }}</x-admin.field.label>
                    <x-admin.input
                        type="text"
                        name="name"
                        id="name"
                        value="{{ old('name', $category->name ?? '') }}"
                        :aria-invalid="$errors->has('name') ? 'true' : null"
                        required
                        autofocus
                    />
                    @error('name')
                        <x-admin.field.error>{{ $message }}</x-admin.field.error>
                    @enderror
                </x-admin.field>

                <div class="flex justify-end gap-2">
                    <x-admin.button
                        variant="outline"
                        :href="route('admin.categories.index', ['locale' => app()->getLocale()])"
                        x-target.push="main-content"
                    >
                        {{ __('common.cancel') }}
                    </x-admin.button>
                    <x-admin.button type="submit">
                        {{ __('common.save') }}
                    </x-admin.button>
                </div>
            </form>
        </x-admin.card.content>
    </x-admin.card>
</x-admin.layout.app>
