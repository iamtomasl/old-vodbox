<x-admin.layout.app :title="__('video.create_title')">
    <x-admin.card class="max-w-xl">
        <x-admin.card.header class="border-b pt-(--card-spacing)">
            <x-admin.card.title>{{ __('video.create_title') }}</x-admin.card.title>
        </x-admin.card.header>

        <x-admin.card.content>
            <form
                method="POST"
                action="{{ route('admin.videos.store') }}"
                x-target.push="main-content"
                enctype="multipart/form-data"
                class="space-y-4"
            >
                @csrf

                <x-admin.field data-invalid="{{ $errors->has('title') ? 'true' : null }}">
                    <x-admin.field.label for="title">{{ __('video.title_field') }}</x-admin.field.label>
                    <x-admin.input
                        type="text"
                        name="title"
                        id="title"
                        value="{{ old('title', '') }}"
                        :aria-invalid="$errors->has('title') ? 'true' : null"
                        required
                        autofocus
                    />
                    @error('title')
                        <x-admin.field.error>{{ $message }}</x-admin.field.error>
                    @enderror
                </x-admin.field>

                <x-admin.field data-invalid="{{ $errors->has('description') ? 'true' : null }}">
                    <x-admin.field.label for="description">{{ __('video.description') }}</x-admin.field.label>
                    <x-admin.textarea
                        name="description"
                        id="description"
                        rows="4"
                        :aria-invalid="$errors->has('description') ? 'true' : null"
                    >{{ old('description', '') }}</x-admin.textarea>
                    @error('description')
                        <x-admin.field.error>{{ $message }}</x-admin.field.error>
                    @enderror
                </x-admin.field>

                <x-admin.field data-invalid="{{ $errors->has('category_id') ? 'true' : null }}">
                    <x-admin.field.label for="category_id">{{ __('category.singular') }}</x-admin.field.label>
                    <x-admin.select
                        name="category_id"
                        id="category_id"
                        :aria-invalid="$errors->has('category_id') ? 'true' : null"
                        required
                    >
                        <option value="" class="bg-popover text-popover-foreground">{{ __('common.select_placeholder') }}</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" class="bg-popover text-popover-foreground" @selected(old('category_id') == $category->id)>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </x-admin.select>
                    @error('category_id')
                        <x-admin.field.error>{{ $message }}</x-admin.field.error>
                    @enderror
                </x-admin.field>

                <x-admin.field data-invalid="{{ $errors->has('people') ? 'true' : null }}">
                    <x-admin.field.label>{{ __('person.plural') }}</x-admin.field.label>
                    <div class="flex flex-col gap-2">
                        @foreach ($people as $person)
                            <x-admin.field orientation="horizontal">
                                <x-admin.checkbox
                                    name="people[]"
                                    id="person_{{ $person->id }}"
                                    value="{{ $person->id }}"
                                    :checked="in_array($person->id, old('people', []))"
                                />
                                <x-admin.field.label for="person_{{ $person->id }}">{{ $person->name }}</x-admin.field.label>
                            </x-admin.field>
                        @endforeach
                    </div>
                    @error('people.*')
                        <x-admin.field.error>{{ $message }}</x-admin.field.error>
                    @enderror
                </x-admin.field>

                <x-admin.field data-invalid="{{ $errors->has('video') ? 'true' : null }}">
                    <x-admin.field.label for="video">{{ __('video.file') }}</x-admin.field.label>
                    <x-admin.input
                        type="file"
                        name="video"
                        id="video"
                        accept="video/mp4"
                        :aria-invalid="$errors->has('video') ? 'true' : null"
                        required
                    />
                    @error('video')
                        <x-admin.field.error>{{ $message }}</x-admin.field.error>
                    @enderror
                </x-admin.field>

                <div class="flex justify-end gap-2">
                    <x-admin.button
                        variant="outline"
                        :href="route('admin.videos.index')"
                        x-target.push="main-content"
                    >
                        {{ __('common.cancel') }}
                    </x-admin.button>
                    <x-admin.button type="submit">
                        {{ __('common.create') }}
                    </x-admin.button>
                </div>
            </form>
        </x-admin.card.content>
    </x-admin.card>
</x-admin.layout.app>
