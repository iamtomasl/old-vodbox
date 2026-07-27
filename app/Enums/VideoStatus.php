<?php

namespace App\Enums;

enum VideoStatus: string
{
    case Queued = 'queued';
    case Processing = 'processing';
    case Ready = 'ready';
    case Failed = 'failed';

    public function label(): string
    {
        return __('video.status_' . $this->value);
    }

    public function color(): string
    {
        return match ($this) {
            self::Queued => 'secondary',
            self::Processing => 'outline',
            self::Ready => 'default',
            self::Failed => 'destructive',
        };
    }
}
