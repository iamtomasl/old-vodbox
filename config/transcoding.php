<?php

return [
    'renditions' => [
        '480p' => [
            'width' => 854, 'height' => 480,
            'video_bitrate' => '800k', 'maxrate' => '856k', 'bufsize' => '1200k',
            'audio_bitrate' => '96k', 'profile' => 'main',
            'bandwidth' => 856000,
        ],
        '1080p' => [
            'width' => 1920, 'height' => 1080,
            'video_bitrate' => '5000k', 'maxrate' => '5350k', 'bufsize' => '7500k',
            'audio_bitrate' => '128k', 'profile' => 'high',
            'bandwidth' => 5350000,
        ],
    ],
];
