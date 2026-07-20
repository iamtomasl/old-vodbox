<?php

namespace App\Jobs;

use App\Enums\VideoStatus;
use App\Models\Video;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Process;
use Illuminate\Support\Facades\Storage;

class TranscodeVideo implements ShouldQueue
{
    use Queueable;

    public int $tries = 3;

    public array $backoff = [30, 90, 300];

    public function __construct(protected Video $video)
    {
        //
    }

    public function handle(): void
    {
        $this->video->update(['status' => VideoStatus::Processing]);

        try {
            $sourcePath = Storage::disk('videos')->path($this->video->source_path);
            $outputRoot = Storage::disk('videos')->path("{$this->video->id}/hls");

            foreach (config('transcoding.renditions') as $name => $settings) {
                $this->transcodeRendition($sourcePath, $outputRoot, $name, $settings);
            }

            $this->writeMasterPlaylist($outputRoot);

            $this->video->update(['status' => VideoStatus::Ready]);
        } catch (\Throwable $e) {
            Log::error("Transcoding failed for video {$this->video->id}: {$e->getMessage()}");

            $this->video->update(['status' => VideoStatus::Failed]);

            throw $e;
        }
    }

    protected function transcodeRendition(string $sourcePath, string $outputRoot, string $name, array $settings): void
    {
        $renditionDir = "{$outputRoot}/{$name}";

        if (!is_dir($renditionDir)) {
            mkdir($renditionDir, 0755, recursive: true);
        }

        $result = Process::timeout(3600)->run([
            'ffmpeg', '-y',
            '-i', $sourcePath,
            '-vf', "scale=w={$settings['width']}:h={$settings['height']}",
            '-c:a', 'aac', '-ar', '48000', '-b:a', $settings['audio_bitrate'],
            '-c:v', 'h264', '-profile:v', $settings['profile'],
            '-crf', '20', '-g', '48', '-keyint_min', '48', '-sc_threshold', '0',
            '-b:v', $settings['video_bitrate'],
            '-maxrate', $settings['maxrate'],
            '-bufsize', $settings['bufsize'],
            '-hls_time', '4',
            '-hls_playlist_type', 'vod',
            '-hls_segment_filename', "{$renditionDir}/seg_%03d.ts",
            "{$renditionDir}/playlist.m3u8",
        ]);

        if ($result->failed()) {
            throw new \RuntimeException("ffmpeg failed for rendition {$name}: {$result->errorOutput()}");
        }
    }

    protected function writeMasterPlaylist(string $outputRoot): void
    {
        $lines = ['#EXTM3U', '#EXT-X-VERSION:3'];

        foreach (config('transcoding.renditions') as $name => $settings) {
            $lines[] = "#EXT-X-STREAM-INF:BANDWIDTH={$settings['bandwidth']},RESOLUTION={$settings['width']}x{$settings['height']}";
            $lines[] = "{$name}/playlist.m3u8";
        }

        file_put_contents("{$outputRoot}/master.m3u8", implode("\n", $lines) . "\n");
    }

    public function failed(\Throwable $e): void
    {
        $this->video->update(['status' => VideoStatus::Failed]);
    }
}
