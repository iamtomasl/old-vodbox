<?php

namespace App\Models;

use App\Enums\VideoStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Laravel\Scout\Searchable;

class Video extends Model
{
    use Searchable;

    protected $fillable = [
        'title',
        'slug',
        'description',
        'category_id',
        'status',
        'views_count',
        'source_path',
    ];

    protected $casts = [
        'status' => VideoStatus::class,
        'views_count' => 'integer',
    ];

    public static function boot(): void
    {
        parent::boot();

        static::saving(function (Video $video) {
            if (empty($video->slug) || $video->isDirty('title')) {
                $video->slug = Str::slug($video->title);
            }
        });
    }

    public function resolveRouteBinding($value, $field = null): static|null
    {
        $id = (int) Str::before($value, '-');

        return $this->where($this->getKeyName(), $id)->firstOrFail();
    }

    public function getRouteKey(): string
    {
        return $this->getKey() . '-' . $this->slug;
    }

    public function shouldBeSearchable(): bool
    {
        return $this->status === VideoStatus::Ready;
    }

    public function toSearchableArray(): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'description' => $this->description,
            'category' => $this->category?->name,
            'people' => $this->people->pluck('name')->implode(', '),
        ];
    }

    public function makeAllSearchableUsing($query)
    {
        return $query->with(['category', 'people']);
    }

    public function getHlsUrlAttribute(): ?string
    {
        if ($this->status !== VideoStatus::Ready) {
            return null;
        }

        return Storage::disk('videos')->url("{$this->id}/hls/master.m3u8");
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function people(): BelongsToMany
    {
        return $this->belongsToMany(Person::class);
    }
}
