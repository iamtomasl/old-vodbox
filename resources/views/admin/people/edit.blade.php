<x-admin.layout.app :title="__('person.edit_title')">
    <x-admin.card class="max-w-xl">
        <x-admin.card.header class="border-b pt-(--card-spacing)">
            <x-admin.card.title>{{ __('person.edit_title') }}</x-admin.card.title>
        </x-admin.card.header>

        <x-admin.card.content>
            <form
                method="POST"
                action="{{ route('admin.people.update', $person) }}"
                x-target.push="main-content"
                class="space-y-4"
            >
                @csrf
                @method('PUT')

                <x-admin.field data-invalid="{{ $errors->has('name') ? 'true' : null }}">
                    <x-admin.field.label for="name">{{ __('person.name') }}</x-admin.field.label>
                    <x-admin.input
                        type="text"
                        name="name"
                        id="name"
                        value="{{ old('name', $person->name ?? '') }}"
                        :aria-invalid="$errors->has('name') ? 'true' : null"
                        required
                        autofocus
                    />
                    @error('name')
                        <x-admin.field.error>{{ $message }}</x-admin.field.error>
                    @enderror
                </x-admin.field>

                <x-admin.field data-invalid="{{ $errors->has('bio') ? 'true' : null }}">
                    <x-admin.field.label for="bio">{{ __('person.bio') }}</x-admin.field.label>
                    <x-admin.textarea
                        name="bio"
                        id="bio"
                        rows="4"
                        :aria-invalid="$errors->has('bio') ? 'true' : null"
                    >{{ old('bio', $person->bio ?? '') }}</x-admin.textarea>
                    @error('bio')
                        <x-admin.field.error>{{ $message }}</x-admin.field.error>
                    @enderror
                </x-admin.field>

                <div class="flex justify-end gap-2">
                    <x-admin.button
                        variant="outline"
                        :href="route('admin.people.index')"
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
