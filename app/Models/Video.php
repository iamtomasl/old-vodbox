<?php

namespace App\Models;

use App\Enums\VideoStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Str;

class Video extends Model
{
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

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function people(): BelongsToMany
    {
        return $this->belongsToMany(Person::class);
    }
}
