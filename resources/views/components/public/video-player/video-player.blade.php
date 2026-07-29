@props(['video'])

<div
    x-data="videoPlayer(@js($video->hls_url), @js(route('public.videos.view', $video)))"
    class="overflow-hidden rounded-2xl bg-black"
>
    <video x-ref="video" controls playsinline class="aspect-video w-full"></video>

    <div x-show="levels.length > 1" class="border-t border-white/10 bg-black p-2">
        <x-public.select
            @change="setLevel($event.target.value)"
            size="sm"
            class="w-auto border-white/20 bg-transparent text-white"
        >
            <option value="-1" class="bg-popover text-popover-foreground">{{ __('public.video.quality_auto') }}</option>
            <template x-for="level in levels" :key="level.index">
                <option :value="level.index" x-text="level.height + 'p'" class="bg-popover text-popover-foreground"></option>
            </template>
        </x-public.select>
    </div>
</div>
